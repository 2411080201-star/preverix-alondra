<?php
declare(strict_types=1);
require_once __DIR__.'/../validators/plan_r01.php';
require_once __DIR__.'/auditoria.php';

function prepararReporteR01(PDO $db, string $json, bool $bloquear=false): array {
    $revision=validarPlanR01($db,$json,$bloquear);
    $ficha=$db->query('SELECT sector,cliente_objetivo,descripcion_oferta,ruta_activa,objetivo_r01 FROM expedientes WHERE id_expediente=1')->fetch();
    if (!$ficha) throw new DomainException('Falta el expediente.');
    $auditoria=auditarMatriz($db);
    foreach ($auditoria['celdas'] as &$celda) unset($celda['cargos']);
    unset($celda);
    return $revision+['ficha'=>$ficha,'mapa'=>$auditoria['celdas'],'cierre'=>$auditoria['mensaje']];
}

function huellaR01(array $datos): string {
    return hash('sha256',json_encode($datos,JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE));
}

function aceptarPlanR01(PDO $db,string $json,string $huella): int {
    $db->beginTransaction();
    try {
        $r=prepararReporteR01($db,$json,true);
        if (!hash_equals($huella,huellaR01($r))) throw new DomainException('La evidencia o la ficha cambió. Vuelve a validar el JSON.');
        $insertar=$db->prepare("INSERT INTO ejecuciones (componente,estado,limite_llamadas,llamadas_realizadas,
            fecha_publicacion_plan,resultado_parcial,clave_aceptacion)
            VALUES ('estratega','completado',1,0,UTC_TIMESTAMP(),?,?)");
        try {
            $insertar->execute([json_encode($r,JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),$huella]);
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? null)!==1062) throw $e;
            $db->rollBack();
            $existente=filas($db,'SELECT id_ejecucion FROM ejecuciones WHERE clave_aceptacion=?',[$huella]);
            if (!$existente) throw $e;
            return (int)$existente[0]['id_ejecucion'];
        }
        $id=(int)$db->lastInsertId();
        $accion=$db->prepare("INSERT INTO acciones (id_expediente,id_ejecucion,origen,paso,descripcion,canal,
            estado,pertinencia,confianza_evidencia,id_fuente_referencia,id_afirmacion_respaldo,es_verificacion,simulado)
            VALUES (1,?,'estratega',?,?,?,'pendiente',?,?,?,?,?,?)");
        $cita=$db->prepare('INSERT INTO accion_citas (id_accion,id_afirmacion) VALUES (?,?)');
        foreach ($r['plan']['plan_r01'] as $p) {
            $principal=$r['citas'][$r['principales'][$p['paso']]];
            $accion->execute([$id,$p['paso'],$p['accion'],$p['cargo_o_canal'],$p['pertinencia'],$principal['origen'],
                $principal['id_fuente'],$principal['id_afirmacion'],(int)$p['es_verificacion'],(int)$p['simulado']]);
            $idAccion=(int)$db->lastInsertId();
            foreach (array_unique($p['afirmaciones_citadas']) as $codigo) $cita->execute([$idAccion,(int)substr($codigo,1)]);
        }
        $db->commit();
        return $id;
    } catch (Throwable $e) {
        if ($db->inTransaction()) $db->rollBack();
        throw $e;
    }
}
