<?php
declare(strict_types=1);
// Exclusivo de la instancia temporal creada por dia3.ps1.
if (PHP_SAPI !== 'cli') exit(1);
$base = (string)getenv('PREVERIX_QA_DIR');
$port = (int)getenv('PREVERIX_QA_PORT');
if (!preg_match('/^preverix-qa-[a-f0-9]{32}$/D', basename($base)) || !$port || $port===3306) exit(2);
$repo=dirname(__DIR__);
function db(bool $admin=true): PDO {
    global $port,$base;
    $p=new PDO("mysql:host=127.0.0.1;port=$port;charset=utf8mb4",$admin?'root':'preverix_app',
        getenv($admin?'PREVERIX_QA_SECRET':'PREVERIX_QA_APP'),[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
    $actual=realpath($p->query('SELECT @@datadir')->fetchColumn());
    if (!$actual || strcasecmp($actual,(string)realpath($base.'/data'))!==0) throw new LogicException('Directorio de MariaDB ajeno a QA.');
    $p->exec("SET time_zone='+00:00'");
    return $p;
}
function importar(PDO $p,string $archivo): void {
    $delim=';'; $sql='';
    foreach(file($archivo) as $linea) {
        $s=trim($linea);
        if ($s==='' || str_starts_with($s,'--')) continue;
        if (str_starts_with($s,'DELIMITER ')) { $delim=substr($s,10); continue; }
        $sql.=$linea;
        if (str_ends_with($s,$delim)) {
            // Las rutinas de la semilla retornan conjuntos adicionales en MariaDB/mysqlnd.
            $p->setAttribute(PDO::ATTR_EMULATE_PREPARES,true);
            $q=$p->query(substr(rtrim($sql),0,-strlen($delim)));
            do { if ($q->columnCount()) $q->fetchAll(); } while ($q->nextRowset());
            $q->closeCursor();
            $p->setAttribute(PDO::ATTR_EMULATE_PREPARES,false);
            $sql='';
        }
    }
    if (trim($sql)!=='') throw new RuntimeException('SQL incompleto.');
}
function check(bool $ok,string $caso): void {
    if (!$ok) throw new RuntimeException('FALLÓ '.$caso);
    echo "OK $caso\n";
}
function n(PDO $p,string $sql): int {return (int)$p->query($sql)->fetchColumn();}
function falla(callable $prueba,array $codigos): bool {
    try {$prueba();} catch(PDOException $e) {return in_array((int)$e->errorInfo[1],$codigos,true);}
    return false;
}
function http(string $ruta, ?array $datos=null): array {
    global $base;
    $c=curl_init('http://127.0.0.1:'.getenv('PREVERIX_QA_HTTP').'/'.$ruta);
    curl_setopt_array($c,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_TIMEOUT=>15,
        CURLOPT_COOKIEJAR=>$base.'/cookies',CURLOPT_COOKIEFILE=>$base.'/cookies']);
    if ($datos!==null) curl_setopt($c,CURLOPT_POSTFIELDS,http_build_query($datos));
    $html=curl_exec($c); $status=curl_getinfo($c,CURLINFO_HTTP_CODE);
    curl_close($c);
    if ($html===false) throw new RuntimeException('Servidor HTTP de prueba inaccesible.');
    return [$status,$html];
}
function campo(string $html,string $campo): string {
    if (!preg_match('/name="'.preg_quote($campo,'/').'" value="([^"]+)"/',$html,$m)) throw new RuntimeException('Falta campo '.$campo);
    return html_entity_decode($m[1]);
}
function post(string $ruta,array $datos): array {
    [, $html]=http($ruta);
    return http($ruta,['csrf'=>campo($html,'csrf')]+$datos);
}
function worker(string $accion,int $id=0): array {
    $pipes=[];
    $proc=proc_open([PHP_BINARY,__FILE__,'worker',$accion,(string)$id],[1=>['pipe','w'],2=>['pipe','w']],$pipes);
    if (!is_resource($proc)) throw new RuntimeException('Fallo al abrir segunda sesión.');
    return [$proc,$pipes];
}
function resultado(array $w): string {
    [$proc,$pipes]=$w;
    $out=stream_get_contents($pipes[1]); $err=stream_get_contents($pipes[2]);
    fclose($pipes[1]);fclose($pipes[2]);
    if (proc_close($proc)!==0) throw new RuntimeException('Falló proceso concurrente: '.$err);
    return trim($out);
}
function esperarBloqueo(PDO $observador,int $cantidad): void {
    // Una transacción de control mantiene los escritores en espera hasta observar ambas sesiones.
    for ($i=0;$i<100;$i++) {
        if (n($observador,'SELECT COUNT(DISTINCT requesting_trx_id) FROM information_schema.innodb_lock_waits') >= $cantidad) return;
        usleep(300000);
    }
    throw new RuntimeException('No se observó la espera InnoDB.');
}
function datosAfirmacion($fuente): array {
    return ['tipo'=>'cargo','sujeto'=>'1','atributo'=>'qa','valor'=>'Dato de ensayo','fuente'=>(string)$fuente,'evidencia'=>'EV-5','vigencia'=>'VIG-2'];
}
try {
    if ($argv[1]==='preparar') {
        for ($i=0;$i<60;$i++) {try {$p=db();break;} catch(PDOException $e){usleep(200000);}}
        if (!isset($p)) throw new RuntimeException('Sin conexión a la instancia temporal.');
        importar($p,$repo.'/database/schema.sql'); importar($p,$repo.'/database/seed.sql');
        // Ensayar el salto desde 002 preservando versiones y atestaciones preexistentes.
        $schema=file_get_contents($repo.'/database/schema.sql');
        $anterior=explode('-- Día 3. Instancia existente después de 001 y 002,',$schema,2);
        if (count($anterior)!==2) throw new RuntimeException('No se identificó el esquema anterior a 003.');
        $fixture=$base.'/actualizar.sql';
        file_put_contents($fixture,str_replace('preverix_db','preverix_qa_anterior',$anterior[0]));
        importar($p,$fixture);
        file_put_contents($fixture,str_replace('USE preverix_db;','USE preverix_qa_anterior;',file_get_contents($repo.'/database/seed.sql')));
        importar($p,$fixture);
        $huella=static function() use($p) {
            $h=hash_init('sha256');
            foreach(['afirmaciones','validaciones_usuario','afirmacion_fuentes'] as $t) {
                hash_update($h,serialize($p->query("SELECT * FROM $t ORDER BY 1,2")->fetchAll()));
            }
            return hash_final($h);
        };
        $antes=$huella();
        file_put_contents($fixture,str_replace('USE preverix_db;','USE preverix_qa_anterior;',file_get_contents($repo.'/database/migrations/003_directorio_evidencia.sql')));
        importar($p,$fixture); check($antes===$huella(),'003 incremental conserva versiones, fuentes vinculadas y atestaciones');
        file_put_contents($fixture,str_replace('preverix_db','preverix_qa_vacia',$schema));
        importar($p,$fixture); $p->exec('USE preverix_db');
        $p->exec("CREATE USER 'preverix_app'@'localhost' IDENTIFIED BY ".$p->quote(getenv('PREVERIX_QA_APP')));
        // Reproducir los dos grants amplios observados en la instalación anterior.
        $p->exec("GRANT INSERT,UPDATE ON preverix_db.expedientes TO 'preverix_app'@'localhost'");
        $p->exec("GRANT INSERT ON preverix_db.fuentes TO 'preverix_app'@'localhost'");
        importar($p,$repo.'/database/permisos-dia3.sql');
        file_put_contents($fixture,str_replace('preverix_db','preverix_qa_vacia',file_get_contents($repo.'/database/permisos-dia3.sql')));
        importar($p,$fixture);
        importar($p,$repo.'/database/migrations/004_motor_ia.sql');
        file_put_contents($fixture,str_replace('preverix_db','preverix_qa_vacia',file_get_contents($repo.'/database/migrations/004_motor_ia.sql')));
        importar($p,$fixture);
        $cfg=['host'=>'127.0.0.1','port'=>$port,'database'=>'preverix_db','username'=>'preverix_app','password'=>getenv('PREVERIX_QA_APP')];
        file_put_contents($base.'/web/app/config.php','<?php return '.var_export($cfg,true).';');
        echo "OK instalación nueva de esquema, semilla y permisos\n"; exit;
    }
    if ($argv[1]==='dia5') {
        // db() comprueba puerto y datadir de la instancia desechable antes de escribir.
        $p=db();
        $p->exec('USE preverix_db');
        importar($p,$repo.'/database/migrations/005_plan_r01.sql');
        require __DIR__.'/dia5-r01.php';
        require __DIR__.'/dia5-a2.php';
        require __DIR__.'/dia5-informes.php';
        exit;
    }
    if ($argv[1]==='dia4') {
        $p=db(); importar($p,$repo.'/database/fuentes-dia4.sql');
        putenv("PREVERIX_DB_PORT=$port");
        putenv('PREVERIX_DB_HOST=127.0.0.1');
        putenv('PREVERIX_DB_NAME=preverix_db');
        putenv('PREVERIX_DB_USER=preverix_app');
        putenv('PREVERIX_DB_PASSWORD='.getenv('PREVERIX_QA_APP'));
        require __DIR__.'/dia4.php';
    }
    if ($argv[1]==='demostracion') {
        $p=db(); $p->exec('USE preverix_qa_vacia');
        // La base de video inicia sin ficha. La semilla conserva sus códigos y versiones.
        foreach (['organizaciones','fuentes','cargos','personas','vinculos'] as $t) $p->exec("INSERT INTO $t SELECT * FROM preverix_db.$t");
        $seed=file_get_contents($repo.'/database/seed.sql');
        $inicio=strpos($seed,"CALL registrar_afirmacion(");
        $fin=strpos($seed,'INSERT INTO celdas_matriz');
        file_put_contents($base.'/afirmaciones-video.sql',substr($seed,$inicio,$fin-$inicio));
        importar($p,$base.'/afirmaciones-video.sql');
        $p->exec("CREATE USER 'qa_video'@'localhost' IDENTIFIED BY ".$p->quote(getenv('PREVERIX_QA_APP')));
        $p->exec("GRANT SELECT ON preverix_qa_vacia.* TO 'qa_video'@'localhost'");
        $p->exec("GRANT INSERT ON preverix_qa_vacia.afirmaciones TO 'qa_video'@'localhost'");
        $cfg=require $base.'/web/app/config.php'; $cfg['database']='preverix_qa_vacia';
        file_put_contents($base.'/web/app/config.php','<?php return '.var_export($cfg,true).';');
        $pma=['Servers'=>[1=>['host'=>'127.0.0.1','port'=>(string)$port,'auth_type'=>'config','user'=>'qa_video','password'=>$cfg['password'],'only_db'=>$cfg['database']]]];
        file_put_contents($base.'/pma-config.php','<?php $cfg = '.var_export($pma,true).';');
        exit;
    }
    if ($argv[1]==='worker') {
        $a=db(false); $a->exec('USE preverix_db'); $id=(int)$argv[3];
        try {
            if ($argv[2]==='fuente') {
                [, $html]=post('afirmacion.php',datosAfirmacion($id)); echo str_contains($html,'ya no existe')?'rechazo':'sin rechazo';
            } elseif ($argv[2]==='corregir') {
                $q=$a->prepare("CALL corregir_afirmacion(?,'concurrente',4,'EV-2','VIG-2',NULL,'QA')");
                $q->execute([$id]);$q->closeCursor(); echo 'ok';
            } else {
                $q=$a->prepare("CALL justificar_pertinencia(?,'QA aislada: portal para el registro de proveedores FRP')");
                $q->execute([$id]);$q->closeCursor(); echo 'ok';
            }
        } catch(PDOException $e){echo str_contains($e->getMessage(),'CONFLICTO_VERSION')?'conflicto':'error SQL '.(int)$e->errorInfo[1];}
        exit;
    }
    $p=db();$p->exec('USE preverix_db'); $a=db(false);$a->exec('USE preverix_db');
    check(n($p,"SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=database() AND engine='InnoDB'")===21 &&
        n($p,"SELECT COUNT(*) FROM information_schema.triggers WHERE trigger_schema=database()")===19 &&
        n($p,"SELECT COUNT(*) FROM information_schema.routines WHERE routine_schema=database()")===7,'inventario de 21 tablas InnoDB, 19 triggers y 7 procedimientos');
    foreach (['organizaciones'=>1,'expedientes'=>1,'fuentes'=>6,'cargos'=>10,'personas'=>8,'vinculos'=>8,'celdas_matriz'=>9,'acciones'=>6] as $t=>$min) check(n($p,"SELECT COUNT(*) FROM $t")===$min,'semilla '.$t);
    check(n($p,'SELECT COUNT(*) FROM afirmaciones')>=25 && n($p,'SELECT COUNT(DISTINCT estado_evidencia) FROM afirmaciones')===7
        && n($p,'SELECT COUNT(DISTINCT estado_vigencia) FROM afirmaciones')===3,'semilla V5 cubre siete estados y tres vigencias');
    foreach (['index.php','directorio.php','detalle.php?tipo=cargo&id=4','afirmacion.php','fuentes.php','alta.php','mapa.php','revision.php'] as $ruta) {
        [$status,$html]=http($ruta);check($status===200 && !str_contains($html,'role="alert"') && str_contains($html,'PREVERIX'),'HTTP '.$ruta);
    }
    $cfgPath=$base.'/web/app/config.php'; $cfgContenido=file_get_contents($cfgPath); $cfgVacia=require $cfgPath;
    $cfgVacia['database']='preverix_qa_vacia';
    file_put_contents($cfgPath,'<?php return '.var_export($cfgVacia,true).';');
    try {
        check(str_contains(http('directorio.php')[1],'El directorio está vacío') && str_contains(http('mapa.php')[1],'No hay cargos ni personas registrados'),'estados vacíos de directorio y mapa');
        $fichaNueva=['cliente_objetivo'=>'Minera Las Bambas','pais'=>'Perú','sector'=>'Minería','descripcion_oferta'=>'Oferta FRP','ruta_activa'=>'R00','objetivo_r00'=>'Identificar canal','objetivo_r01'=>'RFQ'];
        check(post('index.php',$fichaNueva)[0]===302 && n($p,'SELECT COUNT(*) FROM preverix_qa_vacia.celdas_matriz')===9,'creación de ficha y nueve celdas desde P1');
        $p->exec('USE preverix_qa_vacia');
        $p->exec('INSERT INTO organizaciones SELECT * FROM preverix_db.organizaciones');
        $p->exec('INSERT INTO fuentes SELECT * FROM preverix_db.fuentes WHERE id_fuente=3');
        $p->query("CALL registrar_afirmacion('organizacion',1,NULL,NULL,NULL,NULL,'canal_oficial','Canal de prueba aislado',3,'EV-1','VIG-2',NULL)")->closeCursor();
        check(post('revision.php',['operacion'=>'pertinencia','id'=>1,'motivo'=>'Ensayo aislado de pertinencia para el proveedor FRP'])[0]===303 &&
            n($p,'SELECT COUNT(*) FROM cargos')===0 && n($p,'SELECT COUNT(*) FROM hitos')===1,'canal único con tabla cargos vacía');
    } finally {file_put_contents($cfgPath,$cfgContenido);$p->exec('USE preverix_db');}
    check(falla(fn()=>$a->exec("UPDATE expedientes SET timestamp_r01_alcanzado=NOW() WHERE 0"),[1142,1143]) && falla(fn()=>$a->exec("INSERT INTO hitos(id_expediente,tipo) VALUES(1,'RFQ_recibida')"),[1142]),'sin permisos para fabricar RFQ o hitos');
    $lista=http('directorio.php')[1];
    check(str_contains($lista,'Sin titular asignado') && str_contains($lista,'Sin cargo conocido') && str_contains($lista,'<h2>Vínculos</h2>'),'V3 independencia en P2');
    check(str_contains($lista,'state-confirmado') && str_contains($lista,'state-sugerido') && str_contains($lista,'Simulado'),'V5 clases visibles en P2');
    check(str_contains(http('directorio.php?q='.urlencode("Comillas ' y %_"))[1],'No se encontraron registros para este criterio'),'búsqueda literal parametrizada');
    $detalle=http('detalle.php?tipo=cargo&id=4')[1];
    check(str_contains($detalle,'Materials Manager') && str_contains($detalle,'Gerencia de materiales') && str_contains($detalle,'<dt>Idioma</dt>'),'V2 detalle bilingüe');
    $sqlRegistro="CALL registrar_afirmacion('organizacion',1,NULL,NULL,NULL,NULL,'qa','valor',";
    $total=n($p,'SELECT COUNT(*) FROM afirmaciones');
    post('afirmacion.php',datosAfirmacion(''));post('afirmacion.php',datosAfirmacion(999999));
    check(n($p,'SELECT COUNT(*) FROM rechazos')===2 && n($p,'SELECT COUNT(*) FROM afirmaciones')===$total,'V1 rechazos HTTP persistentes');
    check(falla(fn()=>$p->exec("INSERT INTO afirmaciones(id_afirmacion_raiz,version,sujeto_tipo,id_sujeto_organizacion,atributo,valor,id_fuente_principal,estado_evidencia,estado_evidencia_original) VALUES(1,80,'organizacion',1,'qa','valor',NULL,'EV-1','EV-1')"),[1048]),'V1 INSERT directo sin fuente');
    check(falla(fn()=>$a->exec("UPDATE afirmaciones SET valor='QA' WHERE 0"),[1142]) && falla(fn()=>$a->exec("INSERT INTO validaciones_usuario SELECT * FROM validaciones_usuario WHERE 0"),[1142]),'permisos protegidos');
    $alta='alta.php?tipo=cargo';
    $cargo=['titulo_original'=>"  QA's Engineer  ",'idioma'=>'en','traduccion_es'=>'Ingeniería QA','simulado'=>'1','codigo_demo'=>'DEMO-QAC'];
    check(http($alta,$cargo)[0]===403,'CSRF');
    check(post($alta,$cargo)[0]===303 && $p->query("SELECT titulo_original FROM cargos WHERE codigo_demo='DEMO-QAC'")->fetchColumn()===$cargo['titulo_original'],'alta de cargo preserva título byte por byte');
    check(str_contains(post($alta,$cargo+['nombre'=>'Persona Simulada 799'])[1],'entidades separadas'),'rechazo de entidad fusionada');
    $persona=['codigo_demo'=>'DEMO-QAP','nombre'=>'Persona Simulada 799'];
    check(post('alta.php?tipo=persona',$persona)[0]===303,'alta independiente de persona');
    check(str_contains(post('alta.php?tipo=persona',['codigo_demo'=>'DEMO-QAX','nombre'=>'Nombre incorrecto'])[1],'Persona Simulada NNN'),'privacidad de personas');
    $personaId=n($p,"SELECT id_persona FROM personas WHERE id_demo='DEMO-QAP'");
    check(post('alta.php?tipo=vinculo',['persona'=>$personaId,'codigo_demo'=>'DEMO-QAV'])[0]===303 && n($p,"SELECT COUNT(*) FROM vinculos WHERE codigo_demo='DEMO-QAV' AND id_cargo IS NULL")===1,'alta de vínculo opcional');
    check(falla(fn()=>$a->exec("INSERT INTO cargos(id_organizacion,titulo_original,idioma,es_simulado,id_fuente_respaldo) VALUES(1,'QA','en',0,4)"),[1644]),'respaldo simulado rechazado para cargo oficial');
    $mapa=http('mapa.php')[1];
    check(str_contains($mapa,'DEMO-QAC') && str_contains($mapa,'DEMO-QAP') && str_contains($mapa,'DEMO-QAV') && str_contains($mapa,'Sugerido por PREVERIX') && str_contains(http('detalle.php?tipo=vinculo&id=1')[1],'Fuente principal'),'mapa y detalle de relación');
    $f=['referencia'=>'demo://qa/temporal','procedencia'=>'Ensayo aislado','simulada'=>'1','codigo_demo'=>'DEMO-QAF','fecha_consulta'=>'2026-12-06'];
    check(post('fuentes.php',$f)[0]===302 && n($p,"SELECT COUNT(*) FROM fuentes WHERE codigo_demo='DEMO-QAF' AND fecha_dato IS NULL")===1,'alta de fuente con fecha desconocida');
    check(falla(fn()=>$a->query($sqlRegistro."1,'EV-1','VIG-1','QA')"),[1644]) && falla(fn()=>$a->query($sqlRegistro."4,'EV-5','VIG-1','QA')"),[1644]),'VIG-1 rechaza fechas desconocidas e inferencias');
    check(post('afirmacion.php',datosAfirmacion(4))[0]===302,'alta de afirmación por P4');
    $id=n($p,'SELECT MAX(id_afirmacion) FROM afirmaciones');
    check(post('afirmacion.php?modo=validar&id='.$id,['motivo'=>'Revisión QA'])[0]===302 && n($p,"SELECT COUNT(*) FROM afirmaciones WHERE id_afirmacion=$id AND estado_evidencia='EV-7' AND estado_evidencia_original='EV-5' AND estado_vigencia='VIG-2'")===1,'EV-7 independiente');
    $raiz=n($p,"SELECT id_afirmacion_raiz FROM afirmaciones WHERE id_afirmacion=$id");
    check(falla(fn()=>$a->query("CALL corregir_afirmacion($id,'ensayo',999999,'EV-1','VIG-2',NULL,'QA')"),[1452,1644]) && n($p,"SELECT COUNT(*) FROM afirmaciones WHERE id_afirmacion=$id AND es_historico=0")===1,'rollback de corrección tras archivar');
    $p->beginTransaction(); $p->query("SELECT * FROM identidades_afirmacion WHERE id_identidad=$raiz FOR UPDATE")->closeCursor();
    $w1=worker('corregir',$id);$w2=worker('corregir',$id);$obs=db();
    esperarBloqueo($obs,2);$p->commit();$outs=[resultado($w1),resultado($w2)];sort($outs);
    check($outs===['conflicto','ok'] && n($p,"SELECT COUNT(*) FROM afirmaciones WHERE id_afirmacion_raiz=$raiz AND es_historico=0 AND version=2 AND estado_vigencia='VIG-2'")===1 &&
        n($p,"SELECT COUNT(*) FROM afirmaciones WHERE id_afirmacion=$id AND estado_vigencia='VIG-3'")===1,'V4 concurrencia, conflicto y unicidad');
    $actual=n($p,"SELECT MAX(id_afirmacion) FROM afirmaciones WHERE id_afirmacion_raiz=$raiz");
    check(post('afirmacion.php?modo=corregir&id='.$actual,['fuente'=>4,'valor'=>'revisión desde P4','evidencia'=>'EV-2','motivo'=>'QA HTTP'])[0]===302,'V4 corrección por HTTP');
    $actual=n($p,"SELECT MAX(id_afirmacion) FROM afirmaciones WHERE id_afirmacion_raiz=$raiz");
    check(post('revision.php',['operacion'=>'vigencia','id'=>$actual,'motivo'=>'Ensayo con fuente fechada pertinente'])[0]===303 && n($p,"SELECT COUNT(*) FROM afirmaciones WHERE id_afirmacion=$actual AND estado_vigencia='VIG-1'")===1,'confirmación temporal explícita');
    $originales=n($p,'SELECT COUNT(*) FROM afirmaciones WHERE id_fuente_principal=4 AND es_historico=0');
    check(post('revision.php',['operacion'=>'fecha','id'=>4,'fecha'=>'','consulta'=>'2026-12-06','motivo'=>'QA fecha desconocida'])[0]===303 &&
        n($p,"SELECT COUNT(*) FROM afirmaciones a JOIN fuentes f ON f.id_fuente=a.id_fuente_principal WHERE f.revision_de=4 AND a.estado_vigencia='VIG-2' AND f.fecha_dato IS NULL")===$originales &&
        n($p,"SELECT COUNT(*) FROM validaciones_usuario WHERE id_afirmacion=$id")===1,'revisión de fecha versionada, atestaciones preservadas');
    check(n($p,'SELECT COUNT(*) FROM hitos')===0 && falla(fn()=>$a->query("CALL justificar_pertinencia($actual,'simulado')"),[1644]),'R00 pendiente sin respaldo elegible');
    $canal=n($p,"SELECT id_afirmacion FROM afirmaciones WHERE atributo='canal_oficial' AND es_historico=0");
    $p->beginTransaction();$p->query('SELECT * FROM expedientes WHERE id_expediente=1 FOR UPDATE')->closeCursor();
    $w1=worker('hito',$canal);$w2=worker('hito',$canal);esperarBloqueo($obs,2);$p->commit();
    check(resultado($w1)==='ok' && resultado($w2)==='ok' && n($p,"SELECT COUNT(*) FROM hitos WHERE tipo='R00_alcanzado' AND id_fuente_evidencia=3 AND id_afirmacion_evidencia=$canal")===1 &&
        n($p,'SELECT COUNT(*) FROM expedientes WHERE timestamp_r00_alcanzado IS NOT NULL AND timestamp_r01_alcanzado IS NULL')===1,'concurrencia R00 por un canal con cero cargos pertinentes, sin RFQ');
    $panel=http('index.php')[1];
    check(substr_count($panel,' · Crítica')===3 && str_contains($panel,'Canales oficiales pertinentes respaldados: 1') && str_contains($panel,'Cargos pertinentes respaldados: 0'),'matriz D0 y panel de hitos');
    check(falla(fn()=>$p->exec("INSERT INTO expedientes(id_expediente,cliente_objetivo,pais,sector,descripcion_oferta,objetivo_r00,objetivo_r01) VALUES(2,'QA','PE','QA','QA','QA','QA')"),[4025]),'segundo expediente bloqueado por BD');
    $exp=$p->query('SELECT * FROM expedientes WHERE id_expediente=1')->fetch();
    $ficha=array_intersect_key($exp,array_flip(['cliente_objetivo','pais','sector','descripcion_oferta','areas_interes','ruta_activa','objetivo_r00','objetivo_r01','idiomas']));
    $ficha['sector']='QA';$ficha['motivo']='Prueba controlada';$ficha['version']=campo($panel,'version');
    $p->exec("CREATE TRIGGER qa_hist BEFORE INSERT ON historial_ficha FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='QA rollback'");
    $fallo=post('index.php',$ficha);$p->exec('DROP TRIGGER qa_hist');
    check(str_contains($fallo[1],'No se pudo completar') && n($p,"SELECT COUNT(*) FROM expedientes WHERE sector='QA'")===0,'rollback de ficha por fallo del historial');
    check(post('index.php',$ficha)[0]===302 && n($p,"SELECT COUNT(*) FROM historial_ficha WHERE motivo='Prueba controlada'")===1,'edición motivada de ficha');
    $idFuente=n($p,"SELECT id_fuente FROM fuentes WHERE codigo_demo='DEMO-QAF'");
    $p->beginTransaction();$p->exec("DELETE FROM fuentes WHERE id_fuente=$idFuente");
    $w=worker('fuente',$idFuente);esperarBloqueo($obs,1);$p->commit();
    check(resultado($w)==='rechazo' && n($p,'SELECT COUNT(*) FROM rechazos')===3,'fuente desaparecida entre lectura y escritura, rechazo persistente');
    $cfg=$base.'/web/app/config.php';$anterior=file_get_contents($cfg);$mala=require $cfg;$mala['database']='inexistente_qa';
    file_put_contents($cfg,'<?php return '.var_export($mala,true).';');
    try { $err=http('index.php')[1];check(str_contains($err,'No se pudo conectar') && !str_contains($err,getenv('PREVERIX_QA_APP')) && !str_contains($err,'SQLSTATE'),'conexión inválida controlada');}
    finally {file_put_contents($cfg,$anterior);}
} catch(Throwable $e) {
    fwrite(STDERR,'ERROR QA línea '.$e->getLine().' · '.str_replace([getenv('PREVERIX_QA_SECRET'),getenv('PREVERIX_QA_APP')],'[oculto]',$e->getMessage())."\n");exit(1);
}
