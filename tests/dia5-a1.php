<?php
declare(strict_types=1);
// Comprobación de solo lectura del mapa servido por la aplicación.
if (PHP_SAPI !== 'cli') exit(2);
$base = rtrim($argv[1] ?? 'http://127.0.0.1:8000','/').'/';
function leerPagina(string $ruta): string {
    global $base;
    $c = curl_init($base.$ruta);
    curl_setopt_array($c,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>10]);
    $html = curl_exec($c);
    if ($html === false || curl_getinfo($c,CURLINFO_HTTP_CODE)!==200) throw new RuntimeException("Error HTTP en $ruta");
    return $html;
}
function exigir(bool $condicion,string $mensaje): void {
    if (!$condicion) throw new RuntimeException($mensaje);
}
$r = json_decode(leerPagina('api/auditoria.php'),true,512,JSON_THROW_ON_ERROR);
$d = new DOMDocument();
libxml_use_internal_errors(true);
$d->loadHTML('<?xml encoding="utf-8"?>'.leerPagina('auditoria.php'));
$x = new DOMXPath($d);
exigir(count($r['celdas'])===9 && $x->query('//td/a')->length===9,'Se esperaban nueve celdas');
foreach ($r['celdas'] as $c) {
    $id = $c['id_celda'];
    $a = $x->query("//td/a[@href='?celda=$id#detalle']")->item(0);
    $conteos = 'Cargos: '.$c['numero_cargos'].' · Afirmaciones: '.$c['numero_afirmaciones'];
    exigir($a && str_contains($a->textContent,$c['estado']) && str_contains($a->textContent,$conteos),"Discrepancia en celda $id");
    $html = leerPagina('auditoria.php?celda='.$id);
    if ($c['tarea_correctiva'] !== null) {
        exigir(str_contains($html,htmlspecialchars($c['motivo'])) &&
            str_contains($html,htmlspecialchars($c['tarea_correctiva'])),"Falta el vacío de la celda $id");
        foreach (['consulta_prevista_es','consulta_prevista_en'] as $campo) {
            if ($c[$campo]) exigir(str_contains($c['tarea_correctiva'],$c[$campo]),"Falta consulta D0 en $id");
        }
    }
    foreach ($c['cargos'] as $cargo) {
        $ruta = 'detalle.php?tipo=cargo&id='.$cargo['id_cargo'];
        exigir(str_contains($html,htmlspecialchars($ruta)),'Falta enlace P3');
        if ($cargo['es_simulado']) exigir(str_contains($html,'<small>Simulado</small>'),'Falta etiqueta Simulado');
        leerPagina($ruta);
        foreach ($cargo['evidencias'] as $e) {
            exigir(str_contains($html,'#'.$e['id_afirmacion'].' ·'),'Falta evidencia en el detalle de la celda');
        }
    }
    echo "$id · {$c['estado']} · $conteos\n";
}
echo 'A1 HTTP correcto. Vacíos: '.count($r['vacios']).'. Cargos sin ubicar: '.count($r['cargos_sin_ubicar']).PHP_EOL;
