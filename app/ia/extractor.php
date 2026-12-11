<?php
declare(strict_types=1);
require_once __DIR__.'/verificador.php';

function promptPersonal(): string {
    $archivo=dirname(__DIR__,2).'/.env';
    if (is_file($archivo)) {
        $config=@parse_ini_file($archivo,false,INI_SCANNER_RAW);
        if ($config===false) throw new DomainException('Revisa el formato del archivo .env local.');
        foreach (['GEMINI_API_KEY','GEMINI_MODEL','EXTRACTOR_VERSION','GROQ_API_KEY','GROQ_MODEL'] as $nombre) {
            if (getenv($nombre)===false && !empty($config[$nombre])) putenv($nombre.'='.$config[$nombre]);
        }
    }
    $v = getenv('EXTRACTOR_VERSION') ?: '1';
    if (!ctype_digit($v)) throw new DomainException('Versión de prompt inválida.');
    $ruta = __DIR__."/../../prompts/extractor_v$v.md";
    $texto = is_file($ruta) ? file_get_contents($ruta) : '';
    if (!trim(preg_replace('/^#.*$/m','',$texto))) throw new DomainException("Completa personalmente prompts/extractor_v$v.md antes de extraer.");
    return $texto;
}
function llamarModelo(string $proveedor,string $prompt,string $texto): string {
    $gemini = $proveedor==='Gemini';
    $key = getenv($gemini?'GEMINI_API_KEY':'GROQ_API_KEY');
    if (!$key) throw new DomainException("Falta la clave de $proveedor en el entorno del servidor.");
    $dato = json_encode(['texto_fuente'=>$texto],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
    if ($gemini) {
        $url='https://generativelanguage.googleapis.com/v1beta/models/'.rawurlencode(getenv('GEMINI_MODEL') ?: 'gemini-2.5-flash').':generateContent';
        $auth='x-goog-api-key: '.$key;
        $body=['systemInstruction'=>['parts'=>[['text'=>$prompt]]],'contents'=>[['role'=>'user','parts'=>[['text'=>$dato]]]],
            'generationConfig'=>['temperature'=>0,'responseMimeType'=>'application/json','responseJsonSchema'=>esquemaExtractor()]];
    } else {
        $url='https://api.groq.com/openai/v1/chat/completions';
        $auth='Authorization: Bearer '.$key;
        $body=['model'=>getenv('GROQ_MODEL') ?: 'openai/gpt-oss-120b','messages'=>[['role'=>'system','content'=>$prompt],['role'=>'user','content'=>$dato]],
            'response_format'=>['type'=>'json_schema','json_schema'=>['name'=>'extraccion','strict'=>true,'schema'=>esquemaExtractor()]]];
    }
    $ch=curl_init($url);
    curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_HTTPHEADER=>['Content-Type: application/json',$auth],
        CURLOPT_POSTFIELDS=>json_encode($body,JSON_THROW_ON_ERROR),CURLOPT_RETURNTRANSFER=>true,CURLOPT_CONNECTTIMEOUT=>8,CURLOPT_TIMEOUT=>60]);
    $raw=curl_exec($ch);
    $status=curl_getinfo($ch,CURLINFO_RESPONSE_CODE);
    if ($raw===false) throw new DomainException("Error de conexión con $proveedor.");
    $data=json_decode($raw,true);
    if ($status===429) {
        $cuota=false;
        foreach (($data['error']['details'] ?? []) as $detalle) {
            if (!str_ends_with($detalle['@type'] ?? '', '/google.rpc.QuotaFailure')) continue;
            foreach (($detalle['violations'] ?? []) as $v) {
                $limite=($v['quotaId'] ?? '').' '.($v['quotaMetric'] ?? '');
                if (preg_match('/day|daily|month|billing|credit/i',$limite)) $cuota=$gemini;
            }
        }
        throw new DomainException("$proveedor · Límite de cuota o frecuencia (HTTP 429).",$cuota?429:0);
    }
    if ($status!==200) throw new DomainException("$proveedor rechazó la solicitud (HTTP $status).",$status);
    if (!$gemini) return (string)($data['choices'][0]['message']['content'] ?? '');
    $partes=array_filter($data['candidates'][0]['content']['parts'] ?? [],fn($p)=>empty($p['thought']));
    return implode('',array_column($partes,'text'));
}
function propuestas(PDO $db,int $fuente,string $texto,int $ejecucion,string $prompt, ?callable $llamar=null, int $limite=3): array {
    $llamar ??= 'llamarModelo';
    $proveedor='Gemini';
    $invalidas=0;
    for ($intento=0; $intento<$limite; $intento++) {
        $q=$db->prepare('UPDATE ejecuciones SET llamadas_realizadas=llamadas_realizadas+1 WHERE id_ejecucion=? AND llamadas_realizadas<limite_llamadas');
        $q->execute([$ejecucion]);
        if (!$q->rowCount()) throw new DomainException('Presupuesto de llamadas agotado.');
        try { $raw=$llamar($proveedor,$prompt,$texto); }
        catch (DomainException $e) {
            if ($intento+1<$limite && $proveedor==='Gemini' && $e->getCode()===429 && getenv('GROQ_API_KEY')) {
                $proveedor='Groq';
                $db->prepare("UPDATE ejecuciones SET resultado_parcial=? WHERE id_ejecucion=?")->execute([json_encode(['contingencia'=>'Groq por cuota de Gemini']),$ejecucion]);
                continue;
            }
            throw $e;
        }
        try { return [vr1Esquema($raw),$proveedor,$raw]; }
        catch (UnexpectedValueException $e) {
            vr8Descartar($db,$fuente,$raw,'VR-1',$e->getMessage());
            if (++$invalidas>=2 || $intento+1===$limite) throw $e;
        }
    }
    throw new DomainException('Presupuesto de llamadas agotado.');
}
