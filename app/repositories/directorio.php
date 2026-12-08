<?php
declare(strict_types=1);

function registrarEntidad(PDO $pdo, string $tipo, array $d): int
{
    $sql = [
        'cargo'=>'INSERT INTO cargos (id_organizacion,titulo_original,idioma,traduccion_es,familia_funcional,nivel,codigo_demo,es_simulado,id_fuente_respaldo)
                  VALUES (1,:titulo_original,:idioma,:traduccion_es,:familia_funcional,:nivel,:codigo_demo,:simulado,:fuente)',
        'persona'=>'INSERT INTO personas (nombre,id_demo) VALUES (:nombre,:codigo_demo)',
        'vinculo'=>'INSERT INTO vinculos (id_organizacion,id_persona,id_cargo,codigo_demo,fecha_inicio,fecha_fin)
                    VALUES (1,:persona,:cargo,:codigo_demo,:fecha_inicio,:fecha_fin)',
    ];
    $stmt = $pdo->prepare($sql[$tipo]);
    $stmt->execute($d);
    return (int)$pdo->lastInsertId();
}

function vinculosDirectorio(PDO $pdo, string $busqueda, array $filtros): array
{
    $criterios = [];
    $params = [];
    foreach (['familia'=>'c.familia_funcional','nivel'=>'c.nivel'] as $campo=>$columna) {
        if ($filtros[$campo] !== '') {
            $criterios[] = "$columna = ?";
            $params[] = $filtros[$campo];
        }
    }
    if ($busqueda !== '') {
        $criterios[] = '(LOCATE(?,COALESCE(p.alias_literal,p.nombre))>0 OR LOCATE(?,c.titulo_original)>0 OR LOCATE(?,v.codigo_demo)>0)';
        array_push($params, $busqueda,$busqueda,$busqueda);
    }
    $estados = '';
    if ($filtros['evidencia'] !== '') {
        $estados .= ' AND (x.estado_evidencia=? OR x.estado_evidencia_original=?)';
        array_unshift($params,$filtros['evidencia'],$filtros['evidencia']);
    }
    $vig = [];
    if ($filtros['vigencia'] !== '') {
        $vig = [$filtros['vigencia']];
    }
    if ($vig || $estados !== '') $criterios[] = 'a.id_afirmacion IS NOT NULL';
    return filas($pdo, 'SELECT v.*,COALESCE(p.alias_literal,p.nombre) AS nombre,c.titulo_original,a.estado_evidencia,a.estado_evidencia_original,a.estado_vigencia
        FROM vinculos v JOIN personas p ON p.id_persona=v.id_persona LEFT JOIN cargos c ON c.id_cargo=v.id_cargo
        LEFT JOIN afirmaciones a ON a.id_afirmacion=(SELECT MAX(x.id_afirmacion) FROM afirmaciones x
        WHERE x.id_sujeto_vinculo=v.id_vinculo AND x.es_historico=0'.($vig?' AND x.estado_vigencia=?':'').$estados.') '.
        ($criterios?'WHERE '.implode(' AND ',$criterios):'').' ORDER BY v.id_vinculo', array_merge($vig,$params));
}
