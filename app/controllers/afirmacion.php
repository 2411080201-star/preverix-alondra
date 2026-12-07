<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../soporte.php';

require_once __DIR__.'/../repositories/afirmaciones.php';
require_once __DIR__.'/../repositories/fuentes.php';
$csrf = $_SESSION['csrf'] ?? bin2hex(random_bytes(32));
$_SESSION['csrf'] = $csrf;
$tipos = ['organizacion'=>'Organización', 'sede'=>'Sede', 'cargo'=>'Cargo', 'persona'=>'Persona', 'vinculo'=>'Vínculo'];
$estados = ['EV-1'=>'Confirmado por el cliente','EV-2'=>'Declarado por el profesional','EV-3'=>'Corroborado por fuentes independientes','EV-4'=>'Reportado por tercero','EV-5'=>'Sugerido por PREVERIX','EV-6'=>'Pendiente o en conflicto'];
$modo = $_GET['modo'] ?? 'nuevo';
$id = $_GET['id'] ?? '';
$errores = [];
$version = null;
$sujetos = [];
$fuentes = [];
$datos = ['tipo'=>'', 'sujeto'=>'', 'atributo'=>'', 'valor'=>'', 'fuente'=>'', 'evidencia'=>'EV-5', 'vigencia'=>'VIG-2', 'justificacion'=>'', 'motivo'=>''];
$mensaje = $_SESSION['p4_mensaje'] ?? null;
unset($_SESSION['p4_mensaje']);
if (!is_string($modo) || !in_array($modo, ['nuevo','corregir','validar'], true) || ($modo !== 'nuevo' && !idValido($id))) {
    http_response_code(400);
    $errores[] = 'La solicitud no es válida.';
} else {
    try {
        $pdo = conectar();
        if ($modo==='nuevo' && isset($tipos[is_string($_GET['tipo'] ?? null)?$_GET['tipo']:'']) && idValido($_GET['sujeto'] ?? null)) {
            $datos['tipo']=$_GET['tipo']; $datos['sujeto']=$_GET['sujeto'];
        }
        $sujetos=sujetosDirectorio($pdo);
        $fuentes=fuentesSeleccionables($pdo);
        if ($modo !== 'nuevo') {
            $q = $pdo->prepare('SELECT * FROM afirmaciones WHERE id_afirmacion=:id');
            $q->execute(['id'=>(int)$id]);
            $version = $q->fetch() ?: null;
            if (!$version) { http_response_code(404); $errores[] = 'No se encontró la afirmación.'; }
            elseif ((int)$version['es_historico'] === 1) { http_response_code(409); $errores[] = 'Esta versión es histórica. Recarga el detalle y selecciona la versión actual.'; }
            else {
                $campo = 'id_sujeto_' . $version['sujeto_tipo'];
                $datos = ['tipo'=>$version['sujeto_tipo'],'sujeto'=>(string)$version[$campo], 'atributo'=>$version['atributo'], 'valor'=>$version['valor'], 'fuente'=>(string)$version['id_fuente_principal'], 'evidencia'=>$version['estado_evidencia_original'], 'vigencia'=>$modo === 'corregir' ? 'VIG-2' : $version['estado_vigencia'], 'justificacion'=>$modo === 'corregir' ? '' : ($version['justificacion_temporal'] ?? ''), 'motivo'=>''];
            }
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$errores) {
            verificarFormulario($_POST);
            if ($modo === 'validar') {
                $motivo = isset($_POST['motivo']) && is_string($_POST['motivo']) ? trim($_POST['motivo']) : '';
                if ($motivo === '' || mb_strlen($motivo, 'UTF-8') > 500) $errores[] = 'Indica un motivo de validación de hasta 500 caracteres.';
                if (!$errores) {
                    $q = $pdo->prepare('CALL validar_afirmacion(?, ?, ?)');
                    $q->execute([(int)$id, 'usuario-local', $motivo]);
                    while ($q->nextRowset()) {}
                    $q->closeCursor();
                    $_SESSION['p4_mensaje'] = 'La atestación se registró sin sustituir la clasificación original.';
                    header('Location: afirmacion.php?modo=validar&id=' . (int)$id);
                    exit;
                }
            } else {
                foreach ($datos as $campo => $valor) {
                    if ($modo === 'corregir' && in_array($campo, ['tipo','sujeto','atributo','vigencia','justificacion'], true)) continue;
                    $datos[$campo] = isset($_POST[$campo]) && is_string($_POST[$campo]) ? trim($_POST[$campo]) : '';
                }
                if ($modo === 'corregir') {
                    $datos['vigencia'] = 'VIG-2';
                    $datos['justificacion'] = '';
                }
                if (!isset($tipos[$datos['tipo']]) || !idValido($datos['sujeto'])) $errores[] = 'Selecciona un sujeto válido.';
                if ($datos['atributo'] === '' || mb_strlen($datos['atributo'], 'UTF-8') > 100 || $datos['valor'] === '') $errores[] = 'El atributo y el valor son obligatorios; el atributo admite hasta 100 caracteres.';
                if (!isset($estados[$datos['evidencia']]) || !in_array($datos['vigencia'], ['VIG-1','VIG-2'], true)) $errores[] = 'Selecciona estados de evidencia y vigencia válidos.';
                if ($modo === 'corregir' && ($datos['motivo'] === '' || mb_strlen($datos['motivo'], 'UTF-8') > 500)) $errores[] = 'Indica un motivo de corrección de hasta 500 caracteres.';
                $sujeto = null;
                foreach ($sujetos[$datos['tipo']] ?? [] as $s) if ((string)$s['id'] === $datos['sujeto']) { $sujeto = $s; break; }
                if (!$sujeto) $errores[] = 'El sujeto seleccionado no existe.';
                $fuente = null;
                if (idValido($datos['fuente'])) foreach ($fuentes as $f) if ((string)$f['id_fuente'] === $datos['fuente']) { $fuente = $f; break; }
                if (!$fuente) {
                    $motivoRechazo = $datos['fuente'] === '' ? 'afirmación sin fuente' : 'identificador de fuente inexistente o inválido';
                    $errores[] = $datos['fuente'] === ''
                        ? 'La afirmación requiere una fuente asociada.'
                        : 'El identificador de fuente no existe o no es válido.';
                    if (!registrarRechazoFuente($pdo, $modo, $motivoRechazo)) {
                        $errores[] = 'El intento fue rechazado, pero no pudo registrarse el rechazo.';
                    }
                }
                if ($fuente && $sujeto && (int)$sujeto['simulada'] === 1 && (int)$fuente['es_simulada'] !== 1) $errores[] = 'Un sujeto simulado requiere una fuente simulada.';
                if ($modo === 'nuevo' && $datos['vigencia'] === 'VIG-1' && (!$fuente || !$fuente['fecha_dato'] || $datos['justificacion'] === '' || !in_array($datos['evidencia'], ['EV-1','EV-2','EV-3','EV-4'], true))) $errores[] = 'VIG-1 requiere fecha del dato, evidencia EV-1 a EV-4 y justificación temporal suficiente.';
                if (!$errores) {
                    $resultado=guardarAfirmacion($pdo,$modo,$datos,$tipos,$id);
                    if (!$resultado || empty($resultado['id_afirmacion'])) throw new RuntimeException('La operación terminó sin devolver el identificador. Consulta el detalle antes de reintentar.');
                    $_SESSION['p4_mensaje'] = $modo === 'corregir' ? 'Se creó una nueva versión y se guardó el motivo de corrección.' : 'La afirmación se registró correctamente.';
                    $_SESSION['csrf'] = bin2hex(random_bytes(32));
                    header('Location: afirmacion.php?modo=validar&id=' . (int)$resultado['id_afirmacion']);
                    exit;
                }
            }
        }
    } catch (Throwable $e) {
        error_log('PREVERIX afirmación: ' . $e->getCode());
        if ($e instanceof PDOException && strpos($e->getMessage(), 'CONFLICTO_VERSION') !== false) {
            http_response_code(409); $errores[] = 'La afirmación cambió. Recarga el detalle y selecciona la versión actual.';
        } elseif ($e instanceof PDOException && isset($datos['fuente']) && idValido($datos['fuente']) && in_array((int)($e->errorInfo[1] ?? 0), [1452,1644], true)) {
            // Una fuente puede desaparecer después de la lectura inicial.
            try {
                $comprobar = $pdo->prepare('SELECT id_fuente FROM fuentes WHERE id_fuente = :id');
                $comprobar->execute(['id' => (int)$datos['fuente']]);
                $fuenteExiste = (bool)$comprobar->fetch();
            } catch (Throwable $comprobacion) {
                $fuenteExiste = true;
            }
            if (!$fuenteExiste) {
                $errores[] = 'El identificador de fuente ya no existe.';
                if (!registrarRechazoFuente($pdo, $modo, 'identificador de fuente inexistente')) {
                    $errores[] = 'El intento fue rechazado, pero no pudo registrarse el rechazo.';
                }
            } else {
                $errores[] = 'No se pudo completar la operación. Revisa los datos, la conexión y los permisos.';
            }
        } elseif (($e instanceof DomainException || $e instanceof RuntimeException) && !($e instanceof PDOException)) {
            $errores[] = $e->getMessage();
        } else {
            $errores[] = 'No se pudo completar la operación. Revisa los datos, la conexión y los permisos.';
        }
    }
}
$volver = ($version && in_array($version['sujeto_tipo'], ['cargo','persona','vinculo','organizacion','sede'], true)) ? 'detalle.php?tipo=' . rawurlencode($version['sujeto_tipo']) . '&id=' . (int)$version['id_sujeto_' . $version['sujeto_tipo']] : 'directorio.php';
