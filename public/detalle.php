<?php require __DIR__.'/../app/controllers/detalle.php'; ?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Detalle con evidencia · PREVERIX</title><link rel="stylesheet" href="assets/css/app.css"><link rel="stylesheet" href="assets/css/directorio.css"><link rel="stylesheet" href="assets/css/detalle.css"></head>
<body><div class="layout">
<?php require __DIR__.'/../app/views/sidebar.php'; ?>
<main class="main"><a class="back-link" href="directorio.php">← Volver al directorio</a>
<header class="topbar"><div><span class="eyebrow">DIRECTORIO / EVIDENCIA</span><h1><?= h($nombre) ?></h1><p>Fuentes registradas y evolución de las afirmaciones.</p></div></header>
<?php if ($error): ?><div class="alert error" role="alert"><?= h($error) ?></div><?php else: ?>
<section class="card"><div class="card-header"><div><span class="eyebrow">DATOS DEL REGISTRO</span><h2><?=h(ucfirst($tipo))?></h2></div>
<?php if (($tipo === 'cargo' && $entidad['es_simulado']) || ($entidad['es_simulada'] ?? false) || $tipo==='vinculo'): ?><span class="demo">Simulado · <?= h($entidad['codigo_demo'] ?? $entidad['id_demo']) ?></span><?php endif; ?></div>
<dl class="entity-grid">
<?php if ($tipo === 'cargo'): ?><div><dt>Título original</dt><dd><?= h($entidad['titulo_original']) ?></dd></div><div><dt>Idioma</dt><dd><?= h($entidad['idioma']) ?></dd></div><div><dt>Traducción al español</dt><dd><?= h($entidad['traduccion_es'] ?? 'Sin traducción') ?></dd></div><?php else: ?><div><dt>Nombre</dt><dd><?= h($entidad['nombre']) ?></dd></div><?php endif; ?>
<div><dt>Autoridad de compra</dt><dd><?php if (!$autoridad): ?>Pendiente de verificar<?php else: ?><?php foreach ($autoridad as $af): ?><span><?= h($af['valor']) ?> · Afirmación #<?= h($af['id_afirmacion']) ?></span><?php endforeach; ?><?php endif; ?></dd></div>
</dl><?php if ($tipo==='cargo'): ?><p>Titulares: <?php if(!$titulares): ?>Sin titular asignado<?php endif; foreach($titulares as $p): ?> <a href="?tipo=persona&amp;id=<?=h($p['id_persona'])?>"><?=h($p['nombre'])?></a><?php endforeach; ?></p><?php endif; ?>
<?php if ($respaldo) mostrarFuente($respaldo,'Respaldo del registro'); ?><a href="afirmacion.php?tipo=<?=h($tipo)?>&amp;sujeto=<?=h($id)?>">Registrar afirmación para este sujeto</a></section>
<section class="detail-heading"><span class="eyebrow">TRAZABILIDAD</span><h2>Afirmaciones y versiones</h2><p>Las versiones históricas conservan los valores y fuentes registrados.</p></section>
<?php if (!$grupos): ?><div class="card empty">No hay afirmaciones registradas para este elemento.</div><?php endif; ?>
<?php foreach ($grupos as $identidad => $versiones): ?>
<section class="card"><div class="card-header"><div><span class="eyebrow">IDENTIDAD #<?= h($identidad) ?></span><h2><?= h($versiones[0]['atributo']) ?></h2></div><?php if (!(int)$versiones[0]['es_historico']): ?><a class="detail-link" href="afirmacion.php?modo=corregir&amp;id=<?= h($versiones[0]['id_afirmacion']) ?>">Corregir afirmación</a><?php endif; ?></div><div class="timeline">
<?php foreach ($versiones as $version): $origen = $version['estado_evidencia_original']; ?>
<article class="timeline-item <?= $version['es_historico'] ? 'historical' : 'current' ?>">
<?php if ($fuentes[$version['id_afirmacion']]['principal']['es_simulada']): ?><span class="demo">Simulado</span><?php endif; ?><div class="timeline-top"><div><span class="version-badge"><?= $version['es_historico'] ? 'Histórica' : 'Actual' ?> · versión <?= h($version['version']) ?></span><span class="timestamp"><?= h($version['timestamp_creacion']) ?> UTC</span></div><span class="state <?= $origen === 'EV-5' ? 'state-sugerido' : ($origen === 'EV-1' ? 'state-confirmado' : 'state-neutral') ?>"><?= h($origen . ' · ' . ($estados[$origen] ?? $origen)) ?></span><?php if ($version['estado_evidencia'] === 'EV-7'): ?> <span class="state state-validado">EV-7 · Validado por el usuario</span><?php endif; ?></div>
<?php if (!empty($version['texto_literal'])): ?><blockquote><?=h($version['texto_literal'])?></blockquote><p><?=h($version['idioma'])?> · <?=h($version['traduccion_es'] ?? 'Sin traducción')?></p><?php endif ?>
<dl class="claim-grid"><div><dt>Sujeto</dt><dd><?= h($version['sujeto'] ?? $nombre) ?></dd></div><div><dt>Atributo</dt><dd><?= h($version['atributo']) ?></dd></div><div><dt>Valor</dt><dd><?= h($version['valor']) ?></dd></div><div><dt>Vigencia</dt><dd><?= h($vigencias[$version['estado_vigencia']] ?? $version['estado_vigencia']) ?></dd></div></dl>
<?php if ((int)$version['version'] > 1): ?><div class="attestation"><strong>Motivo de corrección</strong><p><?= h($version['motivo_correccion'] ?? 'No registrado en esta versión') ?></p></div><?php endif; ?>
<?php foreach ($atestaciones[$version['id_afirmacion']] as $validacion): ?><div class="attestation"><strong>Atestación del usuario</strong><p><?= h($validacion['motivo']) ?></p><small><?= h($validacion['usuario_id']) ?> · <?= h($validacion['timestamp_validacion']) ?> UTC</small></div><?php endforeach; ?>
<?php mostrarFuente($fuentes[$version['id_afirmacion']]['principal'], 'Fuente principal'); ?>
<?php foreach ($fuentes[$version['id_afirmacion']]['adicionales'] as $f): mostrarFuente($f, 'Fuente adicional · ' . $f['rol']); endforeach; ?>
</article><?php endforeach; ?></div></section><?php endforeach; ?>
<?php endif; ?><footer>PREVERIX · Expediente comercial</footer></main></div></body></html>
