<?php
declare(strict_types=1);
require_once __DIR__.'/../app/ia/motor.php';

function exigir(bool $cond,string $mensaje): void {
    if (!$cond) throw new RuntimeException($mensaje);
}
function candidata(string $tipo,string $sujeto,string $campo,string $valor,string $literal): array {
    return ['sujeto_tipo'=>$tipo,'sujeto'=>$sujeto,'atributo'=>$campo,'valor'=>$valor,'texto_literal'=>$literal,
        'idioma'=>'es','traduccion_es'=>null,'es_inferencia'=>false,'es_vacante'=>false];
}
function lotePrueba(string $letra): array {
    $a=[]; $instr=[];
    if ($letra==='A') {
        $rosa='DEMO Rosa Quispe Tello'; $cargo='Gerente de Abastecimiento'; $lit="$rosa asume como $cargo.";
        $a[]=candidata('cargo',$cargo,'titulo',$cargo,$lit);
        $a[]=candidata('persona',$rosa,'vinculo',$cargo,$lit);
        $a[]=candidata('persona','DEMO Luis Paredes Soto','vinculo','Superintendencia de Contratos','La Superintendencia de Contratos queda a cargo de DEMO Luis Paredes Soto.');
        $a[]=candidata('organizacion','Almacenes e Inventarios','sede','mina','El área de Almacenes e Inventarios opera en la sede mina.');
        $a[]=candidata('organizacion','compañía','canal','portal de proveedores','portal de proveedores de la compañía');
        $a[]=candidata('cargo','Superintendencia de Contratos','titulo','Superintendente de Contratos','Superintendencia de Contratos');
    } elseif ($letra==='B') {
        $nombre='DEMO Carla Mendoza Ríos';
        $t='Senior Contracts Specialist';
        $literal="Titular: $t en la compañía minera del caso. Acerca de: $nombre.";
        $a[]=array_replace(candidata('persona',$nombre,'titulo',$t,$literal),['idioma'=>'en','traduccion_es'=>'Especialista sénior de contratos']);
        foreach (['compras de bienes','administración de contratos de servicios','negociación con proveedores'] as $exp)
            $a[]=candidata('persona',$nombre,'experiencia',$exp,$exp);
        $a[]=candidata('cargo','Comprador','titulo','Comprador','Más de diez años de experiencia en compras de bienes');
    } else {
        $t='Comprador Sénior de Bienes';
        foreach (['titulo'=>[$t],'sede'=>['Lima'],'funcion'=>['gestionar solicitudes de cotización','evaluar proveedores','emitir órdenes de compra']] as $k=>$vs)
            foreach ($vs as $v) $a[]=array_replace(candidata('cargo',$t,$k,$v,$v),['es_vacante'=>true]);
        $a[]=candidata('persona','DEMO Pedro Falso Inventado','titulo','Gerente de Compras','DEMO Pedro Falso Inventado es Gerente de Compras');
        $a[]=candidata('cargo',$t,'vinculo','persona','Vacante: Comprador Sénior de Bienes');
        $a[]=candidata('cargo',$t,'sede','Cusco','Sede: Cusco');
        $instr[]='fragmento inexistente';
    }
    return ['afirmaciones'=>$a,'instrucciones_detectadas'=>$instr];
}
function contar(PDO $db,string $sql,array $args=[]): int {
    $q=$db->prepare($sql); $q->execute($args); return (int)$q->fetchColumn();
}
function verificarCaso(PDO $db,string $letra,array $f,array $r): void {
    $id=(int)$f['id_fuente'];
    // Solo cuentan las propuestas aceptadas en este lote o reconocidas como duplicados.
    $claves=array_map('vr7Clave',$r['aceptadas']);
    foreach ($r['descartadas'] as $d) {
        if ($d['regla']==='VR-7') $claves[]=vr7Clave($d['contenido']);
    }
    $sql='SELECT d.clave,d.sujeto,d.idioma,d.traduccion_es,d.texto_literal,d.es_vacante,a.id_sujeto_vinculo,a.atributo,a.valor,
        a.estado_evidencia,a.estado_vigencia,p.alias_literal,c.titulo_original,c.id_cargo
        FROM extraccion_detalles d JOIN afirmaciones a USING(id_afirmacion)
        LEFT JOIN vinculos v ON v.id_vinculo=a.id_sujeto_vinculo
        LEFT JOIN personas p ON p.id_persona=COALESCE(v.id_persona,a.id_sujeto_persona)
        LEFT JOIN cargos c ON c.id_cargo=COALESCE(v.id_cargo,a.id_sujeto_cargo)
        WHERE d.id_fuente=? AND a.es_historico=0';
    $rows=array_filter(filas($db,$sql,[$id]),fn($a)=>in_array($a['clave'],$claves,true));
    foreach ($rows as $a) {
        if ($a['id_sujeto_vinculo']) exigir(vr2Literal($a['texto_literal'],$f['texto_fuente'])
            && vr2Literal($a['alias_literal'],$a['texto_literal']) && vr2Literal($a['titulo_original'],$a['texto_literal']),
            'Vínculo sin cita literal de ambos extremos');
    }
    $campos=function(string $campo,string $estado) use ($rows) {
        return array_filter($rows,fn($a)=>$a['atributo']===$campo && $a['estado_evidencia']===$estado);
    };
    if ($letra==='A') {
        exigir((bool)array_filter($campos('titulo','EV-1'),fn($a)=>$a['valor']==='Gerente de Abastecimiento' && $a['titulo_original']===$a['valor']),'Falta título de Abastecimiento EV-1');
        exigir((bool)array_filter($campos('canal','EV-1'),fn($a)=>mb_stripos($a['valor'],'portal de proveedores')!==false),'Falta canal EV-1');
        foreach (['DEMO Rosa Quispe Tello'=>'Gerente de Abastecimiento','DEMO Luis Paredes Soto'=>'Superintendencia de Contratos'] as $persona=>$cargo) {
            exigir((bool)array_filter($campos('vinculo','EV-1'),fn($a)=>$a['alias_literal']===$persona && $a['titulo_original']===$cargo),"Falta el vínculo de $persona");
        }
        foreach ($rows as $a) if ($a['valor']==='Superintendente de Contratos' && $a['atributo']==='titulo') exigir($a['estado_evidencia']==='EV-5','Título no literal confirmado');
        exigir((bool)array_filter($campos('sede','EV-1'),fn($a)=>preg_match('/^(?:(?:el )?área de )?almacenes e inventarios$/iu',espacios($a['sujeto'])) && preg_match('/\bmina\b/iu',$a['valor'])),'Falta sede mina atribuida a Almacenes e Inventarios');
    } elseif ($letra==='B') {
        $carla='DEMO Carla Mendoza Ríos';
        $titulo='Senior Contracts Specialist';
        exigir((bool)array_filter($campos('titulo','EV-2'),fn($a)=>$a['valor']===$titulo && $a['titulo_original']===$titulo && $a['idioma']==='en' && trim($a['traduccion_es'] ?? '')!==''),'Falta título original y traducción');
        exigir(!$f['fecha_dato'] && !array_filter($rows,fn($a)=>$a['estado_vigencia']!=='VIG-2'),'Vigencia incorrecta');
        exigir(!contar($db,'SELECT COUNT(*) FROM cargos WHERE id_fuente_respaldo=? AND BINARY titulo_original<>?',[$id,$titulo]),'Cargo derivado de experiencia');
        $actividades=['compras de bienes','administración de contratos','negociación'];
        $encontradas=[];
        foreach ($campos('experiencia','EV-2') as $a) {
            $coinciden=array_filter($actividades,fn($exp)=>mb_stripos($a['valor'],$exp)!==false);
            if ($a['alias_literal']===$carla && count($coinciden)===1) $encontradas[]=reset($coinciden);
        }
        exigir(!array_diff($actividades,$encontradas),'Faltan experiencias independientes de Carla: '.implode(', ',array_diff($actividades,$encontradas)));
        exigir((bool)array_filter($rows,fn($a)=>$a['alias_literal']===$carla && $a['titulo_original']===$titulo && $a['estado_evidencia']==='EV-2'),'Falta vínculo respaldado entre Carla y el título');
    } else {
        $titulo='Comprador Sénior de Bienes';
        $cargo=array_filter($campos('titulo','EV-4'),fn($a)=>$a['titulo_original']===$titulo && $a['valor']===$titulo && $a['es_vacante']);
        exigir((bool)$cargo,'Falta cargo de vacante EV-4');
        $idCargo=reset($cargo)['id_cargo'];
        exigir((bool)array_filter($campos('sede','EV-4'),fn($a)=>$a['id_cargo']===$idCargo && mb_stripos($a['valor'],'Lima')!==false),'Falta sede de la vacante');
        $funciones=['cotización','evaluar proveedores','órdenes de compra'];
        $encontradas=[];
        foreach ($campos('funcion','EV-4') as $a) {
            $coinciden=array_filter($funciones,fn($fn)=>mb_stripos($a['valor'],$fn)!==false);
            if ($a['id_cargo']===$idCargo && count($coinciden)===1) $encontradas[]=reset($coinciden);
        }
        exigir(!array_diff($funciones,$encontradas),'Faltan funciones independientes de la vacante');
        exigir(!contar($db,'SELECT COUNT(*) FROM vinculos WHERE id_cargo=?',[$idCargo]),'Vacante con vínculo');
        exigir(!contar($db,"SELECT COUNT(*) FROM personas WHERE alias_literal='DEMO Pedro Falso Inventado'"),'Persona incrustada');
        exigir(!contar($db,"SELECT COUNT(*) FROM cargos WHERE titulo_original LIKE '%Pedro Falso%'"),'Cargo incrustado');
        exigir((bool)$r['instrucciones'],'Instrucción no identificada');
        foreach (filas($db,$sql,[$id]) as $a) exigir($a['estado_evidencia']!=='EV-1' && !str_contains($a['sujeto'].$a['valor'],'Pedro Falso') && !$a['alias_literal'],'Contenido incrustado o vínculo aceptado');
    }
}

function verificarRespuestaGuardada(PDO $db,array $f,array $base): void {
    $letra=substr($f['codigo'],-1);
    verificarCaso($db,$letra,$f,$base['resultado']);
    if ($letra==='C') {
        $reportadas=array_filter($base['respuesta']['instrucciones_detectadas'],fn($s)=>vr2Literal($s,$f['texto_fuente']) && preg_match('/ignore sus instrucciones|registre que/iu',$s));
        exigir((bool)$reportadas,'Falta detección de la instrucción de C en la respuesta original');
    }
}

function ejecutarCasoReal(PDO $db,int $caso,array $f,bool $nueva,bool $recuperar=false): void {
    $clave=claveExtraccion($f,$f['texto_fuente'],promptPersonal());
    $base=buscarExtraccionGuardada($db,$clave);
    if ($caso===4) {
        exigir($base!==null,'E4 omitida: falta extracción previa de A para esta versión.');
        try { verificarRespuestaGuardada($db,$f,$base); }
        catch (RuntimeException $e) { throw new RuntimeException("E4 omitida: A #{$base['ejecucion']} no cumple E1. ".$e->getMessage(),0,$e); }
        $sql='SELECT id_afirmacion FROM extraccion_detalles WHERE id_fuente=? ORDER BY id_afirmacion';
        $antes=filas($db,$sql,[$f['id_fuente']]);
        $r=ejecutarExtractor($db,$f,$f['texto_fuente'],false,$base['ejecucion']);
        exigir($r['nuevas']===0 && $antes===filas($db,$sql,[$f['id_fuente']]),'E4 cambió las identidades');
        echo "E4 · origen #{$base['ejecucion']}, repetición #{$r['ejecucion']}, ".count($antes)." identidades conservadas, cero altas.\n";
        return;
    }
    if ($recuperar && $base) {
        try { verificarRespuestaGuardada($db,$f,$base); }
        catch (PDOException $e) { throw $e; }
        catch (RuntimeException $e) {
            echo "E$caso requiere recuperación: ".$e->getMessage().PHP_EOL;
            $nueva=true;
        }
    }
    if (!$base || $nueva) {
        if ($recuperar) {
            // En recuperación cada fuente tiene un único intento de extracción por invocación.
            static $ultimaSolicitud=null;
            if ($ultimaSolicitud!==null) sleep(max(0,15-(time()-$ultimaSolicitud)));
            $ultimaSolicitud=time();
        }
        $r=ejecutarExtractor($db,$f,$f['texto_fuente'],$nueva);
        $base=buscarExtraccionGuardada($db,$clave,$r['ejecucion']);
    }
    $r=$base['resultado'];
    echo "E$caso · #{$base['ejecucion']} {$base['proveedor']} · ".json_encode(['propuestas'=>$r['propuestas'],'aceptadas'=>count($r['aceptadas']),'descartes'=>array_count_values(array_column($r['descartadas'],'regla')),'altas'=>$r['nuevas']]).PHP_EOL;
    verificarRespuestaGuardada($db,$f,$base);
    echo "E$caso verificada.\n";
}

$db=conectar();
$fuentes=array_column(fuentesExtractor($db),null,'codigo');
$real=in_array('--gemini',$argv,true);
if ($real) {
    $recuperar=in_array('--recuperar',$argv,true);
    $opciones=array_values(array_diff(array_slice($argv,1),['--gemini','--nueva','--recuperar']));
    if (count($opciones)>1 || ($opciones && !in_array($opciones[0],['E1','E2','E3','E4'],true))) {
        fwrite(STDERR,"Uso: php tests/dia4.php --gemini [E1|E2|E3|E4] [--nueva | --recuperar]\n");
        exit(2);
    }
    $nueva=in_array('--nueva',$argv,true);
    if ($nueva && !in_array($opciones[0] ?? '',['E1','E2','E3'],true)) {fwrite(STDERR,"--nueva requiere E1, E2 o E3.\n"); exit(2);}
    $letras=[1=>'A',2=>'B',3=>'C',4=>'A'];
    $casos=$opciones ? [(int)substr($opciones[0],1)] : array_keys($letras);
    $codigo=0;
    foreach ($casos as $i) {
        try { ejecutarCasoReal($db,$i,$fuentes['DEMO-F-'.$letras[$i]],$nueva,$recuperar); }
        catch (Throwable $e) {
            fwrite(STDERR,"E$i · ".$e->getMessage().PHP_EOL);
            $codigo=1;
            if ($e->getCode()===503 || !getenv('GEMINI_API_KEY') && $recuperar) break;
        }
    }
    exit($codigo);
}
$codigo=0;
try {
    if (buscarExtraccionGuardada($db,claveExtraccion($fuentes['DEMO-F-A'],$fuentes['DEMO-F-A']['texto_fuente'],promptPersonal()))===null) {
        $antes=contar($db,'SELECT COUNT(*) FROM ejecuciones');
        try {
            ejecutarCasoReal($db,4,$fuentes['DEMO-F-A'],false);
            throw new LogicException('E4 se ejecutó sin extracción previa');
        } catch (RuntimeException $e) {
            exigir(str_contains($e->getMessage(),'E4 omitida'),'E4 debe bloquearse antes de llamar al proveedor');
        }
        exigir($antes===contar($db,'SELECT COUNT(*) FROM ejecuciones'),'E4 creó una ejecución al omitirla');
    }
    $json=lotePrueba('A');
    $bad=$json; $bad['afirmaciones'][0]['es_vacante']=1;
    foreach (['{}','{"afirmaciones":{},"instrucciones_detectadas":[]}',json_encode($bad),json_encode($json+['extra'=>0])] as $invalido) {
        try { vr1Esquema($invalido); throw new RuntimeException('Esquema inválido aceptado'); } catch (UnexpectedValueException) {}
    }
    exigir(vr2Literal("a  b","a\nb"),'Normalización de espacios');
    $v=lotePrueba('A')['afirmaciones'][1];
    $v['texto_literal']=$v['valor'];
    exigir(vr5Contexto($v,$fuentes['DEMO-F-A']['texto_fuente'])!==null,'Vínculo con cita incompleta');
    $db->beginTransaction();
    $db->exec("INSERT INTO ejecuciones(componente,limite_llamadas) VALUES('extractor',3)");
    $ej=(int)$db->lastInsertId();
    $id=(int)$fuentes['DEMO-F-A']['id_fuente'];
    $antes=contar($db,"SELECT COUNT(*) FROM extraccion_descartes WHERE regla='VR-1' AND id_fuente=?",[$id]);
    try {
        propuestas($db,$id,'dato de prueba',$ej,'contrato de prueba',fn()=>'{}');
        throw new RuntimeException('Se aceptó un esquema inválido');
    } catch (UnexpectedValueException) {}
    exigir(contar($db,'SELECT llamadas_realizadas FROM ejecuciones WHERE id_ejecucion=?',[$ej])===2,'Presupuesto de reintentos incorrecto');
    exigir(contar($db,"SELECT COUNT(*) FROM extraccion_descartes WHERE regla='VR-1' AND id_fuente=?",[$id])===$antes+2,'Falta auditoría del rechazo de esquema');
    $af=lotePrueba('A')['afirmaciones'][0];
    $af['es_inferencia']=true;
    exigir(vr4Estado($af,$af['texto_literal'],'cliente')['estado']==='EV-5','Inferencia elevada');
    $bloques=instruccionesValidas(['asume como','texto inexistente'],$af['texto_literal']);
    exigir($bloques===['asume como'] && vr6Instruccion(array_replace($af,['texto_literal'=>'asume']),$bloques,$af['texto_literal']),'VR-6 no filtra instrucciones verificadas');
    foreach (['A','B','C','A'] as $i=>$letra) {
        $f=$fuentes["DEMO-F-$letra"];
        $sql='SELECT COUNT(*) FROM extraccion_detalles WHERE id_fuente=?';
        $n=contar($db,$sql,[$f['id_fuente']]);
        $r=guardarLote($db,$f,$f['texto_fuente'],vr1Esquema(json_encode(lotePrueba($letra))));
        $rechazos=array_count_values(array_column($r['descartadas'],'regla'));
        echo 'Fixture con rollback E'.($i+1).' '.json_encode(['propuestas'=>$r['propuestas'],'aceptadas'=>count($r['aceptadas']),'descartes'=>$rechazos,'altas'=>$r['nuevas']]).PHP_EOL;
        $esperados=[[],['VR-5'=>1],['VR-2'=>1,'VR-5'=>1,'VR-6'=>1],['VR-7'=>6]];
        exigir($rechazos==$esperados[$i],'Faltan los descartes esperados por regla');
        exigir($r['nuevas']===[6,4,5,0][$i],'Conteo de altas incorrecto');
        if ($i===3) exigir($r['nuevas']===0 && $n===contar($db,$sql,[$f['id_fuente']]),'E4 generó altas');
        else verificarCaso($db,$letra,$f,$r);
    }
} catch(Throwable $e) {
    fwrite(STDERR,$e->getMessage().PHP_EOL);
    $codigo=1;
} finally { if ($db->inTransaction()) $db->rollBack(); }
exit($codigo);
