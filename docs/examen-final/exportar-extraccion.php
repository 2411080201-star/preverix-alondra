<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') exit(1);
require_once __DIR__.'/../../app/database.php';

try {
    $id = filter_var($argv[1] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
    if (!$id) throw new DomainException('Indica el número de ejecución mostrado en pantalla.');
    $q = conectar()->prepare("SELECT resultado_parcial FROM ejecuciones
        WHERE id_ejecucion=? AND componente='extractor' AND estado='completado'");
    $q->execute([$id]);
    $registro = json_decode((string)$q->fetchColumn(),true);
    if (($registro['fuente'] ?? '') !== 'DEMO-F-EXF-0201' || !is_string($registro['respuesta_original'] ?? null)) {
        throw new DomainException('La ejecución indicada carece del original de esta fuente.');
    }
    $archivos = [
        'salida_extractor.json'=>$registro['respuesta_original'],
        'descartes_extractor.json'=>json_encode(['ejecucion'=>$id,'fuente'=>$registro['fuente'],
            'descartadas'=>$registro['resultado']['descartadas']], JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR),
    ];
    foreach ($archivos as $nombre=>$contenido) {
        $ruta=__DIR__.'/'.$nombre;
        if (is_file($ruta) && file_get_contents($ruta)===$contenido) continue;
        $archivo=@fopen($ruta,'xb');
        if (!$archivo) throw new DomainException("No se pudo crear $nombre. Comprueba el archivo existente.");
        $bytes=fwrite($archivo,$contenido);
        fclose($archivo);
        if ($bytes!==strlen($contenido)) throw new DomainException("Escritura incompleta en $nombre.");
    }
    echo "EXF-0201 · ejecución #$id · salida y descartes del lote exportados.",PHP_EOL;
} catch (DomainException $e) {
    fwrite(STDERR,$e->getMessage().PHP_EOL);
    exit(1);
} catch (Throwable $e) {
    fwrite(STDERR,"No se pudo leer o exportar la ejecución.".PHP_EOL);
    exit(1);
}
