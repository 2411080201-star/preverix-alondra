<?php
declare(strict_types=1);
require_once __DIR__.'/../app/repositories/auditoria.php';
$seleccion = null;
$error = null;
$informesGuardados = [];
$errorInformes = null;
try {
    $informesGuardados = filas(conectar(), 'SELECT id_informe,resumen,fecha,ejecucion_n8n FROM informes_auditoria ORDER BY id_informe DESC LIMIT 20');
} catch (Throwable $e) {
    $errorInformes = 'No se pudieron consultar los informes guardados.';
}
try {
    $informe = auditarMatriz(conectar());
    foreach ($informe['celdas'] as $celda) {
        $mapa[$celda['familia_funcional']][$celda['nivel_jerarquico']] = $celda;
        if ((string)$celda['id_celda'] === ($_GET['celda'] ?? null)) $seleccion = $celda;
    }
    if (isset($_GET['celda']) && !$seleccion) {
        http_response_code(404);
        $error = 'No se encontró la celda seleccionada.';
    }
} catch (Throwable $e) {
    http_response_code(503);
    $error = 'No se pudo evaluar la matriz completa del expediente.';
}
$colores = ['No aplica'=>'neutra','Sin evidencia'=>'vacia','Solo sugerida'=>'sugerida',
    'Evidencia parcial'=>'parcial','Con evidencia del cliente'=>'confirmada'];
?>
<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Auditor de vacíos · PREVERIX</title><link rel="stylesheet" href="assets/css/app.css">
<link rel="stylesheet" href="assets/css/auditoria.css"></head><body>
<div class="layout"><?php require __DIR__.'/../app/views/sidebar.php'; ?><main class="main">
<h1>Auditor de vacíos</h1>
<section class="card"><h2>Informes de auditoría</h2>
<?php if ($errorInformes): ?><p><?=h($errorInformes)?></p>
<?php elseif (!$informesGuardados): ?><p>Aún no hay informes guardados.</p><?php endif; ?>
<?php foreach ($informesGuardados as $guardado): ?>
<article><h3>Informe #<?=h($guardado['id_informe'])?></h3>
<p><?=h($guardado['fecha'])?> UTC · Ejecución <?=h($guardado['ejecucion_n8n'])?></p>
<p style="white-space:pre-wrap"><?=h($guardado['resumen'])?></p></article>
<?php endforeach; ?></section>
<?php if ($error): ?><p role="alert"><?=h($error)?></p><?php else: ?>
<section class="card"><h2>Cobertura por familia y nivel</h2>
<div class="table-wrap"><table class="cobertura"><thead><tr><th>Familia</th>
<?php foreach (NIVELES_AUDITORIA as $nivel): ?><th scope="col"><?=h($nivel)?></th><?php endforeach; ?>
</tr></thead><tbody>
<?php foreach (FAMILIAS_AUDITORIA as $familia=>$nombre): ?><tr><th scope="row"><?=h($nombre)?></th>
<?php foreach (NIVELES_AUDITORIA as $nivel=>$titulo): $c=$mapa[$familia][$nivel]; ?>
<td class="<?=h($colores[$c['estado']])?>"><a href="?celda=<?=h($c['id_celda'])?>#detalle">
<strong><?=h($c['estado'])?></strong><br>Cargos: <?=h($c['numero_cargos'])?> · Afirmaciones: <?=h($c['numero_afirmaciones'])?></a></td>
<?php endforeach; ?></tr><?php endforeach; ?></tbody></table></div></section>
<?php if ($seleccion): ?><section class="card" id="detalle"><h2><?=h(FAMILIAS_AUDITORIA[$seleccion['familia_funcional']])?> · <?=h(NIVELES_AUDITORIA[$seleccion['nivel_jerarquico']])?></h2>
<p><?=h($seleccion['estado'])?>. <?=h($seleccion['motivo'])?></p>
<?php if (!$seleccion['cargos']): ?><p>Sin cargos ubicados.</p><?php endif; ?>
<?php foreach ($seleccion['cargos'] as $cargo): ?><article>
<h3><a href="detalle.php?tipo=cargo&amp;id=<?=h($cargo['id_cargo'])?>"><?=h($cargo['titulo_original'])?></a>
<?php if ($cargo['es_simulado']): ?><small>Simulado</small><?php endif; ?></h3>
<?php if (!$cargo['evidencias']): ?><p>Sin afirmaciones actuales.</p><?php else: ?><ul>
<?php foreach ($cargo['evidencias'] as $e): ?><li><strong>#<?=h($e['id_afirmacion'])?> · <?=h($e['atributo'])?></strong> · <?=h($e['valor'])?>
<br>Origen <?=h($e['estado_evidencia_original'])?> · <?=h($e['estado_vigencia'])?> · Fuente #<?=h($e['id_fuente'])?>
<?= $e['atestada'] ? ' · Atestación EV-7' : '' ?><?= $e['es_simulada'] ? ' · Simulado' : '' ?>
<?php if ($e['id_sujeto_vinculo']): ?><a href="detalle.php?tipo=vinculo&amp;id=<?=h($e['id_sujeto_vinculo'])?>">Ver vínculo</a><?php endif; ?></li><?php endforeach; ?></ul><?php endif; ?></article><?php endforeach; ?></section><?php endif; ?>
<section class="card"><h2>Vacíos de investigación (<?=count($informe['vacios'])?>)</h2>
<?php if ($informe['mensaje']): ?><p><?=h($informe['mensaje'])?></p><?php endif; ?>
<?php foreach ($informe['vacios'] as $v): ?><article><h3><a href="?celda=<?=h($v['id_celda'])?>#detalle"><?=h(FAMILIAS_AUDITORIA[$v['familia_funcional']])?> · <?=h(NIVELES_AUDITORIA[$v['nivel_jerarquico']])?></a></h3>
<p><?=h($v['motivo'])?></p><p><strong>Tarea</strong> · <?=h($v['tarea_correctiva'])?></p></article><?php endforeach; ?></section>
<section class="card"><h2>Cargos sin ubicar (<?=count($informe['cargos_sin_ubicar'])?>)</h2>
<?php foreach ($informe['cargos_sin_ubicar'] as $cargo): ?><p><a href="detalle.php?tipo=cargo&amp;id=<?=h($cargo['id_cargo'])?>">#<?=h($cargo['id_cargo'])?> · <?=h($cargo['titulo_original'])?></a>
<?= $cargo['es_simulado'] ? ' · Simulado' : '' ?> · <?=h(FAMILIAS_AUDITORIA[$cargo['familia_funcional']] ?? 'Falta familia')?> · <?=h(NIVELES_AUDITORIA[$cargo['nivel']] ?? 'Falta nivel')?></p><?php endforeach; ?></section>
<?php endif; ?></main></div></body></html>
