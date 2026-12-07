<?php
declare(strict_types=1);

function mostrarFuente(?array $f, string $rol): void
{
    if (!$f) { echo '<p>Fuente no disponible.</p>'; return; }
    $url = enlaceSeguro($f['url_referencia']);
    ?>
    <div class="source"><div class="source-heading"><strong><?= h($rol) ?></strong><?php if ($f['es_simulada']): ?> <span class="demo">Simulada · <?= h($f['codigo_demo']) ?></span><?php endif; ?></div>
    <?php if ($url): ?><a href="<?= h($url) ?>" target="_blank" rel="noopener noreferrer"><?= h($f['url_referencia']) ?></a><?php else: ?><span class="source-reference"><?= h($f['url_referencia']) ?></span><?php endif; ?>
    <dl class="source-meta"><div><dt>Autor</dt><dd><?= h($f['autor'] ?: 'No disponible') ?></dd></div><div><dt>Sección</dt><dd><?= h($f['seccion'] ?: 'No disponible') ?></dd></div><div><dt>Fecha del dato</dt><dd><?= h($f['fecha_dato'] ?: 'No disponible') ?></dd></div><div><dt>Fecha de consulta</dt><dd><?= h($f['fecha_consulta']) ?></dd></div></dl></div>
    <?php
}
