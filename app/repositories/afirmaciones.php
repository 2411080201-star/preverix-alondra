<?php
declare(strict_types=1);

function registrarRechazoFuente(PDO $pdo, string $modo, string $motivo): bool
{
    try {
        // La escritura es independiente del procedimiento de afirmaciones.
        $q = $pdo->prepare("INSERT INTO rechazos (id_expediente, timestamp_utc, motivo, usuario_id)
            VALUES ((SELECT id_expediente FROM expedientes WHERE id_expediente = 1), UTC_TIMESTAMP(), :motivo, 'anónimo')");
        $q->execute(['motivo' => $modo . ': ' . $motivo]);
        return true;
    } catch (Throwable $e) {
        error_log('PREVERIX: no se pudo registrar el rechazo de fuente.');
        return false;
    }
}

function sujetosDirectorio(PDO $pdo): array
{
    $sujetos=[];
    $consultas = [
        'organizacion'=>"SELECT id_organizacion AS id, razon_social AS nombre, 0 AS simulada FROM organizaciones ORDER BY razon_social",
        'sede'=>"SELECT id_sede AS id, denominacion AS nombre, es_simulada AS simulada FROM sedes ORDER BY denominacion",
        'cargo'=>"SELECT id_cargo AS id, titulo_original AS nombre, es_simulado AS simulada FROM cargos ORDER BY titulo_original",
        'persona'=>"SELECT id_persona AS id, CONCAT(id_demo,' · ',nombre) AS nombre, es_simulada AS simulada FROM personas ORDER BY nombre",
        'vinculo'=>"SELECT v.id_vinculo AS id, CONCAT(v.codigo_demo, ' · ', p.nombre) AS nombre, 1 AS simulada FROM vinculos v JOIN personas p ON p.id_persona=v.id_persona ORDER BY v.id_vinculo",
    ];
    foreach ($consultas as $tipo => $sql) $sujetos[$tipo] = $pdo->query($sql)->fetchAll();
    return $sujetos;
}

function guardarAfirmacion(PDO $pdo,string $modo,array $datos,array $tipos,$id): array
{
    if ($modo === 'nuevo') {
        $ids = array_fill_keys(array_keys($tipos), null);
        $ids[$datos['tipo']] = (int)$datos['sujeto'];
        $q = $pdo->prepare('CALL registrar_afirmacion(?,?,?,?,?,?,?,?,?,?,?,?)');
        $q->execute([$datos['tipo'], $ids['organizacion'], $ids['sede'], $ids['cargo'], $ids['persona'], $ids['vinculo'], $datos['atributo'], $datos['valor'], (int)$datos['fuente'], $datos['evidencia'], $datos['vigencia'], $datos['justificacion'] ?: null]);
    } else {
        $q = $pdo->prepare('CALL corregir_afirmacion(?,?,?,?,?,?,?)');
        $q->execute([(int)$id, $datos['valor'], (int)$datos['fuente'], $datos['evidencia'], 'VIG-2', null, $datos['motivo']]);
    }
    $resultado = $q->fetch();
    while ($q->nextRowset()) {}
    $q->closeCursor();
    return $resultado ?: [];
}
