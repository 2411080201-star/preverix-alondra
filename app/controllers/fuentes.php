<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../soporte.php';
require_once __DIR__.'/../repositories/fuentes.php';

function urlSegura(string $valor): ?string
{
    if (filter_var($valor, FILTER_VALIDATE_URL) === false) return null;
    $partes = parse_url($valor);
    if (!$partes || !isset($partes['scheme'], $partes['host']) || isset($partes['user']) || isset($partes['pass'])) return null;
    return in_array(strtolower($partes['scheme']), ['http', 'https'], true) ? $valor : null;
}

$_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(32));
$mensaje = $_SESSION['fuentes_mensaje'] ?? null;
unset($_SESSION['fuentes_mensaje']);
$campos = ['referencia','autor','seccion','procedencia','fecha_consulta','fecha_dato','origen','codigo_demo','tipo_extractor'];
$datos = array_fill_keys($campos, '');
$datos += ['publica'=>'0','oficial'=>'0','simulada'=>'0'];
$errores = [];
$fuentes = [];
$pdo = null;
$busqueda = $_GET['q'] ?? '';
$filtro = $_GET['tipo'] ?? '';
if (!is_string($busqueda) || mb_strlen($busqueda, 'UTF-8') > 255 || !is_string($filtro) || !in_array($filtro, ['', 'oficial', 'publica', 'simulada'], true)) {
    $errores[] = 'Los filtros recibidos no son válidos.';
    $busqueda = '';
    $filtro = '';
}
$busqueda = trim($busqueda);
try {
    $pdo = conectar();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verificarFormulario($_POST);
        foreach ($campos as $campo) {
            $datos[$campo] = isset($_POST[$campo]) && is_string($_POST[$campo]) ? trim($_POST[$campo]) : '';
        }
        foreach (['publica','oficial','simulada'] as $campo) {
            $valor = $_POST[$campo] ?? '0';
            if (!is_string($valor) || !in_array($valor, ['0','1'], true)) {
                $errores[] = 'La clasificación de la fuente no es válida.';
            } else {
                $datos[$campo] = $valor;
            }
        }
        if ($datos['referencia'] === '') $errores[] = 'La referencia documental es obligatoria.';
        if ($datos['procedencia'] === '' || mb_strlen($datos['procedencia'], 'UTF-8') > 255) $errores[] = 'Indica la procedencia con un máximo de 255 caracteres.';
        foreach (['autor'=>'El autor','seccion'=>'La sección'] as $campo=>$etiqueta) {
            if (mb_strlen($datos[$campo], 'UTF-8') > 255) $errores[] = $etiqueta . ' admite hasta 255 caracteres.';
        }
        if (!fechaValida($datos['fecha_consulta'])) $errores[] = 'La fecha de consulta es obligatoria y debe ser válida.';
        if ($datos['fecha_dato'] !== '' && !fechaValida($datos['fecha_dato'])) $errores[] = 'La fecha del dato debe ser válida.';
        if ($datos['simulada'] === '1') {
            if (!preg_match('/^DEMO-\S.{0,34}$/u', $datos['codigo_demo']) || mb_strlen($datos['codigo_demo'], 'UTF-8') > 40) $errores[] = 'La fuente simulada requiere un código DEMO- con un identificador de hasta 35 caracteres.';
            if ($datos['oficial'] === '1') $errores[] = 'Una fuente simulada no puede ser oficial del cliente.';
        } elseif ($datos['codigo_demo'] !== '') {
            $errores[] = 'El código DEMO- corresponde a fuentes simuladas.';
        }
        if ($datos['oficial'] === '1' && $datos['publica'] !== '1') $errores[] = 'Una fuente oficial del cliente debe ser pública.';
        if ($datos['oficial']==='1' && (!urlSegura($datos['referencia']) || !preg_match('~^https://(?:[a-z0-9-]+\\.)*lasbambas\\.com(?:/|$)~i',$datos['referencia']))) $errores[]='Comprueba la URL pública oficial del cliente.';
        if ($datos['origen'] !== '') {
            if (!preg_match('/^[1-9][0-9]{0,9}$/D', $datos['origen']) || (float)$datos['origen'] > 4294967295) {
                $errores[] = 'Selecciona una publicación de origen válida.';
            } else {
                $q = $pdo->prepare('SELECT es_simulada FROM fuentes WHERE id_fuente = :id');
                $q->execute(['id'=>(int)$datos['origen']]);
                $origen=$q->fetch();
                if (!$origen) $errores[]='La publicación de origen no existe.';
                elseif ($origen['es_simulada'] && $datos['simulada']!=='1') $errores[]='El origen simulado debe conservar su clasificación.';
            }
        }
        if (!in_array($datos['tipo_extractor'],['','profesional','tercero'],true)) $errores[]='Tipo de fuente no válido.';
        if (!$errores) {
            guardarFuente($pdo,$datos);
            $_SESSION['fuentes_mensaje'] = 'La fuente se registró correctamente.';
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            header('Location: fuentes.php');
            exit;
        }
    }
    $fuentes=buscarFuentes($pdo,$busqueda,$filtro);
} catch (Throwable $e) {
    error_log('PREVERIX fuentes: ' . $e->getCode());
    if ($e instanceof PDOException && ($e->errorInfo[1] ?? null) == 1062) {
        $errores[] = 'Ya existe una fuente con ese código DEMO-.';
    } elseif (($e instanceof RuntimeException || $e instanceof DomainException) && !($e instanceof PDOException)) {
        $errores[] = $e->getMessage();
    } else {
        $errores[] = 'No se pudo completar la operación. Revisa la conexión y los permisos de fuentes.';
    }
}
