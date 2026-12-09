<?php
declare(strict_types=1);
require_once __DIR__.'/../soporte.php';

const ADVERTENCIA_R01 = 'El plan no garantiza una solicitud de cotización.';
const EVIDENCIA_R01 = [
    'EV-1'=>'Confirmado por el cliente', 'EV-2'=>'Declarado por el profesional',
    'EV-3'=>'Corroborado por fuentes independientes', 'EV-4'=>'Reportado por tercero',
    'EV-5'=>'Sugerido por PREVERIX', 'EV-6'=>'Pendiente o en conflicto',
];
const HITOS_R01 = [
    'Registro'=>'registro|registrar(?:se)?|inscripci[oó]n|inscribir(?:se)?',
    'Categoría'=>'categor[ií]as?|categorizaci[oó]n',
    'Interlocutor'=>'interlocutor(?:a|es)?|contraparte|punto de contacto',
    'Presentación'=>'presentaci[oó]n|presentar (?:la |una )?(?:oferta|propuesta)',
    'Evaluación'=>'evaluaci[oó]n|evaluar|homologaci[oó]n',
    'Solicitud de cotización'=>'solicitud(?:es)? de cotizaci[oó]n|solicitar (?:una )?cotizaci[oó]n|rfq',
];

function objetoR01(mixed $objeto, array $campos, string $ubicacion): array {
    if (!$objeto instanceof stdClass) throw new DomainException("$ubicacion debe ser un objeto.");
    $datos = get_object_vars($objeto);
    if (count($datos)!==count($campos) || array_diff($campos,array_keys($datos))) {
        throw new DomainException("Campos incorrectos en $ubicacion. Se esperan ".implode(', ', $campos).'.');
    }
    return array_replace(array_fill_keys($campos,null), $datos);
}

function textoR01(mixed $valor): bool {
    return is_string($valor) && trim($valor)!=='' && strlen($valor)<=65535;
}

function validarPlanR01(PDO $db, string $json, bool $bloquear=false): array {
    try {
        $objeto = json_decode($json,false,64,JSON_THROW_ON_ERROR);
    } catch (JsonException $e) {
        throw new DomainException('JSON inválido. Pega únicamente el objeto completo.');
    }
    $plan = objetoR01($objeto,['plan_r01','vacios_que_limitan_el_plan','advertencia'],'la propuesta');
    if ($plan['advertencia']!==ADVERTENCIA_R01) throw new DomainException('La advertencia debe coincidir con el texto oficial.');
    $vacios=$plan['vacios_que_limitan_el_plan'];
    if (!is_array($vacios) || count(array_filter($vacios,'textoR01'))!==count($vacios)) {
        throw new DomainException('Los vacíos deben ser una lista de textos con celda y motivo.');
    }
    if (!is_array($plan['plan_r01']) || count($plan['plan_r01'])<5 || count($plan['plan_r01'])>8) {
        throw new DomainException('El plan debe contener entre cinco y ocho pasos.');
    }
    $consulta=$db->prepare("SELECT a.id_afirmacion,a.valor,a.atributo,a.estado_evidencia_original AS origen,
        a.estado_evidencia='EV-7' AS atestada,a.estado_vigencia,a.es_historico,f.id_fuente,
        f.url_referencia,f.es_oficial_cliente, f.codigo_demo AS codigo_fuente,
        COALESCE(c.codigo_demo,CONCAT('C-',c.id_cargo)) AS cargo,
        (f.es_simulada OR COALESCE(c.es_simulado,0) OR COALESCE(p.es_simulada,0)) AS simulado,
        a.id_sujeto_organizacion FROM afirmaciones a JOIN fuentes f ON f.id_fuente=a.id_fuente_principal
        LEFT JOIN vinculos v ON v.id_vinculo=a.id_sujeto_vinculo
        LEFT JOIN cargos c ON c.id_cargo=COALESCE(a.id_sujeto_cargo,v.id_cargo)
        LEFT JOIN personas p ON p.id_persona=COALESCE(a.id_sujeto_persona,v.id_persona)
        WHERE a.id_afirmacion=?".($bloquear?' LOCK IN SHARE MODE':''));
    $citas=[];
    $cobertura=[];
    $principales=[];
    foreach ($plan['plan_r01'] as $i=>$obj) {
        $n=$i+1;
        $p=objetoR01($obj,['paso','accion','cargo_o_canal','pertinencia','confianza','afirmaciones_citadas','es_verificacion','simulado'],"el paso $n");
        if ($p['paso']!==$n || !textoR01($p['accion']) || !textoR01($p['cargo_o_canal'])
            || !is_bool($p['es_verificacion']) || !is_bool($p['simulado'])) {
            throw new DomainException("Paso $n: revisa la numeración consecutiva, los textos y los booleanos.");
        }
        if (!in_array($p['pertinencia'],['alta','media','baja'],true)) throw new DomainException("Paso $n: pertinencia inválida.");
        if (!textoR01($p['confianza']) || !is_array($p['afirmaciones_citadas']) || !$p['afirmaciones_citadas']) {
            throw new DomainException("Paso $n: indica la confianza y al menos una cita.");
        }
        $respaldo=false;
        $simulado=false;
        $soloDebil=true;
        $destino=mb_strtolower(trim($p['cargo_o_canal']));
        foreach ($p['afirmaciones_citadas'] as $k=>$codigo) {
            if (!is_string($codigo) || !preg_match('/^(?:#|A-)?([1-9][0-9]{0,9})$/Di',$codigo,$m)) {
                throw new DomainException("Paso $n: usa códigos de afirmación como #3.");
            }
            $id=(int)$m[1];
            if (!isset($citas[$id])) {
                $consulta->execute([$id]);
                $fila=$consulta->fetch();
                if (!$fila || $fila['es_historico']) throw new DomainException("Paso $n: la cita #$id no existe o es histórica.");
                $citas[$id]=$fila;
            }
            $e=$citas[$id];
            $p['afirmaciones_citadas'][$k]='#'.$id;
            $canal=$e['id_sujeto_organizacion']==1 && $e['es_oficial_cliente'] && in_array($e['atributo'],['canal','canal_oficial'],true);
            $nombre=mb_strtolower(trim($e['valor']));
            $portal=['portal de proveedores','portal de proveedores de la compañía','registro para proveedores'];
            $corresponde=($e['cargo']!==null && $destino===mb_strtolower($e['cargo'])) ||
                ($canal && ($destino===$nombre || $destino===mb_strtolower($e['url_referencia'] ?? '') ||
                (in_array($nombre,$portal,true) && in_array($destino,$portal,true))));
            $respaldo=$respaldo || $corresponde;
            $simulado=$simulado || (bool)$e['simulado'];
            $ev=$e['origen'];
            $nombreEstado=EVIDENCIA_R01[$ev];
            if (in_array(mb_strtolower(trim($p['confianza'])),array_map('mb_strtolower',[$ev,$nombreEstado,"$ev · $nombreEstado","$ev - $nombreEstado"]),true) && $corresponde) {
                $principales[$n] ??= $id;
                $soloDebil=$soloDebil && in_array($ev,['EV-5','EV-6'],true);
            }
        }
        if (!$respaldo) throw new DomainException("Paso $n: ninguna cita acredita ese código de cargo o canal oficial.");
        if (!isset($principales[$n])) throw new DomainException("Paso $n: la confianza debe ser el estado público de una cita que respalde el cargo o canal.");
        if ($soloDebil && !$p['es_verificacion']) throw new DomainException("Paso $n: EV-5/EV-6 requiere una tarea de verificación.");
        if ($soloDebil && (!preg_match('/\b(verific\w*|valid\w*|confirm\w*|investig\w*|contrast\w*|revis\w*|comprob\w*|consult\w*|identific\w*|busc\w*|corrobor\w*|averigu\w*|resolv\w*)\b/iu',$p['accion'])
            || preg_match('/^\s*(contactar|llamar|escribir|enviar)\b/iu',$p['accion']))) {
            throw new DomainException("Paso $n: redacta una tarea de investigación para el respaldo sugerido o pendiente.");
        }
        if ($simulado!==$p['simulado']) throw new DomainException("Paso $n: la marca Simulado no coincide con las citas.");
        foreach (HITOS_R01 as $hito=>$patron) {
            if (preg_match('/\b(?:'.$patron.')\b/iu',$p['accion'])) $cobertura[$hito][]=$n;
        }
        $plan['plan_r01'][$i]=$p;
    }
    $faltan=array_diff(array_keys(HITOS_R01),array_keys($cobertura));
    if ($faltan) throw new DomainException('Faltan hitos en el texto de las acciones: '.implode(', ',$faltan).'.');
    return ['plan'=>$plan,'citas'=>$citas,'principales'=>$principales,'hitos'=>$cobertura];
}
