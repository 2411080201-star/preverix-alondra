# PREVERIX – Producto

## Propósito

PREVERIX es un sistema de inteligencia comercial B2B que organiza, registra y analiza evidencia pública sobre organizaciones objetivo para orientar al responsable comercial de un proveedor en la apertura de una nueva cuenta. No es un CRM, no automatiza contactos y no garantiza ventas.

El sistema produce un expediente estructurado con fuentes verificables, estado de evidencia, vigencia y acciones concretas, permitiendo al usuario tomar decisiones informadas sobre cómo y por quién ingresar a la organización objetivo.

## Usuario objetivo

Responsable comercial de un proveedor de materiales industriales (FRP/PRFV) que necesita identificar cargos pertinentes, canales de ingreso formales y un plan de acción hacia la primera cotización oficial con un cliente nuevo.

No se requieren conocimientos técnicos avanzados. El sistema debe ser usable desde una interfaz web sin instalación adicional por parte del usuario.

## Problema comercial

Una empresa proveedora de productos FRP/PRFV que nunca ha vendido a Minera Las Bambas necesita:

1. Identificar qué áreas de la organización podrían necesitar su oferta.
2. Conocer los canales formales de ingreso como proveedor.
3. Determinar cargos y personas pertinentes respaldados por evidencia pública.
4. Construir un plan de acción verificable hacia la primera solicitud de cotización (RFQ).

La ausencia de un expediente previo implica que toda la información debe construirse desde cero, exclusivamente con fuentes oficiales y públicas.

## Caso Minera Las Bambas

| Campo | Valor |
|---|---|
| Sector | Minería |
| Cliente objetivo | Minera Las Bambas (Perú), corporativo y operaciones |
| Oferta del proveedor | Rejillas, plataformas y tuberías FRP/PRFV |
| Relación actual | Nunca le ha vendido |
| Áreas de interés | Logística, compras, abastecimiento, contratos, materiales y almacenes |
| Profundidad | Estándar: prioriza evidencia pertinente en el plazo disponible |
| Modo | Desde cero: no existe expediente comercial previo |
| Idiomas | Español e inglés |
| Formato de reporte | PDF descargable |

La organización es real. Toda información sobre su estructura, sedes, cargos y canales de proveedores se documenta únicamente mediante fuentes oficiales y públicas, con enlace y fecha de consulta.

## Rutas R00 y R01

**R00 – Conocer la organización**
Hito de éxito: identificar al menos un cargo o canal pertinente respaldado por evidencia registrada.
El sistema organiza la información disponible y señala los vacíos que impiden avanzar.

**R01 – Primera cotización**
Hito de éxito: recibir una solicitud de cotización (RFQ) por una vía oficial.
El sistema propone un plan de acción con pertinencia y confianza diferenciadas, pero no envía mensajes ni solicitudes en nombre del usuario.

## Seis componentes del PMV

| ID | Componente | Versión mínima comprometida | Exclusiones |
|---|---|---|---|
| C-01 | Ficha del expediente | Registrar, consultar y editar la ficha de un expediente con las decisiones del D0. | Múltiples cuentas o clientes. |
| C-02 | Base de evidencias | Registrar fuentes y afirmaciones, clasificar con los siete estados de evidencia y conservar versiones históricas. | Extracción masiva de fuentes. |
| C-03 | Directorio y mapa | Consultar cargos, personas y vínculos con evidencia y vigencia; mostrar mapa funcional. | Perfiles de redes sociales. |
| C-04 | Extractor IA | Procesar texto ingresado mediante Gemini, validar el JSON resultante y registrar motivos de rechazo. | Búsqueda autónoma masiva. |
| C-05 | Auditor | Contrastar las nueve celdas de la matriz de investigación con la evidencia registrada y proponer tareas para cubrir vacíos. | Cobertura declarada como exhaustiva. |
| C-06 | Agente estratega | Proponer plan R01 con pertinencia y confianza separadas, registrar acciones y exportar PDF. | Correos, envíos automáticos y pagos. |

La cadena funcional es: Ficha → Base de evidencias → Directorio → Extractor IA (puebla la base) → Auditor (mide vacíos) → Agente estratega (plan y reporte).

## Alcance y exclusiones

**Dentro del alcance:**
- Un solo expediente comercial (un proveedor, un cliente objetivo).
- Registro y consulta de fuentes, afirmaciones, cargos, personas y vínculos.
- Extracción asistida por IA a partir de texto ingresado manualmente.
- Auditoría de la matriz de investigación 3×3.
- Plan de acción R01 con exportación a PDF.
- Personas simuladas con identificador DEMO- y nombre ficticio.

**Fuera del alcance:**
- Múltiples clientes o cuentas.
- Extracción masiva o búsqueda autónoma en internet.
- Perfiles de redes sociales.
- Envío automático de mensajes, correos o solicitudes.
- Gestión de pagos.
- Garantía de ventas o generación de RFQ ficticias.
- Declaración de exhaustividad en la cobertura de la organización.

## Criterios de éxito

| Ruta | Criterio verificable |
|---|---|
| R00 | El sistema muestra al menos un cargo o canal pertinente con fuente registrada, estado de evidencia y vigencia. |
| R01 | El sistema produce un plan respaldado exportable en PDF con pertinencia y confianza diferenciadas. Con evidencia insuficiente devuelve tareas de investigación, vacíos y limitaciones. El hito comercial se registra al recibir una RFQ por vía oficial. |

El sistema orienta y registra el avance comercial. No garantiza ventas ni genera solicitudes ficticias.

## Avance del Día 3

Se implementaron P1 Ficha, P2 Directorio, P3 Detalle con evidencia y P4 Registro o corrección de afirmaciones. El mapa, el registro automático de R00 y la gestión de fuentes aún no están implementados. El registro EV-7 conserva visible la clasificación previa. Los datos de demostración están identificados como simulados.
