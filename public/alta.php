<?php require __DIR__.'/../app/controllers/alta.php'; ?>
<!doctype html><html lang="es"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Alta del directorio · PREVERIX</title><link rel="stylesheet" href="assets/css/app.css"><div class="layout"><?php require __DIR__.'/../app/views/sidebar.php'; ?><main class="main"><h1>Alta del directorio</h1>
<nav><a href="?tipo=cargo">Cargo</a> · <a href="?tipo=persona">Persona</a> · <a href="?tipo=vinculo">Vínculo</a></nav>
<?php if ($error): ?><p class="alert error" role="alert"><?=h($error)?></p><a href="alta.php?tipo=<?=h(is_string($tipo)?$tipo:'cargo')?>">Volver al formulario</a><?php else: ?>
<section class="card"><h2><?=h(['cargo'=>'Cargo','persona'=>'Persona simulada','vinculo'=>'Vínculo simulado'][$tipo])?></h2><form method="post" class="form-grid"><input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>">
<?php if ($tipo==='cargo'): ?>
<label>Título original<input name="titulo_original" maxlength="255" required></label><label>Idioma<input name="idioma" maxlength="20" required></label><label>Traducción al español<input name="traduccion_es" maxlength="255"></label>
<label>Familia<select name="familia_funcional"><option value="">Sin determinar</option><option value="compras_bienes">Compras de bienes</option><option value="materiales_almacenes">Materiales y almacenes</option><option value="usuario_tecnico">Usuario técnico</option></select></label>
<label>Nivel<select name="nivel"><option value="">Sin determinar</option><option value="gerencia">Gerencia</option><option value="jefatura_superintendencia">Jefatura / superintendencia</option><option value="profesional">Profesional</option></select></label>
<label>Procedencia<select name="simulado"><option value="1">Simulado</option><option value="0">Cargo documentado en publicación oficial del cliente</option></select></label>
<label>Fuente de respaldo<select name="fuente"><option value="">Sin fuente (solo simulación)</option><?php foreach($fuentes as $f): ?><option value="<?=h($f['id_fuente'])?>"><?=h(($f['es_simulada']?'Simulada · ':'Oficial · ').$f['url_referencia'])?></option><?php endforeach; ?></select></label>
<?php elseif ($tipo==='persona'): ?><label>Nombre ficticio<input name="nombre" required placeholder="Persona Simulada 009" pattern="Persona Simulada [0-9]{3}"></label>
<?php else: ?><label>Persona<select name="persona" required><option value="">Selecciona</option><?php foreach($personas as $p): ?><option value="<?=h($p['id_persona'])?>"><?=h($p['nombre'])?></option><?php endforeach; ?></select></label>
<label>Cargo<select name="cargo"><option value="">Sin cargo conocido</option><?php foreach($cargos as $c): ?><option value="<?=h($c['id_cargo'])?>"><?=h($c['titulo_original'])?></option><?php endforeach; ?></select></label>
<label>Fecha de inicio<input type="date" name="fecha_inicio"></label><label>Fecha de fin<input type="date" name="fecha_fin"></label><?php endif; ?>
<label>Código de simulación<input name="codigo_demo" maxlength="40" placeholder="DEMO-" <?= $tipo==='cargo'?'':'required' ?>></label><button>Registrar</button></form></section><?php endif; ?></main></div></html>
