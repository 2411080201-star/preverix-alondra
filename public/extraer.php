<?php
declare(strict_types=1);
require_once __DIR__.'/../app/ia/motor.php';
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$fuentes=[]; $actual=null; $resultado=null; $error=null; $texto='';
$estados=['EV-1'=>'Confirmado por el cliente','EV-2'=>'Declarado por el profesional','EV-4'=>'Reportado por tercero','EV-5'=>'Sugerido por PREVERIX'];
try {
    $db=conectar();
    $fuentes=fuentesExtractor($db);
    $post=$_SERVER['REQUEST_METHOD']==='POST';
    $id=($post ? $_POST : $_GET)['fuente'] ?? ($fuentes[0]['id_fuente'] ?? '');
    foreach ($fuentes as $f) if ((string)$id===(string)$f['id_fuente']) $actual=$f;
    if (!$actual) throw new DomainException('Selecciona una fuente registrada.');
    $texto=$actual['texto_fuente'] ?? '';
    if (!$post && isset($_GET['ejecucion'])) {
        $hist=filas($db,"SELECT id_ejecucion,resultado_parcial FROM ejecuciones WHERE id_ejecucion=? AND componente='extractor' AND estado='completado'",[(int)$_GET['ejecucion']]);
        $registro=json_decode($hist[0]['resultado_parcial'] ?? 'null',true);
        if (($registro['fuente'] ?? null)!==$actual['codigo']) throw new DomainException('La ejecución no corresponde a esta fuente.');
        $texto=$registro['texto_fuente'] ?? $texto;
        $resultado=$registro['resultado']+['ejecucion'=>$hist[0]['id_ejecucion'],'proveedor'=>$registro['proveedor']];
    }
    $historial=filas($db,"SELECT id_ejecucion,fecha_inicio FROM ejecuciones WHERE componente='extractor' AND estado='completado' AND JSON_VALUE(resultado_parcial,'$.fuente')=? ORDER BY id_ejecucion DESC LIMIT 15",[$actual['codigo']]);
    if (!$post && $texto==='' && $historial) {
        $guardado=filas($db,"SELECT JSON_UNQUOTE(JSON_EXTRACT(resultado_parcial,'$.texto_fuente')) texto FROM ejecuciones WHERE id_ejecucion=?",[$historial[0]['id_ejecucion']]);
        $texto=$guardado[0]['texto'] ?? '';
    }
    if ($post) {
        verificarFormulario($_POST);
        $texto=is_string($_POST['texto'] ?? null)?$_POST['texto']:'';
        $resultado=ejecutarExtractor($db,$actual,$texto,unaLlamada:isset($_POST['una_llamada']));
    }
} catch (Throwable $e) {
    $error=$e instanceof PDOException?'Error de base de datos. Comprueba migraciones y permisos.':$e->getMessage();
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Extraer afirmaciones · PREVERIX</title><link rel="stylesheet" href="assets/css/app.css"></head><body><div class="layout">
<?php require __DIR__.'/../app/views/sidebar.php'; ?><main class="main">
<header class="topbar"><div><span class="eyebrow">MOTOR DE IA</span><h1>Extraer afirmaciones</h1></div></header>
<?php if ($error): ?><p class="alert error" role="alert"><?=h($error)?></p><?php endif ?>
<section class="card"><form method="get"><label>Fuente registrada<select name="fuente"><?php foreach ($fuentes as $f): ?><option value="<?=h($f['id_fuente'])?>" <?=$actual && $actual['id_fuente']===$f['id_fuente']?'selected':''?>><?=h($f['codigo'].' · '.$f['procedencia'])?></option><?php endforeach ?></select></label><button>Cargar fuente</button></form>
<?php if ($actual): ?><p><?=h($actual['codigo'].' · '.$actual['tipo'].' · Fecha del dato '.($actual['fecha_dato'] ?? 'sin fecha').' · Consulta '.$actual['fecha_consulta'])?></p>
<form method="post" id="extraccion"><input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>"><input type="hidden" name="fuente" value="<?=h($actual['id_fuente'])?>">
<label>Texto fuente<textarea name="texto" rows="7" required <?=$actual['texto_fuente']!==null?'readonly':''?>><?=h($texto)?></textarea></label>
<label><input type="checkbox" name="una_llamada" value="1" <?=$actual['codigo']==='DEMO-F-EXF-0201'?'checked':''?>> Máximo una llamada, sin reintento ni cambio de proveedor</label>
<button type="submit">Extraer afirmaciones</button> <span id="progreso" role="status"></span></form><?php endif ?></section>
<?php if (!empty($historial)): ?><section class="card"><h2>Ejecuciones anteriores de esta fuente</h2><ul><?php foreach ($historial as $fila): ?><li><a href="?fuente=<?=h($actual['id_fuente'])?>&amp;ejecucion=<?=h($fila['id_ejecucion'])?>">#<?=h($fila['id_ejecucion'])?> · <?=h($fila['fecha_inicio'])?> UTC</a></li><?php endforeach ?></ul></section><?php endif ?>
<?php if ($resultado): ?><p class="alert" role="status">Extracción #<?=h($resultado['ejecucion'])?> completada · <?=h($resultado['proveedor'])?></p><section class="metrics">
<?php foreach (['Propuestas'=>$resultado['propuestas'],'Aceptadas'=>count($resultado['aceptadas']),'Descartadas'=>count($resultado['descartadas']),'Nuevas inserciones'=>$resultado['nuevas']] as $label=>$n): ?><article class="metric"><span><?=h($label)?></span><strong><?=h($n)?></strong></article><?php endforeach ?></section>
<section class="card"><h2>Instrucciones incrustadas detectadas</h2><?php foreach ($resultado['instrucciones'] as $i): ?><blockquote><?=h($i)?></blockquote><?php endforeach ?><?=$resultado['instrucciones']?'':'Ninguna.'?></section>
<section class="card"><h2>AFIRMACIONES ACEPTADAS</h2><?php foreach ($resultado['aceptadas'] as $a): ?><article><h3><?=h($a['sujeto'])?></h3>
<p><?=h($a['atributo'].' · '.$a['valor'])?></p><p><?=h($estados[$a['estado']].' · '.$actual['codigo'].' · Vigencia pendiente · '.$a['idioma'])?></p>
<blockquote><?=h($a['texto_literal'])?></blockquote><?php if ($a['traduccion_es']!==null): ?><p>Traducción al español · <?=h($a['traduccion_es'])?></p><?php endif ?></article><?php endforeach ?><a href="directorio.php">Ver directorio</a></section>
<section class="card"><h2>AFIRMACIONES DESCARTADAS</h2><?php foreach ($resultado['descartadas'] as $d): ?><article><strong><?=h($d['regla'])?></strong> · <?=h($d['motivo'])?><p><?=h(implode(' · ',array_intersect_key($d['contenido'],array_flip(['sujeto','atributo','valor']))))?></p></article><?php endforeach ?><?=$resultado['descartadas']?'':'Ninguna.'?></section><?php endif ?>
</main></div><script>document.querySelector('#extraccion')?.addEventListener('submit',event=>{
event.currentTarget.querySelector('button').disabled=true;
document.querySelector('#progreso').textContent='Procesando la fuente…';
});</script></body></html>
