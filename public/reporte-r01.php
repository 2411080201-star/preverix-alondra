<?php
declare(strict_types=1);
require_once __DIR__.'/../app/repositories/plan_r01.php';
$r=null;
$error=null;
try {
    $id=$_GET['id'] ?? null;
    if ($id!==null && !idValido($id)) throw new DomainException('Identificador de plan inválido.');
    $planes=filas(conectar(),"SELECT id_ejecucion,fecha_publicacion_plan,resultado_parcial FROM ejecuciones
        WHERE componente='estratega' AND fecha_publicacion_plan IS NOT NULL AND JSON_EXISTS(resultado_parcial,'$.plan.plan_r01')".
        ($id===null?'':' AND id_ejecucion=?').' ORDER BY id_ejecucion DESC LIMIT 1',$id===null?[]:[$id]);
    if ($planes) {
        $publicado=$planes[0];
        $r=json_decode($publicado['resultado_parcial'],true,512,JSON_THROW_ON_ERROR);
    } elseif ($id!==null) { http_response_code(404); $error='Plan aceptado no encontrado.'; }
} catch (DomainException $e) { http_response_code(400); $error=$e->getMessage(); }
catch (Throwable $e) { http_response_code(503); $error='No se pudo consultar el reporte.'; }
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Reporte R01 · PREVERIX</title><link rel="stylesheet" href="assets/css/app.css"><link rel="stylesheet" href="assets/css/reporte-r01.css"></head>
<body><div class="layout"><?php require __DIR__.'/../app/views/sidebar.php'; ?><main class="main"><h1>Reporte R01</h1>
<?php if ($error): ?><p role="alert"><?=h($error)?></p><?php elseif (!$r): ?><p>Aún no hay un plan aceptado.</p><a href="importar-plan.php">Importar plan</a>
<?php else: ?><button class="imprimir" onclick="window.print()">Imprimir / Guardar como PDF</button>
<p>Plan aceptado #<?=h($publicado['id_ejecucion'])?> · <?=h($publicado['fecha_publicacion_plan'])?> UTC · Acciones pendientes al aceptar</p>
<section class="card"><h2><?=h($r['ficha']['cliente_objetivo'])?></h2>
<p><?php if (!empty($r['ficha']['sector'])): ?>Sector <?=h($r['ficha']['sector'])?> · <?php endif; ?><?=h($r['ficha']['descripcion_oferta'])?> · Ruta <?=h($r['ficha']['ruta_activa'])?> · Objetivo R01: <?=h($r['ficha']['objetivo_r01'])?></p></section>
<section class="card"><h2>Mapa y vacíos al aceptar</h2>
<?php foreach ($r['mapa'] as $c) $matriz[$c['familia_funcional']][$c['nivel_jerarquico']]=$c; ?>
<table><thead><tr><th>Familia</th><?php foreach (NIVELES_AUDITORIA as $nivel): ?><th><?=h($nivel)?></th><?php endforeach; ?></tr></thead><tbody>
<?php foreach (FAMILIAS_AUDITORIA as $f=>$nombre): ?><tr><th><?=h($nombre)?></th>
<?php foreach (NIVELES_AUDITORIA as $n=>$nivel): $c=$matriz[$f][$n]; ?><td><?=h($c['estado'])?><br><?=h($c['numero_cargos'])?> cargos · <?=h($c['numero_afirmaciones'])?> afirm.</td><?php endforeach; ?></tr><?php endforeach; ?></tbody></table>
<?php if ($r['cierre']): ?><p><?=h($r['cierre'])?></p><?php else: ?><ul>
<?php foreach ($r['mapa'] as $c): if (!$c['tarea_correctiva']) continue; ?><li><strong><?=h(FAMILIAS_AUDITORIA[$c['familia_funcional']])?> · <?=h(NIVELES_AUDITORIA[$c['nivel_jerarquico']])?></strong> · <?=h($c['motivo'])?></li><?php endforeach; ?></ul><?php endif; ?></section>
<?php require __DIR__.'/../app/views/plan_r01.php'; endif; ?></main></div></body></html>
