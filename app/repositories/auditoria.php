<?php
declare(strict_types=1);
require_once __DIR__.'/../soporte.php';

const FAMILIAS_AUDITORIA = [
    'compras_bienes' => 'Compras de bienes',
    'materiales_almacenes' => 'Materiales y almacenes',
    'usuario_tecnico' => 'Usuario técnico',
];
const NIVELES_AUDITORIA = [
    'gerencia' => 'Gerencia',
    'jefatura_superintendencia' => 'Jefatura / superintendencia',
    'profesional' => 'Profesional',
];
const CIERRE_AUDITORIA = 'Sin vacíos detectados en las fuentes registradas; esto no prueba que no existan otros cargos';

function clasificarCelda(array $celda, array $evidencias): array
{
    if ($celda['aplicabilidad'] === 'no') {
        return ['No aplica', 'La matriz marca esta celda como no aplicable.', null];
    }
    if (!$evidencias) {
        return ['Sin evidencia', 'Ninguna afirmación actual apunta a un cargo ubicado en esta celda.',
            'Buscar un cargo de esta familia y nivel en fuentes oficiales y registrar su evidencia.'];
    }
    $parcial = false;
    $pendienteVigencia = false;
    foreach ($evidencias as $e) {
        $origen = $e['estado_evidencia_original'];
        if (in_array($origen, ['EV-1','EV-3'], true)) {
            if ($e['estado_vigencia'] === 'VIG-1') {
                return ['Con evidencia del cliente', 'Existe confirmación o corroboración vigente con evidencia.', null];
            }
            $pendienteVigencia = true;
        }
        if (in_array($origen, ['EV-2','EV-4'], true)) $parcial = true;
    }
    if ($pendienteVigencia) {
        return ['Evidencia parcial', 'Hay confirmación o corroboración con vigencia pendiente.',
            'Verificar la fecha y documentar el respaldo de actualidad.'];
    }
    if ($parcial) {
        return ['Evidencia parcial', 'Hay evidencia declarada por el profesional o reportada por terceros.',
            'Buscar confirmación oficial o corroboración independiente con respaldo temporal.'];
    }
    return ['Solo sugerida', 'Solo hay sugerencias o afirmaciones pendientes o en conflicto.',
        'Contrastar la sugerencia o resolver el conflicto con una fuente identificada.'];
}

function auditarMatriz(PDO $pdo): array
{
    // El PMV admite un solo expediente. Leer matriz, cargos y versiones en la misma instantánea.
    $propia = !$pdo->inTransaction();
    if ($propia) $pdo->beginTransaction();
    try {
        $matriz = filas($pdo, 'SELECT id_celda,familia_funcional,nivel_jerarquico,aplicabilidad,
            consulta_prevista_es,consulta_prevista_en FROM celdas_matriz WHERE id_expediente=1 ORDER BY familia_funcional,nivel_jerarquico');
        $cargos = filas($pdo, 'SELECT id_cargo,titulo_original,familia_funcional,nivel,es_simulado FROM cargos ORDER BY id_cargo');
        $evidencias = filas($pdo, "SELECT COALESCE(a.id_sujeto_cargo,v.id_cargo) AS id_cargo,
            a.id_afirmacion,a.atributo,a.valor,a.estado_evidencia_original,a.estado_vigencia,
            a.estado_evidencia='EV-7' AS atestada,a.id_sujeto_vinculo,f.id_fuente,f.es_simulada
            FROM afirmaciones a JOIN fuentes f ON f.id_fuente=a.id_fuente_principal
            LEFT JOIN vinculos v ON v.id_vinculo=a.id_sujeto_vinculo
            WHERE a.es_historico=0 AND a.estado_vigencia<>'VIG-3'
              AND (a.id_sujeto_cargo IS NOT NULL OR v.id_cargo IS NOT NULL) ORDER BY a.id_afirmacion");
        if ($propia) $pdo->commit();
    } catch (Throwable $e) {
        if ($propia) $pdo->rollBack();
        throw $e;
    }
    if (count($matriz) !== 9) throw new DomainException('La matriz del expediente requiere nueve celdas.');

    $porCargo = [];
    foreach ($evidencias as $e) $porCargo[$e['id_cargo']][] = $e;
    $ubicados = [];
    $sinUbicar = [];
    foreach ($cargos as $cargo) {
        if (!$cargo['familia_funcional'] || !$cargo['nivel']) {
            $sinUbicar[] = $cargo;
            continue;
        }
        $cargo['evidencias'] = $porCargo[$cargo['id_cargo']] ?? [];
        $ubicados[$cargo['familia_funcional']][$cargo['nivel']][] = $cargo;
    }

    $celdas = [];
    $vacios = [];
    $cubiertas = [];
    foreach ($matriz as $celda) {
        $lista = $ubicados[$celda['familia_funcional']][$celda['nivel_jerarquico']] ?? [];
        $afirmaciones = array_merge([], ...array_column($lista, 'evidencias'));
        [$estado, $motivo, $tarea] = clasificarCelda($celda, $afirmaciones);
        if ($estado === 'Con evidencia del cliente') $cubiertas[] = $celda['id_celda'];
        if ($tarea !== null) {
            foreach (['es','en'] as $idioma) {
                $consulta = $celda['consulta_prevista_'.$idioma];
                if ($consulta) $tarea .= ' D0 ('.strtoupper($idioma).') «'.$consulta.'».';
            }
            $vacios[] = ['id_celda'=>$celda['id_celda'], 'familia_funcional'=>$celda['familia_funcional'],
                'nivel_jerarquico'=>$celda['nivel_jerarquico'], 'motivo'=>$motivo, 'tarea_correctiva'=>$tarea];
        }
        $celdas[] = $celda + ['estado'=>$estado, 'motivo'=>$motivo, 'tarea_correctiva'=>$tarea,
            'numero_cargos'=>count($lista), 'numero_afirmaciones'=>count($afirmaciones), 'cargos'=>$lista];
    }
    return ['celdas'=>$celdas, 'vacios'=>$vacios, 'cargos_sin_ubicar'=>$sinUbicar,
        'celdas_evaluadas'=>array_column($celdas,'id_celda'), 'celdas_cubiertas'=>$cubiertas, 'celdas_pendientes'=>[],
        'declaracion_exhaustividad'=>false, 'mensaje'=>$vacios ? null : CIERRE_AUDITORIA];
}
