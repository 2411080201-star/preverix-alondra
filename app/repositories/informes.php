<?php
declare(strict_types=1);
require_once __DIR__.'/../soporte.php';

function guardarInforme(PDO $db, array $datos): array
{
    $resumen = $datos['resumen'] ?? null;
    $ejecucion = $datos['ejecucion_n8n'] ?? null;
    if (!is_string($resumen) || !mb_check_encoding($resumen, 'UTF-8') ||
        trim($resumen) === '' || mb_strlen($resumen, 'UTF-8') > 1000) {
        throw new DomainException('El resumen debe contener entre 1 y 1000 caracteres.');
    }
    if (!is_string($ejecucion) || !preg_match('/^[a-zA-Z0-9_-]{1,128}$/D', $ejecucion)) {
        throw new DomainException('Identificador de ejecución inválido.');
    }
    try {
        $db->prepare('INSERT INTO informes_auditoria (ejecucion_n8n,resumen) VALUES (?,?)')
            ->execute([$ejecucion, $resumen]);
    } catch (PDOException $e) {
        if (($e->errorInfo[1] ?? null) !== 1062) throw $e;
    }
    $informe = filas($db, 'SELECT id_informe,ejecucion_n8n,resumen,fecha FROM informes_auditoria WHERE ejecucion_n8n=?', [$ejecucion])[0];
    if ($informe['resumen'] !== $resumen) {
        throw new DomainException('Esta ejecución ya tiene otro informe registrado.');
    }
    return $informe;
}
