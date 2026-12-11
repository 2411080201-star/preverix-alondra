<?php
declare(strict_types=1);

function vinculoActualSql(string $alias): string
{
    return "($alias.fecha_inicio IS NULL OR $alias.fecha_inicio<=CURRENT_DATE) AND ($alias.fecha_fin IS NULL OR $alias.fecha_fin>=CURRENT_DATE)";
}

function titularesActuales(PDO $pdo, int $cargo): array
{
    return filas($pdo,'SELECT COALESCE(p.alias_literal,p.nombre) AS nombre,p.id_persona FROM vinculos v JOIN personas p ON p.id_persona=v.id_persona WHERE v.id_cargo=? AND '.vinculoActualSql('v'),[$cargo]);
}

function consultarDirectorio(PDO $pdo, string $busqueda, array $filtros): array
{
    $actual = vinculoActualSql('v');
    $actualBusqueda = vinculoActualSql('vb');
    $totales = $pdo->query("SELECT
        (SELECT COUNT(*) FROM cargos) AS cargos,
        (SELECT COUNT(*) FROM personas) AS personas,
        (SELECT COUNT(*) FROM cargos c WHERE NOT EXISTS (SELECT 1 FROM vinculos v WHERE v.id_cargo=c.id_cargo AND $actual)) AS sin_titular,
        (SELECT COUNT(*) FROM personas p WHERE NOT EXISTS (SELECT 1 FROM vinculos v WHERE v.id_persona=p.id_persona AND v.id_cargo IS NOT NULL AND $actual)) AS sin_cargo")->fetch();

    $whereCargo = [];
    $paramsCargo = [];
    $wherePersona = [];
    $paramsPersona = [];
    if ($busqueda !== '') {
        $patron = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $busqueda) . '%';
        $whereCargo[] = "(c.titulo_original LIKE :titulo ESCAPE '!' OR EXISTS (SELECT 1 FROM vinculos vb JOIN personas pb ON pb.id_persona=vb.id_persona WHERE vb.id_cargo=c.id_cargo AND $actualBusqueda AND CONCAT_WS(' ',pb.alias_literal,pb.nombre) LIKE :nombre ESCAPE '!'))";
        $paramsCargo['titulo'] = $patron;
        $paramsCargo['nombre'] = $patron;
        $wherePersona[] = "(CONCAT_WS(' ',p.alias_literal,p.nombre) LIKE :nombre ESCAPE '!' OR EXISTS (SELECT 1 FROM vinculos vb JOIN cargos cb ON cb.id_cargo=vb.id_cargo WHERE vb.id_persona=p.id_persona AND $actualBusqueda AND cb.titulo_original LIKE :titulo ESCAPE '!'))";
        $paramsPersona['nombre'] = $patron;
        $paramsPersona['titulo'] = $patron;
    }
    foreach (['familia' => 'familia_funcional', 'nivel' => 'nivel'] as $filtro => $columna) {
        if ($filtros[$filtro] !== '') {
            $whereCargo[] = "c.$columna = :$filtro";
            $paramsCargo[$filtro] = $filtros[$filtro];
        }
    }
    if ($filtros['familia'] !== '' || $filtros['nivel'] !== '') {
        $condiciones = ['vp.id_persona=p.id_persona', vinculoActualSql('vp')];
        foreach (['familia' => 'familia_funcional', 'nivel' => 'nivel'] as $filtro => $columna) {
            if ($filtros[$filtro] !== '') {
                $condiciones[] = "cp.$columna = :$filtro";
                $paramsPersona[$filtro] = $filtros[$filtro];
            }
        }
        $wherePersona[] = 'EXISTS (SELECT 1 FROM vinculos vp JOIN cargos cp ON cp.id_cargo=vp.id_cargo WHERE ' . implode(' AND ', $condiciones) . ')';
    }
    $filtrosAfirmacion = [];
    if ($filtros['evidencia'] !== '') {
        $filtrosAfirmacion[] = '(estado_evidencia = :evidencia OR estado_evidencia_original = :evidencia_original)';
        $paramsCargo['evidencia'] = $paramsPersona['evidencia'] = $filtros['evidencia'];
        $paramsCargo['evidencia_original'] = $paramsPersona['evidencia_original'] = $filtros['evidencia'];
    }
    if ($filtros['vigencia'] !== '') {
        $filtrosAfirmacion[] = 'estado_vigencia = :vigencia';
        $paramsCargo['vigencia'] = $paramsPersona['vigencia'] = $filtros['vigencia'];
    }
    $condicionAfirmacion = $filtrosAfirmacion ? ' AND ' . implode(' AND ', $filtrosAfirmacion) : '';
    if ($filtrosAfirmacion) {
        $whereCargo[] = 'a.id_afirmacion IS NOT NULL';
        $wherePersona[] = 'a.id_afirmacion IS NOT NULL';
    }
    $sqlCargo = "SELECT c.*, a.id_afirmacion, a.atributo AS atributo_evidencia, a.valor AS valor_evidencia, a.estado_evidencia, a.estado_evidencia_original, a.estado_vigencia AS vigencia_evidencia,
        (SELECT GROUP_CONCAT(DISTINCT COALESCE(p.alias_literal,p.nombre) ORDER BY p.nombre SEPARATOR ', ') FROM vinculos v JOIN personas p ON p.id_persona=v.id_persona WHERE v.id_cargo=c.id_cargo AND $actual) AS titulares
        FROM cargos c
        LEFT JOIN afirmaciones a ON a.id_afirmacion=(SELECT MAX(id_afirmacion) FROM afirmaciones WHERE id_sujeto_cargo=c.id_cargo AND sujeto_tipo='cargo' AND es_historico=0" . $condicionAfirmacion . ")
        " . ($whereCargo ? 'WHERE ' . implode(' AND ', $whereCargo) : '') . " ORDER BY c.titulo_original, c.id_cargo";
    $sqlPersona = "SELECT p.*, COALESCE(p.alias_literal,p.nombre) AS nombre, a.id_afirmacion, a.atributo AS atributo_evidencia, a.valor AS valor_evidencia, a.estado_evidencia, a.estado_evidencia_original, a.estado_vigencia AS vigencia_evidencia,
        (SELECT GROUP_CONCAT(DISTINCT c.titulo_original ORDER BY c.titulo_original SEPARATOR ', ') FROM vinculos v JOIN cargos c ON c.id_cargo=v.id_cargo WHERE v.id_persona=p.id_persona AND $actual) AS cargos_vinculados
        FROM personas p
        LEFT JOIN afirmaciones a ON a.id_afirmacion=(SELECT MAX(id_afirmacion) FROM afirmaciones WHERE id_sujeto_persona=p.id_persona AND sujeto_tipo='persona' AND es_historico=0" . $condicionAfirmacion . ")
        " . ($wherePersona ? 'WHERE ' . implode(' AND ', $wherePersona) : '') . " ORDER BY p.nombre, p.id_persona";
    $consulta = $pdo->prepare($sqlCargo);
    $consulta->execute($paramsCargo);
    $cargos = $consulta->fetchAll();
    $consulta = $pdo->prepare($sqlPersona);
    $consulta->execute($paramsPersona);
    $personas = $consulta->fetchAll();
    return [$totales,$cargos,$personas];
}
