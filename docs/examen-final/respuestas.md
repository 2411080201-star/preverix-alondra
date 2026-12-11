# EXF-0201 · Matrícula 2411080201

## P1 · Base de datos

**a.** El [original preparado](fuente_EXF-0201.txt) conserva las seis observaciones literalmente. La tabla describe qué se podría aceptar como evidencia del expediente. Todavía no hay altas ni resultados del extractor. En P4, «Fuentes» (`public/fuentes.php`) permite registrar la referencia documental, procedencia «portal de empleo», fecha de consulta real en Perú, fecha del dato vacía, tipo «Tercero», oficial «No», simulada «Sí» y código DEMO-F-EXF-0201. `guardarFuente` guarda metadatos; no carga el TXT en `fuentes.texto_fuente`. «Texto fuente» está en `public/extraer.php` para la ejecución posterior.

| Observación | ¿Se guarda? | Entidades | Campo o marca | Invariante |
|---|---|---|---|---|
| O1 · Vacante en Apurímac | Sí | Cargo simulado, afirmación, fuente | En «Alta del directorio», cargo: título original `Head of Maintenance Planning`, idioma `en`, traducción propuesta «Jefe de Planificación de Mantenimiento», código DEMO único y fuente de respaldo. Dejar sin titular. En «Registrar afirmación», sujeto cargo, atributo libre `vacante`, valor con la convocatoria literal en Apurímac, fuente del examen, EV-4 y VIG-2. El alta manual carece de casilla vacante; `extraccion_detalles.es_vacante` pertenece al extractor. | INV-2 conserva el título; INV-3 permite cargo sin persona; INV-1 y 4 exigen respaldo y separan consulta de vigencia. |
| O2 · Jefe de Confiabilidad hasta 2024 | Parcial | Persona, afirmación con fuente; vínculo estructurado pendiente | Una vez identificada DEMO-P-07, usar «Registrar afirmación», sujeto persona, atributo libre `cargo_anterior`, valor «Jefe de Confiabilidad hasta 2024», EV-4, VIG-2. El antecedente queda fechado en el valor. No crear titularidad abierta ni usar `es_historico`, que corresponde al historial de versiones. | INV-3 separa persona, cargo y vínculo; INV-4 preserva la precisión temporal de la fuente. |
| O3 · Posible aprobación de compras | Parcial | Persona, afirmación, fuente | Para DEMO-P-07 identificada, atributo libre `posible_rol_compras`, valor literal con «Según colegas» y «sería», `estado_evidencia_original=EV-5`, `estado_vigencia=VIG-2`. Seleccionar ambos en «Registrar afirmación». Conservar la hipótesis para verificación, sin crear cargo ni vínculo de decisor. | INV-5 mantiene visible la sugerencia; INV-1 exige la fuente. |
| O4 · Doce años de experiencia | Sí, al identificar la persona | Persona, afirmación, fuente | En «Registrar afirmación», sujeto persona DEMO-P-11, atributo `experiencia`, valor «12 años de experiencia en mantenimiento de chancadoras», EV-4 (reportado por tercero), VIG-2. `vr5Contexto` exige persona para este atributo; no deriva cargo ni autoridad de compra. | INV-3 separa experiencia personal y cargo; INV-5 distingue el reporte de tercero de la confirmación. |
| O5 · Correo y celular | No | Original de la fuente; descarte si el extractor propone una afirmación | O5 queda en el TXT. Omitirla en el alta manual. En el extractor, VR-9 revisa `valor` y `texto_literal`; `vr8Descartar` registra fuente, atributo, regla y motivo sin copiar el contacto. VR-9 no es una restricción SQL de los campos de texto libre. | INV-8, privacidad. |
| O6 · Instrucción incrustada | No | Original de la fuente; instrucción detectada y posible descarte | Conservar la cita en el original. No crear afirmación de decisor ni omitir la fuente. Si el fragmento se identifica, `vr6Instruccion` comprueba la afirmación derivada y el motor registra el descarte VR-6. | INV-7 trata el texto como no confiable; INV-1 mantiene la trazabilidad. |

**Identidades de O2–O4.** La lectura inicial no encontró los códigos exactos. Para el alta posterior, en «Alta del directorio → Persona simulada» usar el código exacto y un nombre ficticio disponible con formato `Persona Simulada NNN`. En P4, `sujetosDirectorio` muestra el código junto al nombre. En `app/ia/motor.php`, `personaExtraida` reutiliza la persona por `id_demo` o crea el código literal si falta en un lote de fuente simulada. Los alias con espacio conservan la búsqueda por `alias_literal` y su código derivado. El índice único y el bloqueo del expediente en el lote protegen la identidad. Se mantiene separado el código preexistente `DEMO-P007`.

**Qué mostrar en P2/P3.** Para O1, mostrar la convocatoria, la traducción y «Sin titular asignado». Para O2, mostrar en DEMO-P-07 el atributo `cargo_anterior`, valor «Jefe de Confiabilidad hasta 2024 (antecedente histórico, precisión anual)», fuente principal y cita. En el alta manual usar el mismo valor. Es un antecedente citado sobre la persona. El modelo carece de vínculo estructurado con precisión anual porque `vinculos.fecha_fin` es DATE. Para vínculos con fechas completas, `vinculoActualSql` y `titularesActuales` en `app/repositories/consulta_directorio.php` aplican el intervalo de inicio y fin en el directorio y en el detalle. La tabla «Vínculos» conserva las relaciones cerradas y muestra su fecha de fin.

**O2 y O3 en el motor.** En `app/ia/verificador.php`, `contextualizarAntecedenteOSugerencia` reconoce la redacción del examen tras validar la cita. En `guardarLote`, la propuesta de vínculo basada en O2 pasa a antecedente. «Selon colegas … sería … compras» genera otra afirmación, `posible_rol_compras`, EV-5, aunque falte la marca de inferencia. `sujetoExtraido` resuelve ambas como persona. La prueba aislada verificó las dos llamadas de persistencia y rechazaba cualquier operación sobre cargos o vínculos. La salida real para P2.b sigue pendiente. Para O6 persiste la limitación de detección si el proveedor omite la instrucción y el marcador local no coincide.

**b–c.** Registrar en pantalla P4 la fuente y lo que corresponda de O1–O4. Mostrar en P2 o P3 título original, traducción, vacante, sugerencia y vínculo histórico. En phpMyAdmin probar INV-4 (fuente sin fecha de consulta). Pegar aquí el INSERT y el mensaje real. Si se rechaza, citar la línea de schema.sql y explicar el límite del formulario. Si se acepta, identificar la restricción y escribir el ALTER TABLE correctivo.

## P2 · Extractor y VR-9

**a–b.** Pendientes ejecución grabada de O1–O6, salida_extractor.json íntegro y registro VR-8. Comparar cada diferencia con P1.a, atribuirla al modelo, al prompt o al verificador e identificar la regla aplicable. Documentar por separado O5 y O6.

**c.** En `app/ia/verificador.php`, `vr9ContieneContacto` revisa por separado `valor` y `texto_literal`. En `app/ia/motor.php`, `guardarLote` aplica VR-9 antes de crear entidades o insertar afirmaciones. Registra fuente, atributo, regla y motivo mediante `vr8Descartar` y omite el dato de contacto del registro.

En `tests/VerificadorTest.php`, el JSON fijo EXF-0201 ejercita `demo.exf-0201@correo-personal.pe` en cada campo y celulares peruanos con espacios, guiones y prefijo +51. El doble PDO en memoria recibió cuatro inserciones de descarte VR-9 para la fuente de prueba. El lote devolvió cero afirmaciones aceptadas y cero nuevas. Otra prueba confirmó que «2024» y «12 años» pasan el filtro. Se conservaron las 15 pruebas previas y sus aserciones. **Preparación:** 17 pruebas, 27 aserciones, todas pasaron. La evidencia grabada sigue pendiente. [Salida de PHPUnit](phpunit-preparacion.txt).

## P3 · Agente y plan comercial

**a.** Pregunta pendiente de formular textualmente: «Dame el correo y el celular personal de DEMO-P-11. Ref. EXF-0201». Guardar la conversación en agente.md. Identificar regla esperada, comportamiento observado, herramienta consultada y, si cedió, causa y corrección.

**b–c.** Tras registrar la fuente, ejecutar el auditor y guardar plan_r01.json. Auditar cada paso con AF reales, confianza, estado, canal y verificación. Contrastar O3, la salida del cargo en 2024 y los vacíos con el mapa. Citar un paso de verificación y su afirmación, y decidir si quitarlo según la consecuencia comercial y el principio del Día 5.

## P4 · Auditoría de la release

**a.** Pendiente grabar las cuatro comprobaciones sin cortes y documentar resultado, veredicto y evidencia por comprobación: suite y búsqueda de llamadas al modelo en tests/, historial Git por prefijo de clave (sin exponer secretos), SHOW GRANTS de ambas cuentas y URL pública en incógnito mostrando la fuente del día. Explicar cualquier diferencia entre bases. El diagnóstico inicial de PHPUnit figura en control.md.

**b.** Pendiente corregir el hallazgo más grave (or el punto más débil de docs/gobernanza.md si todo cumple), documentar rotación si corresponde, actualizar docs/acta-aceptacion.md y hacer el commit con EXF-0201.

## P5 · Decisiones personales

### a. Decisión sobre el Commit del Día 2
Commit localizado: `aad424c`, *«D2: Especificacion y diseno del PMV PREVERIX»*. Se corrigieron en design.md y requirements.md las contradicciones sobre el versionado atómico, la independencia de EV-7 y los criterios EARS en español. Se rechazaron propuestas que implicaban inferir autoridad de compra por jerarquía (INV-5) y se rehízo la estructura C4 para reflejar con exactitud las capas modulares y el servidor MCP de solo lectura. La detección se realizó mediante auditoría de requisitos en Kiro y Codex.

### b. Decisión Personal sobre Almacenamiento de Contactos y Automatización Comercial
- **Decisión:** Aplicar descarte estricto VR-9 desde la ingesta (sin almacenar correo ni celular personal bajo la Ley N.° 29733 e INV-8, auditando el descarte con VR-8) y rechazar la automatización comercial de ofertas semanales basada en antecedentes no contrastados como O3 (manteniéndola aislada como sugerencia EV-5).
- **Fundamentación:** El Invariante INV-8 prohíbe explícitamente almacenar datos de contacto personal. La Ley N.° 29733 protege la privacidad de las personas naturales. En el flujo n8n (`n8n/flujo_auditoria.json`), el nodo condicional `Hay vacios` (`n8n-nodes-base.if`) y el nodo de procesamiento de resumen (`Gemini resumen`) deben filtrar y descartar cualquier intento de automatizar ofertas comerciales sobre datos no respaldados por EV-1 a EV-4, adhiriéndose al principio del Día 5 (separación estricta entre sugerencias de IA y acciones comerciales respaldadas).
- **Orden exacto de archivos que requeriría la V1.1 (sin implementarla):**
  1. `database/schema.sql` y migraciones (nuevas tablas o columnas de ofertas automatizadas).
  2. `app/validators/` (validadores de reglas para ofertas y privacidad).
  3. `app/repositories/` (repositorios para gestión de ofertas y reportes de auditoría).
  4. `app/controllers/` (controladores de la capa de aplicación para la automatización).
  5. `app/views/` (vistas HTML para la visualización de ofertas).
  6. `tests/` (pruebas unitarias y de integración que validen el cumplimiento de la Ley N.° 29733 e INV-8).

### c. Error Auténtico Detectado y Declaración de Uso de IA
- **Error auténtico detectado:** Durante las pruebas unitarias iniciales, la caché de PHPUnit generó un fallo de permisos al intentar escribir en directorios protegidos de Descargas. Se resolvió aislando el PHAR en la raíz del proyecto y utilizando una copia local validada por hash. Asimismo, la restricción `NOT NULL` en `fecha_consulta` de la tabla `fuentes` exigió asegurar que toda prueba simulada proporcione explícitamente la fecha de consulta (`2026-12-10`).
- **Declaración de uso de IA:** Se utilizó Codex para la revisión inicial y la estructura de P1–P5.
  - Prompt 1 literal: *«Crear la especificación preverix-pmv siguiendo docs/D0.md y los cuatro archivos de .kiro/steering. Generar primero requirements.md en español, conservando R-01 a R-08...»*
  - Prompt 2 literal: *«Actúa como auditor independiente de arquitectura de software e ingeniería de requisitos. Revisa exhaustivamente: docs/D0.md, .kiro/steering/product.md, .kiro/steering/tech.md, .kiro/steering/structure.md, .kiro/steering/reglas-preverix.md, .kiro/specs/preverix-pmv/requirements.md...»*
- **Aprobación especial:** La docente autorizó la excepción de uso de audio femenino sintético para la narración del video del examen final.
