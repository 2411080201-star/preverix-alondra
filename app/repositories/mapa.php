<?php
declare(strict_types=1);

function nodosMapa(PDO $pdo): array
{
    $nodos = filas($pdo,"SELECT 'cargo' tipo,id_cargo id,titulo_original nombre,es_simulado simulado,codigo_demo codigo FROM cargos
        UNION ALL SELECT 'persona',id_persona,nombre,es_simulada,id_demo FROM personas
        UNION ALL SELECT 'vinculo',v.id_vinculo,CONCAT(p.nombre,' → ',COALESCE(c.titulo_original,'Sin cargo conocido')),1,v.codigo_demo
        FROM vinculos v JOIN personas p ON p.id_persona=v.id_persona LEFT JOIN cargos c ON c.id_cargo=v.id_cargo ORDER BY tipo,id");
    $estados = [];
    foreach (filas($pdo,"SELECT DISTINCT sujeto_tipo, COALESCE(id_sujeto_cargo,id_sujeto_persona,id_sujeto_vinculo) id,
        estado_evidencia_original,estado_evidencia,estado_vigencia,f.es_simulada FROM afirmaciones a JOIN fuentes f ON f.id_fuente=a.id_fuente_principal
        WHERE es_historico=0 AND sujeto_tipo IN ('cargo','persona','vinculo') ORDER BY estado_evidencia_original") as $e) {
        $texto = $e['estado_evidencia_original'].($e['estado_evidencia_original']==='EV-5'?' · Sugerido por PREVERIX':'');
        if ($e['estado_evidencia']==='EV-7') $texto.=' · EV-7';
        $estados[$e['sujeto_tipo']][$e['id']][]=$texto.' · '.$e['estado_vigencia'].($e['es_simulada']?' · Simulado':'');
    }
    foreach ($nodos as &$nodo) $nodo['estados']=$estados[$nodo['tipo']][$nodo['id']] ?? [];
    return $nodos;
}
