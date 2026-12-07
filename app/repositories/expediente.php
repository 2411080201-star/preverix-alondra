<?php
declare(strict_types=1);

function resumenHitos(PDO $pdo): array
{
    $conteos = filas($pdo,"SELECT a.sujeto_tipo,COUNT(DISTINCT a.id_afirmacion_raiz) total FROM afirmaciones a
        LEFT JOIN cargos c ON c.id_cargo=a.id_sujeto_cargo JOIN fuentes principal ON principal.id_fuente=a.id_fuente_principal
        WHERE a.es_historico=0 AND principal.es_simulada=0 AND a.estado_evidencia_original IN ('EV-1','EV-2','EV-3','EV-4')
        AND NULLIF(TRIM(a.justificacion_pertinencia),'') IS NOT NULL AND
        ((a.sujeto_tipo='organizacion' AND a.atributo='canal_oficial') OR (a.sujeto_tipo='cargo' AND c.es_simulado=0))
        AND EXISTS(SELECT 1 FROM fuentes f WHERE f.es_publica=1 AND f.es_oficial_cliente=1 AND f.es_simulada=0
        AND (f.id_fuente=a.id_fuente_principal OR EXISTS(SELECT 1 FROM afirmacion_fuentes af WHERE af.id_afirmacion=a.id_afirmacion
        AND af.id_fuente=f.id_fuente AND af.rol='corroboracion'))) GROUP BY a.sujeto_tipo");
    return array_column($conteos,'total','sujeto_tipo');
}

function guardarFicha(PDO $conexion, array $datos, array $campos, array $obligatorios, string $motivo, string $version, bool $existia): string
{
    $conexion->beginTransaction();
    $actual = $conexion->query('SELECT * FROM expedientes WHERE id_expediente = 1 FOR UPDATE')->fetch() ?: null;
    if (($actual !== null) !== $existia) {
        throw new RuntimeException('El expediente cambió durante la edición. Recarga la página para revisar los datos.');
    }
    if ($actual) {
        if (!hash_equals(hash('sha256', json_encode($actual, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)), $version)) {
            throw new RuntimeException('El expediente cambió durante la edición. Recarga la página para revisar los datos.');
        }
        $cambios = [];
        foreach ($campos as $clave => $etiqueta) {
            $anterior = $actual[$clave];
            $nuevo = $datos[$clave] === '' && !in_array($clave, $obligatorios, true) ? null : $datos[$clave];
            if ($anterior !== $nuevo) {
                $cambios[$clave] = ['anterior' => $anterior, 'nuevo' => $nuevo];
            }
        }
        if (!$cambios) {
            throw new RuntimeException('No hay cambios para guardar.');
        }
        $consulta = $conexion->prepare('UPDATE expedientes SET cliente_objetivo=:cliente_objetivo, pais=:pais, sector=:sector, descripcion_oferta=:descripcion_oferta, areas_interes=:areas_interes, ruta_activa=:ruta_activa, objetivo_r00=:objetivo_r00, objetivo_r01=:objetivo_r01, idiomas=:idiomas, fecha_modificacion=UTC_TIMESTAMP() WHERE id_expediente=1');
        $registro = $conexion->prepare('INSERT INTO historial_ficha (id_expediente, fecha_cambio, motivo, cambios) VALUES (1, UTC_TIMESTAMP(), :motivo, :cambios)');
        $registro->execute(['motivo' => $motivo, 'cambios' => json_encode($cambios, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)]);
        $consulta->execute(array_map(static fn($valor) => $valor === '' ? null : $valor, array_intersect_key($datos, $campos)));
        $texto = 'Los cambios de la ficha se guardaron correctamente.';
    } else {
        $consulta = $conexion->prepare("INSERT INTO expedientes (id_expediente, cliente_objetivo, pais, sector, descripcion_oferta, areas_interes, ruta_activa, objetivo_r00, objetivo_r01, idiomas, profundidad, modo, formato_reporte, timestamp_creacion, fecha_modificacion) VALUES (1, :cliente_objetivo, :pais, :sector, :descripcion_oferta, :areas_interes, :ruta_activa, :objetivo_r00, :objetivo_r01, :idiomas, 'estandar', 'desde_cero', 'pdf', UTC_TIMESTAMP(), UTC_TIMESTAMP())");
        $consulta->execute(array_map(static fn($valor) => $valor === '' ? null : $valor, array_intersect_key($datos, $campos)));
        $celda = $conexion->prepare("INSERT INTO celdas_matriz (id_expediente, familia_funcional, nivel_jerarquico, aplicabilidad, prioridad, consulta_prevista_es, consulta_prevista_en) VALUES (1, :familia, :nivel, 'si', :prioridad, :consulta_es, :consulta_en)");
        $matriz = [
            'compras_bienes' => ['media', 'alta', 'alta', '"Las Bambas" jefatura compras bienes', '"Las Bambas" head of goods procurement'],
            'materiales_almacenes' => ['baja', 'alta', 'media', '"Las Bambas" superintendencia materiales almacenes', '"Las Bambas" materials warehouse superintendent'],
            'usuario_tecnico' => ['baja', 'alta', 'media', '"Las Bambas" superintendencia mantenimiento planta', '"Las Bambas" plant maintenance superintendent'],
        ];
        foreach ($matriz as $familia => $valores) {
            foreach (['gerencia', 'jefatura_superintendencia', 'profesional'] as $indice => $nivel) {
                $celda->execute([
                    'familia' => $familia,
                    'nivel' => $nivel,
                    'prioridad' => $valores[$indice],
                    'consulta_es' => $indice === 1 ? $valores[3] : null,
                    'consulta_en' => $indice === 1 ? $valores[4] : null,
                ]);
            }
        }
        $texto = 'El expediente #1 se creó correctamente.';
    }
    $conexion->commit();
    return $texto;
}
