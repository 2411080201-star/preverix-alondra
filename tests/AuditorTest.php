<?php
declare(strict_types=1);

require_once __DIR__.'/Support/ScriptedPdo.php';
require_once __DIR__.'/../app/repositories/auditoria.php';

final class AuditorTest extends \PHPUnit\Framework\TestCase
{
    public function testClasificaCeldaSinEvidencia(): void
    {
        $this->assertSame('Sin evidencia', clasificarCelda(['aplicabilidad' => 'si'], [])[0]);
    }

    public function testClasificaAfirmacionPendienteComoSoloSugerida(): void
    {
        $evidencia = [[
            'estado_evidencia_original' => 'EV-5',
            'estado_vigencia' => 'VIG-2',
        ]];
        $this->assertSame('Solo sugerida', clasificarCelda(['aplicabilidad' => 'si'], $evidencia)[0]);
    }

    public function testClasificaConfirmacionVigenteDelCliente(): void
    {
        $evidencia = [[
            'estado_evidencia_original' => 'EV-1',
            'estado_vigencia' => 'VIG-1',
        ]];
        $this->assertSame('Con evidencia del cliente', clasificarCelda(['aplicabilidad' => 'si'], $evidencia)[0]);
    }

    public function testNueveCeldasCubiertasProducenLaFraseDeCierreExacta(): void
    {
        $matriz = [];
        $cargos = [];
        $evidencias = [];
        $id = 1;
        foreach (array_keys(FAMILIAS_AUDITORIA) as $familia) {
            foreach (array_keys(NIVELES_AUDITORIA) as $nivel) {
                $matriz[] = [
                    'id_celda' => $id,
                    'familia_funcional' => $familia,
                    'nivel_jerarquico' => $nivel,
                    'aplicabilidad' => 'si',
                    'consulta_prevista_es' => null,
                    'consulta_prevista_en' => null,
                ];
                $cargos[] = [
                    'id_cargo' => $id,
                    'titulo_original' => 'Cargo de prueba '.$id,
                    'familia_funcional' => $familia,
                    'nivel' => $nivel,
                    'es_simulado' => 1,
                ];
                $evidencias[] = [
                    'id_cargo' => $id,
                    'id_afirmacion' => $id,
                    'atributo' => 'titulo',
                    'valor' => 'Cargo de prueba '.$id,
                    'estado_evidencia_original' => 'EV-1',
                    'estado_vigencia' => 'VIG-1',
                    'atestada' => 0,
                    'id_sujeto_vinculo' => null,
                    'id_fuente' => $id,
                    'es_simulada' => 1,
                ];
                $id++;
            }
        }

        $pdo = new Day6ScriptedPdo(static function (string $sql) use ($matriz, $cargos, $evidencias): array {
            if (str_contains($sql, 'FROM celdas_matriz')) return $matriz;
            if (str_contains($sql, 'FROM cargos ORDER BY')) return $cargos;
            if (str_contains($sql, 'FROM afirmaciones a JOIN fuentes f')) return $evidencias;
            return [];
        });

        $resultado = auditarMatriz($pdo);

        $this->assertSame(array_fill(0, 9, 'Con evidencia del cliente'), array_column($resultado['celdas'], 'estado'));
        $this->assertSame([], $resultado['vacios']);
        $this->assertSame(
            'Sin vacíos detectados en las fuentes registradas; esto no prueba que no existan otros cargos',
            $resultado['mensaje']
        );
    }
}
