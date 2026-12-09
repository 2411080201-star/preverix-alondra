<?php
declare(strict_types=1);
require_once __DIR__.'/../../app/repositories/informes.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    echo '{"error":"Usa POST."}';
    exit;
}
$config = __DIR__.'/../../secrets/n8n.php';
$token = is_file($config) ? require $config : '';
if (!is_string($token) || $token === '') {
    http_response_code(503);
    echo '{"error":"Falta configurar el acceso de n8n."}';
    exit;
}
if (!hash_equals('Bearer '.$token, $_SERVER['HTTP_AUTHORIZATION'] ?? '')) {
    http_response_code(401);
    echo '{"error":"Autorización inválida."}';
    exit;
}
try {
    $texto = file_get_contents('php://input', false, null, 0, 16385);
    if (strlen($texto) > 16384) throw new DomainException('Solicitud demasiado grande.');
    $datos = json_decode($texto, true, 16, JSON_THROW_ON_ERROR);
    if (!is_array($datos)) throw new DomainException('Se requiere un objeto JSON.');
    echo json_encode(guardarInforme(conectar(), $datos), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
} catch (DomainException | JsonException $e) {
    http_response_code(422);
    echo json_encode(['error'=>$e->getMessage()], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(503);
    echo '{"error":"No se pudo guardar el informe."}';
}
