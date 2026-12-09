<?php
declare(strict_types=1);
// Adaptador CLI para usar exactamente el auditor del mapa con la identidad MCP.
if (PHP_SAPI !== 'cli') exit(1);
require_once __DIR__.'/../app/repositories/auditoria.php';
try {
    $c = json_decode(stream_get_contents(STDIN), true, 512, JSON_THROW_ON_ERROR);
    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $c['host'], $c['port'], $c['database']);
    $pdo = new PDO($dsn, 'mcp_reader', $c['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    echo json_encode(auditarMatriz($pdo), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    fwrite(STDERR, "No se pudo consultar el auditor con el lector MCP.\n");
    exit(1);
}
