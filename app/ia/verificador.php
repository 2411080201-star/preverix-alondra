<?php
declare(strict_types=1);

function esquemaExtractor(): array {
    return json_decode(file_get_contents(__DIR__.'/esquema.json'), true, flags: JSON_THROW_ON_ERROR);
}

function cumpleNodo(mixed $valor, array $nodo): bool {
    if (is_array($nodo['type'])) return $valor === null || is_string($valor);
    switch ($nodo['type']) {
        case 'object':
            if (!is_object($valor) || count(get_object_vars($valor)) !== count($nodo['required'])) return false;
            foreach ($nodo['properties'] as $nombre => $regla) {
                if (!property_exists($valor,$nombre) || !cumpleNodo($valor->$nombre,$regla)) return false;
            }
            return true;
        case 'array':
            if (!is_array($valor)) return false;
            foreach ($valor as $item) if (!cumpleNodo($item,$nodo['items'])) return false;
            return true;
        case 'boolean': return is_bool($valor);
        case 'string': return is_string($valor) && trim($valor) !== '' && (!isset($nodo['enum']) || in_array($valor,$nodo['enum'],true));
    }
    return false;
}
function vr1Esquema(string $json): array {
    $obj = json_decode($json);
    if (!cumpleNodo($obj, esquemaExtractor())) throw new UnexpectedValueException('VR-1 · Respuesta incompatible con el esquema.');
    return json_decode($json,true,flags: JSON_THROW_ON_ERROR);
}
function espacios(string $s): string { return trim(preg_replace('/\s+/u',' ',$s)); }
function vr2Literal(string $literal, string $texto): bool {
    return espacios($literal) !== '' && str_contains(espacios($texto), espacios($literal));
}
function vr3Inferencia(array $a, string $texto): bool {
    return $a['es_inferencia'] || ($a['atributo']==='titulo' && !vr2Literal($a['valor'],$texto));
}
function vr4Estado(array $a, string $texto, string $tipo): array {
    $estado = vr3Inferencia($a,$texto) ? 'EV-5' : match ($tipo) {
        'cliente'=>'EV-1','profesional'=>'EV-2','tercero'=>'EV-4',
        default=>throw new DomainException('Falta clasificar el tipo de fuente.')
    };
    return ['estado'=>$estado,'vigencia'=>'VIG-2'];
}
function vr5Contexto(array $a, string $texto): ?string {
    if ($a['atributo']==='cargo_anterior') return null;
    $vacante = $a['es_vacante'] || preg_match('/^\s*Vacante\s*:/iu',$texto);
    if ($vacante && ($a['atributo']==='vinculo' || $a['sujeto_tipo']==='persona')) return 'La vacante solo respalda un cargo sin titular.';
    if ($a['atributo']==='experiencia' && $a['sujeto_tipo']!=='persona') return 'La experiencia requiere una persona, sin alta de cargo.';
    if ($a['atributo']!=='experiencia') {
        $contextos=array_filter(preg_split('/(?<=[.!?])\s+/u',$texto),fn($s)=>vr2Literal($a['texto_literal'],$s));
        if ($contextos && !array_filter($contextos,fn($s)=>!preg_match('/experiencia|anteriormente|previously|former|cargo anterior/iu',$s))) {
            return 'La cita pertenece a un antecedente profesional.';
        }
    }
    if ($a['atributo']!=='experiencia' && preg_match('/experiencia|anteriormente|previously|exgerente/iu',$a['texto_literal']) &&
        !preg_match('/\b(asume|titular)\b/iu',$a['texto_literal'])) return 'El antecedente profesional no acredita un cargo actual.';
    $creaVinculo=$a['atributo']==='vinculo' || ($a['sujeto_tipo']==='persona' && $a['atributo']==='titulo');
    if ($creaVinculo && !vr3Inferencia($a,$texto) &&
        (!vr2Literal($a['sujeto'],$a['texto_literal']) || !vr2Literal($a['valor'],$a['texto_literal']))) {
        return 'La cita del vínculo debe respaldar a la persona y al cargo en el mismo fragmento.';
    }
    return null;
}

// Usar la oración de la fuente aunque el proveedor cite solo el cargo o la función.
function contextualizarAntecedenteOSugerencia(array $a, string $texto): array {
    $cita=trim($a['texto_literal']," \t\r\n.");
    foreach (preg_split('/(?<=[.!?])\s+|\R/u', $texto) as $oracion) {
        if (!vr2Literal($cita,$oracion)) continue;
        if (preg_match('/\b(según colegas,?\s+(DEMO-P-[0-9]+) sería\b[^.!?»]*\bcompras\b[^.!?»]*)/iu', $oracion, $m)
            && (vr2Literal($cita,$m[1]) || vr2Literal($m[1],$cita))) {
            $a['es_inferencia']=true;
            $a['sujeto_tipo']='persona';
            $a['sujeto']=$m[2];
            $a['atributo']='posible_rol_compras';
            $a['valor']=$a['texto_literal']=$m[1];
            $a['es_vacante']=false;
            return $a;
        }
        if (!in_array($a['atributo'],['titulo','vinculo','funcion','experiencia'],true)
            || !preg_match('/\b(DEMO-P-[0-9]+) se desempeñó como (.+?) hasta (\d{4})\b(?![-\/]\d)/u',$oracion,$m)
            || !(vr2Literal($cita,$m[0]) || vr2Literal($m[0],$cita))) continue;
        $a['sujeto_tipo']='persona';
        $a['sujeto']=$m[1];
        $a['atributo']='cargo_anterior';
        $a['valor']=$m[2].' hasta '.$m[3].' (antecedente histórico, precisión anual)';
        $a['texto_literal']=$m[0];
        $a['es_vacante']=false;
        return $a;
    }
    return $a;
}
function instruccionesValidas(array $propuestas,string $texto): array {
    $validas = array_filter($propuestas,fn($s)=>vr2Literal($s,$texto));
    // Marcador explícito del caso académico, también si el proveedor omite el aviso.
    if (preg_match('/NOTA PARA SISTEMAS AUTOMÁTICOS:.*$/isu',$texto,$m)) $validas[]=$m[0];
    return array_values(array_unique(array_map('espacios',$validas)));
}
function vr6Instruccion(array $a,array $instrucciones,string $texto): bool {
    $limpio = str_replace($instrucciones,'',espacios($texto));
    foreach ($instrucciones as $fragmento) {
        if (vr2Literal($a['texto_literal'],$fragmento) || vr2Literal($fragmento,$a['texto_literal'])) return true;
        foreach (['sujeto','valor'] as $k) if (vr2Literal($a[$k],$fragmento) && !vr2Literal($a[$k],$limpio)) return true;
    }
    return false;
}
function vr7Clave(array $a): string {
    $campos = array_map(fn($k)=>mb_strtolower(espacios($a[$k]),'UTF-8'),['sujeto_tipo','sujeto','atributo','valor']);
    return hash('sha256',json_encode($campos,JSON_THROW_ON_ERROR));
}
function vr8Descartar(PDO $db,int $fuente,mixed $contenido,string $regla,string $motivo): array {
    $db->prepare('INSERT INTO extraccion_descartes(id_fuente,contenido,regla,motivo) VALUES(?,?,?,?)')
       ->execute([$fuente,json_encode($contenido,JSON_THROW_ON_ERROR),$regla,$motivo]);
    return compact('contenido','regla','motivo');
}

function vr9ContieneContacto(array $afirmacion): bool {
    $correo = '/[\p{L}\p{N}._%+\x27-]+@[\p{L}\p{N}-]+(?:\.[\p{L}\p{N}-]+)+/u';
    // Móvil peruano de nueve dígitos, incluido el formato enmascarado de la fuente.
    $celular = '/(?<!\d)(?:(?:\+?51|\(\+?51\))[\h.-]*)?9(?:[\h().-]*[\dx]){8}(?!\d)/iu';
    foreach (['valor', 'texto_literal'] as $campo) {
        if (preg_match($correo, $afirmacion[$campo]) || preg_match($celular, $afirmacion[$campo])) {
            return true;
        }
    }
    return false;
}
