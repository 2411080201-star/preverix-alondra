<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../soporte.php';


require_once __DIR__.'/../repositories/expediente.php';
$matrizD0=$conteos=$hitos=[];
$campos = [
    'cliente_objetivo' => 'Cliente objetivo',
    'pais' => 'País',
    'sector' => 'Sector',
    'descripcion_oferta' => 'Oferta del proveedor',
    'areas_interes' => 'Áreas de interés',
    'ruta_activa' => 'Ruta activa',
    'objetivo_r00' => 'Objetivo R00',
    'objetivo_r01' => 'Objetivo R01',
    'idiomas' => 'Idiomas',
];
$obligatorios = ['cliente_objetivo', 'pais', 'sector', 'descripcion_oferta', 'ruta_activa', 'objetivo_r00', 'objetivo_r01'];
$limites = ['cliente_objetivo' => 255, 'pais' => 100, 'sector' => 100];
$errores = [];
$mensaje = $_SESSION['mensaje'] ?? null;
unset($_SESSION['mensaje']);
$_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(32));
$datos = [];
$expediente = null;
$historial = [];
$indicadores = [];
$conexion = null;

try {
    $conexion = conectar();
    $expediente = $conexion->query('SELECT * FROM expedientes WHERE id_expediente = 1')->fetch() ?: null;
    $datos = $expediente ?: [
        'cliente_objetivo' => 'Minera Las Bambas',
        'pais' => 'Perú',
        'sector' => 'Minería',
        'descripcion_oferta' => 'Rejillas, plataformas y tuberías FRP/PRFV',
        'areas_interes' => 'Logística, compras, abastecimiento, contratos, materiales y almacenes',
        'ruta_activa' => 'R00',
        'objetivo_r00' => 'Identificar un cargo o canal pertinente respaldado por evidencia',
        'objetivo_r01' => 'Recibir la primera solicitud de cotización por vía oficial',
        'idiomas' => 'Español e inglés',
    ];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verificarFormulario($_POST);
        foreach ($campos as $clave => $etiqueta) {
            $datos[$clave] = isset($_POST[$clave]) && is_string($_POST[$clave]) ? trim($_POST[$clave]) : '';
        }
        $motivo = isset($_POST['motivo']) && is_string($_POST['motivo']) ? trim($_POST['motivo']) : '';
        foreach ($obligatorios as $clave) {
            if ($datos[$clave] === '') {
                $errores[] = 'Completa el campo ' . $campos[$clave] . '.';
            }
        }
        foreach ($limites as $clave => $limite) {
            if (mb_strlen($datos[$clave], 'UTF-8') > $limite) {
                $errores[] = $campos[$clave] . ' supera los ' . $limite . ' caracteres.';
            }
        }
        if (!in_array($datos['ruta_activa'], ['R00', 'R01'], true)) {
            $errores[] = 'Selecciona una ruta válida.';
        }
        if ($datos['ruta_activa']==='R01' && empty($expediente['timestamp_r00_alcanzado'])) $errores[]='Primero se requiere el hito R00 respaldado.';
        if ($expediente && ($motivo === '' || mb_strlen($motivo, 'UTF-8') > 500)) {
            $errores[] = 'Indica un motivo de modificación de hasta 500 caracteres.';
        }
        if (!$errores) {
            $version = is_string($_POST['version'] ?? null) ? $_POST['version'] : '';
            $texto=guardarFicha($conexion,$datos,$campos,$obligatorios,$motivo,$version,$expediente!==null);
            $_SESSION['mensaje'] = $texto;
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
            exit;
        }
    }
    if ($expediente) {
        $conteos=resumenHitos($conexion);
        $hitos=filas($conexion,'SELECT * FROM hitos WHERE id_expediente=1 ORDER BY id_hito');
        foreach (filas($conexion,'SELECT * FROM celdas_matriz WHERE id_expediente=1') as $celda) $matrizD0[$celda['familia_funcional']][$celda['nivel_jerarquico']]=$celda;
        $indicadores = $conexion->query("SELECT (SELECT COUNT(*) FROM fuentes) AS fuentes, (SELECT COUNT(*) FROM afirmaciones WHERE es_historico=0) AS afirmaciones, (SELECT COUNT(*) FROM cargos) AS cargos, (SELECT COUNT(*) FROM celdas_matriz WHERE id_expediente=1 AND estado_investigacion='cubierta') AS celdas")->fetch();
        $consulta = $conexion->prepare('SELECT fecha_cambio, motivo, cambios FROM historial_ficha WHERE id_expediente = :id ORDER BY id_cambio DESC LIMIT 10');
        $consulta->execute(['id' => 1]);
        $historial = $consulta->fetchAll();
    }
} catch (Throwable $error) {
    if ($conexion && $conexion->inTransaction()) {
        $conexion->rollBack();
    }
    $errores[] = ($error instanceof RuntimeException || $error instanceof DomainException) && !($error instanceof PDOException)
        ? $error->getMessage()
        : 'No se pudo completar la operación. Revisa la conexión y los permisos de la aplicación.';
    error_log('PREVERIX: ' . $error->getCode());
}

$version = $expediente ? hash('sha256', json_encode($expediente, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)) : '';
$etiquetas = ['fuentes' => 'Fuentes registradas', 'afirmaciones' => 'Afirmaciones activas', 'cargos' => 'Cargos registrados', 'celdas' => 'Celdas cubiertas'];
