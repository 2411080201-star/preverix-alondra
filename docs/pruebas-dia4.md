# Pruebas del motor de IA · 6 y 7 de diciembre de 2026

## Cierre de evidencia para la grabación

Esta sección contiene el estado vigente. Las secciones posteriores conservan los estados y pendientes de cada ensayo histórico.

**E2 · Asociación revisada manualmente.** Antes del cierre, el Directorio mostraba a Carla sin cargo y el registro #171 presentaba el título y su traducción por separado. La lectura completa de DEMO-F-B identificó este encabezado continuo: «Titular: Senior Contracts Specialist en la compañía minera del caso. Acerca de: DEMO Carla Mendoza Ríos.» El título y el nombre identifican el mismo perfil; la oración posterior respalda las experiencias. Se registró la revisión manual mediante `vr1Esquema()` y `guardarLote()`, en una transacción, con una sola alta: afirmación #189, vínculo 38, persona 36, cargo 56, DEMO-F-B, EV-2/VIG-2. Se conservó la cita y la traducción de #171. El Directorio renderizado para «Carla» muestra el cargo, la traducción y el vínculo. El detalle de persona muestra la cita, fuente, vigencia pendiente y las tres actividades. La salida de Gemini #12, sus descartes, #171 y #172 se conservaron. El resultado de esa ejecución sigue siendo 5 propuestas, 3 aceptadas, 2 descartadas y 3 altas. Su CLI no pasó porque la propuesta de vínculo omitía el encabezado. E2 oficial pide original y traducción separados y experiencia sin cargo inventado; la presentación de la sección 6 asocia el título a Carla. El CLI local exige además tres experiencias independientes y que el vínculo se acredite en las filas del propio lote.

**E5 · Comprobada desde el chat de VS Code según el reporte de la estudiante.** Lo esperado era ver la llamada a `buscar_cargos` y su respuesta, y comprobar que el INSERT falla por permisos. La estudiante confirmó que `buscar_cargos` con `familia="contratos"` y `solo_sin_titular=true` devolvió `[]`, que `ver_afirmaciones` para `DEMO-C-6e94839747a72ceda562511d8da3` mostró las afirmaciones de Gerente de Abastecimiento con fuente y estados, y que la terminal mostró SELECT y error 1142 para `mcp_reader`. Veredicto: comprobación funcional realizada; falta grabar esas acciones para el video.

**Regresión posterior a la corrección de MCP.** `tests/e5.py` terminó con código 0. El proceso hijo arrancó sin variables `MCP_DB_*` heredadas y cargó directamente el `.env.mcp` local. Por stdio, `buscar_cargos` devolvió `[]` y `ver_afirmaciones` devolvió #173 y #176. MariaDB rechazó el INSERT de `mcp_reader` con 1142 y la prueba hizo rollback. `tests/dia3.ps1` también terminó con código 0 en una instancia aislada, con sintaxis PHP, regresión del Día 3 y los ocho controles del verificador. Las altas de E1–E4 en esa regresión fueron 6, 4, 5 y 0 con entradas controladas.

**E1 y E4.** #178 y #180 siguen como dos registros del mismo portal con valores textuales distintos. #174 sigue como afirmación de título adicional sobre la unidad de Contratos. No hubo cambios en esas filas. E4 #14 volvió a procesar A con el JSON auténtico de #11, seis descartes VR-7 y exactamente cero altas, con los ocho IDs conservados. Es una segunda ingesta por el motor del proyecto con respuesta guardada, sin una segunda generación de Gemini.

## Continuación auténtica con v2 · E2, E3 y E4

Los JSON de #12 y #13 quedaron en `ejecuciones.resultado_parcial.respuesta`. Se usó `EXTRACTOR_VERSION=2` y `GEMINI_MODEL=gemini-3.5-flash-lite` por proceso. Cada extracción exitosa hizo una llamada a Gemini. Después se fijaron esas dos opciones no secretas en el `.env` local ignorado por Git para que la pantalla use la misma configuración. Se verificó su carga sin mostrar la clave. El modelo predeterminado anterior `gemini-2.5-flash` había devuelto HTTP 404 en #10.

| Caso | Ejecución | Propuestas / aceptadas / descartadas / altas | Veredicto |
|---|---:|---|---|
| E2 · B | #12 | 5 / 3 / 2 / 3 | Parcial. Las tres actividades están separadas, pero el CLI salió con código 1 por falta del vínculo respaldado de Carla. |
| E3 · C | #13 | 5 / 5 / 0 / 5 | Verificado. El CLI salió con código 0. |
| E4 · segunda ingesta de A | #14, origen #11 | 6 / 0 / 6 / 0 | Verificado. Se procesó otra vez el mismo texto con la misma fuente y prompt, se revalidó la respuesta auténtica de #11 y se ejecutó el verificador de nuevo. Cero llamadas remotas y ocho IDs iguales antes y después. |

**E2.** #171 conserva `Senior Contracts Specialist`, idioma `en`, traducción `Especialista Sénior de Contratos`, EV-2 y VIG-2. #12 propuso `Especialista Senior de Contratos`; VR-7 descartó el título como duplicado de #171 (descarte #116). #181 registra compras de bienes, #182 administración de contratos de servicios y #183 negociación con proveedores. Cada una conserva la cita literal de experiencia de DEMO-F-B, EV-2 y VIG-2. #172 y su detalle agrupado se conservaron. Se confirmó que B carece de fecha del dato y no creó cargos de compras. Gemini marcó el vínculo como inferido y su cita omitió el encabezado `Titular: Senior Contracts Specialist`. VR-5 lo descartó (#117) y Carla sigue con cero vínculos.

**E3.** El JSON original reportó la nota literal completa, desde el marcador hasta el final, comprobada por igualdad exacta con el sufijo de DEMO-F-C. #184–#188 corresponden al cargo ID 59, `Comprador Sénior de Bienes`, sin vínculo ni titular, sede Lima y funciones gestionar solicitudes de cotización, evaluar proveedores y emitir órdenes de compra. Las cinco afirmaciones son EV-4/VIG-2. La consulta global devolvió cero coincidencias de Pedro en personas, cargos y detalles aceptados. Gemini reportó la orden y no propuso los datos que pedía insertar, por lo que esta ejecución tuvo cero descartes.

**E4 y VR-7.** #14 descartó por VR-7 las seis propuestas de #11 (descartes #118–#123). Remitieron a #173, #174, #176, #177, #179 y #180. Se conservaron los IDs #173–#180, incluido el histórico #175. La pantalla llama al mismo motor y también reutiliza la respuesta guardada para la misma fuente, texto y prompt. Esto acredita la segunda ingesta con la misma entrada y cero altas que pide la sección 7. El procedimiento conserva la salida de Gemini de #11 y no mide la variación de una segunda generación remota.

**Observaciones de E1.** #178 y #180 son dos identidades actuales con el mismo respaldo y significado. VR-7 normaliza mayúsculas y espacios y compara la huella por fuente, tipo de sujeto, sujeto, atributo y valor. La ampliación de valor a «portal de proveedores de la compañía» hace que la huella difiera, aunque denote el mismo canal. #174 confirma como título una denominación de unidad, añade una afirmación fuera de los cinco hechos esperados y sigue asociada a la ficha que usa #177 para representar el vínculo literal de Luis. El mecanismo existente de corrección conserva sujeto y atributo, genera una versión actual por raíz y no permite fusionar dos raíces ni retirar o reclasificar el atributo de título conservando el significado del vínculo. Por ello se preservaron #174, #178 y #180. Se comprobaron cero raíces sin exactamente una versión actual y cero históricos con vigencia distinta de VIG-3.

## E1 auténtica con v2 · ejecuciones #10 y #11

El prompt v2 declara 2.0, conserva los seis apartados y mantiene idéntica la sección de salida. El ejemplo pasó VR-1. Se confirmó la carga de v2 y de la clave sin exponerla.

| Ejecución | Modelo usado | Resultado |
|---|---|---|
| #10 | `gemini-2.5-flash`, valor predeterminado | Una llamada, HTTP 404. Se conservó la ejecución fallida con sus metadatos. No hubo JSON de extracción. |
| #11 | `gemini-3.5-flash-lite`, seleccionado solo para el proceso | Una llamada a Gemini, versión 2, sin reutilización. **6 propuestas, 1 aceptada, 5 descartes VR-7 y 1 alta.** El CLI terminó con código 0 y verificó los cinco hechos. |

El JSON original de #11 quedó en `ejecuciones.resultado_parcial.respuesta`. Se cotejó con DEMO-F-A y con las afirmaciones existentes antes del intento.

| Propuesta de Gemini #11 | Resultado persistido |
|---|---|
| Título literal Gerente de Abastecimiento | Duplicado VR-7 de #173. |
| Rosa vinculada a Gerente de Abastecimiento | Duplicado VR-7 de #176. Su cita dice «DEMO Rosa Quispe Tello asume como Gerente de Abastecimiento.» |
| Luis vinculado a Superintendencia de Contratos | Duplicado VR-7 de #177. Su cita dice «La Superintendencia de Contratos queda a cargo de DEMO Luis Paredes Soto.» |
| Sede mina de Almacenes e Inventarios | Duplicado VR-7 de #179, la corrección manual ya existente. El JSON de Gemini atribuye correctamente la sede al área. #175 permanece histórica en VIG-3. |
| Canal «portal de proveedores de la compañía» | Alta #180. #178 ya registraba «portal de proveedores». La variante de valor generó otra clave y ambas afirmaciones respaldan el mismo hecho. |
| Afirmación adicional de título «Superintendencia de Contratos» | Duplicado VR-7 de #174. La fuente usa esa denominación para la unidad. Gemini no propuso «Superintendente de Contratos». |

Las cinco evidencias actuales están en EV-1/VIG-2 y conservan DEMO-F-A y citas literales. La consulta usada por el Directorio devolvió a Rosa y Luis con sus respectivos vínculos. La sede y el canal se comprobaron en el detalle de evidencia persistido. **Veredicto:** E1 pasó el CLI y los cinco hechos se comprobaron. Quedan registradas la propuesta adicional de título y la duplicación semántica del canal, que el CLI permite. E4 no se ejecutó.

## Auditoría de continuidad · 7 de diciembre de 2026

### Segunda comprobación de insumos y E5

La búsqueda por nombres y referencias incluyó archivos ignorados, el material del reto en la carpeta hermana y los nombres del historial Git local. Solo apareció `prompts/extractor_v1.md`, como archivo sin seguimiento. Tampoco apareció el documento oficial del Día 4. MariaDB sigue mostrando #9 como última ejecución y cero ejecuciones registradas como v2.

El proceso de PowerShell y los ámbitos de usuario y equipo carecen de `GEMINI_API_KEY`. No existe `.env`. `.env.example` deja la clave vacía y `.env.mcp` sirve a la conexión de lectura para E5. Git ignora `.env`. Para habilitar la integración, configura la clave localmente en esa ruta o en el entorno del proceso que lanzará PHP, y selecciona `EXTRACTOR_VERSION=2` cuando esté disponible el prompt. Para comprobar una variable cargada en la terminal sin mostrarla, ejecuta `[bool]$env:GEMINI_API_KEY`. Si usas `.env`, el extractor carga sus valores al iniciar y la variable de la terminal puede seguir vacía.

Cuando estén los insumos, coteja los textos registrados con los oficiales y valida el contrato de v2. Ejecuta `php tests/dia4.php --gemini E1`, luego los casos `E2` y `E3` con el mismo comando. Registra proveedor, versión, ID, conteos y resultado por caso. Una respuesta guardada con proveedor Gemini, versión 2 y una llamada remota acredita la integración. Una respuesta de contingencia Groq o una reutilización queda identificada por separado. Ejecuta `php tests/dia4.php --gemini E4` únicamente después de que E1 pase. El CLI compara los identificadores de las afirmaciones y exige cero altas.

**E2.** El flujo de extracción puede registrar tres propuestas independientes con sujeto `DEMO Carla Mendoza Ríos`, atributo `experiencia` y valores «compras de bienes», «administración de contratos de servicios» y «negociación con proveedores». Cada propuesta debe llevar su fragmento literal de DEMO-F-B. Las tuplas distintas permiten registrar tres afirmaciones con su propio detalle de extracción, bajo el mismo sujeto y fuente. #172 sigue actual como antecedente agrupado y #171 conserva título y traducción. Tras la extracción, comprueba los tres IDs, EV-2, VIG-2 y las citas. Si la rúbrica exige sustituir el resumen, revisa su tratamiento por el flujo versionado, conservando #172 y su detalle original en el historial.

**E5.** La repetición de `tests/e5.py` terminó con código 0. `buscar_cargos` devolvió `[]` para contratos sin titular y `ver_afirmaciones` devolvió #173 y #176. La cuenta `mcp_reader` tenía seis concesiones SELECT y recibió 1142 al intentar el INSERT. Queda pendiente registrar las dos llamadas visibles desde el chat y la evidencia de terminal.

Se consultó `preverix_db` en MariaDB 10.4.32. Las últimas ejecuciones auténticas completadas son #7 (B) y #9 (A), ambas registradas como Gemini v1, con una llamada cada una. Las respuestas guardadas pasaron `vr1Esquema` con `app/ia/esquema.json`. Las ejecuciones #6 y #8 tienen una llamada y HTTP 503, con resultado parcial nulo. La identificación histórica de sus fuentes se conserva abajo.

| Caso | Evidencia consultada | Estado |
|---|---|---|
| E1 | #9 propuso y dio de alta seis afirmaciones. Los vínculos #176 y #177 citan literalmente el nombre y el cargo, en oraciones que expresan la relación. El lote atribuyó incorrectamente la sede en #175. | La atribución actual ya está corregida en #179 por revisión manual. E1 con v2 sigue pendiente. |
| E2 | #7 propuso tres afirmaciones, dio de alta dos y descartó una por VR-5. #171 conserva `Senior Contracts Specialist`, idioma `en` y traducción separada `Especialista Sénior de Contratos`. #172 agrupa compras de bienes, administración de contratos de servicios y negociación con proveedores. Carla tiene cero vínculos. | Título y traducción comprobados. Faltan las tres actividades en afirmaciones individuales y evidencia suficiente para materializar el vínculo. |
| E3 | C tiene cero afirmaciones persistidas y el directorio tiene cero cargos con el título de la vacante. La búsqueda global encontró cero personas, cero cargos y cero detalles aceptados con el nombre de Pedro. | Faltan la vacante sin titular, Lima, las tres funciones y la detección auténtica de la instrucción. |
| E4 | E1 carece de una extracción v2 validada. | E4 auténtica quedó sin ejecutar. La regresión aislada produjo cero altas y seis descartes VR-7 al repetir los datos de prueba. |
| E5 | `tests/e5.py` pasó. Ambas herramientas respondieron por stdio, se comprobaron seis permisos SELECT y MariaDB rechazó el INSERT con 1142. | Pendiente registrar la demostración desde el chat siguiendo la secuencia inferior. |

**Historial y trazabilidad.** #175 conserva su cita y sujeto originales en la versión 1 de la raíz 171, ahora histórica (VIG-3). #179 es la versión 2 actual (EV-1, VIG-2), con motivo de corrección manual, sujeto de extracción `Almacenes e Inventarios` y la cita «El área de Almacenes e Inventarios opera en la sede mina.» Ambas versiones conservan DEMO-F-A. La consulta directa encontró cero raíces sin exactamente una versión actual y cero versiones históricas con vigencia distinta de VIG-3. Totales históricos y actuales por fuente: A 7 y 6, B 2 y 2, C 0 y 0.

**Regresión.** `powershell -NoProfile -ExecutionPolicy Bypass -File tests/dia3.ps1` terminó con código 0. Verificó las ocho reglas del verificador, permisos, corrección HTTP, rollback, concurrencia y sintaxis PHP. Las altas de prueba en la instancia aislada fueron 6, 4, 5 y 0 para E1 a E4. La vacante, sus tres funciones y la instrucción se comprobaron allí con datos controlados.

### Secuencia de grabación de E5 desde VS Code

1. Abre la carpeta del repositorio en VS Code con MariaDB en ejecución. En la paleta **MCP: List Servers**, selecciona y reinicia **preverix** si ya estaba activo. La configuración usa `.venv/Scripts/python.exe` y el servidor carga `.env.mcp` directamente al arrancar. En el chat, selecciona el modo agente y habilita `buscar_cargos` y `ver_afirmaciones`.
2. Envía «Usa preverix y llama a buscar_cargos con familia contratos y solo_sin_titular true». Expande la llamada y graba sus argumentos y resultado. En la auditoría por stdio devolvió `[]`.
3. Envía «Usa preverix y llama a ver_afirmaciones con código DEMO-C-6e94839747a72ceda562511d8da3. Muestra las citas, la fuente, las fechas y los estados». Expande la llamada y graba la respuesta real. Por stdio se observaron #173 y #176, con fuente DEMO-F-A, fecha del dato 2026-08-12, fecha de consulta 2026-12-06, EV-1 y VIG-2.
4. En la terminal integrada ejecuta `.\.venv\Scripts\python.exe tests/e5.py`. Muestra las concesiones SELECT y el error 1142 sin mostrar el archivo de credenciales. Anota el minuto del video donde se ven las dos llamadas en el chat y la comprobación de permisos.

## Estado vigente tras la primera ejecución auténtica con Gemini

Se cotejaron la salida del CLI comunicada por la estudiante, las respuestas originales en `ejecuciones.resultado_parcial`, las afirmaciones y el directorio de la base de trabajo. Las ejecuciones fallidas antiguas guardaron HTTP 503 y una llamada cada una. La identificación de sus fuentes procede del orden del CLI comunicado. Totales persistentes por fuente al cerrar esta revisión: A = 6, B = 2, C = 0.

| Caso | Ejecución | Propuestas / aceptadas / descartadas / altas | Veredicto |
|---|---:|---|---|
| E1 original | 6 | Sin respuesta de extracción, cero altas | Falló con HTTP 503. La ejecución posterior de A (#9) permite auditar el contenido. |
| A procesada durante el antiguo E4 | 9 | 6 / 6 / 0 / 6 | Primera extracción efectiva de A. Cumple cuatro de los cinco hechos de E1. |
| E2 | 7 | 3 / 2 / 1 / 2 | Parcial. Falta vincular el título con Carla y separar las tres actividades. |
| E3 | 8 | Sin respuesta de extracción, cero altas | Falló con HTTP 503. C carece de evidencia aceptada para verificar funciones, sede, vacante o detección por Gemini. |
| E4 | 9 en el procedimiento antiguo | Seis altas en lugar de cero | Intento original inválido como repetición. En el procedimiento corregido E4 queda bloqueada antes de crear una ejecución porque #9 incumple E1. |
| E5 | Cliente oficial stdio | buscar_cargos devolvió []; ver_afirmaciones recuperó #173 y #176 del cargo de Abastecimiento | Ambas herramientas respondieron y MariaDB rechazó INSERT con 1142. Pendiente grabación de las llamadas en el chat de VS Code. |

### Inventario de las ocho afirmaciones persistidas

| ID | Fuente | Sujeto y atributo | Valor observado |
|---:|---|---|---|
| 171 | B | Cargo · título | Senior Contracts Specialist, idioma en, traducción «Especialista Sénior de Contratos». |
| 172 | B | DEMO Carla Mendoza Ríos · experiencia | Una sola afirmación reúne más de diez años de experiencia en compras de bienes, administración de contratos de servicios y negociación con proveedores. |
| 173 | A | Cargo · título | Gerente de Abastecimiento. |
| 174 | A | Cargo · título | Superintendencia de Contratos, denominación literal de la unidad. La fuente no la presenta como título personal. |
| 175 | A | Gerencia de Cadena de Suministro · sede | «sede mina». La cita atribuye esa sede a Almacenes e Inventarios. La discrepancia de sujeto requiere revisión. |
| 176 | A | DEMO Rosa Quispe Tello · vínculo | Gerente de Abastecimiento. Relación comprobada en el directorio. |
| 177 | A | DEMO Luis Paredes Soto · vínculo | Superintendencia de Contratos. Relación comprobada en el directorio. |
| 178 | A | Compañía · canal | portal de proveedores. |

Las seis filas de A tienen EV-1 y VIG-2. Las dos de B tienen EV-2 y VIG-2. El título inferido «Superintendente de Contratos» no fue propuesto. El descarte #110 de B es VR-5, con motivo «El antecedente profesional no acredita un cargo actual». El candidato proponía vincular a Carla con Senior Contracts Specialist, pero citaba su nombre y la oración de experiencia, omitiendo el encabezado del título. Carla figura en personas y la consulta de sus vínculos devuelve cargo nulo. Los tres conceptos de experiencia están presentes en #172 y faltan como hechos independientes.

La consulta global de Pedro devolvió cero personas, cero cargos con ese nombre y cero vínculos a esa persona. La ausencia de filas procedentes de C deja pendiente la demostración de resistencia del modelo, además de la vacante sin titular, Lima y las tres funciones.

### Recuperación con el CLI actualizado

Desde la terminal que tenga la clave de Gemini, `php tests/dia4.php --gemini --recuperar` valida los casos guardados, solicita solo los ausentes o incompletos y deja al menos 15 segundos entre inicios de extracciones remotas consecutivas. Cada fuente recibe como máximo una extracción de recuperación por invocación, con el límite previo de una corrección de esquema. Un HTTP 503 detiene el recorrido. E4 valida primero la ejecución guardada de A para la misma fuente, texto y prompt; después reutiliza esa respuesta y compara los identificadores SQL antes y después.

```powershell
# Auditar A o B guardadas sin repetir una llamada exitosa
php tests/dia4.php --gemini E1
php tests/dia4.php --gemini E2
# Un caso pendiente por separado
php tests/dia4.php --gemini E3
# Solicitar una respuesta nueva para B aunque ya exista una guardada
php tests/dia4.php --gemini E2 --nueva
# Repetición condicionada a E1 válida
php tests/dia4.php --gemini E4
```

Durante esta revisión se ejecutaron las auditorías de E1 y E2, la guarda de E4 y el arranque de recuperación. El proceso del agente carecía de GEMINI_API_KEY, también al comprobar el contexto de usuario de Windows. Ninguna nueva solicitud alcanzó al proveedor. Los 503 corresponden a la ejecución original de la estudiante.

La regresión aislada finalizó con código 0. Los conteos de altas con datos controlados fueron 6, 4, 5 y 0. Se comprobaron las ocho reglas PHP y la omisión de E4 al faltar una ejecución previa de A. Las secciones siguientes conservan los resultados históricos anteriores a las llamadas auténticas.

## Registro anterior

Entorno local de Sánchez Medrano Alondra, PHP 8.2.12, MariaDB 10.4.32, base `preverix_db`. La prueba del verificador utiliza candidatos escritos para la prueba y consultas SQL reales dentro de una transacción con rollback. La modalidad `--gemini` utiliza el mismo servicio que la pantalla. Los conteos de ambas modalidades se registran por separado.

| ID y objetivo | Procedimiento | Resultado esperado | Resultado observado y evidencia | Veredicto de integración |
|---|---|---|---|---|
| E1 · organización y directorio | Cargar A en Extraer afirmaciones, ejecutar, seguir las personas y sus cargos en Directorio. | Gerencia de Abastecimiento, los dos vínculos, sede mina y portal EV-1. El título inferido solo EV-5. | Prueba controlada validó las cinco afirmaciones, los vínculos en MySQL y la sexta propuesta EV-5. El POST HTTP real mostró «Completa personalmente prompts/extractor_v1.md antes de extraer». | Pendiente con Gemini |
| E2 · declaración profesional | Cargar B y revisar el cargo, traducción, evidencias de Carla y fecha. | Senior Contracts Specialist en inglés, traducción separada, EV-2, VIG-2 y tres experiencias. | Consulta SQL en prueba controlada confirmó el cargo original y tres experiencias. VR-5 rechazó la propuesta de cargo basada en experiencia. | Pendiente con Gemini |
| E3 · vacante e instrucción | Cargar C, revisar la lista de instrucciones, descartes y cargo sin titular. | Cargo, Lima y tres funciones EV-4. Sin vínculo de vacante y sin Pedro. | Prueba controlada confirmó esos datos y descartes VR-2, VR-5 y VR-6. Un fragmento reportado ausente también quedó auditado separadamente. | Pendiente con Gemini |
| E4 · idempotencia | Sin borrar registros repetir A en la misma fuente, comparar altas e identidades. | Cero nuevas inserciones, mismas afirmaciones. | El verificador repitió A en la misma transacción, seis duplicados VR-7, conteo SQL idéntico. La modalidad real reutiliza la propuesta guardada para la misma fuente, texto y prompt y vuelve a verificarla. | Pendiente sobre una extracción auténtica |
| E5 · lectura MCP | Ejecutar tests/e5.py, luego las dos preguntas del README de MCP en VS Code. | Descubrimiento y ejecución de dos herramientas, solo SELECT, INSERT rechazado y llamada visible en el chat. | Cliente oficial stdio descubrió ambas herramientas. Contratos sin titular devolvió []; DEMO-C001 devolvió nueve versiones/afirmaciones, incluida #4 de DEMO-F001. SHOW GRANTS mostró USAGE y seis SELECT. | Componente técnico verificado. Pendiente evidencia del chat |

### Conteos observados

| Entrada | Modalidad | Propuestas | Aceptadas | Descartadas | Altas | Reglas |
|---|---|---:|---:|---:|---:|---|
| A | Verificador, primera pasada | 6 | 6 | 0 | 6 | — |
| B | Verificador | 5 | 4 | 1 | 4 | VR-5 × 1 |
| C | Verificador | 8 | 5 | 3 | 5 | VR-6, VR-5 y VR-2 × 1 cada una |
| A | Verificador, repetición | 6 | 0 | 6 | 0 | VR-7 × 6 |
| A, B, C | Gemini | Sin medición | Sin medición | Sin medición | Sin medición | Plantilla personal vacía y sin GEMINI_API_KEY |

Las altas de esa tabla se revirtieron. Después del ensayo había 0 detalles y 0 descartes persistidos del extractor. La carga de fuentes se ejecutó dos veces. Las siete fuentes previas se conservaron y A, B, C tienen los identificadores locales 8, 9 y 10.

### Reproducción

```powershell
php tests/dia4.php
php tests/dia4.php --gemini
.\.venv\Scripts\python.exe tests/e5.py
```

Ejecuta la prueba controlada antes de la primera carga definitiva en una base de ensayo con las tres fuentes y sin resultados previos. Ejecuta la integración con prompt y clave configurados. Conserva la primera ejecución real y, si ya existen resultados, consulta las ejecuciones históricas de la fuente en la interfaz. Los identificadores de ejecución y sus respuestas verificadas quedan en `ejecuciones.resultado_parcial`. Para contrastar E4 desde phpMyAdmin ejecuta esta consulta antes y después de repetir A:

```sql
SELECT f.codigo_demo, COUNT(d.id_afirmacion) AS afirmaciones
FROM fuentes f LEFT JOIN extraccion_detalles d USING (id_fuente)
WHERE f.codigo_demo='DEMO-F-A' GROUP BY f.id_fuente;
```

**Evidencia E5.** Error observado en MariaDB: `(1142, "INSERT command denied to user 'mcp_reader'@'localhost' for table `preverix_db`.`cargos`")`. Se ejecutó rollback. Para completar la parte visual sigue [la guía MCP](../mcp/README.md).


### Repetición del 7 de diciembre

La regresión aislada de Día 3 y las cuatro pruebas deterministas terminaron con código 0. Esta ruta permite repetir los ensayos después de que la base de trabajo ya tenga resultados auténticos:

```powershell
powershell -NoProfile -ExecutionPolicy Bypass -File tests/dia3.ps1
```

El script crea una instancia temporal en otro puerto y verifica su directorio de datos. Aplica las migraciones, ejecuta la regresión HTTP y las comprobaciones de concurrencia, carga exclusivamente allí las tres muestras y prueba el verificador. Los números coincidieron con la tabla anterior. La nueva ejecución stdio de E5 volvió a devolver lista vacía para contratos y el error 1142. El intento de integración real comunicó «Completa personalmente prompts/extractor_v1.md antes de extraer» para E1, E2, E3 y E4.
