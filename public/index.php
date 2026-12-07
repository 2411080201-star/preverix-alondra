<?php require __DIR__.'/../app/controllers/index.php'; ?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ficha del expediente · PREVERIX</title>
    <link rel="stylesheet" href="assets/css/app.css">
    <script src="assets/js/app.js" defer></script>
</head>
<body>
<div class="layout">
    <?php require __DIR__.'/../app/views/sidebar.php'; ?>
    <main class="main">
        <header class="topbar"><div><span class="eyebrow">EXPEDIENTE COMERCIAL</span><h1>Ficha del expediente</h1><p>Organiza el contexto comercial y el avance de tu investigación.</p></div><span class="route-badge"><?= h($datos['ruta_activa'] ?? 'R00') ?> <span>·</span> Ruta activa</span></header>

        <?php if ($mensaje): ?><div class="alert success" role="status"><?= h($mensaje) ?></div><?php endif; ?>
        <?php if ($errores): ?><div class="alert error" role="alert"><strong>Revisa la información</strong><ul><?php foreach ($errores as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>

        <?php if ($expediente): ?>
        <section id="indicadores" class="metrics" aria-label="Indicadores del expediente">
            <?php foreach ($etiquetas as $clave => $etiqueta): ?><article class="metric"><span><?= h($etiqueta) ?></span><strong><?= h($indicadores[$clave] ?? '—') ?></strong><small><?= $clave === 'celdas' ? 'de 9 celdas de investigación' : 'en el expediente' ?></small></article><?php endforeach; ?>
        </section>
        <?php endif; ?>

        <?php if ($expediente && $matrizD0) require __DIR__.'/../app/views/matriz.php'; ?>
        <section class="card" id="ficha">
            <div class="card-header"><div><span class="eyebrow">CONTEXTO DEL CASO</span><h2><?= $expediente ? 'Datos del expediente' : 'Crear expediente' ?></h2><p>Completa los campos para mantener el caso comercial actualizado.</p></div><?php if ($expediente): ?><span class="updated">Última modificación · <?= h($expediente['fecha_modificacion']) ?> UTC</span><?php endif; ?></div>
            <form method="post" id="ficha-form">
                <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
                <input type="hidden" name="version" value="<?= h($version) ?>">
                <div class="form-grid">
                    <?php foreach (['cliente_objetivo','pais','sector'] as $clave): ?><label><?= h($campos[$clave]) ?> <span class="required">*</span><input name="<?= h($clave) ?>" value="<?= h($datos[$clave] ?? '') ?>" maxlength="<?= h($limites[$clave]) ?>" required></label><?php endforeach; ?>
                    <label>Ruta activa <span class="required">*</span><select name="ruta_activa" required><option value="R00" <?= ($datos['ruta_activa'] ?? '') === 'R00' ? 'selected' : '' ?>>R00 · Conocer la organización</option><option value="R01" <?= ($datos['ruta_activa'] ?? '') === 'R01' ? 'selected' : '' ?>>R01 · Primera cotización</option></select></label>
                    <?php foreach (['descripcion_oferta','areas_interes','objetivo_r00','objetivo_r01'] as $clave): ?><label class="wide"><?= h($campos[$clave]) ?><?= in_array($clave, $obligatorios, true) ? ' <span class="required">*</span>' : '' ?><textarea name="<?= h($clave) ?>" rows="2" <?= in_array($clave, $obligatorios, true) ? 'required' : '' ?>><?= h($datos[$clave] ?? '') ?></textarea></label><?php endforeach; ?>
                    <label>Idiomas<input name="idiomas" value="<?= h($datos['idiomas'] ?? '') ?>"></label>
                    <div class="fixed-decisions"><span>Decisiones del caso</span><strong>Profundidad estándar · Desde cero · PDF</strong></div>
                    <?php if ($expediente): ?><label class="wide">Motivo de modificación <span class="required">*</span><textarea name="motivo" rows="2" maxlength="500" required><?= h($_POST['motivo'] ?? '') ?></textarea><small>Describe brevemente qué cambió y por qué.</small></label><?php endif; ?>
                </div>
                <div class="form-footer"><span><span class="required">*</span> Campos obligatorios</span><button type="submit"><?= $expediente ? 'Guardar cambios' : 'Crear expediente' ?><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14 M14 7l5 5-5 5"/></svg></button></div>
            </form>
        </section>

        <section class="card history" id="historial"><div class="card-header"><div><span class="eyebrow">TRAZABILIDAD</span><h2>Historial de cambios</h2><p>Últimas modificaciones registradas en la ficha.</p></div></div>
        <?php if (!$historial): ?><div class="empty">Aún no hay modificaciones registradas.</div><?php else: ?><div class="history-list"><?php foreach ($historial as $cambio): $detalle = json_decode($cambio['cambios'], true); ?><article><div class="history-meta"><strong><?= h($cambio['motivo']) ?></strong><time><?= h($cambio['fecha_cambio']) ?> UTC</time></div><?php if (is_array($detalle)): ?><dl><?php foreach ($detalle as $clave => $valores): if (!is_array($valores)) continue; ?><div><dt><?= h($campos[$clave] ?? $clave) ?></dt><dd><?= h($valores['anterior'] ?? 'Sin dato') ?> <span aria-label="cambió a">→</span> <?= h($valores['nuevo'] ?? 'Sin dato') ?></dd></div><?php endforeach; ?></dl><?php endif; ?></article><?php endforeach; ?></div><?php endif; ?></section>
        <footer>PREVERIX · Expediente comercial</footer>
    </main>
</div>
</body>
</html>
