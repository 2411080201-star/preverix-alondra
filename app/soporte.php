<?php
declare(strict_types=1);
require_once __DIR__ . '/database.php';

function h($valor): string
{
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function idValido($valor): bool
{
    return is_string($valor) && preg_match('/^[1-9][0-9]{0,9}$/D', $valor) && (float)$valor <= 4294967295;
}

function fechaValida(string $valor): bool
{
    $fecha = DateTimeImmutable::createFromFormat('!Y-m-d', $valor);
    return $fecha !== false && $fecha->format('Y-m-d') === $valor;
}

function verificarFormulario(array $post): void
{
    if (!is_string($post['csrf'] ?? null) || !hash_equals($_SESSION['csrf'], $post['csrf'])) {
        http_response_code(403);
        throw new DomainException('La sesión del formulario ha caducado. Recarga la página.');
    }
}

function filas(PDO $pdo, string $sql, array $parametros = []): array
{
    $consulta = $pdo->prepare($sql);
    $consulta->execute($parametros);
    return $consulta->fetchAll();
}
