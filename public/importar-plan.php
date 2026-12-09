<?php
declare(strict_types=1);
require_once __DIR__.'/../app/repositories/plan_r01.php';
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$r=null;
$error=null;
$json='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    try {
        verificarFormulario($_POST);
        if (($_POST['operacion'] ?? '')==='aceptar') {
            $borrador=$_SESSION['revision_r01'] ?? null;
            if (!$borrador || ($_POST['revision'] ?? null)!==$borrador['token'] || ($_POST['confirmar'] ?? null)!=='si') {
                throw new DomainException('Valida la propuesta y confirma expresamente su aceptación.');
            }
            $id=aceptarPlanR01(conectar(),$borrador['json'],$borrador['huella']);
            header('Location: reporte-r01.php?id='.$id,true,303);
            exit;
        }
        unset($_SESSION['revision_r01']);
        $json=$_POST['json'] ?? '';
        if (!is_string($json)) throw new DomainException('Pega un objeto JSON.');
        $r=prepararReporteR01(conectar(),$json);
        $_SESSION['revision_r01']=['json'=>$json,'huella'=>huellaR01($r),'token'=>bin2hex(random_bytes(24))];
    } catch (DomainException $e) {
        $error=$e->getMessage();
        if (http_response_code()!==403) http_response_code(422);
    } catch (Throwable $e) {
        http_response_code(503);
        $error='No se pudo completar la operación. Comprueba la conexión y la migración 005.';
    }
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Importar plan R01 · PREVERIX</title><link rel="stylesheet" href="assets/css/app.css"></head><body>
<div class="layout"><?php require __DIR__.'/../app/views/sidebar.php'; ?><main class="main"><h1>Importar plan R01</h1>
<?php if ($error): ?><p class="alert error" role="alert"><?=h($error)?></p><?php endif; ?>
<?php if ($r): ?><h2>Propuesta para revisión</h2>
<?php require __DIR__.'/../app/views/plan_r01.php'; ?>
<form method="post" class="card"><input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>">
<input type="hidden" name="revision" value="<?=h($_SESSION['revision_r01']['token'])?>">
<input type="hidden" name="operacion" value="aceptar">
<label><input type="checkbox" required name="confirmar" value="si"> He revisado los hitos, las citas y su vigencia. Acepto guardar estos pasos como acciones pendientes.</label>
<button>Aceptar plan</button></form><a href="importar-plan.php">Revisar otro JSON</a>
<?php else: ?><form method="post" class="card"><input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>">
<label for="json">JSON del chat de VS Code</label><p>Pega el objeto sin las marcas de bloque de código. En las acciones identifica registro, categoría, interlocutor, presentación, evaluación y solicitud de cotización. Un paso puede cubrir varios hitos.</p>
<textarea name="json" id="json" rows="16" required><?=h(is_string($json)?$json:'')?></textarea><button>Validar y revisar</button></form>
<?php endif; ?></main></div></body></html>
