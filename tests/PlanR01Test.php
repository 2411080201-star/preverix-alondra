<?php
declare(strict_types=1);

require_once __DIR__.'/Support/ScriptedPdo.php';
require_once __DIR__.'/../app/validators/plan_r01.php';

final class PlanR01Test extends \PHPUnit\Framework\TestCase
{
    private const PLAN_VALIDO = <<<'JSON'
{
  "plan_r01": [
    {"paso":1,"accion":"Registrar al proveedor en el Registro para proveedores","cargo_o_canal":"Registro para proveedores","pertinencia":"alta","confianza":"EV-1","afirmaciones_citadas":["#31"],"es_verificacion":false,"simulado":false},
    {"paso":2,"accion":"Revisar la Categoría del proveedor para su evaluación","cargo_o_canal":"Registro para proveedores","pertinencia":"media","confianza":"EV-1","afirmaciones_citadas":["#31"],"es_verificacion":false,"simulado":false},
    {"paso":3,"accion":"Identificar al interlocutor del área de compras","cargo_o_canal":"Registro para proveedores","pertinencia":"alta","confianza":"EV-1","afirmaciones_citadas":["#31"],"es_verificacion":false,"simulado":false},
    {"paso":4,"accion":"Preparar la presentación de la propuesta","cargo_o_canal":"Registro para proveedores","pertinencia":"media","confianza":"EV-1","afirmaciones_citadas":["#31"],"es_verificacion":false,"simulado":false},
    {"paso":5,"accion":"Solicitar una solicitud de cotización (RFQ)","cargo_o_canal":"Registro para proveedores","pertinencia":"alta","confianza":"EV-1","afirmaciones_citadas":["#31"],"es_verificacion":false,"simulado":false}
  ],
  "vacios_que_limitan_el_plan": [],
  "advertencia": "El plan no garantiza una solicitud de cotización."
}
JSON;

    private function pdoConCita(): Day6ScriptedPdo
    {
        $cita = [
            'id_afirmacion' => 31,
            'valor' => 'Registro para proveedores',
            'atributo' => 'canal_oficial',
            'origen' => 'EV-1',
            'atestada' => 0,
            'estado_vigencia' => 'VIG-1',
            'es_historico' => 0,
            'id_fuente' => 7,
            'url_referencia' => null,
            'es_oficial_cliente' => 1,
            'codigo_fuente' => 'DEMO-FUENTE-7',
            'cargo' => null,
            'simulado' => 0,
            'id_sujeto_organizacion' => 1,
        ];

        return new Day6ScriptedPdo(static function (string $sql) use ($cita): array {
            return str_contains($sql, 'WHERE a.id_afirmacion=?') ? [$cita] : [];
        });
    }

    public function testAceptaPlanFijoValidoConCitasYHitos(): void
    {
        $resultado = validarPlanR01($this->pdoConCita(), self::PLAN_VALIDO);

        $this->assertSame('#31', $resultado['plan']['plan_r01'][0]['afirmaciones_citadas'][0]);
        $this->assertCount(6, $resultado['hitos']);
    }

    public function testRechazaUnPasoSinCita(): void
    {
        $json = str_replace(
            '"afirmaciones_citadas":["#31"]',
            '"afirmaciones_citadas":[]',
            self::PLAN_VALIDO
        );

        try {
            validarPlanR01($this->pdoConCita(), $json);
            $this->fail('R01 debe rechazar un paso sin citas.');
        } catch (DomainException $e) {
            $this->assertTrue(strpos($e->getMessage(), 'al menos una cita') !== false);
        }
    }

    public function testRechazaMezclarPertinenciaConConfianza(): void
    {
        $json = str_replace('"confianza":"EV-1"', '"confianza":"alta / EV-1"', self::PLAN_VALIDO);

        try {
            validarPlanR01($this->pdoConCita(), $json);
            $this->fail('R01 debe exigir que la confianza sea el estado de evidencia.');
        } catch (DomainException $e) {
            $this->assertTrue(strpos($e->getMessage(), 'la confianza debe ser el estado público') !== false);
        }
    }
}
