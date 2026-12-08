<?php
declare(strict_types=1);
require_once __DIR__ . '/../soporte.php';

function enlaceSeguro(?string $url): ?string
{
    if (!$url || filter_var($url, FILTER_VALIDATE_URL) === false) return null;
    $partes = parse_url($url);
    if (!$partes || !isset($partes['scheme'], $partes['host']) || isset($partes['user']) || isset($partes['pass'])) return null;
    return in_array(strtolower($partes['scheme']), ['http', 'https'], true) ? $url : null;
}
require_once __DIR__.'/../views/fuente.php';
$estados = ['EV-1'=>'Confirmado por el cliente', 'EV-2'=>'Declarado por el profesional', 'EV-3'=>'Corroborado por fuentes independientes', 'EV-4'=>'Reportado por tercero', 'EV-5'=>'Sugerido por PREVERIX', 'EV-6'=>'Pendiente o en conflicto', 'EV-7'=>'Validado por el usuario'];
$vigencias = ['VIG-1'=>'Vigente con evidencia','VIG-2'=>'Vigencia pendiente','VIG-3'=>'Histórico'];
$tipo = $_GET['tipo'] ?? '';
$idTexto = $_GET['id'] ?? '';
$entidad = null;
$grupos = [];
$fuentes = [];
$atestaciones = [];
$error = null;
if (!is_string($tipo) || !in_array($tipo, ['cargo','persona','vinculo','organizacion','sede'], true) || !is_string($idTexto) || !preg_match('/^[1-9][0-9]{0,9}$/D', $idTexto) || (float) $idTexto > 4294967295) {
    http_response_code(400);
    $error = 'El identificador o tipo de registro no es válido.';
} else {
    try {
        $pdo = conectar();
        $id = (int) $idTexto;
        $consultas = ['cargo'=>'SELECT * FROM cargos WHERE id_cargo=:id','persona'=>'SELECT *,COALESCE(alias_literal,nombre) AS nombre FROM personas WHERE id_persona=:id',
            'vinculo'=>"SELECT v.*, CONCAT(COALESCE(p.alias_literal,p.nombre),' → ',COALESCE(c.titulo_original,'Sin cargo conocido')) AS nombre FROM vinculos v JOIN personas p ON p.id_persona=v.id_persona LEFT JOIN cargos c ON c.id_cargo=v.id_cargo WHERE v.id_vinculo=:id",
            'organizacion'=>'SELECT razon_social AS nombre FROM organizaciones WHERE id_organizacion=:id',
            'sede'=>'SELECT *,denominacion AS nombre FROM sedes WHERE id_sede=:id'];
        $consulta=$pdo->prepare($consultas[$tipo]);
        $consulta->execute(['id'=>$id]);
        $entidad = $consulta->fetch() ?: null;
        if (!$entidad) {
            http_response_code(404);
            $error = 'No se encontró el registro solicitado.';
        } else {
            $columna='id_sujeto_'.$tipo;
            $titulares=$tipo==='cargo' ? filas($pdo,'SELECT COALESCE(p.alias_literal,p.nombre) AS nombre,p.id_persona FROM vinculos v JOIN personas p ON p.id_persona=v.id_persona WHERE v.id_cargo=?',[$id]) : [];
            $respaldo=empty($entidad['id_fuente_respaldo']) ? null : (filas($pdo,'SELECT * FROM fuentes WHERE id_fuente=?',[$entidad['id_fuente_respaldo']])[0] ?? null);
            $consulta = $pdo->prepare("SELECT a.*,d.sujeto,d.texto_literal,d.idioma,d.traduccion_es FROM afirmaciones a LEFT JOIN extraccion_detalles d USING(id_afirmacion) LEFT JOIN vinculos v ON v.id_vinculo=a.id_sujeto_vinculo WHERE (a.sujeto_tipo = :tipo AND a.$columna = :id) OR (d.id_afirmacion IS NOT NULL AND ".($tipo==='persona'?'v.id_persona':($tipo==='cargo'?'v.id_cargo':'NULL'))."=:relacionado) ORDER BY id_afirmacion_raiz, version DESC");
            $consulta->execute(['tipo'=>$tipo,'id'=>$id,'relacionado'=>$id]);
            foreach ($consulta->fetchAll() as $fila) {
                $grupos[$fila['id_afirmacion_raiz']][] = $fila;
            }
            $fuentePrincipal = $pdo->prepare('SELECT * FROM fuentes WHERE id_fuente=:id');
            $fuentesAdicionales = $pdo->prepare('SELECT f.*, af.rol FROM afirmacion_fuentes af JOIN fuentes f ON f.id_fuente=af.id_fuente WHERE af.id_afirmacion=:id AND f.id_fuente<>:principal ORDER BY f.id_fuente');
            $validaciones = $pdo->prepare('SELECT usuario_id, motivo, timestamp_validacion, estado_vigencia_resultante FROM validaciones_usuario WHERE id_afirmacion=:id ORDER BY timestamp_validacion DESC, id_validacion DESC');
            foreach ($grupos as $versiones) {
                foreach ($versiones as $version) {
                    $fuentePrincipal->execute(['id'=>$version['id_fuente_principal']]);
                    $principal = $fuentePrincipal->fetch();
                    $fuentesAdicionales->execute(['id'=>$version['id_afirmacion'],'principal'=>$version['id_fuente_principal']]);
                    $fuentes[$version['id_afirmacion']] = ['principal'=>$principal, 'adicionales'=>$fuentesAdicionales->fetchAll()];
                    $validaciones->execute(['id'=>$version['id_afirmacion']]);
                    $atestaciones[$version['id_afirmacion']] = $validaciones->fetchAll();
                }
            }
        }
    } catch (Throwable $e) {
        error_log('PREVERIX detalle: ' . $e->getCode());
        http_response_code(500);
        $error = 'No se pudo consultar el detalle. Revisa la conexión y los permisos de lectura.';
    }
}
$nombre = $entidad ? ($tipo === 'cargo' ? $entidad['titulo_original'] : $entidad['nombre']) : 'Detalle de evidencia';
$autoridad = [];
foreach ($grupos as $versiones) {
    foreach ($versiones as $v) {
        $f = $fuentes[$v['id_afirmacion']]['principal'] ?? null;
        if (!$v['es_historico'] && $v['atributo'] === 'autoridad_compra' && in_array($v['estado_evidencia_original'], ['EV-1','EV-2','EV-3','EV-4'], true) && $f && !$f['es_simulada'] && $f['es_publica'] && $f['es_oficial_cliente']) {
            $autoridad[] = $v;
        }
    }
}
