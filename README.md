# PREVERIX

*Mejor prever que corregir.*

Universidad Nacional de Cañete · Escuela Profesional de Ingeniería de Sistemas  
Inteligencia Artificial · VI ciclo · 2026-II  
**Estudiante:** Sánchez Medrano Alondra  
**Docente:** Dra. Amanda Durán Carhuamaca

## Descripción del PMV

PREVERIX organiza evidencia comercial para un proveedor que busca abrir una cuenta nueva.  
La ficha reúne el contexto del cliente, la oferta y el hito que se quiere alcanzar.  
Cada afirmación enlaza sus fuentes y distingue evidencia pública, inferencia, validación y vigencia.  
El directorio y la matriz de investigación muestran qué cargos y canales tienen respaldo y dónde falta investigar.  
Con evidencia suficiente, el estratega propone un plan de acción y un reporte PDF para revisión del responsable comercial.

## Caso de estudio y alcance

El caso comprende un único expediente del sector **minería**. El proveedor ofrece rejillas, plataformas y tuberías de **FRP/PRFV** a **Minera Las Bambas**, en Perú, y aún no le ha vendido. En **R00**, el hito es identificar al menos un cargo o un canal oficial pertinente respaldado por evidencia. En **R01**, el hito comercial es recibir la primera solicitud de cotización (RFQ) por vía oficial. Generar el plan es un paso previo a ese hito.

| Componente | Función prevista |
|---|---|
| C-01 · Ficha del expediente | Registrar el caso, las rutas y el historial de edición. |
| C-02 · Base de evidencias | Vincular fuentes y afirmaciones, evaluar la vigencia y conservar versiones. |
| C-03 · Directorio y mapa funcional | Consultar cargos, personas y vínculos como entidades distintas. |
| C-04 · Extractor IA | Extraer candidatos de texto aportado manualmente y validar la respuesta JSON. |
| C-05 · Auditor | Contrastar las nueve celdas de la matriz con la evidencia y proponer tareas para los vacíos. |
| C-06 · Agente estratega | Proponer acciones con pertinencia y confianza independientes. Si falta respaldo, devolver tareas de investigación. |

## Arquitectura y tecnologías

La interfaz de **HTML, CSS y JavaScript sin frameworks** comunica las siete pantallas con **PHP sobre XAMPP**. PHP valida las entradas, controla las transacciones y concentra las escrituras en **MySQL** mediante PDO. **Gemini API** recibe datos de entrada y devuelve propuestas estructuradas. **n8n** orquesta el auditor y el estratega, que consultan el expediente mediante herramientas **MCP en Python de solo lectura**. Los diagramas se mantienen en **Mermaid**. **Git y GitHub** están previstos para el control de versiones y la entrega.

## Estado y hoja de ruta

D0 elaborado. **Día 2 en cierre documental**, con 17 requisitos, ocho invariantes, 18 tablas diseñadas y 16 correcciones registradas. Las 29 tareas de los Días 3 a 6 están pendientes. La implementación y la comprobación funcional corresponden a esas etapas.

| Día | Entrega |
|---|---|
| 1 | Documento base del caso, alcance, decisiones y matriz de investigación. |
| 2 | Especificación, diseño, trazabilidad, ADR y plan de trabajo. |
| 3 | Base de evidencias, ficha, directorio y aplicación núcleo · 9 tareas. |
| 4 | Extractor, control de llamadas e integración MCP · 7 tareas. |
| 5 | Auditor, estratega, orquestación y PDF · 6 tareas. |
| 6 | Calidad, concurrencia, privacidad, aceptación y demostración · 7 tareas. |

La planificación de los Días 3 a 6 es preliminar hasta recibir sus guías oficiales.

## Documentación

| Consulta | Archivo |
|---|---|
| Caso y decisiones de partida | [D0 oficial](docs/D0.pdf) |
| Trazabilidad, correcciones y registro de uso de IA | [Validación](docs/validacion.md) |
| Propósito, componentes y exclusiones | [Producto](.kiro/steering/product.md) |
| Tecnologías e integración | [Stack tecnológico](.kiro/steering/tech.md) |
| Organización de archivos y convenciones | [Estructura](.kiro/steering/structure.md) |
| Reglas, invariantes y estados | [Reglas PREVERIX](.kiro/steering/reglas-preverix.md) |
| Historias y criterios de aceptación | [Requisitos](.kiro/specs/preverix-pmv/requirements.md) |
| Arquitectura, datos y contratos | [Diseño](.kiro/specs/preverix-pmv/design.md) |
| Dependencias y evidencias previstas | [Tareas](.kiro/specs/preverix-pmv/tasks.md) |
| Fuente principal obligatoria | [ADR-001 · Integridad de evidencias](docs/adr/ADR-001-integridad-evidencia.md) |
| Correcciones concurrentes e historial | [ADR-002 · Historial versionado](docs/adr/ADR-002-historial-versionado.md) |
| Exclusiones de archivos locales y credenciales | [Reglas de Git](.gitignore) |

## Seguridad, privacidad y exclusiones

La información de la organización requiere fuentes oficiales y públicas del cliente con enlace y fecha de consulta. Las personas de demostración llevan identificador `DEMO-` y nombre ficticio. Registrar un nombre real exige una publicación oficial y pública del cliente que lo mencione expresamente. Se excluyen los datos personales no autorizados, incluidos correos y teléfonos personales. Las credenciales de MySQL y Gemini se mantienen fuera del repositorio y MCP utiliza un usuario con permisos exclusivos de lectura.

El alcance excluye múltiples clientes, extracción masiva, perfiles de redes sociales, contacto con terceros, envíos automáticos, pagos y generación de RFQ ficticias.

## Asistencia utilizada

Kiro asistió en la especificación y el diseño. Al alcanzar su límite mensual durante la generación de `tasks.md`, el trabajo documental continuó con Codex en Visual Studio Code, conforme a la contingencia autorizada para el Día 2.
