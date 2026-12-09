<?php
declare(strict_types=1);
// Invocado únicamente después de verificar el datadir de la instancia QA.
if (PHP_SAPI!=='cli' || !isset($p) || !function_exists('db')) exit(2);
require_once __DIR__.'/../app/repositories/plan_r01.php';
$ruta='importar-plan.php';
$manuales=filas($p,"SELECT * FROM acciones WHERE origen='manual' ORDER BY id_accion");
$fuenteCanal=n($p,"SELECT id_afirmacion FROM afirmaciones WHERE atributo='canal_oficial' AND es_historico=0 LIMIT 1");
$evidenciaDebil=$p->query("SELECT a.id_afirmacion,c.codigo_demo FROM afirmaciones a JOIN cargos c ON c.id_cargo=a.id_sujeto_cargo
    WHERE a.es_historico=0 AND a.estado_evidencia_original='EV-5' AND c.es_simulado=1 ORDER BY a.id_afirmacion LIMIT 1")->fetch();
check((bool)$evidenciaDebil,'R01 fixture con versión EV-5 actual');
$debil=$evidenciaDebil['id_afirmacion'];
$historica=n($p,"SELECT id_afirmacion FROM afirmaciones WHERE es_historico=1 LIMIT 1");
$plan=['plan_r01'=>[],'vacios_que_limitan_el_plan'=>['QA · limitación simulada'],'advertencia'=>ADVERTENCIA_R01];
foreach (['Revisar registro y categoría','Verificar el interlocutor','Preparar la presentación','Revisar la evaluación','Investigar la solicitud de cotización'] as $i=>$texto) {
    $plan['plan_r01'][]=['paso'=>$i+1,'accion'=>'QA · '.$texto,'cargo_o_canal'=>'Registro para proveedores','pertinencia'=>'alta',
        'confianza'=>'EV-1','afirmaciones_citadas'=>['#'.$fuenteCanal],'es_verificacion'=>false,'simulado'=>false];
}
$plan['plan_r01'][1]=array_replace($plan['plan_r01'][1],['cargo_o_canal'=>$evidenciaDebil['codigo_demo'],'confianza'=>'Sugerido por PREVERIX',
    'afirmaciones_citadas'=>['#'.$debil,'#'.$fuenteCanal],'es_verificacion'=>true,'simulado'=>true]);
function previsualizarQA(array $datos): array {
    return post('importar-plan.php',['json'=>json_encode($datos,JSON_THROW_ON_ERROR)]);
}
foreach ([
    'confianza comercial'=>['confianza'=>'alta'], 'confianza distinta'=>['confianza'=>'EV-4'],
    'cita inexistente'=>['afirmaciones_citadas'=>['#4294967295']], 'sin cita'=>['afirmaciones_citadas'=>[]],
    'cita histórica'=>['afirmaciones_citadas'=>['#'.$historica]], 'paso repetido'=>['paso'=>2],
    'pertinencia inválida'=>['pertinencia'=>'EV-1'], 'booleano textual'=>['simulado'=>'false'],
    'marca simulada incorrecta'=>['simulado'=>true], 'destino ajeno'=>['cargo_o_canal'=>'Otro canal'],
    'falta hito'=>['accion'=>'Revisar registro'], 'campo ajeno'=>['hito'=>'Registro']
] as $caso=>$cambio) {
    $mal=$plan;
    $mal['plan_r01'][0]=array_replace($mal['plan_r01'][0],$cambio);
    check(previsualizarQA($mal)[0]===422,'R01 rechaza '.$caso);
}
foreach (['advertencia','conteo','verificación','contacto'] as $caso) {
    $mal=$plan;
    if ($caso==='advertencia') $mal['advertencia']='Otra';
    if ($caso==='conteo') array_pop($mal['plan_r01']);
    if ($caso==='verificación') $mal['plan_r01'][1]['es_verificacion']=false;
    if ($caso==='contacto') $mal['plan_r01'][1]['accion']='Contactar al interlocutor';
    check(previsualizarQA($mal)[0]===422,'R01 rechaza '.$caso);
}
check(post($ruta,['json'=>'{'])[0]===422,'R01 JSON malformado');
$extendido=$plan;
for ($i=6;$i<=8;$i++) $extendido['plan_r01'][]=array_replace($plan['plan_r01'][0],['paso'=>$i]);
[$estado,$vista]=previsualizarQA($extendido);
preg_match('/role="alert">([^<]*)/',$vista,$diagnostico);
check($estado===200,'R01 ocho pasos '.($diagnostico[1] ?? ''));
$extendido['plan_r01'][]=array_replace($plan['plan_r01'][0],['paso'=>9]);
check(previsualizarQA($extendido)[0]===422,'R01 rechaza nueve pasos');
[$estado,$html]=previsualizarQA($plan);
check($estado===200 && str_contains($html,'Propuesta para revisión') && str_contains($html,'vigencia pendiente')
    && str_contains($html,'Simulado') && str_contains($html,'Aceptar plan'),'R01 vista previa de cinco pasos con evidencia');
$form=['csrf'=>campo($html,'csrf'),'operacion'=>'aceptar','revision'=>campo($html,'revision')];
check(http($ruta,$form)[0]===422 && http($ruta,['csrf'=>'incorrecto']+$form)[0]===403,'R01 confirmación y CSRF obligatorios');
check(n($p,"SELECT COUNT(*) FROM acciones WHERE origen='estratega'")===0,'R01 revisar no escribe acciones');
$form['confirmar']='si';
$objetivo=$p->query('SELECT objetivo_r01 FROM expedientes WHERE id_expediente=1')->fetchColumn();
$cambiarObjetivo=$p->prepare('UPDATE expedientes SET objetivo_r01=? WHERE id_expediente=1');
$cambiarObjetivo->execute(['QA · objetivo actualizado']);
try {
    check(http($ruta,$form)[0]===422 && n($p,"SELECT COUNT(*) FROM ejecuciones WHERE componente='estratega'")===0,
        'R01 exige volver a revisar si cambia la ficha');
} finally { $cambiarObjetivo->execute([$objetivo]); }
$p->exec("CREATE TRIGGER qa_r01_fallo BEFORE INSERT ON accion_citas FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='QA'");
try {
    check(http($ruta,$form)[0]===503 && n($p,"SELECT COUNT(*) FROM ejecuciones WHERE componente='estratega'")===0
        && n($p,"SELECT COUNT(*) FROM acciones WHERE origen='estratega'")===0,'R01 rollback tras fallo parcial');
} finally { $p->exec('DROP TRIGGER qa_r01_fallo'); }
check(http($ruta,$form)[0]===303 && http($ruta,$form)[0]===303,'R01 aceptación y doble envío');
check(n($p,"SELECT COUNT(*) FROM ejecuciones WHERE componente='estratega'")===1 &&
    n($p,"SELECT COUNT(*) FROM acciones WHERE origen='estratega' AND estado='pendiente'")===5 &&
    n($p,'SELECT COUNT(*) FROM accion_citas')===6 &&
    filas($p,"SELECT * FROM acciones WHERE origen='manual' ORDER BY id_accion")===$manuales,'R01 un plan, cinco pendientes, seis citas y manuales intactas');
[$estado,$reporte]=http('reporte-r01.php');
check($estado===200 && str_contains($reporte,'Mapa y vacíos al aceptar') && str_contains($reporte,ADVERTENCIA_R01) &&
    str_contains($reporte,'Simulado') && str_contains($reporte,'Minera Las Bambas') && str_contains($reporte,'QA · Revisar registro'),'R01 reporte HTML aceptado en QA');
