<?php require __DIR__.'/../app/controllers/directorio.php'; ?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Directorio · PREVERIX</title>
    <link rel="stylesheet" href="assets/css/app.css">
    <link rel="stylesheet" href="assets/css/directorio.css">
</head>
<body>
<div class="layout">
    <?php require __DIR__.'/../app/views/sidebar.php'; ?>
    <main class="main">
        <header class="topbar"><div><span class="eyebrow">EXPEDIENTE COMERCIAL</span><h1>Directorio</h1><p>Consulta los cargos y personas registrados con su evidencia disponible.</p></div></header>
        <?php if ($errores): ?><div class="alert error" role="alert"><ul><?php foreach ($errores as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
        <section class="metrics" aria-label="Indicadores del directorio">
            <?php foreach (['cargos'=>'Cargos registrados', 'personas'=>'Personas registradas', 'sin_titular'=>'Cargos sin titular', 'sin_cargo'=>'Personas sin cargo'] as $clave=>$titulo): ?>
            <article class="metric"><span><?= h($titulo) ?></span><strong><?= h($totales[$clave] ?? '—') ?></strong><small>en el directorio</small></article>
            <?php endforeach; ?>
        </section>
        <section class="card">
            <div class="card-header"><div><span class="eyebrow">EXPLORAR DIRECTORIO</span><h2>Buscar y filtrar</h2><p>El estado corresponde a una afirmación actual que coincide con los filtros. Se identifica el atributo y el valor que lo respaldan.</p></div></div>
            <form method="get" class="directory-filters">
                <label class="search-field">Buscar<input type="search" name="q" maxlength="255" value="<?= h($busqueda) ?>" placeholder="Título del cargo o nombre"></label>
                <?php foreach (['familia'=>'Familia funcional','nivel'=>'Nivel jerárquico','evidencia'=>'Estado de evidencia','vigencia'=>'Estado de vigencia'] as $campo=>$etiqueta): ?>
                <label><?= h($etiqueta) ?><select name="<?= h($campo) ?>"><option value="">Todos</option><?php foreach ($opciones[$campo] as $valor=>$texto): ?><option value="<?= h($valor) ?>" <?= $filtros[$campo] === $valor ? 'selected' : '' ?>><?= h($texto) ?></option><?php endforeach; ?></select></label>
                <?php endforeach; ?>
                <div class="filter-actions"><button type="submit">Aplicar filtros</button><a href="directorio.php">Limpiar filtros</a></div>
            </form>
        </section>
        <?php if (!$errores): ?>
        <?php if (!$cargos && !$personas && !$vinculos): ?><p class="empty"><?= !$totales['cargos'] && !$totales['personas'] ? 'El directorio está vacío. Inicia la investigación para registrar cargos y personas' : 'No se encontraron registros para este criterio' ?></p><?php endif; ?>
        <section class="card directory-card">
            <div class="results-heading"><div><h2>Cargos</h2><p><?= count($cargos) ?> resultados</p></div></div>
            <?php if (!$cargos): ?><div class="empty">No se encontraron cargos para estos criterios.</div><?php else: ?><div class="table-wrap"><table><thead><tr><th>Cargo</th><th>Familia y nivel</th><th>Persona vinculada</th><th>Evidencia</th><th>Vigencia</th><th>Detalle</th></tr></thead><tbody>
            <?php foreach ($cargos as $cargo): ?><tr><td><strong><?= h($cargo['titulo_original']) ?></strong><small><?= h($cargo['idioma']) ?> · <?= h($cargo['traduccion_es'] ?? 'Sin traducción') ?></small><?php if ($cargo['es_simulado']): ?><small><span class="demo">Simulado</span> <?= h($cargo['codigo_demo']) ?></small><?php endif; ?></td><td><?= h($familias[$cargo['familia_funcional']] ?? 'Sin familia') ?><small><?= h($niveles[$cargo['nivel']] ?? 'Sin nivel') ?></small></td><td><?= h($cargo['titulares'] ?: 'Sin titular asignado') ?></td><td><?= estado($cargo, $evidencias) ?><?php if ($cargo['id_afirmacion']): ?><small>Afirmación #<?= h($cargo['id_afirmacion']) ?> · <?= h($cargo['atributo_evidencia']) ?>: <?= h($cargo['valor_evidencia']) ?></small><?php endif; ?></td><td><?= h($vigencias[$cargo['vigencia_evidencia']] ?? 'Sin afirmación registrada') ?></td><td><a class="detail-link" href="detalle.php?tipo=cargo&amp;id=<?= h($cargo['id_cargo']) ?>">Ver evidencia</a></td></tr><?php endforeach; ?>
            </tbody></table></div><?php endif; ?>
        </section>
        <section class="card directory-card">
            <div class="results-heading"><div><h2>Personas</h2><p><?= count($personas) ?> resultados</p></div></div>
            <?php if (!$personas): ?><div class="empty">No se encontraron personas para estos criterios.</div><?php else: ?><div class="table-wrap"><table><thead><tr><th>Persona</th><th>Cargo vinculado</th><th>Evidencia</th><th>Vigencia</th><th>Detalle</th></tr></thead><tbody>
            <?php foreach ($personas as $persona): ?><tr><td><strong><?= h($persona['nombre']) ?></strong><?php if ($persona['es_simulada']): ?><small><span class="demo">Simulado</span> <?= h($persona['id_demo']) ?></small><?php endif; ?></td><td><?= h($persona['cargos_vinculados'] ?: 'Sin cargo conocido') ?></td><td><?= estado($persona, $evidencias) ?><?php if ($persona['id_afirmacion']): ?><small>Afirmación #<?= h($persona['id_afirmacion']) ?> · <?= h($persona['atributo_evidencia']) ?>: <?= h($persona['valor_evidencia']) ?></small><?php endif; ?></td><td><?= h($vigencias[$persona['vigencia_evidencia']] ?? 'Sin afirmación registrada') ?></td><td><a class="detail-link" href="detalle.php?tipo=persona&amp;id=<?= h($persona['id_persona']) ?>">Ver evidencia</a></td></tr><?php endforeach; ?>
            </tbody></table></div><?php endif; ?>
        </section>
        <section class="card directory-card"><h2>Vínculos</h2><table><thead><tr><th>Relación</th><th>Persona y cargo</th><th>Evidencia</th><th>Vigencia</th></tr></thead><tbody>
        <?php foreach ($vinculos as $v): ?><tr><td><span class="demo">Simulado</span> <a href="detalle.php?tipo=vinculo&amp;id=<?=h($v['id_vinculo'])?>"><?=h($v['codigo_demo'])?></a><?php if ($v['fecha_fin']): ?><small><?=h('Hasta '.$v['fecha_fin'])?></small><?php endif; ?></td><td><?=h($v['nombre'].' · '.($v['titulo_original'] ?? 'Sin cargo conocido'))?></td><td><?=estado($v,$evidencias)?></td><td><?=h($vigencias[$v['estado_vigencia']] ?? 'Sin afirmación registrada')?></td></tr><?php endforeach; ?></tbody></table></section>
        <?php endif; ?>
        <footer>PREVERIX · Expediente comercial</footer>
    </main>
</div>
</body>
</html>
