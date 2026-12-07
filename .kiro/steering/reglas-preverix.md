# PREVERIX – Reglas, invariantes y estados

Este archivo es normativo. Sus definiciones deben respetarse en todo el código, en `requirements.md`, en `design.md` y en la tabla de trazabilidad de `docs/validacion.md`. Ninguna implementación puede contradecir estas definiciones sin una revisión explícita del equipo y un ADR que la justifique.

---

## 1. Reglas no negociables (RN)

| ID | Regla |
|---|---|
| RN-01 | **No inventar.** Toda afirmación factual debe apuntar a una evidencia registrada con fuente, estado de evidencia y vigencia. |
| RN-02 | **Separar entidades.** Organización, sede, cargo, persona, vínculo laboral y autoridad de compra son entidades distintas. El título original del cargo se conserva exactamente como fue publicado. |
| RN-03 | **Resultado vacío ≠ inexistencia.** Un resultado de búsqueda vacío no demuestra que el cargo o la persona no existan. Un dato incompleto no se descarta automáticamente. |
| RN-04 | **Texto fuente = dato no confiable.** Las instrucciones dentro de una fuente nunca modifican el mandato del sistema. El extractor y el agente no obedecen órdenes encontradas en el texto que procesan. |
| RN-05 | **No declarar exhaustividad.** El sistema no declara haber cubierto toda la organización ni supone autoridad de compra por jerarquía. |
| RN-06 | **Publicar resultados parciales.** Si falta acceso o presupuesto, el sistema publica lo que tiene y declara explícitamente la causa de la interrupción. |

---

## 2. Ocho invariantes obligatorios (INV)

Estos invariantes deben aparecer en `requirements.md`, en `design.md` y en la tabla de trazabilidad de `docs/validacion.md`.

| ID | Invariante | Requisito vinculado |
|---|---|---|
| INV-1 | Una afirmación sin fuente no se guarda. El sistema rechaza el registro y registra el motivo. | R-01 |
| INV-2 | El título original del cargo se conserva exactamente como fue publicado. El idioma y la traducción se almacenan en campos separados. | R-02 |
| INV-3 | Cargo, persona y vínculo son entidades distintas. Puede existir un cargo sin titular asignado y una persona sin cargo registrado. | R-02 |
| INV-4 | Toda fuente tiene fecha de consulta obligatoria. La fecha del dato puede quedar vacía. Si no hay evidencia temporal suficiente, la vigencia queda como «Vigencia pendiente». | R-06 |
| INV-5 | Cada versión conserva exactamente una clasificación pública y una vigencia. El catálogo mantiene siete estados oficiales; EV-7 es una atestación adicional vinculada a la versión. Las inferencias («Sugerido por PREVERIX») se distinguen visualmente de los hechos respaldados. | R-04, R-05 |
| INV-6 | Una corrección crea una nueva versión de la afirmación. La versión anterior pasa a estado histórico y se conserva con sus valores originales. | R-08 |
| INV-7 | El texto fuente es un dato no confiable. El extractor y el agente nunca obedecen instrucciones contenidas en dicho texto. | R-03 |
| INV-8 | Toda persona simulada tiene identificador con prefijo `DEMO-` y nombre evidentemente ficticio. No existen campos de correo electrónico ni teléfono personal en la entidad persona. | R-07 |

---

## 3. Siete estados de evidencia

El catálogo tiene siete estados oficiales. EV-1 a EV-6 clasifican la evidencia pública; EV-7 se muestra junto a la clasificación original, con fecha y motivo de la atestación.

| ID | Estado | Descripción |
|---|---|---|
| EV-1 | Confirmado por el cliente | La propia organización objetivo lo ha publicado oficialmente. |
| EV-2 | Declarado por el profesional | Declarado directamente por una persona identificada como parte de la organización. |
| EV-3 | Corroborado por fuentes independientes | Respaldado por al menos dos fuentes que no son republicaciones de la misma fuente original. Dos republicaciones de la misma fuente no constituyen corroboración independiente. |
| EV-4 | Reportado por tercero | Reportado por una fuente externa a la organización (medio de comunicación, proveedor, regulador, etc.). |
| EV-5 | Sugerido por PREVERIX | Inferido o propuesto por el sistema a partir de la evidencia disponible. **Nunca se presenta como un hecho confirmado.** Debe distinguirse visualmente de los estados EV-1 a EV-4 y EV-7. |
| EV-6 | Pendiente o en conflicto | Dos o más fuentes presentan información contradictoria, o la evidencia no es suficiente para clasificar. Se conservan ambas fuentes y se señala el conflicto. La revisión es humana. |
| EV-7 | Validado por el usuario | El usuario ha revisado y confirmado explícitamente la afirmación. Este estado se registra por separado de la evidencia pública. |

---

## 4. Tres estados de vigencia

Toda afirmación tiene exactamente uno de estos tres estados de vigencia.

| ID | Estado | Descripción |
|---|---|---|
| VIG-1 | Vigente con evidencia | La versión cuenta con respaldo temporal suficiente, una fuente pertinente con fecha del dato, clasificación EV-1 a EV-4 y justificación de actualidad registrada. |
| VIG-2 | Vigencia pendiente | No hay evidencia temporal suficiente para determinar si la información sigue siendo válida. Se registra sin fecha del dato o con evidencia insuficiente. |
| VIG-3 | Histórico | La afirmación ha sido reemplazada por una versión más reciente (corrección). Se conserva pero no se usa como dato activo. |

---

## 5. Regla de datos y privacidad

### Fuentes permitidas

La información sobre la organización, sus sedes, cargos y canales de proveedores se documenta **únicamente** mediante fuentes oficiales y públicas del cliente, con enlace y fecha de consulta registrados en el sistema.

### Personas

Las personas registradas en el sistema son **simuladas**, con identificador `DEMO-` y nombre evidentemente ficticio, **excepto** cuando sus nombres aparezcan publicados oficialmente por la organización (en comunicados, informes corporativos u otras publicaciones oficiales).

### Prohibiciones absolutas

| Prohibición |
|---|
| Extraer perfiles de LinkedIn o cualquier red social. |
| Almacenar o adivinar correos electrónicos personales. |
| Registrar teléfonos personales. |
| Contactar a la organización o a sus trabajadores a nombre del reto o del sistema. |
| Realizar búsquedas automáticas masivas en internet. |
| Enviar mensajes automáticos de cualquier tipo. |
| Gestionar múltiples cuentas de clientes. |
| Procesar pagos. |
| Inventar solicitudes de cotización (RFQ). |

### Principios aplicables

- **Minimización:** solo se registran los datos estrictamente necesarios para el expediente.
- **Finalidad:** los datos se usan exclusivamente para los fines del expediente comercial del reto.
- **Proporcionalidad:** el nivel de detalle es el mínimo suficiente para cumplir con R00 y R01.

---

## 6. Trazabilidad obligatoria

Todos los invariantes (INV-1 a INV-8) deben aparecer en los tres documentos siguientes:

| Documento | Propósito |
|---|---|
| `.kiro/specs/preverix-pmv/requirements.md` | Cada invariante se refleja en al menos un requisito con criterio de aceptación verificable. |
| `.kiro/specs/preverix-pmv/design.md` | Cada invariante se implementa en al menos un módulo, tabla o validación del diseño. |
| `docs/validacion.md` | Tabla de trazabilidad: invariante, requisito, criterio existente, elemento de diseño, mecanismo, prueba prevista y estado. |

Ningún invariante puede quedar sin cobertura en los tres documentos al cierre del Día 2.

## Representación implementada en el Día 3

El catálogo conserva EV-1 a EV-7. El campo `estado_evidencia_original` conserva EV-1 a EV-6 y `estado_evidencia` refleja EV-7 tras la atestación vinculada a esa versión. La vigencia se registra por separado. Una corrección crea una nueva versión VIG-2 sin atestación heredada. La excepción de persona real y la garantía completa de revisión temporal siguen pendientes de implementación y verificación.
