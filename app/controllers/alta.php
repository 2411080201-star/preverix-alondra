<?php
declare(strict_types=1);
session_start();
require_once __DIR__.'/../soporte.php';
require_once __DIR__.'/../validators/directorio.php';
require_once __DIR__.'/../repositories/directorio.php';
require_once __DIR__.'/../repositories/fuentes.php';
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$tipo = $_GET['tipo'] ?? 'cargo';
$error = null;
$fuentes = $personas = $cargos = [];
try {
    if (!in_array($tipo,['cargo','persona','vinculo'],true)) throw new DomainException('Tipo inválido.');
    $pdo = conectar();
    if ($_SERVER['REQUEST_METHOD']==='POST') {
        verificarFormulario($_POST);
        $id = registrarEntidad($pdo,$tipo,validarAlta($tipo,$_POST));
        header('Location: detalle.php?tipo='.$tipo.'&id='.$id, true,303);
        exit;
    }
    $fuentes = array_filter(fuentesSeleccionables($pdo), static fn($f)=>$f['es_simulada'] || $f['es_oficial_cliente']);
    $personas = filas($pdo,'SELECT id_persona,nombre FROM personas ORDER BY nombre');
    $cargos = filas($pdo,'SELECT id_cargo,titulo_original FROM cargos ORDER BY titulo_original');
} catch (DomainException $e) {
    $error=$e->getMessage();
} catch (Throwable $e) {
    $error='Alta no completada. Comprueba el código único, el respaldo, los identificadores y los permisos.';
}
