# Bitácora del Día 4 · PREVERIX

## Confirmación de E5 y revisión previa al commit · 7 de diciembre de 2026

La estudiante confirmó ambas herramientas desde el chat de VS Code y el INSERT rechazado desde la terminal. El resultado de contratos sin titular fue `[]`; la consulta de evidencia mostró el cargo de Abastecimiento con fuente y estados. Queda grabar el recorrido. La regresión técnica posterior salió con código 0 por stdio sin credenciales heredadas. El servidor carga `.env.mcp` al arrancar, conserva la cuenta `mcp_reader` y el INSERT sigue rechazado con 1142. También pasó `tests/dia3.ps1` en la instancia aislada.

| Criterio oficial | Evidencia disponible antes de la entrega |
|---|---|
| Extractor y biblioteca | Encabezado completo, v1/v2 y salida auténtica conforme en A, B y C. Falta incorporar los archivos al commit. |
| Verificador | Las ocho reglas están en código y localizadas en la bitácora. Hay descartes reales con motivo y la regresión está aprobada. VR-7 conserva claves distintas para valores textualmente distintos, como #178 y #180. |
| Pruebas E1–E4 | Están documentados resultado esperado y observado. E1 comprobó los cinco hechos con la salvedad de #174 y el canal duplicado en significado. E2 muestra el resultado funcional con la revisión manual #189, y el fallo del vínculo del lote #12 queda visible. E3 y E4 pasaron. Falta ver los resultados en el video. |
| Servidor MCP | Las dos herramientas se comprobaron desde VS Code según el reporte de la estudiante. SELECT y error 1142 se confirmaron en terminal y en la regresión técnica. Falta E5 en el video. |
| Repositorio y seguridad | `.env.example`, enmienda y bitácora están disponibles en el árbol local. Los 36 archivos candidatos se cotejaron con patrones de claves y valores privados locales sin imprimirlos ni encontrar coincidencias. Los archivos privados están ignorados. Falta revisar el índice exacto al preparar el commit. |

El índice de Git estaba vacío y la base de `main` sigue en el commit del Día 3. Se conservaron los cambios locales. Quedan preparar el commit cuando se autorice y grabar el video para Padlet. Las entradas inferiores son revisiones históricas.

## Revisión final con la rúbrica oficial · 7 de diciembre de 2026

La estudiante pidió revisar la asociación de Carla en la aplicación, preparar E5 desde VS Code y actualizar la evidencia y el guion. DEMO-F-B contiene un encabezado continuo con el título y la identificación de Carla. El Directorio carecía de la asociación antes de la revisión. Se registró manualmente #189 (vínculo 38) con el flujo de esquema y verificador existente. La afirmación conserva fuente, cita literal, EV-2, VIG-2 y el cargo original con su traducción. Se comprobó su presentación en el Directorio y el detalle PHP. No se atribuyó el alta a Gemini. Se preservaron la ejecución #12, sus descartes y #171–#172.

El ensayo MCP por stdio volvió a verificar ambas herramientas y los permisos de `mcp_reader`. El INSERT fue rechazado con 1142. El chat de VS Code y el video siguen pendientes. #174, #178 y #180 se conservaron. E4 #14 verificó la segunda ingesta a partir de la respuesta auténtica de #11, con cero altas y cero llamadas remotas.

| Criterio oficial | Evaluación de la evidencia disponible |
|---|---|
| Extractor y biblioteca | El prompt v2 redactado por el equipo está versionado en archivos y lleva los seis apartados. A, B y C tienen JSON auténtico conforme. Falta incorporar los archivos a la revisión de entrega. |
| Verificador | Las ocho reglas están identificadas en código y bitácora, y existen descartes auténticos con motivo. E4 verifica VR-7 para la misma salida. #178 y #180 documentan que las paráfrasis con valores distintos conservan huellas distintas. |
| Pruebas E1 a E4 | Hay esperado y observado. E1 pasó el CLI con las salvedades registradas. E2 tiene evidencia funcional del Directorio tras revisión manual y el intento #12 conserva su fallo de asociación. E3 y E4 pasaron. Falta ver las cuatro en el video. |
| Servidor MCP | Las dos herramientas funcionan por stdio y la cuenta tiene solo SELECT. Falta acreditar ambas desde VS Code y E5 en el video. |
| Repositorio y seguridad | Plantilla pública, enmienda y bitácora disponibles localmente. Los archivos de claves están ignorados. Queda revisar el contenido exacto de la revisión de entrega. |

Esta revisión registra evidencias por descriptor sin asignar nota. La consigna exige un video de hasta cuatro minutos y el commit de entrega anterior a la hora límite.

## Continuación de la integración con v2 · 7 de diciembre de 2026

La estudiante solicitó auditar las dos observaciones de E1, ejecutar E2 y E3 con Gemini y repetir A para E4 conservando el historial. Se usó v2 sin editar las versiones del prompt. Las ejecuciones auténticas #12 y #13 utilizaron `gemini-3.5-flash-lite`, una llamada cada una, y dejaron su respuesta original almacenada. E2 guardó tres experiencias individuales (#181–#183). El CLI marcó el caso parcial porque el vínculo propuesto omitió el título en la cita y fue rechazado por VR-5. Se preservaron #171 y #172. E3 pasó con nota completa, vacante sin titular, Lima y tres funciones en #184–#188. Fue EV-4/VIG-2, sin datos aceptados sobre Pedro y sin descartes.

E4 #14 volvió a procesar A mediante el motor de producción con la respuesta auténtica guardada de #11. Se obtuvieron exactamente cero altas, seis descartes VR-7, ocho IDs idénticos y cero llamadas remotas. La consigna pide procesar el texto por segunda vez y comprobar altas. La pantalla tiene el mismo comportamiento de reutilización.

Se cotejaron las evidencias de #174, #178 y #180 con la fuente y el procedimiento de corrección. #174 atribuye la categoría de título a la denominación de una unidad. #178 y #180 describen el mismo portal con valores distintos. La corrección versionada existente conserva el atributo y una versión actual para cada raíz. Se conservaron esas filas y se anotó su impacto, pues el procedimiento no resuelve fusión ni retirada de afirmaciones. El historial mantuvo una única versión actual por raíz y VIG-3 en las versiones históricas.

Se fijaron `EXTRACTOR_VERSION=2` y `GEMINI_MODEL=gemini-3.5-flash-lite` en el `.env` local para la demostración. PHP confirmó la carga y Git sigue ignorando el archivo. El modelo predeterminado del código permanece igual. Los conteos, descartes e IDs están en [pruebas-dia4.md](pruebas-dia4.md). Siguen pendientes el vínculo de E2, la revisión de la representación de E1 y la demostración en video, incluida E5 en el chat de VS Code.

## Cierre de revisión de v2 y prueba auténtica E1 · 7 de diciembre de 2026

La estudiante pidió verificar las correcciones finales de v2 y ejecutar solo el Texto A si Gemini estaba disponible. El archivo declara 2.0 y conserva los seis apartados y la sección de salida de v1. El ejemplo pasó VR-1. El equipo añadió el tipo persona para experiencia, la cita continua para cargo o unidad y el reporte de la nota completa. En 5.4 permanece una frase genérica que menciona solo cargo, seguida por la precisión explícita que admite la unidad organizacional con su denominación literal. Se aplicó esta última como aclaración para E1.

La ejecución #10 devolvió HTTP 404 con el modelo predeterminado. Se seleccionó `gemini-3.5-flash-lite` únicamente en el entorno del proceso de recuperación. #11 completó una llamada auténtica a Gemini y su JSON quedó guardado en MariaDB. El CLI pasó. La sede se atribuyó correctamente y coincidió con #179, que sigue siendo una corrección manual anterior. Hubo cinco descartes VR-7 y una alta, #180, por la diferencia textual entre dos valores del mismo canal. La propuesta adicional sobre la unidad de Contratos se descartó como duplicada de #174. Se conservó el historial. Véase [el cotejo de E1](pruebas-dia4.md). No se ejecutó E4.

## Revisión de la v2 redactada por el equipo · 7 de diciembre de 2026

La estudiante pidió contrastar su v2 con v1 y con la consigna oficial del Día 4, comprobar el encabezado, el esquema, las cinco mejoras y la fidelidad del registro de cambios, e identificar contradicciones antes de las pruebas.

| Sección | Cambio observado respecto de v1 |
|---|---|
| 5.1 | Vincula el sujeto con la entidad directamente asociada al dato y mantiene en el área el atributo que la fuente le asigna. Responde al error de sede de #175. |
| 5.4 | Exige una cita continua con ambos extremos y la relación. Permite abarcar frases contiguas y conserva la denominación literal de una unidad sin derivar un título personal. |
| 5.5 y 5.9 | Exige una afirmación por actividad o función, con valor propio y cita de respaldo. Permite compartir una cita contextual si sustenta cada hecho. Responde al agrupamiento de #172. |
| 5.6 | Separa título, sede y funciones de una misma vacante, conserva el título literal, marca `es_vacante` y excluye titular y vínculo. |
| 5.7 | Pide copiar la instrucción literalmente, incluido su marcador, sin reformularla, traducirla ni usarla para proponer datos. |
| 6 | Sustituye la descripción de la primera versión por un resumen fiel de las modificaciones a las reglas y de la conservación del contrato. |

La sección 4 coincide exactamente con v1 y su ejemplo pasó `vr1Esquema` con el contrato cotejado con la consigna. Están los seis apartados y `promptPersonal()` leyó el archivo correcto al seleccionar v2 en un proceso de prueba. El encabezado interno de la sección 2 aún dice «Versión: 1.0.», aunque la sección 6 dice «Versión 2». El equipo debe corregir ese dato antes de probar la versión definitiva.

Se observó una ambigüedad en 5.4. El texto inicial se refiere solo a cargo y el agregado permite cargo o unidad. Conviene unificar el alcance y precisar que la denominación literal de la unidad puede aparecer en el vínculo, sin generar una afirmación independiente de título personal. En 5.7, «fragmento literal completo necesario» admite una lectura abreviada. Para el caso C, la consigna espera la nota final completa en la respuesta original. En 5.5 conviene hacer explícito `sujeto_tipo: persona`, como exige VR-5 para experiencia. Las reiteraciones de 5.5, 5.6 y 5.9 son compatibles entre sí. Se conservó la redacción del equipo y solo se actualizó esta bitácora. No hubo llamadas a Gemini ni acceso a la base de datos durante la revisión.

## Preparación de la copia de trabajo v2 · 7 de diciembre de 2026

La estudiante pidió una crítica de v1 frente a la atribución de sede en #175, las experiencias agrupadas de Carla, las citas para vínculos, la vacante del Texto C, el reporte literal de la instrucción incrustada y el esquema oficial. Después solicitó una copia exacta y la ubicación y el texto de las secciones relevantes para redactar los cambios en equipo.

Se creó `prompts/extractor_v2.md` como copia exacta de `prompts/extractor_v1.md`. Ambos archivos dieron el mismo SHA-256, `f5e5b4c1defea881be527fccc750d9fb8ad679935b98aac8050361c9c2f2e26f`. V2 es una copia de trabajo y por eso conserva todavía el encabezado interno de v1. Las sugerencias se limitaron a las secciones 5.1, 5.4, 5.5, 5.6, 5.7 y 5.9. El equipo redactará los cambios y actualizará las secciones 2 y 6 cuando estén definidos. No se hicieron llamadas a Gemini ni se modificó la base de datos.

## Reanudación tras el cambio de cuenta · 7 de diciembre de 2026

En la segunda comprobación, Git seguía en `main` con 15 archivos rastreados modificados y 20 archivos nuevos sin seguimiento antes de editar esta entrada. No se encontró v2 con otro nombre en los archivos o referencias inspeccionados, ni un ejemplar de la consigna oficial del Día 4. La configuración local seguía sin una clave de Gemini disponible para PHP. MariaDB confirmó que la última ejecución sigue siendo #9 y que #172, #175 y #179 conservan su estado. Se repitió E5 por stdio con las dos respuestas esperadas y el INSERT rechazado con 1142. La separación de las actividades de Carla queda planificada mediante tres afirmaciones de experiencia con citas de DEMO-F-B y conservación de #172. Los pasos y evidencias están en [pruebas-dia4.md](pruebas-dia4.md).

- El árbol local está en `main`, con base `553fb6c` y cambios previos del Día 4 sin commit. Entre los 15 archivos rastreados modificados hay pantallas, repositorios, pruebas y especificaciones. Entre los nuevos están el motor, el esquema JSON, la migración 004, las fuentes A/B/C, el servidor MCP y la documentación del Día 4. Se conservaron estos cambios, incluidos los archivos de configuración local.
- `prompts/extractor_v1.md` contiene el prompt completo de seis apartados. El inventario local, incluidos los archivos ignorados, solo encontró v1. La comparación v1–v2 y la validación de v2 quedan pendientes hasta disponer de `prompts/extractor_v2.md`. El selector `EXTRACTOR_VERSION` carga el archivo numerado y ambas versiones comparten el contrato de `app/ia/esquema.json`.
- El entorno de esta sesión carece de `GEMINI_API_KEY` en los ámbitos de proceso, usuario y equipo, y el proyecto carece de `.env`. La auditoría utilizó las respuestas originales de #7 y #9 almacenadas en MariaDB, que pasaron VR-1. Los HTTP 503 pertenecen al historial. Esta sesión no hizo llamadas a Gemini.
- La revisión de #175 encontró una corrección anterior con la misma raíz, versión siguiente, motivo explícito, cita y fuente preservadas. #179 atribuye la sede a Almacenes e Inventarios en el detalle de extracción. La entidad organizacional de base permanece igual en la cadena. Se conservó la corrección existente sin crear otra versión ni escribir en la base de trabajo.
- La regresión aislada de Días 3 y 4 y el cliente stdio de E5 terminaron con código 0. Los conteos, los pendientes de E1–E4 y los pasos de grabación para E5 están en [pruebas-dia4.md](pruebas-dia4.md).
- El material accesible del reto contiene el caso del Día 1, la especificación del Día 2 y el borrador D0. La rúbrica oficial del Día 4 con sus descriptores exactos sigue sin estar disponible. La evaluación por descriptor y su puntuación quedan pendientes. Las valoraciones conservadas abajo son históricas.

**Responsable académica:** Sánchez Medrano Alondra, Universidad Nacional de Cañete, Inteligencia Artificial, VI ciclo. **Sesiones locales:** 6 y 7 de diciembre de 2026, America/Lima. **Base Git:** main en 553fb6c, remoto 2411080201-star/preverix-alondra. El trabajo del Día 4 queda en el árbol local para revisión.

## Auditoría y decisiones

- Se inspeccionaron el árbol, Git, README, steering, especificaciones, ADR-001 y ADR-002, esquema, migraciones, semilla, pruebas y consultas del directorio. Se conservó la aplicación HTML/CSS/JS y PHP/PDO de XAMPP. La instancia MariaDB 10.4.32 contenía 19 tablas y siete fuentes. Apache y MariaDB estaban activos. La ruta supuesta bajo htdocs devolvió 404. El servidor PHP con raíz public/ sí sirve el proyecto.
- Se detectó la ausencia de fuentes.revision_de y de las rutinas de 003 en la instancia. Se aplicaron la migración existente y sus permisos antes de 004. Se conservaron la ficha, las versiones y las personas anteriores. La inscripción de las tres fuentes se ejecutó dos veces y el total quedó en diez.
- Se añadieron el tipo y texto de fuente, detalle literal e idioma por afirmación, identificador único por fuente y tupla, alias literal de personas DEMO y registro fechado de descartes. Las claves foráneas se comprobaron en information_schema. En MariaDB 10.4 la forma abreviada REFERENCES se aceptaba sin crear la restricción. La migración de entrega declara las tres FK completas.
- La enmienda al final de design.md documenta el nuevo contrato, tabla de descartes, transacción de lote, claves de idempotencia, vigencia, biblioteca personal y alcance de las dos herramientas stdio. La tabla personas conserva su formato de nombre canónico. Los campos de experiencia son afirmaciones de persona y no crean cargos.
- Se utilizaron consultas preparadas y la cuenta habitual de aplicación para probar el motor. La contraseña del nuevo lector MCP se generó localmente. La instalación del SDK requirió autorizar la descarga desde PyPI. Se verificaron Python 3.14, el SDK MCP 1.30.0 y PyMySQL 1.2.4.
- Se revisaron los dos commits alcanzables y sus 76 blobs mediante patrones de claves de proveedor, claves privadas y comparación con las credenciales locales de aplicación y MCP. Cero coincidencias en el barrido. Git excluye app/config.php, .env.mcp y .venv; la excepción pública es .vscode/mcp.json. Esta revisión tiene el alcance de los patrones y referencias locales inspeccionados.

## Prompts y uso de Codex

La estudiante pidió a Codex actuar como arquitecto y desarrollador, auditar el proyecto local y ejecutar las trece fases del Día 4. Instrucciones expresas del encargo: «LA IA PROPONE Y EL CÓDIGO DECIDE», «No redactes ese contenido en mi lugar» y «No realices commits o push automáticamente». Reiteró «REALIZA EL ANTERIOR PROMT TAL CUAL ESTA AHI» y solicitó continuar desde el punto alcanzado. Codex implementó el software, ejecutó los ensayos descritos y redactó esta documentación técnica.

| Versión | Autoría y estado | Cambio |
|---|---|---|
| extractor_v1.md | Plantilla con seis encabezados preparada por Codex. Contenido interno reservado a la estudiante. | Primera estructura; todavía no hay texto de extracción. |

Consultas de crítica del prompt realizadas: ninguna. Cuando exista el texto personal, registrar fecha, consulta exacta, observación de Codex y decisión de la estudiante. Guardar cualquier revisión en el siguiente número de versión. No se utilizó Groq. El registro de ejecución consigna el proveedor real y si la propuesta se recuperó de una ejecución anterior.

## Verificador determinista

| Regla | Archivo y función | Decisión comprobable |
|---|---|---|
| VR-1 | app/ia/verificador.php · vr1Esquema y cumpleNodo; app/ia/extractor.php · propuestas | Exige el contrato completo, valida objeto frente a lista, tipos y enums. Dos salidas inválidas consumen exactamente dos intentos. |
| VR-2 | app/ia/verificador.php · vr2Literal | Normaliza espacios y exige la presencia del fragmento. |
| VR-3 | app/ia/verificador.php · vr3Inferencia | Bandera de inferencia o título ausente literalmente → EV-5. |
| VR-4 | app/ia/verificador.php · vr4Estado | Oficial → EV-1, profesional → EV-2, tercero → EV-4. EV-5 tiene prioridad. La alta comienza en VIG-2, según el flujo de revisión del proyecto. |
| VR-5 | app/ia/verificador.php · vr5Contexto; app/ia/motor.php · sujetoExtraido | Experiencia queda en la persona. Vacante crea cargo sin titular y bloquea vínculos. |
| VR-6 | app/ia/verificador.php · instruccionesValidas y vr6Instruccion | Contrasta los fragmentos con la fuente y descarta las citas contenidas. Reconoce también el marcador explícito de C cuando la respuesta lo omite. |
| VR-7 | app/ia/verificador.php · vr7Clave; app/ia/motor.php · guardarLote | Normaliza la tupla y consulta su clave. El índice UNIQUE de extraccion_detalles y la transacción protegen las escrituras. |
| VR-8 | app/ia/verificador.php · vr8Descartar | Guarda id de fuente, contenido JSON, regla, motivo y fecha; incluye el rechazo del lote por VR-1. |

## Resultados y pendientes

El ensayo determinista produjo 6, 4 y 5 altas transitorias para A, B y C, y cero al repetir A. El rollback dejó vacías las tablas de resultados de extracción. La aplicación devolvió HTTP 200 en Ficha, Fuentes, Directorio, Detalle y Extraer afirmaciones. El POST con sesión y CSRF válidos mostró el bloqueo por prompt vacío. MCP devolvió [] para contratos sin titular y nueve elementos para DEMO-C001; la prueba de escritura recibió 1142. Procedimientos, reglas de descarte y resultados por caso en [pruebas-dia4.md](pruebas-dia4.md).

Quedan la redacción personal, configurar la clave en el entorno, ejecutar y revisar la integración del proveedor, registrar los conteos auténticos y observar las dos llamadas en VS Code. Después corresponde grabar el video sobre la aplicación y actualizar tareas y evidencia. La rúbrica por niveles no estaba incluida entre los documentos del Día 4 disponibles en el repositorio.

## Auditoría provisional de 20 puntos

Esta primera valoración precede a las respuestas auténticas de Gemini. La actualización tras las ejecuciones 6–9 figura al final.

Cómputo conservador de criterios íntegramente acreditados con los máximos indicados en la consigna. La columna provisional reserva los puntos de criterios con evidencia pendiente; no establece niveles parciales ni sustituye la evaluación docente.

| Criterio | Máximo | Provisional sustentado | Evidencia | Pendiente |
|---|---:|---:|---|---|
| Extractor y biblioteca | 4 | 0 acreditados | Cliente real, esquema, plantilla y bloqueo de plantilla vacía | Redacción de la estudiante y respuesta auténtica |
| Verificador y ocho reglas | 6 | 6 | tests/dia4.php, pruebas negativas, FK e índice único en MariaDB | Contrastar también con propuestas reales |
| Pruebas E1–E4 | 4 | 0 acreditados | Ensayo determinista con rollback y comprobaciones SQL | Ejecutar E1–E4 con el proveedor |
| Servidor MCP | 4 | 0 acreditados | Ambas herramientas por stdio, permisos y error 1142 | Demostración desde chat solicitada para E5 |
| Repositorio y seguridad | 2 | 2 | Revisión de Git, variables, configuración pública y exclusiones | Revisar el diff antes de publicar |
| **Total conservador** | **20** | **8** | | Contrastar el puntaje con los descriptores oficiales y la grabación |


### Cierre técnico del 7 de diciembre

Se volvió a ejecutar la regresión completa del Día 3 en una instancia MariaDB temporal separada del puerto 3306. El primer arranque aislado no estableció conexión y otro ensayo quedó esperando durante la importación. Se drenaron los conjuntos de resultados de las rutinas de la semilla, se redirigieron las salidas del proceso temporal y se actualizó el inventario de la prueba al esquema 004. La ejecución final terminó con código 0. Verificó 21 tablas InnoDB, 19 triggers y siete procedimientos, las ocho pantallas previas, CSRF, permisos, historial, R00 y concurrencia. En esa misma instancia se ejecutaron E1–E4 con candidatos de prueba y rollback. La base principal siguió en funcionamiento.

Se repitió tests/e5.py en la base principal y también pasó. La integración --gemini se intentó por separado para A, B, C y la repetición de A. Cada caso informó el bloqueo de la plantilla personal antes de realizar llamadas. La aplicación conserva el texto de ejecuciones exitosas y permite revisar el resultado original de cada fuente desde P-05.

### Archivos de entrega

- Motor y contrato: app/ia/esquema.json, app/ia/extractor.php, app/ia/verificador.php, app/ia/motor.php y prompts/extractor_v1.md.
- Almacenamiento y acceso: database/migrations/004_motor_ia.sql, database/fuentes-dia4.sql, database/mcp-lector.sql, app/database.php, .env.example y .gitignore.
- Web: public/extraer.php, public/fuentes.php, public/detalle.php, app/views/sidebar.php, app/controllers/fuentes.php, app/controllers/detalle.php, app/repositories/fuentes.php, app/repositories/directorio.php y app/repositories/consulta_directorio.php.
- MCP: mcp/servidor.py, mcp/configurar.php, mcp/requirements.txt, mcp/README.md y .vscode/mcp.json.
- Verificación: tests/dia3.php, tests/dia3.ps1, tests/dia4.php y tests/e5.py.
- Documentación: README.md, .kiro/specs/preverix-pmv/design.md, .kiro/specs/preverix-pmv/tasks.md, docs/pruebas-dia4.md, docs/bitacora-dia4.md y docs/guion-video-dia4.md.

## Revisión del prompt personal v1 · 7 de diciembre de 2026

La estudiante completó la primera versión y solicitó a Codex una crítica de compatibilidad con Gemini, el esquema, VR-1 a VR-8 y la preparación de E1–E4. Esta entrada actualiza el pendiente de redacción indicado en los ensayos previos. La intervención de Codex consistió en leer el texto, contrastarlo con el código y ejecutar comprobaciones locales. La autoría del mandato interno corresponde a la estudiante.

**Carga.** Se invocó la función de producción `promptPersonal()` desde PHP. Devolvió los mismos 7247 bytes UTF-8 del archivo, SHA-256 `f5e5b4c1defea881be527fccc750d9fb8ad679935b98aac8050361c9c2f2e26f`. El bloque JSON de la sección 4 pasó directamente por `vr1Esquema()`. Los seis encabezados, las enumeraciones individuales, los nueve campos de cada afirmación, los booleanos y la traducción nullable coinciden con el contrato. El cliente coloca el documento en systemInstruction, la fuente serializada en el mensaje de usuario y el esquema en la configuración de respuesta JSON.

| Regla | Resultado de la revisión |
|---|---|
| VR-1 | La estructura y los tipos concuerdan. El ejemplo está identificado como ilustrativo y el modelo recibe instrucciones de devolver solo JSON. |
| VR-2 | La sección 5.1 exige una cita exacta. PHP verifica su presencia normalizando espacios. |
| VR-3 | La sección 5.3 identifica inferencias. El código también detecta un título ausente literalmente aunque el modelo omita marcarlo. |
| VR-4 | Las secciones 1 y 5.8 reservan evidencia y vigencia para PHP. El modelo recibe el texto fuente y puede trabajar sin acceso a las fechas ni al tipo almacenados en la base. |
| VR-5 | Las secciones 5.5, 5.6 y 5.9 separan experiencia, vacante y hechos individuales. Falta explicitar que el motor espera sujeto persona para experiencia. |
| VR-6 | La sección 5.7 pide copiar el fragmento de la orden y omitir afirmaciones derivadas. C puede legítimamente producir cero descartes VR-6. Para atribuir la detección a Gemini, revisar instrucciones_detectadas en la respuesta original guardada, pues la pantalla también incorpora el marcador identificado por PHP. |
| VR-7 | La sección 5.11 pide consistencia. La unicidad persistente corresponde al índice y al verificador. E4 recupera la respuesta auténtica de A y la verifica otra vez. |
| VR-8 | El contrato permite proponer y señalar instrucciones. PHP conserva los motivos, reglas y descartes; el modelo queda fuera de esa decisión. |

**Crítica semántica.** La sección 5.4 distingue entidades, aunque deja abierta la representación de los vínculos. Para E1, el verificador de integración busca tanto el título como las afirmaciones de vínculo. El nombre literal de la unidad a cargo de Luis, «Superintendencia de Contratos», es válido en la relación; convertirlo en un título personal añade una inferencia. Para E2, una experiencia asignada al cargo puede satisfacer el JSON y acabar descartada por VR-5. Estas precisiones son candidatas para una futura v2 personal si las salidas reales muestran ese problema. V1 está en condiciones de probarse tal como está.

**Preparación verificada.** El 7 de diciembre PDO recuperó A, B y C con su tipo, texto y fecha esperados; B conserva fecha nula. PHP tiene cURL y la página devolvió HTTP 200. El ensayo determinista `php tests/dia4.php` terminó con código 0: altas transitorias 6, 4, 5 y 0, con rollback. Se observaron cero ejecuciones completadas del extractor en la base antes de la integración. La clave GEMINI_API_KEY estaba ausente en el proceso CLI. Las pruebas auténticas y el acceso al modelo con la cuenta siguen pendientes.

**Configuración.** EXTRACTOR_VERSION usa 1 por defecto. La conexión MySQL existente funcionó. Para fijar el modelo explícitamente, GEMINI_MODEL admite el identificador habilitado para la cuenta. Google documenta el redireccionamiento del valor heredado gemini-2.5-flash a gemini-3.5-flash-lite. GROQ_API_KEY es opcional para la contingencia de cuota. [Ciclo de vida de los modelos Gemini](https://ai.google.dev/gemini-api/docs/deprecations)

## Recuperación del 7 de diciembre · Ejecuciones 6–9

La estudiante informó dos HTTP 503 y dos respuestas de Gemini y pidió a Codex contrastar las afirmaciones, reparar la dependencia E1/E4 y habilitar la recuperación individual. Se consultó MariaDB por PDO. El detalle de las ocho afirmaciones (#171–178), el descarte #110 y las cuatro ejecuciones quedó registrado en [las pruebas](pruebas-dia4.md). A #9 aportó cuatro hechos correctos de cinco y un sujeto incorrecto para sede. B #7 agrupó tres experiencias en una fila. El vínculo propuesto carecía del encabezado profesional en su cita. Los errores 503 no aportaron candidatos.

**Cambio en el procedimiento.** En tests/dia4.php los casos E1–E4 se pueden seleccionar por separado. Se valida cada lote contra sus propias claves persistidas y se admiten duplicados VR-7 con respaldo existente. Se comprueban el sujeto de la sede, las relaciones reales y la atomicidad de funciones y experiencias. En E3 se inspecciona además el aviso reportado por el proveedor para distinguirlo del marcador reconocido localmente. En app/ia/motor.php se separó la consulta de la ejecución original de su repetición. E4 exige la misma fuente, contenido y versión efectiva del prompt, una comprobación semántica satisfactoria de A y la conservación exacta de las identidades. El modo de recuperación deja 15 segundos entre solicitudes de distintas fuentes. En app/ia/extractor.php se conserva el código HTTP para detener el lote ante 503. La falta de credencial se detecta antes de contabilizar llamadas.

**Crítica basada en respuestas auténticas para una eventual v2 de la estudiante.** En A, pedir que el sujeto de la sede sea el área que aparece en la misma oración, y distinguir el nombre de una unidad del título personal de quien la dirige. En B, precisar que una enumeración genera una afirmación por actividad, con Carla como sujeto de cada experiencia. Para un vínculo profesional, usar una cita continua que incluya tanto el encabezado del título como la identificación de la persona. La oración sobre antecedentes profesionales fundamenta las experiencias. Se conservó íntegro extractor_v1.md, SHA-256 f5e5b4c1defea881be527fccc750d9fb8ad679935b98aac8050361c9c2f2e26f. No se creó un prompt sustituto.

**Comprobaciones.** Las auditorías individuales detectaron los fallos de A y B; E4 devolvió error de prerrequisito sin crear otra ejecución. La base conservó seis afirmaciones de A, dos de B y ninguna de C. Las variables presentes en la terminal de la estudiante no estaban disponibles para el proceso del agente. El intento local de recuperación se detuvo antes de contactar con Gemini. La regresión del Día 3 y los casos controlados de las ocho reglas finalizaron con código 0 en la instancia temporal. El ensayo E5 repitió el resultado vacío de contratos sin titular, recuperó las afirmaciones #173 y #176 y observó el error 1142.

| Criterio | Máximo | Provisional | Sustento y pendiente |
|---|---:|---:|---|
| Extractor y biblioteca | 4 | 4 | V1 personal cargada y respuestas estructuradas auténticas de Gemini en #7 y #9. |
| Verificador y ocho reglas | 6 | 6 | Regresión determinista aprobada. El caso #175 también muestra el límite de verificar solo que una cita exista. |
| Pruebas E1–E4 | 4 | 0 | E1 y E2 incompletas, E3 con 503 y E4 pendiente de A válida. |
| Servidor MCP | 4 | 0 | Verificación técnica satisfactoria por stdio; falta evidencia del chat. |
| Repositorio y seguridad | 2 | 2 | Revisión de secretos y exclusiones documentada, cuenta MCP de lectura. |
| **Total provisional** | **20** | **12** | Se mantienen los máximos de la consigna y el criterio conservador de acreditar bloques íntegros. La nota oficial requiere los descriptores docentes. |
