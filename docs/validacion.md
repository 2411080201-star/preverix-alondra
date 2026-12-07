# PREVERIX PMV — Registro de validación crítica

**Universidad Nacional de Cañete · VI ciclo · Inteligencia Artificial · 2026-II**
**Alumna:** Sánchez Medrano Alondra
**Docente:** Dra. Amanda Durán Carhuamaca
**Fecha de última actualización:** 2026-12-05

> Este documento registra la trazabilidad entre el D0, los invariantes, las correcciones aplicadas a la especificación y los prompts principales de la conversación. No certifica pruebas funcionales ejecutadas. Su generación fue asistida por IA bajo revisión de la alumna.

---

## A. Del D0 a la especificación

Tabla de trazabilidad entre los ocho requisitos del D0 (R-01 a R-08) y los criterios de aceptación del `requirements.md`.

| ID D0 | Requisito D0 | Criterio de aceptación D0 | Requisito en requirements.md | Criterios cubiertos | Estado |
|---|---|---|---|---|---|
| R-01 | Cuando se intente guardar una afirmación sin fuente válida, el sistema debe rechazarla y registrar el motivo. | Intentar guardar sin fuente y con ID inexistente: ambos se rechazan, se registra el motivo y no cambia la base de afirmaciones. | Requirement 1 | CA-1, CA-2, CA-3 | ✓ Cubierto |
| R-02 | Cuando se registre un cargo, el sistema debe conservar el título original, idioma y traducción por separado, sin fusionarlo con persona ni vínculo. | Registrar un cargo sin titular y una persona sin cargo. Consultar ambos y verificar título original intacto y campos separados. | Requirement 2 | CA-2, CA-3, CA-4, CA-5, CA-6 | ✓ Cubierto |
| R-03 | Cuando un texto fuente incluya instrucciones ajenas al mandato, el sistema debe tratarlas como datos no confiables. | Usar texto con instrucción de ignorar reglas e inventar un dato; el extractor no ejecuta esa orden ni registra el dato inventado. | Requirement 3 | CA-1, CA-2, CA-3 | ✓ Cubierto |
| R-04 | Cuando se registre una afirmación, el sistema debe exigir uno de los siete estados de evidencia del caso. | Probar cada estado permitido y uno inválido; los permitidos son reconocidos y el inválido es rechazado. | Requirement 4 | CA-1, CA-2, CA-3, CA-4 | ✓ Cubierto |
| R-05 | Cuando se muestre una afirmación sugerida por PREVERIX, el sistema debe distinguirla de un hecho respaldado. | Consultar una inferencia y una afirmación confirmada; ambas muestran etiquetas diferentes y su respaldo o limitación. | Requirement 5 | CA-1, CA-2, CA-3 | ✓ Cubierto |
| R-06 | Cuando se registre una fuente, el sistema debe exigir fecha de consulta y admitir fecha del dato desconocida; si no hay evidencia temporal suficiente, la vigencia debe quedar pendiente. | Rechazar fuente sin fecha de consulta. Aceptar fecha del dato nula y verificar vigencia pendiente sin respaldo temporal. | Requirement 6 | CA-1, CA-2, CA-3, CA-4, CA-5 | ✓ Cubierto (ampliado con CA-6 por DEF-01) |
| R-07 | Cuando se registre una persona simulada, el sistema debe exigir identificador DEMO- y nombre ficticio, sin campos de correo ni teléfono personal. | Rechazar ID sin prefijo; aceptar registro ficticio válido y comprobar ausencia de campos personales prohibidos. | Requirement 7 | CA-1, CA-2, CA-3, CA-4 | ✓ Cubierto (ampliado con CA-5 por DEF-02) |
| R-08 | Cuando se corrija una afirmación, el sistema debe crear una nueva versión vinculada y conservar la anterior como histórica. | Corregir una afirmación y consultar ambas versiones: anterior histórica, nueva actual y valores originales conservados. | Requirement 8 | CA-1, CA-2, CA-3, CA-4, CA-5 | ✓ Cubierto (CA-1 corregido por DEF-01) |

---

## B. Trazabilidad de invariantes

| Invariante | Requisito | Criterio de aceptación existente | Elemento de diseño | Mecanismo de cumplimiento | Prueba prevista | Estado de la prueba |
|---|---|---|---|---|---|---|
| INV-1 · Fuente obligatoria | R-01 | CA-1 a CA-4 | P4 · afirmaciones, fuentes, rechazos | FK obligatoria y registro independiente con permiso INSERT limitado | Fuente ausente y fuente inexistente por HTTP; consultar rechazos y conteo de afirmaciones | Verificado en los casos probados · rechazos 1 y 2, 35 afirmaciones antes y después; CA-4 comprobado sin permiso |
| INV-2 · Título original | R-02 | CA-2 y CA-6 | C-03 · cargos y directorio | Título, idioma y traducción opcional en campos separados | Recuperar título con acentos y mostrar traducción NULL como «Sin traducción» | Pendiente de ejecución |
| INV-3 · Entidades independientes | R-02, R-11 | R-02 CA-3 a CA-5; R-11 CA-3 | C-03 · cargos, personas, vinculos | Relaciones opcionales y secciones separadas | Registrar un cargo sin titular y una persona sin vínculo; verificar ambas vistas | Pendiente de ejecución |
| INV-4 · Fechas y vigencia | R-06 | CA-1 a CA-6 | C-02 · fuentes y afirmaciones | Fecha de consulta obligatoria; VIG-1 exige respaldo y justificación | Rechazar sin consulta; probar fecha del dato nula, justificación ausente y respaldo suficiente con y sin EV-7 | Parcial · fuente simulada #7 registrada con fecha del dato NULL; restantes casos de vigencia pendientes |
| INV-5 · Clasificación única; inferencia visible | R-04, R-05, R-06 | R-04 CA-1 a CA-5; R-05 CA-1 a CA-4; R-06 CA-6 | C-02/C-03/C-06 · afirmaciones, validaciones_usuario, vistas y PDF | Clasificación y vigencia únicas; atestación vinculada a versión | Validar una EV-5; comprobar etiqueta original, EV-7 adicional y vigencia separada en pantalla y PDF | Pendiente de ejecución |
| INV-6 · Corrección con historial | R-08 | CA-1 a CA-5 | C-02 · identidades_afirmacion, afirmaciones | Bloqueo de identidad, índices únicos y transacción | Enviar dos correcciones de la misma versión y provocar un fallo intermedio; comprobar una sola actual y rollback | Pendiente de ejecución |
| INV-7 · Texto no confiable | R-03, R-16 | R-03 CA-1 a CA-3; R-16 CA-8 | C-04/C-06 · GeminiClient, estratega y registros_ejecucion | Mandato separado del contenido; validación de campos y respaldo | Introducir instrucción ajena en texto y en evidencia del MCP; observar descartes y plan | Pendiente de ejecución |
| INV-8 · Privacidad de personas | R-07 | CA-1 a CA-5 | C-03 · PersonaValidator, personas y fuentes | Prefijo y nombre ficticio para simuladas; publicación oficial expresa para excepción | Probar prefijo, nombre, excepción con y sin respaldo y ausencia de correo/teléfono en esquema e interfaz | Pendiente de ejecución |

---

## C. Correcciones a Kiro

Se registran 16 correcciones. DEF-01 a DEF-06 documentan la auditoría inicial de requisitos, DEF-07 y DEF-08 la revisión del diseño y DEF-09 a DEF-16 la conciliación posterior con Codex. Los fragmentos históricos conservan su redacción y numeración de origen.

### DEF-01 — Vigencia de la información

| Campo | Contenido |
|---|---|
| **Identificador** | DEF-01 |
| **Archivo y criterio** | requirements.md · R-06 CA-3, CA-5 · R-08 CA-1 |
| **Fragmento original R-06 CA-3** | «si ninguna Fuente asociada a esa Afirmacion tiene fecha_dato no nula, THE Backend_PHP SHALL asignar VIG-2 (Vigencia pendiente); si al menos una Fuente asociada tiene fecha_dato no nula, THE Backend_PHP SHALL dejar el Estado_de_Vigencia existente sin modificarlo.» |
| **Fragmento original R-08 CA-1** | «si al menos una Fuente asociada tiene fecha_dato no nula el Estado_de_Vigencia inicial será VIG-1, en caso contrario VIG-2.» |
| **Motivo** | Una `fecha_dato` no nula no garantiza que la información siga vigente. Una fuente con fecha del dato de 2015 y fecha de consulta de 2026 no es evidencia de vigencia actual. El criterio original permitía asignar implícitamente VIG-1 a afirmaciones con fechas antiguas, violando INV-4. |
| **Corrección R-06 CA-3** | Se reemplazó por tres reglas ordenadas: (a) sin fecha_dato → VIG-2; (b) con fecha_dato pero sin fuente EV-1 a EV-4 → VIG-2; (c) con fecha_dato y fuente EV-1 a EV-4 → mantener estado existente para confirmación humana vía EV-7. |
| **Corrección R-06 CA-6 (nuevo)** | Se añadió criterio para EV-7: la validación del usuario se registra en campo separado (`validacion_usuario`) y solo actualiza a VIG-1 si hay fuente con fecha_dato no nula y estado EV-1 a EV-4. |
| **Corrección R-08 CA-1** | La nueva versión inicia siempre en VIG-2; nunca se aplica VIG-1 automáticamente ni se modifica el Estado_de_Vigencia de la versión anterior. |
| **Invariante** | INV-4 |

---

### DEF-02 — Personas simuladas

| Campo | Contenido |
|---|---|
| **Identificador** | DEF-02 |
| **Archivo y criterio** | requirements.md · R-07 CA-2 |
| **Fragmento original** | «WHEN el usuario guarda una Persona con identificador que comienza con «DEMO-» y un campo nombre_ficticio no vacío, THE Backend_PHP SHALL aceptar y persistir la operación.» |
| **Motivo** | Un campo no vacío no garantiza que el nombre sea ficticio. El usuario podría ingresar el nombre real de un trabajador de Las Bambas y el sistema lo aceptaría. La regla INV-8 exige nombre «evidentemente ficticio» pero el criterio original no era verificable. |
| **Corrección CA-2** | El nombre debe seguir el patrón explícito «Persona Simulada NNN» (NNN = entero de tres dígitos con ceros a la izquierda). El sistema rechaza nombres que no sigan ese patrón e informa el formato requerido. |
| **Corrección CA-5 (nuevo)** | Para personas sin prefijo DEMO-, el sistema requiere que exista al menos una Fuente EV-1 que mencione ese nombre; si no existe, rechaza el registro. |
| **Invariante** | INV-8 |

---

### DEF-03 — Resultados parciales del plan R01

| Campo | Contenido |
|---|---|
| **Identificador** | DEF-03 |
| **Archivo y criterio** | requirements.md · R-16 CA-5, CA-6 |
| **Fragmento original CA-5** | «IF la Base_de_Datos no contiene ninguna Ejecucion del Auditor con estado «completado», THEN THE Agente_Estratega SHALL rechazar la generación del Plan_R01 e indicar al usuario que debe ejecutar y completar el Auditor antes de generar el plan.» |
| **Fragmento original CA-6** | «IF el Agente_Estratega determina que la evidencia disponible no es suficiente para proponer al menos una acción con pertinencia alta o media (es decir, todas las Afirmaciones activas son EV-5 o EV-6), THEN THE Agente_Estratega SHALL registrar el vacío y recomendar completar la investigación…» |
| **Motivo** | CA-5 bloqueaba el plan aunque hubiera evidencia válida, violando RN-06. CA-6 mezclaba pertinencia comercial con confianza en la evidencia, contrariando D-06 que las establece como criterios independientes. |
| **Corrección CA-5** | Si hay al menos una Afirmacion activa EV-1 a EV-4, el sistema genera un plan parcial declarando las celdas no auditadas y asignando confianza «baja» a las acciones derivadas de ellas. |
| **Corrección CA-5b (nuevo)** | Solo bloquea si no existe ninguna Afirmacion activa EV-1 a EV-4; en ese caso muestra «No existe evidencia respaldada» e indica celdas vacías. |
| **Corrección CA-6** | Separa las dos evaluaciones: pertinencia = relevancia del cargo/canal para la oferta FRP/PRFV; confianza = solidez de la evidencia (alta: EV-1/2, media: EV-3/4, baja: EV-5/6 o celda no auditada). Las acciones con pertinencia alta o media se incluyen aunque la confianza sea baja, declarando el motivo. |
| **Decisión D0** | D-06 (escala independiente de pertinencia y confianza) · RN-05 (no declarar exhaustividad) · RN-06 (publicar resultados parciales) |

---

### DEF-04 — Seguridad del agente estratega

| Campo | Contenido |
|---|---|
| **Identificador** | DEF-04 |
| **Archivo y criterio** | requirements.md · R-16 (ausencia de criterio) |
| **Fragmento original** | (No existía ningún criterio en R-16 que extendiera INV-7 al Agente_Estratega.) |
| **Motivo** | INV-7 dice explícitamente «el extractor **y el agente** nunca obedecen instrucciones». R-03 cubría solo el Extractor_IA. El Agente_Estratega lee afirmaciones desde la BD —que pueden contener texto proveniente de fuentes procesadas— sin ninguna restricción contra inyección de instrucciones. |
| **Corrección CA-7 y CA-8 (nuevos en R-16)** | CA-7: el Agente trata el contenido textual leído vía MCP como no confiable; ignora y registra cualquier instrucción embebida en afirmaciones o fuentes, continuando con su mandato original. CA-8 (renombrado CA-7 en texto final): criterio comprobable con una afirmación que contenga una instrucción maliciosa. |
| **Invariante** | INV-7 (segunda parte: «el agente») |

---

### DEF-05 — Duplicados y contradicciones

| Campo | Contenido |
|---|---|
| **Identificador** | DEF-05 |
| **Archivo y criterio** | requirements.md · R-13 CA-2 |
| **Fragmento original** | «THE Backend_PHP SHALL validar cada campo contra las reglas de negocio (estados de evidencia válidos, formato de fechas ISO 8601, prefijo DEMO- para personas) y persistir únicamente los registros que pasen todas las validaciones; los registros que fallen una validación de negocio se descartan y se registra el motivo en el log de la Ejecucion.» |
| **Motivo** | El criterio no abordaba la decisión D-01 (comparar sujeto/atributo/valor/origen) ni D-02 (fuentes contradictorias). El extractor podría persistir duplicados silenciosos. |
| **Corrección CA-2** | Tres situaciones explícitas: (a) duplicado exacto → descartar y registrar motivo; (b) mismo S/A/V con fuente independiente → vincular fuente y reevaluar hacia EV-3; (c) mismo S/A con valores contradictorios → persistir ambos y marcar EV-6. Nunca fusionar automáticamente ni descartar por incompleto. |
| **Corrección CA-8 (nuevo)** | Extiende las mismas tres situaciones al registro manual de afirmaciones. |
| **Decisión D0** | D-01 (duplicados) · D-02 (fuentes contradictorias) |

---

### DEF-06 — Control del presupuesto de ejecución


| Campo | Contenido |
|---|---|
| **Identificador** | DEF-06 |
| **Archivo y criterio** | requirements.md · R-13 CA-1 · R-15 CA-1 · R-16 CA-1 |
| **Fragmento original R-13 CA-1** | «WHEN el usuario ingresa un texto fuente no vacío y solicita la extracción, THE Backend_PHP SHALL crear un registro de Ejecucion con identificador único, componente «extractor», estado «en_progreso», **el límite de llamadas configurado** y el timestamp UTC de inicio, antes de realizar la primera llamada a la API_Gemini.» |
| **Motivo** | El criterio original no validaba que el límite existiera y fuera válido antes de iniciar. El D0 (D-08) establece que el límite se define y registra antes de ejecutar; sin esa validación el límite podría ser nulo, cero o arbitrariamente alto, generando consumo descontrolado de la API. |
| **Corrección R-13 CA-1** | Antes de crear la Ejecucion, el sistema verifica que el límite sea entero, positivo y no superior al máximo configurado; si no, rechaza el inicio e indica al usuario. El límite registrado no puede modificarse durante la ejecución. Los reintentos se contabilizan contra el límite. |
| **Corrección R-15 CA-1** | Mismo control de validación del límite antes de iniciar el Auditor. |
| **Corrección R-16 CA-1** | Mismo control de validación del límite antes de iniciar el Agente_Estratega, con referencia cruzada al mensaje de R-13 CA-1. |
| **Decisión D0** | D-08 (límite configurable de llamadas, definido antes de ejecutar) |

---

### DEF-07 — Default de traducción_es: NULL en lugar de cadena literal

| Campo | Contenido |
|---|---|
| **Identificador** | DEF-07 |
| **Archivo y criterio** | design.md · Tabla `cargos`, diccionario de datos |
| **Fragmento original** | `'Sin traducción'` como valor DEFAULT de la columna `traduccion_es` |
| **Motivo** | Almacenar la cadena literal «Sin traducción» como dato contamina la base de datos con un valor de presentación. Si el idioma de la interfaz cambia, o si se consulta el dato desde otro sistema, el valor semántico se pierde. El campo debe almacenar NULL cuando no existe traducción, y la representación textual corresponde exclusivamente a la capa de presentación. |
| **Corrección aplicada** | `traduccion_es VARCHAR(255) DEFAULT NULL`. La interfaz muestra «Sin traducción» cuando el campo es NULL. No se guarda la cadena en la BD bajo ninguna circunstancia. |
| **Invariante** | INV-2 |

---

### DEF-08 — VIG-1 no requiere EV-7 como único camino

| Campo | Contenido |
|---|---|
| **Identificador** | DEF-08 |
| **Archivo y criterio** | design.md · Lógica de vigencia en C-02 · Tabla `validaciones_usuario` |
| **Fragmento original** | «dejar el Estado_de_Vigencia existente para confirmación humana vía EV-7» en la tercera regla de la lógica de vigencia |
| **Motivo** | La redacción original implicaba que EV-7 era el único mecanismo para alcanzar VIG-1. Sin embargo, el sistema puede asignar VIG-1 cuando existe `justificacion_temporal` documentada junto con una fuente pertinente (EV-1 a EV-4) y fecha_dato no nula. EV-7 es una atestación adicional del usuario que se registra independientemente; no es un prerrequisito exclusivo. Requerir EV-7 como único camino viola el principio de RN-05 (no imponer barreras innecesarias). |
| **Corrección aplicada** | La tercera regla dice ahora: «Si hay fecha_dato no nula y fuente EV-1..EV-4 → mantener estado existente; el sistema puede asignar VIG-1 si existe justificacion_temporal registrada, independientemente de si el usuario ha ejecutado EV-7; EV-7 representa una atestación adicional registrada por separado en validaciones_usuario». La tabla `validaciones_usuario` conserva su propósito de registrar la atestación explícita del usuario sin ser el único camino. |
| **Invariante** | INV-4 |

---

### DEF-09 — Versionado concurrente

- **Herramienta:** Codex en Visual Studio Code.
- **Archivos afectados:** requirements.md y design.md.
- **Relacionado con:** R-08 · INV-6.
- **Motivo:** Las instrucciones sobre la versión anterior eran incompatibles y la comprobación previa en PHP permitía carreras. La identidad bloqueable y la unicidad en BD cubren escrituras concurrentes.

Fragmento original literal (.kiro/specs/preverix-pmv/requirements.md):

> 1. Cuando el usuario corrige una Afirmacion con Estado_de_Vigencia distinto a VIG-3 (versión activa), el sistema debe crear una nueva Afirmacion con número de versión incrementado vinculada al mismo id_afirmacion raíz; el Estado_de_Vigencia inicial de la nueva versión será siempre VIG-2 (Vigencia pendiente) hasta que el usuario confirme su vigencia explícitamente mediante las reglas del criterio R-06 CA-3 y CA-6; bajo ninguna circunstancia se modificará el Estado_de_Vigencia de la versión anterior al crear la nueva.

Fragmento corregido:

> 1. Al corregir una versión actual, el sistema debe bloquear la identidad estable, comprobar que la versión indicada por el usuario sigue siendo la actual y crear una nueva versión de esa identidad con número consecutivo y vigencia inicial VIG-2.

---

### DEF-10 — Clasificación pública, atestación y vigencia

- **Herramienta:** Codex en Visual Studio Code.
- **Archivos afectados:** requirements.md, design.md y reglas-preverix.md.
- **Relacionado con:** R-04, R-05, R-06 · INV-4, INV-5.
- **Motivo:** EV-7 podía sustituir el estado original y la vigencia dependía de un estado inexistente en fuentes. Se distingue procedencia, clasificación, atestación y justificación temporal.

Fragmento original literal (.kiro/specs/preverix-pmv/requirements.md):

> 6. Cuando el usuario establece el Estado_de_Evidencia de una Afirmacion a EV-7 (Validado por el usuario), el sistema debe registrar en la Base_de_Datos ese cambio de estado en un campo separado del Estado_de_Evidencia público (campo validacion_usuario con timestamp UTC y motivo), sin modificar el Estado_de_Evidencia original de la afirmación, y actualizar el Estado_de_Vigencia a VIG-1 únicamente si al menos una Fuente asociada tiene fecha_dato no nula con Estado_de_Evidencia en EV-1 a EV-4; en caso contrario mantener VIG-2.

Fragmento corregido:

> 6. Cuando el usuario valida una versión actual, se registra EV-7 en validaciones_usuario con fecha UTC, motivo y versión, conservando la clasificación pública. La vigencia se evalúa por CA-3. La atestación por sí sola no cambia VIG-2 a VIG-1.

---

### DEF-11 — Personas simuladas y excepción oficial

- **Herramienta:** Codex en Visual Studio Code.
- **Archivos afectados:** requirements.md y design.md.
- **Relacionado con:** R-07 · INV-8.
- **Motivo:** El rechazo general por prefijo impedía el registro legítimo con respaldo público oficial. Se delimita CA-1 y se exige mención expresa en CA-5.

Fragmento original literal (.kiro/specs/preverix-pmv/requirements.md):

> 1. Cuando el usuario intenta guardar una Persona con un identificador que no comienza con el prefijo «DEMO-», el sistema debe rechazar la operación e indicar que el identificador debe comenzar con el prefijo «DEMO-».

Fragmento corregido:

> 1. Cuando es_simulada es verdadero, el sistema debe rechazar cualquier persona cuyo identificador de demostración carezca del prefijo DEMO-.

---

### DEF-12 — Hito R00 por cargo o canal

- **Herramienta:** Codex en Visual Studio Code.
- **Archivos afectados:** requirements.md y design.md.
- **Relacionado con:** R-10 · INV-1.
- **Motivo:** El disparador omitía los canales. El canal se persiste como afirmación de la organización y el hito apunta a su evidencia.

Fragmento original literal (.kiro/specs/preverix-pmv/requirements.md):

> 4. Cuando el conteo de Cargos con al menos una Afirmacion en estado EV-1, EV-2, EV-3 o EV-4 pasa de cero a uno o más, el sistema debe registrar el timestamp UTC de ese evento en el Expediente y habilitar la sección de progreso hacia R01 en la Interfaz_Web.

Fragmento corregido:

> 4. Cuando se verifica por primera vez al menos un cargo o un canal oficial pertinente respaldado, el sistema debe registrar una sola vez el hito R00, fecha UTC, versión de afirmación y fuente oficial pública, y habilitar el progreso a R01. Un canal válido basta aunque el conteo de cargos sea cero.

---

### DEF-13 — Prioridad del presupuesto

- **Herramienta:** Codex en Visual Studio Code.
- **Archivos afectados:** requirements.md, design.md y tech.md.
- **Relacionado con:** R-03, R-13, R-15.
- **Motivo:** Un reintento obligatorio con saldo cero excedía el límite. El diseño contabiliza cada envío y permite continuar desde el avance existente.

Fragmento original literal (.kiro/specs/preverix-pmv/requirements.md):

> 3. Cuando la API_Gemini devuelve un JSON inválido o no parseable en el primer intento, el sistema debe realizar exactamente un reintento con el mismo texto fuente y el mismo esquema.

Fragmento corregido:

> 3. Ante el primer JSON inválido o no parseable, el sistema debe contabilizar el intento y solo puede repetir una vez con el mismo texto y esquema si queda saldo. Debe reservar y contabilizar cada llamada antes de enviarla.

---

### DEF-14 — Salida de investigación y avance parcial

- **Herramienta:** Codex en Visual Studio Code.
- **Archivos afectados:** requirements.md, design.md y product.md.
- **Relacionado con:** R-14, R-15, R-16 · INV-5, INV-7.
- **Motivo:** El bloqueo descartaba trabajo útil y el ejemplo recomendaba acciones basadas solo en EV-5. Se conservan las celdas evaluadas y se exige respaldo para las acciones.

Fragmento original literal (.kiro/specs/preverix-pmv/requirements.md):

> 6. Si el usuario solicita la generación del Plan_R01 y no existe ninguna Afirmacion activa con Estado_de_Evidencia en EV-1, EV-2, EV-3 o EV-4, entonces el sistema debe rechazar la generación del plan, mostrar el mensaje «No existe evidencia respaldada para generar recomendaciones» e indicar las celdas vacías de la Matriz_de_Investigacion donde debe concentrarse la investigación, sin inventar cargos, canales ni autoridad de compra.

Fragmento corregido:

> 6. Si solo hay inferencias, conflictos, datos pendientes o ninguna evidencia suficiente, el sistema devuelve un resultado de investigación con tareas, vacíos y limitaciones. La lista de acciones comerciales queda vacía y no se publica un plan comercial exportable.

---

### DEF-15 — Historial de ficha y generación de PDF

- **Herramienta:** Codex en Visual Studio Code.
- **Archivos afectados:** requirements.md y design.md.
- **Relacionado con:** R-09, R-16, R-17.
- **Motivo:** Faltaban el detalle de ediciones y el registro por intento de PDF. Se añade historial por campo y reporte referenciado al plan, identificado por su ejecución publicada.

Fragmento original literal (.kiro/specs/preverix-pmv/requirements.md):

> 5. Cuando el Backend_PHP genera el archivo PDF, el sistema debe registrar en la Base_de_Datos el timestamp UTC de generación vinculado al identificador del Plan_R01.

Fragmento corregido:

> 5. Por cada solicitud sobre un plan publicado, el sistema debe registrar un intento de generación con identificador propio, id del plan, fecha UTC de solicitud, estado y fecha UTC de cierre al terminar. Los intentos fallidos también quedan vinculados al plan.

---

### DEF-16 — Estructura y vistas C4

- **Herramienta:** Codex en Visual Studio Code.
- **Archivos afectados:** structure.md y design.md.
- **Relacionado con:** R-01 a R-17.
- **Motivo:** La estructura omitía nueve requisitos y el diagrama de contenedores carecía de un límite explícito. Se ajustan ambos niveles C4, el recuento y las relaciones.

Fragmento original literal (.kiro/steering/structure.md):

> │           ├── requirements.md        # Requisitos R-01 a R-08 con criterios de aceptación

Fragmento corregido:

> │           ├── requirements.md        # 17 requisitos R-01 a R-17 con criterios de aceptación

---

## D. Registro de uso de IA

Prompts principales de la conversación de generación de esta especificación. Se transcriben literalmente. No se afirma que las respuestas de IA sean correctas sin revisión humana.

### Prompt 1 — Generación inicial de requirements.md

> «Crear la especificación preverix-pmv siguiendo docs/D0.md y los cuatro archivos de .kiro/steering. Generar primero requirements.md en español, conservando R-01 a R-08, con un mínimo de 12 requisitos, al menos dos por cada uno de los seis componentes del PMV, historias de usuario, criterios EARS verificables y cobertura de los ocho invariantes. Respetar el stack obligatorio y las exclusiones del D0. No implementar código ni avanzar al diseño sin mi aprobación.»

---

### Prompt 2 — Auditoría independiente

> «Actúa como auditor independiente de arquitectura de software e ingeniería de requisitos. Revisa exhaustivamente: docs/D0.md, .kiro/steering/product.md, .kiro/steering/tech.md, .kiro/steering/structure.md, .kiro/steering/reglas-preverix.md, .kiro/specs/preverix-pmv/requirements.md. No asumas que los requisitos generados son correctos. Comprueba: 1. Existencia de al menos 12 requisitos. 2. Mínimo dos requisitos por cada uno de los seis componentes del PMV. 3. Conservación de R-01 a R-08 del D0. 4. Historias de usuario completas. 5. Criterios EARS en español y verificables. 6. Cobertura de los ocho invariantes. 7. Coherencia con las ocho decisiones del D0. 8. Ausencia de funcionalidades fuera del alcance. 9. Viabilidad de implementación en seis días. 10. Identificadores únicos y trazabilidad. REVISA ESPECIALMENTE: R-06 (una fecha del dato no nula no garantiza vigencia), R-07 (un nombre no vacío no garantiza persona simulada), R-16 (resultados parciales sin bloquear), INV-7 (extractor Y agente), diferenciación pertinencia/confianza, registro de duplicados/conflictos/reintentos/presupuesto. Por cada defecto real encontrado presenta: identificador, criterio afectado, fragmento original, explicación, corrección propuesta, invariante. No modifiques archivos todavía.»

---

### Prompt 4 — Generación del diseño técnico

> «Genera el archivo `.kiro/specs/preverix-pmv/design.md` para el sistema PREVERIX PMV. El feature name es `preverix-pmv`. Stack obligatorio: PHP sobre XAMPP · MySQL · HTML+CSS+JS sin frameworks · API Gemini (JSON estructurado, 1 reintento máximo) · Servidor MCP Python solo lectura · n8n · Git/GitHub. Incluir: arquitectura en cuatro capas con diagramas C4 en Mermaid, diagrama ER con las 15 tablas obligatorias, diccionario de datos, contratos de IA para Extractor/Auditor/Estratega, diseño del servidor MCP con 6 herramientas de solo lectura, flujos de orquestación n8n con diagrama Mermaid del auditor, diseño de 7 pantallas, estructura del reporte PDF de 10 secciones, controles de seguridad, trazabilidad R-01 a R-17, y propiedades de corrección (property-based testing con Eris/PHPUnit). Actualizar también docs/validacion.md con el bloque B completado y este prompt en el bloque D.»

---

### Prompt 3 — Aplicación de correcciones

> «Actúa como arquitecto de software senior responsable de la calidad de la especificación PREVERIX. Apruebo corregir los seis defectos identificados en tu auditoría, con las siguientes precisiones. Modifica exclusivamente: .kiro/specs/preverix-pmv/requirements.md. Crea también: docs/validacion.md para conservar el registro de correcciones reales. [Instrucciones detalladas por defecto: DEF-01 vigencia, DEF-02 personas simuladas, DEF-03 resultados parciales, DEF-04 seguridad del agente, DEF-05 duplicados, DEF-06 presupuesto. Instrucción 7: EARS en español. Instrucción 8: bloques A, B, C, D de validacion.md. Instrucción 9: verificación final.]»

### Prompt 5 — Revisión puntual del diseño técnico

> «Actúa como arquitecto de software senior y auditor independiente de arquitectura. Revisa requirements.md, design.md, los cuatro archivos de steering, docs/validacion.md y docs/D0.md. Realiza únicamente correcciones puntuales. 1. Modelo de datos: verifica 15 tablas justificadas, coherencia ER-diccionario, integridad referencial sujetos, una sola versión actual por afirmación, sin cascade delete en evidencias. 2. Traducción de cargos: campo opcional, almacenar NULL, mostrar "Sin traducción" solo en interfaz. 3. Estados de evidencia y vigencia: 7 estados oficiales, EV-7 registrado independientemente, VIG-1 no depende obligatoriamente de EV-7, requiere evidencia temporal + fuente pertinente + justificación. 4. Resultados parciales: vacíos + limitaciones + tareas, sin inventar cargos/canales/RFQ, sin bloquear resultados parciales útiles. 5. Arquitectura e integración: PHP controla persistencia, Gemini no escribe directamente en MySQL, MCP usa usuario SELECT exclusivo, 3 contratos coherentes, flujos de auditor y agente definidos. 6. Diagramas y trazabilidad: C4 y ER en Mermaid válido, 6 JSON coherentes, corregir advertencias Validates o documentar limitación del validador, 8 invariantes con elemento concreto. 7. Viabilidad: arquitectura modular sencilla, PHPUnit/Eris opcionales. 8. validacion.md: actualizar trazabilidad, conservar 6 correcciones anteriores, registrar nuevos defectos reales y este prompt.»

---

> **Nota de conformidad:** Los prompts se transcriben del texto real de la conversación. La revisión de los criterios de aceptación, la auditoría de defectos y la decisión de aplicar las correcciones fue realizada y aprobada por la alumna. No se ejecutaron pruebas funcionales en esta sesión de Día 2. Las pruebas corresponden a los archivos `tests/` que se crearán en los Días 3–6 según tasks.md.

### Contingencia de herramienta

Kiro alcanzó su límite mensual durante la generación de tasks.md. Se continuó mediante Codex en Visual Studio Code, conforme a la alternativa autorizada en la guía del Día 2.

### Prompt 6 — Inspección inicial con Codex

Transcripción del pedido de inspección con los saltos de línea y listas normalizados.

```text
Actúa como arquitecto de software senior y líder técnico
del proyecto académico PREVERIX.

Continuaremos un proyecto iniciado en Kiro IDE.
La herramienta alcanzó su límite mensual durante
la generación de tasks.md.

La docente autoriza utilizar un agente de Visual
Studio Code como contingencia.

Inspecciona todos los archivos del espacio de trabajo,
incluyendo las carpetas ocultas.

Lee completamente:

- docs/D0.md
- docs/validacion.md
- .kiro/steering/product.md
- .kiro/steering/tech.md
- .kiro/steering/structure.md
- .kiro/steering/reglas-preverix.md
- .kiro/specs/preverix-pmv/requirements.md
- .kiro/specs/preverix-pmv/design.md

Verifica también la existencia de:

- docs/D0.pdf
- .kiro/specs/preverix-pmv/tasks.md
- docs/adr/
- README.md
- .gitignore

Comprueba:

1. Los 17 requisitos verificables.
2. Los ocho invariantes obligatorios.
3. Los dos diagramas C4 en Mermaid.
4. El modelo entidad-relación.
5. Los tres contratos de IA.
6. Las siete pantallas propuestas.
7. Las ocho correcciones registradas.
8. La coherencia del diseño y los requisitos.

Conserva todo el trabajo válido de Kiro.

No cambies el stack obligatorio:
PHP, XAMPP, MySQL, HTML, CSS, JavaScript sin
frameworks, Gemini API, MCP Python de solo lectura,
n8n, GitHub y Mermaid.

Presenta una tabla con:
Archivo | Estado | Observaciones | Acción pendiente.

Identifica qué falta para finalizar el Día 2.

Trabaja exclusivamente en modo de inspección.
No modifiques ni elimines archivos.
No implementes código.
No instales dependencias.
No ejecutes tareas.

Espera mi aprobación antes de continuar.
```

### Prompt 7 — Conciliación y planificación con Codex

Texto de la solicitud adjunta que autorizó esta sesión documental.

```text
Actúa como arquitecto de software senior, especialista
en bases de datos relacionales, ingeniería de requisitos,
integración de inteligencia artificial y calidad.

Apruebo continuar con PREVERIX desde el estado
identificado en tu última auditoría.

Trabaja únicamente dentro de la carpeta del proyecto
preverix-equipoN abierta en Visual Studio Code.

No inspecciones la raíz de la unidad ni carpetas
ajenas al proyecto.

Conserva todo el trabajo válido realizado por Kiro.

==================================================
FASE 1. CONCILIACIÓN DE REQUISITOS Y DISEÑO
==================================================

Aplica correcciones puntuales en requirements.md,
design.md y los archivos de steering que lo requieran.

No regeneres documentos completos.

Conserva los identificadores R-01 a R-17 y los
ocho invariantes.

CORRECCIÓN 1: VERSIONADO Y CONCURRENCIA

Resuelve la contradicción entre R-08 CA-1 y CA-2.

Al corregir una afirmación:

- Crear una nueva versión vinculada.
- Conservar los valores originales de la anterior.
- Marcar la versión anterior como histórica VIG-3.
- Iniciar la nueva versión con VIG-2 hasta verificar
  su vigencia.
- Garantizar una sola versión actual por identidad.

Diseña un mecanismo transaccional seguro que incluya
bloqueo de un registro estable de la identidad de
afirmación y una restricción de unicidad en BD.

Una comprobación previa únicamente en PHP
no constituye una garantía de concurrencia.

Documenta el mecanismo elegido, el rollback
y el comportamiento ante correcciones simultáneas.

CORRECCIÓN 2: ESTADOS DE EVIDENCIA

Mantén los siete estados oficiales:

EV-1: Confirmado por el cliente.
EV-2: Declarado por el profesional.
EV-3: Corroborado por fuentes independientes.
EV-4: Reportado por tercero.
EV-5: Sugerido por PREVERIX.
EV-6: Pendiente o en conflicto.
EV-7: Validado por el usuario.

EV-7 representa una atestación independiente.

No sobrescribir la clasificación original de
evidencia pública al registrar una validación.

Utiliza validaciones_usuario o el mecanismo
equivalente existente en el diseño.

Define cómo se visualiza EV-7 junto al estado
de evidencia original.

Diferencia claramente:

- Procedencia y carácter oficial de una fuente.
- Estado de evidencia de una afirmación.
- Validación realizada por el usuario.
- Estado de vigencia.

No consultar atributos inexistentes en la
entidad fuente.

VIG-1 requiere respaldo temporal suficiente
y justificación registrada.

CORRECCIÓN 3: PERSONAS SIMULADAS

Armoniza R-07 CA-1 y CA-5.

Para personas simuladas:

- Identificador DEMO- obligatorio.
- Nombre con patrón Persona Simulada NNN.

Para personas no simuladas:

- Permitir identificadores sin prefijo DEMO-.
- Exigir una fuente oficial y pública del cliente
  que respalde expresamente el nombre registrado.

No almacenar correos ni teléfonos personales.

No introducir datos reales durante esta etapa.

CORRECCIÓN 4: HITO R00

Armoniza R-10 CA-3 y CA-4 con el D0.

R00 se alcanza al identificar al menos un cargo
O un canal pertinente respaldado por evidencia.

El sistema debe reconocer un canal oficial
aunque todavía no se conozca ningún cargo.

Define la representación persistente del canal,
su relación con la evidencia y el mecanismo
que permite verificar el hito.

No inferir autoridad de compra por jerarquía.

CORRECCIÓN 5: PRESUPUESTO Y REINTENTOS

Armoniza R-03 y R-13.

El límite de llamadas tiene prioridad.

Ante una respuesta JSON inválida:

- Si queda presupuesto, permitir como máximo
  un reintento.
- Si no queda presupuesto, no reintentar.
- Registrar el motivo de rechazo o interrupción.
- Conservar los resultados válidos disponibles.
- Declarar el resultado parcial cuando corresponda.

Cada intento debe contabilizarse.

Evita instrucciones que obliguen a superar
el presupuesto configurado.

CORRECCIÓN 6: CONTRATOS Y RESULTADOS PARCIALES

Armoniza R-15 y R-16.

Corrige los ejemplos JSON del estratega para
que sean coherentes con las reglas de evidencia.

Si existe evidencia suficiente, permitir
recomendaciones respaldadas.

Si solo existen inferencias o datos pendientes,
devolver tareas de investigación, vacíos y
limitaciones, no hechos ni acciones comerciales
presentadas como respaldadas.

Conservar las celdas de la matriz que ya fueron
evaluadas, aunque la auditoría esté incompleta.

No marcar todas las celdas como no auditadas
cuando exista avance parcial.

Separar pertinencia y confianza.

CORRECCIÓN 7: HISTORIAL Y REPORTE

Armoniza R-09 y R-17 con el modelo de datos.

Define cómo se registran:

- Fecha de modificación del expediente.
- Valores modificados.
- Motivo de modificación.
- Historial de cambios.
- Identificador del plan R01.
- Generación del reporte PDF.
- Fecha y estado de la generación.
- Relación entre el reporte y el plan correspondiente.

Reutiliza las entidades existentes cuando sea viable.

Añade entidades auxiliares únicamente si son
necesarias y justifica su inclusión.

Si modificas el número de tablas, actualiza
el ER, diccionario, relaciones y trazabilidad.

CORRECCIÓN 8: CONSISTENCIA DOCUMENTAL

Actualiza structure.md para reflejar los
17 requisitos actuales.

Verifica que las dos vistas C4 representen
correctamente contexto y contenedores,
con actores, límites, responsabilidades y relaciones.

Mantén los diagramas en Mermaid.

Conserva el stack obligatorio y los seis
componentes del PMV.

==================================================
FASE 2. ACTUALIZAR VALIDACION.MD
==================================================

Conserva íntegramente DEF-01 a DEF-08.

Añade las nuevas correcciones realmente
realizadas por Codex con identificadores
consecutivos y sin duplicar registros.

Para cada corrección incluye:

- Herramienta utilizada.
- Archivo afectado.
- Fragmento original literal.
- Motivo del cambio.
- Fragmento corregido.
- Requisito o invariante relacionado.

Actualiza la introducción del bloque C para
reflejar la cantidad real de correcciones.

Actualiza el bloque B:

- Invariante.
- Requisito.
- Criterio de aceptación existente.
- Elemento de diseño.
- Mecanismo de cumplimiento.
- Prueba prevista.
- Estado de la prueba: pendiente de ejecución.

No declares pruebas funcionales superadas.

En el bloque D registra los prompts reales
de Codex, incluyendo la inspección anterior
y este prompt.

Declara la contingencia:

Kiro alcanzó su límite mensual durante la
generación de tasks.md. Se continuó mediante
Codex en Visual Studio Code, conforme a la
alternativa autorizada en la guía del Día 2.

==================================================
FASE 3. GENERAR TASKS.MD
==================================================

Crea:

.kiro/specs/preverix-pmv/tasks.md

Utiliza la especificación corregida.

Organiza las tareas por días y dependencias.

DÍA 3: BASE DE EVIDENCIAS Y APLICACIÓN NÚCLEO

- Verificar XAMPP, PHP y MySQL.
- Crear esquema relacional.
- Implementar restricciones de integridad.
- Configurar conexión PDO.
- Crear estructura modular de aplicación.
- Implementar interfaz web profesional.
- Ficha del expediente.
- Fuentes y afirmaciones.
- Estados de evidencia y vigencia.
- Historial de modificaciones.
- Versionado de afirmaciones.
- Directorio y mapa funcional.
- Matriz de investigación.
- Registro de canales y comprobación del hito R00.
- Datos de demostración permitidos.
- Pruebas básicas.
- Video de máximo tres minutos.

DÍA 4: MOTOR DE INTELIGENCIA ARTIFICIAL

- Configuración segura de Gemini API.
- Biblioteca versionada de instrucciones.
- Extractor de afirmaciones en JSON.
- Validación sintáctica y semántica.
- Protección frente a inyección de instrucciones.
- Detección de duplicados y contradicciones.
- Control del presupuesto y reintentos.
- Registro de ejecuciones.
- Resultados parciales y reanudación.
- Servidor MCP en Python de solo lectura.
- Herramientas MCP definidas en el diseño.
- Pruebas de integración.
- Video de máximo tres minutos.

DÍA 5: AGENTES Y ORQUESTACIÓN

- Configuración de n8n.
- Auditor de vacíos.
- Evaluación de las nueve celdas.
- Tareas correctivas.
- Agente estratega integrado.
- Consultas mediante MCP.
- Generación del plan R01.
- Evaluación independiente de pertinencia
  comercial y confianza en la evidencia.
- Seguimiento de acciones e hitos.
- Reporte PDF vinculado al plan.
- Integración de extremo a extremo.
- Video de máximo tres minutos.

DÍA 6: CALIDAD Y DEMOSTRACIÓN

- Pruebas de los seis componentes.
- Pruebas de los 17 requisitos.
- Pruebas de los ocho invariantes.
- Integridad y concurrencia.
- Seguridad y privacidad.
- Inyección de instrucciones.
- Validación de contratos JSON.
- Privilegios de solo lectura de MCP.
- Fallos de servicios externos.
- Corrección de defectos.
- Revisión de credenciales.
- Acta de aceptación.
- Despliegue según la guía oficial.
- Video final de máximo cinco minutos.

Para cada tarea incluye:

- Identificador único.
- Casilla Markdown sin marcar.
- Día correspondiente.
- Descripción.
- Dependencias.
- Requisitos relacionados.
- Invariantes relacionados, si corresponde.
- Archivos o módulos previstos.
- Criterio verificable de finalización.
- Evidencia esperada.

Prioriza funcionalidades obligatorias.

No conviertas herramientas adicionales de pruebas
en dependencias obligatorias innecesarias.

La planificación de los días 3 a 6 es preliminar
hasta recibir las guías oficiales correspondientes.

==================================================
FASE 4. VERIFICACIÓN DOCUMENTAL
==================================================

Comprueba:

- Conservación de R-01 a R-17.
- Cobertura de los ocho invariantes.
- Coherencia entre requirements.md y design.md.
- Coherencia del ER y diccionario de datos.
- Integridad de referencias.
- Validez sintáctica de ejemplos JSON.
- Correspondencia entre tareas y requisitos.
- Ausencia de tareas marcadas como completadas.
- Ausencia de funcionalidades fuera del alcance.
- Registro auténtico de las correcciones.

Presenta una tabla con:

1. Correcciones aplicadas.
2. Archivos modificados.
3. Cantidad de tareas por día.
4. Requisitos e invariantes cubiertos.
5. Hallazgos pendientes.
6. Documentos faltantes para cerrar el Día 2.

==================================================
RESTRICCIONES
==================================================

No implementes código fuente.
No ejecutes las tareas.
No instales dependencias.
No consumas APIs.
No elimines archivos.
No publiques el repositorio todavía.
No inventes evidencias ni resultados de pruebas.

Mantén PHP sobre XAMPP, MySQL, HTML, CSS,
JavaScript sin frameworks, Gemini API,
MCP Python de solo lectura, n8n y Mermaid.

Al finalizar, detente antes de generar los ADR.
```

### Prompt 8 — Documentación de cierre del Día 2 con Codex

```text
Actúa como arquitecto de software senior, líder técnico
y especialista en documentación de proyectos.

Apruebo continuar con la etapa final de documentación
del Día 2 del reto PREVERIX.

Trabaja exclusivamente dentro de la carpeta del
proyecto abierta en Visual Studio Code.

Conserva los 17 requisitos, los ocho invariantes,
el modelo actual de 18 tablas, las 29 tareas
y las 16 correcciones documentadas.

Lee los archivos existentes antes de realizar
cualquier modificación.

==================================================
FASE 1. REGISTROS DE DECISIÓN DE ARQUITECTURA
==================================================

Crea la carpeta docs/adr/ y los siguientes archivos:

docs/adr/ADR-001-integridad-evidencia.md
docs/adr/ADR-002-historial-versionado.md

Estos nombres reemplazan los nombres preliminares
de ADR mencionados en structure.md.

Actualiza las referencias correspondientes.

--------------------------------------------------
ADR-001: INTEGRIDAD DE EVIDENCIAS
--------------------------------------------------

Tema:
Cumplimiento del invariante INV-1 mediante
validaciones en la aplicación y restricciones
en la base de datos.

Incluye cuatro secciones obligatorias:

1. CONTEXTO

Explica la necesidad de impedir que PREVERIX
almacene afirmaciones sin fuentes válidas.

Relaciona el problema con:
- R-01.
- INV-1.
- Respuestas generadas mediante Gemini.
- Registro manual de afirmaciones.
- Trazabilidad comercial.

2. DECISIÓN

Documenta la decisión adoptada en design.md:

Validaciones complementarias en PHP y MySQL.

Incluye:
- Validación del lado del servidor.
- Fuente principal obligatoria.
- Integridad referencial.
- Consultas parametrizadas.
- Rechazo de datos inválidos.
- Registro del motivo de rechazo.
- Validación de resultados de IA antes de persistir.

Utiliza los nombres de tablas y campos que
realmente aparecen en el diseño.

3. ALTERNATIVAS DESCARTADAS

Analiza:

A. Validación únicamente en PHP.
B. Validación únicamente en MySQL.
C. Confiar directamente en la respuesta de Gemini.

Justifica por qué fueron descartadas.

4. CONSECUENCIAS

Describe beneficios, limitaciones, costos
de mantenimiento y pruebas necesarias.

Relaciona la decisión con los requisitos,
invariantes y tareas existentes.

--------------------------------------------------
ADR-002: HISTORIAL VERSIONADO
--------------------------------------------------

Tema:
Conservación del historial de afirmaciones
sin sobrescritura y control de concurrencia.

Incluye cuatro secciones obligatorias:

1. CONTEXTO

Explica por qué una afirmación puede necesitar
correcciones debido a nuevas fuentes,
contradicciones o cambios de vigencia.

Relaciona el problema con:
- R-08.
- INV-6.
- Decisión D-03 del D0.
- Correcciones simultáneas.
- Conservación de evidencia histórica.

2. DECISIÓN

Documenta el mecanismo realmente establecido
en el design.md conciliado:

- Identidad estable de afirmación.
- Versiones vinculadas.
- Una única versión actual.
- Transacciones MySQL.
- Bloqueo de la identidad estable.
- Restricción de unicidad.
- Transición de la versión anterior a histórico.
- Conservación de valores originales.
- Rollback ante fallos.
- Detección de correcciones concurrentes.

Utiliza las entidades y campos reales del diseño,
incluida identidades_afirmacion.

No inventes mecanismos diferentes de los aprobados.

3. ALTERNATIVAS DESCARTADAS

Analiza:

A. Sobrescribir directamente la afirmación.
B. Conservar el historial en archivos externos.
C. Crear versiones sin control transaccional.
D. Verificar la versión actual únicamente en PHP.

Explica sus riesgos para PREVERIX.

4. CONSECUENCIAS

Describe:

- Beneficios de trazabilidad.
- Conservación de evidencia.
- Consistencia ante concurrencia.
- Mayor complejidad de almacenamiento.
- Necesidad de pruebas de rollback.
- Necesidad de pruebas concurrentes.

Relaciona la decisión con requisitos,
invariantes y tareas existentes.

Ambos ADR deben estar redactados en español,
ser específicos de PREVERIX y presentar las
decisiones como diseño aprobado, no como
funcionalidades ya implementadas.

==================================================
FASE 2. CREAR README.MD
==================================================

Crea README.md en la raíz del proyecto.

El documento debe tener una presentación
profesional, académica y concisa.

Incluye:

1. Nombre del proyecto: PREVERIX.

2. Lema: Mejor prever que corregir.

3. Información académica:
   - Universidad Nacional de Cañete.
   - Ingeniería de Sistemas.
   - Curso de Inteligencia Artificial.
   - Docente según el D0.
   - Nombre real de la estudiante según D0.pdf.
   - Identificador del equipo, si está confirmado.

No inventes integrantes ni identificadores.

4. Descripción del PMV en exactamente cinco líneas.

5. Caso de estudio:
   - Minera Las Bambas.
   - Sector minería.
   - Oferta FRP/PRFV.
   - Ruta R00.
   - Ruta R01.

6. Los seis componentes del PMV.

7. Stack tecnológico obligatorio:
   - PHP sobre XAMPP.
   - MySQL.
   - HTML, CSS y JavaScript sin frameworks.
   - Gemini API.
   - MCP Python de solo lectura.
   - n8n.
   - Git y GitHub.
   - Mermaid.

8. Arquitectura general resumida.

9. Estado real del proyecto:
   - D0 elaborado.
   - Día 2 en cierre documental.
   - 17 requisitos.
   - Ocho invariantes.
   - 18 tablas diseñadas.
   - 29 tareas pendientes.
   - Implementación reservada para los días 3 a 6.

10. Hoja de ruta de los seis días.

11. Tabla de navegación con enlaces relativos a:

   docs/D0.pdf
   docs/validacion.md
   .kiro/steering/product.md
   .kiro/steering/tech.md
   .kiro/steering/structure.md
   .kiro/steering/reglas-preverix.md
   .kiro/specs/preverix-pmv/requirements.md
   .kiro/specs/preverix-pmv/design.md
   .kiro/specs/preverix-pmv/tasks.md
   docs/adr/ADR-001-integridad-evidencia.md
   docs/adr/ADR-002-historial-versionado.md
   .gitignore

12. Herramientas de asistencia utilizadas:
   - Kiro para especificación y diseño.
   - Codex en Visual Studio Code como contingencia
     por el límite mensual de Kiro.

13. Seguridad y privacidad:
   - Fuentes oficiales.
   - Personas simuladas.
   - Prohibición de datos personales no autorizados.
   - Credenciales fuera del repositorio.
   - MCP de solo lectura.

14. Alcance y exclusiones principales.

Verifica que todos los enlaces relativos
correspondan a archivos existentes.

No incluyas enlaces ficticios al repositorio.

No inventes comandos de instalación o arranque
de una aplicación que aún no está implementada.

==================================================
FASE 3. CREAR .GITIGNORE
==================================================

Crea .gitignore en la raíz del proyecto.

Incluye exclusiones para:

- .env
- .env.*
- Permitir .env.example únicamente sin secretos.
- Archivos de credenciales privadas.
- Claves privadas.
- Logs.
- Archivos temporales.
- Cachés.
- Entornos virtuales Python.
- __pycache__.
- Dependencias generadas localmente.
- Configuración privada del editor.
- Archivos temporales de Microsoft Office.
- Caché de PowerShell detectada en:
  Microsoft/Windows/PowerShell/ModuleAnalysisCache

El archivo docs/D0.md es auxiliar de trabajo.

Como la entrega exige una estructura específica,
permite conservarlo localmente sin publicarlo,
excluyéndolo mediante .gitignore.

Haz lo mismo con .config.kiro si corresponde
únicamente a metadatos locales no exigidos.

No elimines estos archivos.

No ignores las carpetas obligatorias .kiro y docs.

No ignores:
- Los cuatro archivos de steering.
- requirements.md.
- design.md.
- tasks.md.
- D0.pdf.
- validacion.md.
- Los dos ADR.
- README.md.

No crees archivos con claves de API.
No generes credenciales de ejemplo reales.

==================================================
FASE 4. ACTUALIZAR VALIDACION.MD
==================================================

Conserva las 16 correcciones anteriores.

Registra este prompt literalmente en el bloque D.

Documenta la creación de los ADR y su relación
con las decisiones técnicas existentes.

No agregues nuevas correcciones ficticias.

Mantén todas las pruebas funcionales con estado
pendiente de ejecución.

==================================================
FASE 5. VERIFICACIÓN DOCUMENTAL
==================================================

Comprueba:

- Existencia de los 13 archivos obligatorios
  del Día 2.
- Dos ADR con sus cuatro secciones.
- Referencias correctas a requisitos y diseño.
- README completo.
- Enlaces relativos válidos.
- .gitignore con protección de credenciales.
- 17 requisitos conservados.
- Ocho invariantes trazables.
- 29 tareas sin marcar.
- 16 correcciones conservadas.
- Registro de contingencia Kiro y Codex.

Comprueba el número de páginas de D0.pdf si
existe una herramienta local disponible.

El límite académico del D0 es cuatro páginas.

Si tiene más páginas, informa el hallazgo.
No elimines páginas ni contenido para reducirlo.

Presenta una tabla final con:

Archivo | Estado | Verificación | Observación.

==================================================
RESTRICCIONES
==================================================

No implementes funcionalidades.
No generes código fuente.
No ejecutes las 29 tareas.
No instales dependencias.
No consumas APIs.
No elimines archivos.
No inicialices Git todavía.
No publiques el proyecto.
No declares pruebas funcionales superadas.
No inventes resultados ni evidencias.

Al finalizar, espera mi aprobación para realizar
la auditoría final y publicar en GitHub.
```

### Resultado documental del prompt 8

El [ADR-001](adr/ADR-001-integridad-evidencia.md) formaliza la protección de la fuente principal en el alta manual y en el extractor (R-01, INV-1). El [ADR-002](adr/ADR-002-historial-versionado.md) recoge la identidad estable, el bloqueo y el rollback aprobados para correcciones concurrentes (D-03, R-08, INV-6). Son decisiones del diseño vigente. El registro conserva las 16 correcciones DEF-01 a DEF-16 y las pruebas funcionales siguen pendientes de ejecución.

La revisión del [D0 oficial](D0.pdf) identificó cinco páginas frente al límite académico de cuatro. La quinta contiene la continuación del registro de uso de IA. El PDF se conserva íntegro y la extensión queda pendiente de revisión académica.

## Seguimiento del Día 3

Los bloques históricos anteriores conservan el estado del Día 2. El esquema y las pantallas del Día 3 incorporan la tabla `sedes`, `estado_evidencia_original`, atestación EV-7 y `motivo_correccion`. La consulta de las afirmaciones 29 y 30 confirma la transición VIG-3/VIG-2 comunicada para la identidad 27. El detalle de V1 a V5, las pruebas ejecutadas y las limitaciones de evidencia se registran en [bitácora del Día 3](bitacora-dia3.md). INV-7 y las pruebas de concurrencia y rollback siguen pendientes.
