<?php
declare(strict_types=1);

function guardarFuente(PDO $pdo,array $datos): void
{
    $q = $pdo->prepare('INSERT INTO fuentes (url_referencia, autor, seccion, fecha_consulta, fecha_dato, id_origen_publicacion, procedencia, es_publica, es_oficial_cliente, es_simulada, codigo_demo,tipo_extractor) VALUES (:referencia, :autor, :seccion, :fecha_consulta, :fecha_dato, :origen, :procedencia, :publica, :oficial, :simulada, :codigo_demo,:tipo_extractor)');
    $q->execute([
        'referencia'=>$datos['referencia'], 'autor'=>$datos['autor'] ?: null, 'seccion'=>$datos['seccion'] ?: null,
        'fecha_consulta'=>$datos['fecha_consulta'], 'fecha_dato'=>$datos['fecha_dato'] ?: null,
        'origen'=>$datos['origen'] !== '' ? (int)$datos['origen'] : null, 'procedencia'=>$datos['procedencia'],
        'publica'=>(int)$datos['publica'], 'oficial'=>(int)$datos['oficial'], 'simulada'=>(int)$datos['simulada'],
        'tipo_extractor'=>$datos['oficial']==='1'?'cliente':($datos['tipo_extractor'] ?: 'tercero'),
        'codigo_demo'=>$datos['codigo_demo'] ?: null,
    ]);
}

function buscarFuentes(PDO $pdo,string $busqueda,string $filtro): array
{
    $condiciones = [];
    $parametros = [];
    if ($busqueda !== '') {
        $patron = '%' . str_replace(['!', '%', '_'], ['!!','!%','!_'], $busqueda) . '%';
        $condiciones[] = "(url_referencia LIKE :referencia ESCAPE '!' OR procedencia LIKE :procedencia ESCAPE '!' OR autor LIKE :autor ESCAPE '!' OR codigo_demo LIKE :codigo ESCAPE '!')";
        $parametros = ['referencia'=>$patron,'procedencia'=>$patron,'autor'=>$patron,'codigo'=>$patron];
    }
    if ($filtro === 'oficial') $condiciones[] = 'es_oficial_cliente=1';
    if ($filtro === 'publica') $condiciones[] = 'es_publica=1';
    if ($filtro === 'simulada') $condiciones[] = 'es_simulada=1';
    $q = $pdo->prepare('SELECT * FROM fuentes' . ($condiciones ? ' WHERE ' . implode(' AND ', $condiciones) : '') . ' ORDER BY id_fuente DESC');
    $q->execute($parametros);
    return $q->fetchAll();
}

function fuentesSeleccionables(PDO $pdo): array
{
    $todas=filas($pdo,'SELECT * FROM fuentes ORDER BY id_fuente');
    // Antes de la migración 003 las filas carecen de revision_de.
    $sustituidas=array_flip(array_filter(array_column($todas,'revision_de')));
    return array_values(array_filter($todas, static fn($f)=>!isset($sustituidas[$f['id_fuente']])));
}
