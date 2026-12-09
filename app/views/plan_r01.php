<section class="card"><h2>Pasos del plan</h2>
<ol class="pasos-r01">
<?php foreach ($r['plan']['plan_r01'] as $paso): ?>
<li><strong><?=h($paso['accion'])?></strong>
<div><?=h($paso['cargo_o_canal'])?> · Pertinencia <?=h($paso['pertinencia'])?> · Confianza <?=h($paso['confianza'])?>
<?= $paso['es_verificacion'] ? ' · Verificación' : '' ?><?= $paso['simulado'] ? ' · Simulado' : '' ?>
· Citas <?=h(implode(', ',$paso['afirmaciones_citadas']))?> · Respaldo principal #<?=h($r['principales'][$paso['paso']])?></div></li>
<?php endforeach; ?></ol>
<p><strong>Hitos por paso</strong> · <?php foreach ($r['hitos'] as $hito=>$numeros): ?>
<span><?=h($hito)?> (<?=h(implode(', ',$numeros))?>)</span> <?php endforeach; ?></p>
<?php if ($r['plan']['vacios_que_limitan_el_plan']): ?><p><strong>Limitaciones citadas por el agente</strong> · <?=h(implode(' · ',$r['plan']['vacios_que_limitan_el_plan']))?></p><?php endif; ?>
</section>
<section class="card"><h2>Evidencia citada</h2><ul>
<?php foreach ($r['citas'] as $e): ?><li><strong>#<?=h($e['id_afirmacion'])?></strong> <?=h($e['valor'])?> ·
<?=h($e['origen'])?> · <?=h($e['estado_vigencia'])?><?= $e['estado_vigencia']==='VIG-2' ? ' (vigencia pendiente)' : '' ?>
<?= $e['atestada'] ? ' · Atestación EV-7' : '' ?><?= $e['simulado'] ? ' · Simulado' : '' ?>
· Fuente #<?=h($e['id_fuente'])?> <?=h($e['codigo_fuente'] ?: $e['url_referencia'])?></li><?php endforeach; ?>
</ul></section><p><strong><?=h($r['plan']['advertencia'])?></strong></p>
