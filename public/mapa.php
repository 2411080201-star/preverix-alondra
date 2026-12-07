<?php
require_once __DIR__.'/../app/soporte.php';
require_once __DIR__.'/../app/repositories/mapa.php';
try { $nodos=nodosMapa(conectar()); } catch (Throwable $e) { $nodos=null; http_response_code(503); }
?><!doctype html><html lang="es"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Mapa funcional · PREVERIX</title><link rel="stylesheet" href="assets/css/app.css"><link rel="stylesheet" href="assets/css/directorio.css"><script src="assets/js/mapa.js" defer></script>
<div class="layout"><?php require __DIR__.'/../app/views/sidebar.php'; ?><main class="main"><h1>Mapa funcional</h1>
<?php if ($nodos===null): ?><p role="alert">No se pudo consultar el mapa.</p><?php elseif (!$nodos): ?><p>No hay cargos ni personas registrados. Registra evidencia para ver el mapa funcional</p><?php else: ?>
<section id="panel-mapa" class="card" hidden><h2>Detalle seleccionado</h2><a id="abrir-detalle">Abrir detalle completo</a><div id="datos-nodo" aria-live="polite"></div></section>
<?php foreach (['cargo'=>'Cargos','persona'=>'Personas','vinculo'=>'Vínculos registrados'] as $tipo=>$titulo): ?><section class="card"><h2><?=h($titulo)?></h2><table><thead><tr><th>Registro</th><th>Clasificación y vigencia</th></tr></thead><tbody>
<?php foreach($nodos as $n): if($n['tipo']!==$tipo) continue; ?><tr><td><a data-nodo href="detalle.php?tipo=<?=h($tipo)?>&amp;id=<?=h($n['id'])?>"><?=h($n['nombre'])?></a>
<?php if($n['simulado']): ?><span class="demo">Simulado · <?=h($n['codigo'])?></span><?php endif; ?></td><td><?=h(implode(' / ',$n['estados']) ?: 'Sin afirmación registrada')?></td></tr><?php endforeach; ?></tbody></table></section><?php endforeach; endif; ?></main></div></html>
