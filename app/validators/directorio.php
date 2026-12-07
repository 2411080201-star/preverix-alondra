<?php
declare(strict_types=1);

function validarAlta(string $tipo, array $post): array
{
    $campos = [
        'cargo'=>['titulo_original','idioma','traduccion_es','familia_funcional','nivel','codigo_demo','simulado','fuente'],
        'persona'=>['nombre','codigo_demo'],
        'vinculo'=>['persona','cargo','codigo_demo','fecha_inicio','fecha_fin'],
    ];
    if (!isset($campos[$tipo]) || array_diff(array_keys($post), array_merge(['csrf'], $campos[$tipo]))) {
        throw new DomainException('Cargo, persona y vínculo son entidades separadas. Revisa los campos enviados.');
    }
    $d = [];
    foreach ($campos[$tipo] as $campo) {
        $valor = $post[$campo] ?? '';
        if (!is_string($valor)) throw new DomainException('Campo no válido.');
        $d[$campo] = $campo === 'titulo_original' ? $valor : trim($valor);
    }
    if ($tipo !== 'cargo' || $d['simulado'] === '1') {
        if (!preg_match('/^DEMO-[^\s]{1,35}$/uD', $d['codigo_demo'])) throw new DomainException('Se requiere un código DEMO- de hasta 40 caracteres.');
    }
    if ($tipo === 'persona' && !preg_match('/^Persona Simulada [0-9]{3}$/D', $d['nombre'])) {
        throw new DomainException('Usa el formato Persona Simulada NNN.');
    }
    if ($tipo === 'cargo') {
        if (trim($d['titulo_original']) === '' || mb_strlen($d['titulo_original']) > 255) throw new DomainException('El título original es obligatorio y admite hasta 255 caracteres.');
        if ($d['idioma'] === '' || mb_strlen($d['idioma']) > 20 || mb_strlen($d['traduccion_es']) > 255) throw new DomainException('Revisa el idioma y la extensión de la traducción.');
        if (!in_array($d['familia_funcional'], ['', 'compras_bienes','materiales_almacenes','usuario_tecnico'],true)
            || !in_array($d['nivel'], ['', 'gerencia','jefatura_superintendencia','profesional'],true)) throw new DomainException('Familia o nivel inválido.');
        if (!in_array($d['simulado'], ['0','1'], true) || ($d['simulado']==='0' && ($d['codigo_demo']!=='' || !idValido($d['fuente'])))
            || ($d['fuente']!=='' && !idValido($d['fuente']))) throw new DomainException('Revisa la procedencia, el código y la fuente del cargo.');
    }
    if ($tipo === 'vinculo') {
        if (!idValido($d['persona']) || ($d['cargo']!=='' && !idValido($d['cargo']))) throw new DomainException('Selecciona una persona y un cargo válido si se conoce.');
        foreach (['fecha_inicio','fecha_fin'] as $campo) if ($d[$campo]!=='' && !fechaValida($d[$campo])) throw new DomainException('Fecha no válida.');
        if ($d['fecha_fin']!=='' && $d['fecha_fin']<$d['fecha_inicio']) throw new DomainException('El fin es anterior al inicio.');
    }
    return array_map(static fn($v) => $v === '' ? null : $v, $d);
}
