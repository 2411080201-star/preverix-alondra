<?php
declare(strict_types=1);

require_once __DIR__.'/Support/ScriptedPdo.php';
require_once __DIR__.'/../app/ia/motor.php';
require_once __DIR__.'/../app/repositories/directorio.php';
require_once __DIR__.'/../app/repositories/consulta_directorio.php';

final class IdentidadHistoricoTest extends \PHPUnit\Framework\TestCase
{
    public function testCodigosExactosYAliasConservanIdentidadesSinDuplicarlas(): void
    {
        $db = new PDO('sqlite::memory:');
        $db->exec('CREATE TABLE personas(id_persona INTEGER PRIMARY KEY, nombre TEXT, id_demo TEXT UNIQUE, alias_literal TEXT UNIQUE)');
        $existente = registrarEntidad($db,'persona',['nombre'=>'Persona Simulada 001','codigo_demo'=>'DEMO-P-07']);
        $fuente = ['es_simulada'=>1];
        $texto = 'EXF-0201: DEMO-P-07, DEMO-P-11 y DEMO Persona Azul.';
        $this->assertSame($existente,personaExtraida($db,$fuente,'DEMO-P-07',$texto));
        foreach (['DEMO-P-11','DEMO Persona Azul'] as $identidad) {
            $id = personaExtraida($db,$fuente,$identidad,$texto);
            $this->assertSame($id,personaExtraida($db,$fuente,$identidad,$texto));
        }
        $this->assertSame(3,(int)$db->query('SELECT COUNT(*) FROM personas')->fetchColumn());
        $this->assertSame('Persona Simulada 002',$db->query("SELECT nombre FROM personas WHERE id_demo='DEMO-P-11'")->fetchColumn());
        $this->assertSame('DEMO-P-'.substr(hash('sha256','DEMO Persona Azul'),0,28),
            $db->query("SELECT id_demo FROM personas WHERE alias_literal='DEMO Persona Azul'")->fetchColumn());
    }

    public function testPrefijoParcialOFuenteRealNoAutorizanAlta(): void
    {
        $db = new Day6ScriptedPdo(static fn()=>throw new LogicException('No debe acceder a personas'));
        foreach ([[1,'DEMO-P-070'],[0,'DEMO-P-07']] as [$simulada,$texto]) {
            try {
                personaExtraida($db,['es_simulada'=>$simulada],'DEMO-P-07',$texto);
                $this->fail('Se aceptó un código sin respaldo');
            } catch (DomainException $e) {
                $this->assertStringContainsString('INV-8',$e->getMessage());
            }
        }
    }

    public function testGuardarLoteConservaO2YLaSugerenciaO3PorSeparado(): void
    {
        $o2 = 'DEMO-P-07 se desempeñó como Jefe de Confiabilidad hasta 2024.';
        $o3 = 'Según colegas, DEMO-P-07 sería quien aprueba las compras de revestimientos de PRFV.';
        $inserciones = [];
        $db = new Day6ScriptedPdo(static function(string $sql,array $params) use (&$inserciones): array {
            if (str_starts_with($sql,'SELECT id_expediente') || str_starts_with($sql,'SELECT id_organizacion')) return [[1]];
            if (str_starts_with($sql,'SELECT id_persona FROM personas WHERE id_demo=')) return [['id_persona'=>7]];
            if (str_starts_with($sql,'SELECT id_afirmacion FROM extraccion_detalles') || $sql==='SAVEPOINT candidata') return [];
            if (str_starts_with($sql,'CALL insertar_extraida(')) {
                $inserciones[] = $params;
                return [];
            }
            throw new LogicException('Operación inesperada: '.$sql);
        });
        $base = ['sujeto_tipo'=>'persona','sujeto'=>'DEMO-P-07','idioma'=>'es','traduccion_es'=>null,'es_vacante'=>false,'es_inferencia'=>false];
        $lote = ['instrucciones_detectadas'=>[],'afirmaciones'=>[
            $base+['atributo'=>'vinculo','valor'=>'Jefe de Confiabilidad','texto_literal'=>'Jefe de Confiabilidad'],
            $base+['atributo'=>'funcion','valor'=>'aprueba las compras','texto_literal'=>$o3],
        ]];
        $resultado = guardarLote($db,['id_fuente'=>201,'es_simulada'=>1,'tipo'=>'tercero'],"$o2\n$o3",$lote);
        $this->assertSame(2,$resultado['nuevas']);
        $this->assertSame(['persona','persona'],array_column($inserciones,0));
        $this->assertSame([7,7],array_column($inserciones,1));
        $this->assertSame([201,201],array_column($inserciones,2));
        $this->assertSame(['cargo_anterior','posible_rol_compras'],array_column($inserciones,3));
        $this->assertSame(['EV-4','EV-5'],array_column($inserciones,5));
        $this->assertStringContainsString('hasta 2024 (antecedente histórico, precisión anual)',$inserciones[0][4]);
        $this->assertSame(rtrim($o2,'.'),$inserciones[0][8]);
    }

    public function testVinculoCerradoPermaneceEnHistorialYSaleDeTitulares(): void
    {
        $db = new PDO('sqlite::memory:');
        $db->exec("CREATE TABLE personas(id_persona INTEGER PRIMARY KEY, nombre TEXT, alias_literal TEXT);
            CREATE TABLE cargos(id_cargo INTEGER PRIMARY KEY, titulo_original TEXT);
            CREATE TABLE vinculos(id_vinculo INTEGER PRIMARY KEY,id_cargo INTEGER,id_persona INTEGER,fecha_inicio DATE,fecha_fin DATE);
            CREATE TABLE afirmaciones(id_afirmacion INTEGER,id_sujeto_vinculo INTEGER,es_historico INTEGER,estado_evidencia TEXT,estado_evidencia_original TEXT,estado_vigencia TEXT);
            INSERT INTO personas VALUES (1,'Anterior',NULL),(2,'Actual',NULL);
            INSERT INTO cargos VALUES (1,'Cargo de prueba');
            INSERT INTO vinculos VALUES (1,1,1,NULL,'2000-03-01'),(2,1,2,NULL,NULL)");
        $this->assertSame(['Actual'],array_column(titularesActuales($db,1),'nombre'));
        $historial = vinculosDirectorio($db,'',array_fill_keys(['familia','nivel','vigencia','evidencia'],''));
        $this->assertSame(['Anterior','Actual'],array_column($historial,'nombre'));
        $this->assertSame('2000-03-01',$historial[0]['fecha_fin']);
    }
}
