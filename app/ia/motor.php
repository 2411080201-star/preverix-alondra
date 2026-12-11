<?php
declare(strict_types=1);
require_once __DIR__.'/extractor.php';
require_once __DIR__.'/../soporte.php';

function cargoExtraido(PDO $db,array $f,string $titulo,array $a,bool $vacante): int {
    if (mb_strlen($titulo)>255 || mb_strlen($a['traduccion_es'] ?? '')>255) throw new DomainException('El título supera el límite del directorio.');
    $sim=(int)$f['es_simulada'];
    $idFuente=$f['id_fuente'];
    $org=$f['id_org'];
    $codigo=$sim ? 'DEMO-C-'.substr(hash('sha256',"$org|$titulo|".($vacante?$idFuente:'actual')),0,28) : null;
    $filas=filas($db,'SELECT id_cargo FROM cargos WHERE id_organizacion=? AND BINARY titulo_original=BINARY ? AND es_simulado=? AND (codigo_demo <=> ?) AND (?=0 OR id_fuente_respaldo=?) ORDER BY id_cargo LIMIT 1',[$org,$titulo,$sim,$codigo,$vacante,$idFuente]);
    if ($filas) return (int)$filas[0]['id_cargo'];
    if (!$sim && !($f['es_oficial_cliente'] && $f['es_publica'])) throw new DomainException('El alta de cargo real requiere publicación oficial pública.');
    $db->prepare('INSERT INTO cargos(id_organizacion,titulo_original,idioma,traduccion_es,es_simulado,codigo_demo,id_fuente_respaldo) VALUES(?,?,?,?,?,?,?)')
        ->execute([$org,$titulo,$a['idioma'],$a['atributo']==='titulo'?$a['traduccion_es']:null,$sim,$codigo,$idFuente]);
    return (int)$db->lastInsertId();
}
function personaExtraida(PDO $db,array $f,string $nombre,string $texto): int {
    $codigo = preg_match('/^DEMO-P-[0-9]+$/D', $nombre) && strlen($nombre)<=40;
    $literal = $codigo ? preg_match('/(?<![\w-])'.preg_quote($nombre,'/').'(?![\w-])/u',$texto) : vr2Literal($nombre,$texto);
    if (!$f['es_simulada'] || (!$codigo && !str_starts_with($nombre,'DEMO ')) || !$literal || mb_strlen($nombre)>255)
        throw new DomainException('INV-8 requiere una identidad simulada DEMO explícita.');
    $campo=$codigo ? 'id_demo' : 'alias_literal';
    $fila=filas($db,"SELECT id_persona FROM personas WHERE $campo=?",[$nombre]);
    if ($fila) return (int)$fila[0]['id_persona'];
    $n=1+(int)$db->query('SELECT MAX(CAST(SUBSTR(nombre,-3) AS UNSIGNED)) FROM personas')->fetchColumn();
    if ($n>999) throw new DomainException('Catálogo de nombres simulados completo.');
    $db->prepare('INSERT INTO personas(id_demo,nombre,alias_literal) VALUES(?,?,?)')->execute([
        $codigo ? $nombre : 'DEMO-P-'.substr(hash('sha256',$nombre),0,28),sprintf('Persona Simulada %03d',$n),$codigo ? null : $nombre]);
    return (int)$db->lastInsertId();
}
function sujetoExtraido(PDO $db,array $f,array $a,string $texto): array {
    $tipo=$a['sujeto_tipo'];
    $campo=$a['atributo'];
    $vacante=$a['es_vacante'] || preg_match('/^\s*Vacante\s*:/iu',$texto);
    if (in_array($campo,['experiencia','cargo_anterior','posible_rol_compras'],true)) return ['persona',personaExtraida($db,$f,$a['sujeto'],$texto)];
    if ($campo==='vinculo' || ($tipo==='persona' && $campo==='titulo' && $a['estado']!=='EV-5')) {
        $nombre=$tipo==='cargo'?$a['valor']:$a['sujeto'];
        $titulo=$tipo==='cargo'?$a['sujeto']:$a['valor'];
        if ($a['estado']==='EV-5' || !vr2Literal($titulo,$texto)) {
            // Se conserva como propuesta sobre la persona, sin materializar una titularidad.
            return ['persona',personaExtraida($db,$f,$nombre,$texto)];
        }
        $p=personaExtraida($db,$f,$nombre,$texto);
        $c=cargoExtraido($db,$f,$titulo,$a,false);
        $fila=filas($db,'SELECT id_vinculo FROM vinculos WHERE id_persona=? AND id_cargo=? AND fecha_fin IS NULL',[$p,$c]);
        if ($fila) return ['vinculo',(int)$fila[0]['id_vinculo']];
        $db->prepare('INSERT INTO vinculos(id_persona,id_cargo,id_organizacion,codigo_demo) VALUES(?,?,?,?)')
           ->execute([$p,$c,$f['id_org'],'DEMO-V-'.substr(hash('sha256',"$p/$c"),0,28)]);
        return ['vinculo',(int)$db->lastInsertId()];
    }
    if ($campo==='titulo' || $tipo==='cargo' || $vacante) {
        $titulo=$campo==='titulo'?$a['valor']:$a['sujeto'];
        if ($vacante && $campo!=='titulo' && preg_match('/^\s*Vacante\s*:\s*([^.!?\r\n]+)/iu',$texto,$m)) {
            $titulo=trim($m[1]);
        }
        return ['cargo',cargoExtraido($db,$f,$titulo,$a,(bool)$vacante)];
    }
    if ($tipo==='persona') return ['persona',personaExtraida($db,$f,$a['sujeto'],$texto)];
    return ['organizacion',$f['id_org']];
}

function guardarLote(PDO $db,array $f,string $texto,array $json): array {
    $id=(int)$f['id_fuente'];
    // El expediente único serializa la resolución de identidades y el índice único protege VR-7.
    if (!$db->query('SELECT id_expediente FROM expedientes WHERE id_expediente=1 FOR UPDATE')->fetchColumn()) {
        throw new DomainException('Registra la ficha del expediente antes de extraer.');
    }
    $f['id_org']=$db->query('SELECT id_organizacion FROM organizaciones ORDER BY id_organizacion LIMIT 1')->fetchColumn();
    $instrucciones=instruccionesValidas($json['instrucciones_detectadas'],$texto);
    $descartadas=$aceptadas=[];
    $nuevas=0;
    foreach ($json['instrucciones_detectadas'] as $i) if (!vr2Literal($i,$texto))
        vr8Descartar($db,$id,$i,'VR-6','Fragmento de instrucción ausente de la fuente.');
    // Registrar primero títulos para preservar idioma y traducción en cargos vinculados.
    $lista=$json['afirmaciones'];
    usort($lista,fn($a,$b)=>($b['atributo']==='titulo')<=>($a['atributo']==='titulo'));
    foreach ($lista as $a) {
        if (vr9ContieneContacto($a)) {
            $descartadas[]=vr8Descartar($db,$id,['atributo'=>$a['atributo']],'VR-9','Correo electrónico o celular en la afirmación.');
            continue;
        }
        $regla=null;
        if (!vr2Literal($a['texto_literal'],$texto)) { $regla='VR-2'; $motivo='El fragmento no figura en la fuente.'; }
        elseif (vr6Instruccion($a,$instrucciones,$texto)) { $regla='VR-6'; $motivo='La afirmación procede de una instrucción incrustada.'; }
        else {
            $contextualizada = contextualizarAntecedenteOSugerencia($a,$texto);
            if ($contextualizada !== $a && vr9ContieneContacto($contextualizada)) {
                $descartadas[]=vr8Descartar($db,$id,['atributo'=>$contextualizada['atributo']],'VR-9','Correo electrónico o celular en la afirmación.');
                continue;
            }
            $a = $contextualizada;
            if ($motivo=vr5Contexto($a,$texto)) $regla='VR-5';
        }
        if ($regla) { $descartadas[]=vr8Descartar($db,$id,$a,$regla,$motivo); continue; }
        $a+=vr4Estado($a,$texto,$f['tipo']);
        $clave=vr7Clave($a);
        $previa=filas($db,'SELECT id_afirmacion FROM extraccion_detalles WHERE id_fuente=? AND clave=?',[$id,$clave]);
        if ($previa) {
            $descartadas[]=vr8Descartar($db,$id,$a,'VR-7','Ya existe la afirmación #'.$previa[0]['id_afirmacion']);
            continue;
        }
        $db->exec('SAVEPOINT candidata');
        try {
            if (mb_strlen($a['sujeto'])>255) throw new DomainException('Sujeto demasiado largo para el directorio.');
            [$tipo,$sujeto]=sujetoExtraido($db,$f,$a,$texto);
        } catch (DomainException $e) {
            $db->exec('ROLLBACK TO SAVEPOINT candidata');
            $descartadas[]=vr8Descartar($db,$id,$a,'VR-5',$e->getMessage());
            continue;
        }
        $q=$db->prepare('CALL insertar_extraida(?,?,?,?,?,?,?,?,?,?,?,?)');
        $q->execute([$tipo,$sujeto,$id,$a['atributo'],$a['valor'],$a['estado'],$clave,$a['sujeto'],$a['texto_literal'],$a['idioma'],$a['traduccion_es'],(int)$a['es_vacante']]);
        $q->closeCursor();
        $aceptadas[]=$a;
        $nuevas++;
    }
    return ['propuestas'=>count($lista)]+compact('aceptadas','descartadas','nuevas','instrucciones');
}
function fuentesExtractor(PDO $db): array {
    return $db->query("SELECT f.*,COALESCE(f.codigo_demo,CONCAT('F-',f.id_fuente)) codigo,
        COALESCE(f.tipo_extractor,IF(f.es_oficial_cliente=1,'cliente','tercero')) tipo
        FROM fuentes f WHERE NOT EXISTS(SELECT 1 FROM fuentes rev WHERE rev.revision_de=f.id_fuente)
        ORDER BY f.codigo_demo DESC,f.id_fuente")->fetchAll();
}
function buscarExtraccionGuardada(PDO $db,string $clave,?int $id=null): ?array {
    $sql="SELECT id_ejecucion,resultado_parcial FROM ejecuciones WHERE componente='extractor'
        AND estado='completado' AND llamadas_realizadas>0 AND JSON_VALUE(resultado_parcial,'$.clave')=?";
    $params=[$clave];
    if ($id!==null) {
        $sql.=' AND id_ejecucion=?';
        $params[]=$id;
    }
    $fila=filas($db,$sql.' ORDER BY id_ejecucion DESC LIMIT 1',$params)[0] ?? null;
    if (!$fila) return null;
    return json_decode($fila['resultado_parcial'],true,flags:JSON_THROW_ON_ERROR)+['ejecucion'=>(int)$fila['id_ejecucion']];
}
function claveExtraccion(array $f,string $texto,string $prompt): string {
    return hash('sha256',$f['id_fuente']."\0".$texto."\0".$prompt);
}
function ejecutarExtractor(PDO $db,array $f,string $texto,bool $nueva=false,?int $repetir=null,bool $unaLlamada=false): array {
    if (!trim($texto) || strlen($texto)>60000 || !mb_check_encoding($texto,'UTF-8')) throw new DomainException('Introduce texto UTF-8 de hasta 60000 bytes.');
    if ($f['texto_fuente']!==null && $texto!==$f['texto_fuente']) throw new DomainException('El texto registrado de esta fuente debe conservarse íntegro.');
    $prompt=promptPersonal();
    $clave=claveExtraccion($f,$texto,$prompt);
    $anterior=$nueva ? null : buscarExtraccionGuardada($db,$clave,$repetir);
    if ($repetir!==null && !$anterior) throw new DomainException('La ejecución seleccionada no corresponde a esta fuente, texto y prompt.');
    if (!$anterior && !getenv('GEMINI_API_KEY')) throw new DomainException('Falta GEMINI_API_KEY en este proceso.');
    $inicio=['clave'=>$clave,'fuente'=>$f['codigo'],'version'=>getenv('EXTRACTOR_VERSION') ?: '1'];
    $limite=$unaLlamada ? 1 : 3;
    $db->prepare("INSERT INTO ejecuciones(componente,limite_llamadas,resultado_parcial) VALUES('extractor',?,?)")->execute([$limite,json_encode($inicio,JSON_THROW_ON_ERROR)]);
    $ej=(int)$db->lastInsertId();
    try {
        if ($anterior) {
            $json=vr1Esquema(json_encode($anterior['respuesta'],JSON_THROW_ON_ERROR)); $proveedor=$anterior['proveedor'];
            $original=$anterior['respuesta_original'] ?? null;
        } else { [$json,$proveedor,$original]=propuestas($db,(int)$f['id_fuente'],$texto,$ej,$prompt,limite:$limite); }
        $db->beginTransaction();
        $resultado=guardarLote($db,$f,$texto,$json);
        $registro=['clave'=>$clave,'fuente'=>$f['codigo'],'version'=>getenv('EXTRACTOR_VERSION') ?: '1','proveedor'=>$proveedor,
            'texto_fuente'=>$texto,'reutilizada'=>(bool)$anterior,'ejecucion_origen'=>$anterior['ejecucion'] ?? null,'respuesta'=>$json,'respuesta_original'=>$original,'resultado'=>$resultado];
        $db->prepare("UPDATE ejecuciones SET estado='completado',resultado_parcial=? WHERE id_ejecucion=?")->execute([json_encode($registro,JSON_THROW_ON_ERROR),$ej]);
        $db->commit();
        return $resultado+['ejecucion'=>$ej,'proveedor'=>$proveedor];
    } catch (Throwable $e) {
        if ($db->inTransaction()) $db->rollBack();
        $db->prepare("UPDATE ejecuciones SET estado='fallido',motivo_interrupcion=? WHERE id_ejecucion=?")->execute([$e instanceof PDOException?'Error de persistencia':$e->getMessage(),$ej]);
        throw $e;
    }
}
