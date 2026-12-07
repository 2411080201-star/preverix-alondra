<?php
declare(strict_types=1);
session_start();
require_once __DIR__.'/../soporte.php';
require_once __DIR__.'/../repositories/fuentes.php';
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$error=null;
$versiones=$fuentes=[];
try {
    $pdo=conectar();
    if ($_SERVER['REQUEST_METHOD']==='POST') {
        verificarFormulario($_POST);
        $op=$_POST['operacion'] ?? '';
        $id=$_POST['id'] ?? '';
        $motivo=$_POST['motivo'] ?? '';
        if (!idValido($id) || !is_string($motivo) || trim($motivo)==='' || mb_strlen($motivo)>500) throw new DomainException('Selecciona un registro y explica el motivo (hasta 500 caracteres).');
        if ($op==='fecha') {
            $fecha=$_POST['fecha'] ?? ''; $consulta=$_POST['consulta'] ?? '';
            if (!is_string($fecha) || !is_string($consulta) || ($fecha!=='' && !fechaValida($fecha)) || !fechaValida($consulta)) throw new DomainException('Revisa las fechas. La consulta es obligatoria.');
            $q=$pdo->prepare('CALL revisar_fecha_fuente(?,?,?,?)');
            $q->execute([$id,$fecha===''?null:$fecha,$consulta,$motivo]);
        } else {
            $sql=['vigencia'=>'CALL confirmar_vigencia(?,?)','pertinencia'=>'CALL justificar_pertinencia(?,?)'];
            if (!isset($sql[$op])) throw new DomainException('Operación no válida.');
            $q=$pdo->prepare($sql[$op]);
            $q->execute([$id,$motivo]);
        }
        $q->closeCursor();
        $_SESSION['revision_ok']='Revisión registrada.';
        header('Location: revision.php',true,303); exit;
    }
    $versiones=filas($pdo,'SELECT a.*,f.es_simulada, f.url_referencia,f.fecha_dato FROM afirmaciones a JOIN fuentes f ON f.id_fuente=a.id_fuente_principal WHERE es_historico=0 ORDER BY id_afirmacion');
    $fuentes=fuentesSeleccionables($pdo);
} catch (DomainException $e) { $error=$e->getMessage(); }
catch (PDOException $e) {
    $error=$e->getCode()==='45000' ? ($e->errorInfo[2] ?? 'Revisa el respaldo de la evidencia.') : 'No se pudo completar la revisión. Comprueba la migración, los permisos y la versión seleccionada.';
} catch (Throwable $e) { $error='No se pudo consultar la evidencia.'; }
