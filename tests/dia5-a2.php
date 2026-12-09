<?php
declare(strict_types=1);
// Solo lo invoca dia3.php tras verificar el datadir temporal de MariaDB.
if (PHP_SAPI !== 'cli' || !isset($p) || !function_exists('db')) exit(2);
require_once __DIR__.'/../app/repositories/auditoria.php';

function respuestaAuditoriaQA(): array {
    [$status,$body] = http('api/auditoria.php');
    check($status === 200, 'endpoint de auditoría en QA');
    return json_decode($body, true, 512, JSON_THROW_ON_ERROR);
}
$celda = "familia_funcional='compras_bienes' AND nivel='gerencia'";
$p->exec("UPDATE cargos SET nivel=NULL WHERE $celda");
$p->exec("INSERT INTO cargos (id_organizacion,titulo_original,idioma,familia_funcional,nivel,codigo_demo)
    VALUES (1,'Cargo simulado A2','es','compras_bienes','gerencia','DEMO-A2')");
$cargo = (int)$p->lastInsertId();
$antes = respuestaAuditoriaQA();
check($antes['celdas'][0]['estado']==='Sin evidencia' && $antes['celdas'][0]['numero_afirmaciones']===0,
    'A2 QA compras × gerencia vacía con un cargo simulado');

$p->exec("INSERT INTO fuentes (codigo_demo,url_referencia,procedencia,es_simulada,fecha_consulta,fecha_dato)
    VALUES ('DEMO-A2-F','demo://auditoria/a2','Cliente simulado A2',1,CURRENT_DATE,CURRENT_DATE)");
$fuente = (int)$p->lastInsertId();
$alta = $p->prepare("CALL registrar_afirmacion('cargo',NULL,NULL,?,NULL,NULL,'prueba_a2',
    'Confirmación simulada para A2',?,'EV-1','VIG-1','Publicación simulada fechada del escenario A2')");
$alta->execute([$cargo,$fuente]);
$alta->closeCursor();
$despues = respuestaAuditoriaQA();
check($despues['celdas'][0]['estado']==='Con evidencia del cliente' && $despues['celdas'][0]['numero_afirmaciones']===1,
    'A2 QA alta EV-1/VIG-1 cambia el estado');
foreach (array_slice($despues['celdas'],1) as $c) {
    $alta->execute([$c['cargos'][0]['id_cargo'],$fuente]);
    $alta->closeCursor();
}
$final = respuestaAuditoriaQA();
check(array_column($final['celdas'],'estado')===array_fill(0,9,'Con evidencia del cliente')
    && !$final['vacios'] && $final['declaracion_exhaustividad']===false
    && $final['mensaje']===CIERRE_AUDITORIA && str_contains(http('auditoria.php')[1],CIERRE_AUDITORIA),
    'A2 QA nueve celdas con evidencia y frase textual en el mapa');
$p->exec("UPDATE celdas_matriz SET aplicabilidad='no' WHERE id_celda=1");
$na = respuestaAuditoriaQA();
check($na['celdas'][0]['estado']==='No aplica' && $na['celdas'][0]['tarea_correctiva']===null && !$na['vacios'],
    'No aplica prevalece incluso con afirmaciones');
