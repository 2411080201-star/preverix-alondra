<?php
declare(strict_types=1);
require_once __DIR__.'/../../app/repositories/auditoria.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    http_response_code(405);
    echo '{"error":"Usa GET."}';
    exit;
}
try {
    echo json_encode(auditarMatriz(conectar()), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(503);
    echo '{"error":"No se pudo evaluar la matriz completa del expediente."}';
}
