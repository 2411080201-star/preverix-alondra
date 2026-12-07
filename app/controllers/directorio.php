<?php
declare(strict_types=1);

require_once __DIR__ . '/../soporte.php';


require_once __DIR__.'/../repositories/directorio.php';
require_once __DIR__.'/../repositories/consulta_directorio.php';
$familias = ['compras_bienes' => 'Compras de bienes', 'materiales_almacenes' => 'Materiales y almacenes', 'usuario_tecnico' => 'Usuario técnico'];
$niveles = ['gerencia' => 'Gerencia', 'jefatura_superintendencia' => 'Jefatura / superintendencia', 'profesional' => 'Profesional'];
$evidencias = ['EV-1' => 'Confirmado por el cliente', 'EV-2' => 'Declarado por el profesional', 'EV-3' => 'Corroborado por fuentes independientes', 'EV-4' => 'Reportado por tercero', 'EV-5' => 'Sugerido por PREVERIX', 'EV-6' => 'Pendiente o en conflicto', 'EV-7' => 'Validado por el usuario'];
$vigencias = ['VIG-1' => 'Vigente con evidencia', 'VIG-2' => 'Vigencia pendiente', 'VIG-3' => 'Histórico'];
$opciones = ['familia' => $familias, 'nivel' => $niveles, 'evidencia' => $evidencias, 'vigencia' => $vigencias];
$filtros = [];
$errores = [];
$busqueda = $_GET['q'] ?? '';
if (!is_string($busqueda) || mb_strlen($busqueda, 'UTF-8') > 255) {
    $errores[] = 'La búsqueda debe contener como máximo 255 caracteres.';
    $busqueda = '';
}
$busqueda = trim($busqueda);
foreach ($opciones as $nombre => $valores) {
    $valor = $_GET[$nombre] ?? '';
    if (!is_string($valor) || ($valor !== '' && !array_key_exists($valor, $valores))) {
        $errores[] = 'Se recibió un filtro no válido.';
        $valor = '';
    }
    $filtros[$nombre] = $valor;
}

$cargos = [];
$personas = [];
$totales = ['cargos' => null, 'personas' => null, 'sin_titular' => null, 'sin_cargo' => null];
if (!$errores) {
    try {
        $pdo = conectar();
        [$totales,$cargos,$personas] = consultarDirectorio($pdo,$busqueda,$filtros);
        $vinculos = vinculosDirectorio($pdo,$busqueda,$filtros);
    } catch (Throwable $error) {
        error_log('PREVERIX directorio: ' . $error->getCode());
        $errores[] = 'No se pudo consultar el directorio. Revisa la conexión y los permisos de lectura.';
    }
}
function estado(array $registro, array $evidencias): string
{
    $codigo = $registro['estado_evidencia'] ?? null;
    if (!$codigo) {
        return '<span class="state state-empty">Sin afirmación registrada</span>';
    }
    $original = $registro['estado_evidencia_original'];
    $texto = '<span class="state ' . ($original === 'EV-5' ? 'state-sugerido' : ($original === 'EV-1' ? 'state-confirmado' : 'state-neutral')) . '">' . h($original . ' · ' . ($evidencias[$original] ?? $original)) . '</span>';
    if ($codigo === 'EV-7') {
        $texto .= ' <span class="state state-validado">EV-7 · Validado por el usuario</span>';
    }
    return $texto;
}
