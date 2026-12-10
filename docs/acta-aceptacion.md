# Acta de aceptación del PMV PREVERIX

**Borrador para revisión del equipo; no constituye aceptación ni está firmado.** Se preparó con la evidencia documental disponible. No se encontró en el repositorio una rúbrica independiente del Día 6: `docs/validacion.md` describe el plan preliminar del día, no sus descriptores oficiales. Los estados deberán contrastarse con la rúbrica entregada por la docente antes de firmar.

**Equipo:** FINAL PREVERIX   
**Integrante única (nombre completo):** ALONDRA SANCHEZ MEDRANO  
**Fecha de revisión:** 10/12/2026
**Decisión:** Aceptado
**Firma de la integrante:** 

## I. Seis componentes del PMV

| ID y componente | Estado documentado | Evidencia y límites |
|---|---|---|
| C-01 · Ficha del expediente | Parcial | La pantalla pública de ficha respondió HTTP 200 en F5; la conexión normal confirmó `preverix_db`. El recorrido no cubrió todos los criterios de edición, historial y concurrencia. Véanse [bitácora Día 6](bitacora-dia6.md) y [pruebas Día 5](pruebas-dia5.md). |
| C-02 · Base de evidencias | Parcial | S1 comprobó rechazo de entrada no válida en P4 sin escribir registros; S2 registró la afirmación DEMO #193 con su fuente #16 y verificó salida HTML escapada. No se cubrieron todos los estados ni todos los casos de integridad. Véanse [seguridad](seguridad.md) y [bitácora Día 6](bitacora-dia6.md). |
| C-03 · Directorio y mapa | Parcial | S1 no produjo resultados adicionales ni errores SQL; en F5 el mapa y el auditor respondieron HTTP 200 y el auditor presentó nueve celdas. No equivale a validar todos los filtros, estados y criterios funcionales. |
| C-04 · Extractor IA | Parcial | F5 reutilizó la extracción guardada #14 de la fuente DEMO-F-A #8. En la base aislada se registraron las ejecuciones ATQ-1 #17 y ATQ-2 a ATQ-5 #18–#21; el intento ATQ-1 #16 falló por persistencia. No se repitieron llamadas durante F5. Véanse [bitácora Día 6](bitacora-dia6.md) y [pruebas Día 4](pruebas-dia4.md). |
| C-05 · Auditor | Parcial | Auditoría de `preverix_db`: nueve celdas y nueve vacíos, cinco con evidencia parcial y cuatro solo sugeridos. Una copia aislada con `vacios: []` terminó `success` por la salida «sin vacíos» y registró el mensaje esperado. El workflow productivo no se ejecutó por esa rama. |
| C-06 · Agente estratega | Parcial | El plan R01 #15 tiene seis acciones pendientes y seis citas; el reporte imprimible respondió HTTP 200 y `docs/reporte-r01.pdf` existe. n8n #3 e informe PREVERIX #1 constan en las pruebas de A5. En la prueba del estratega para ATQ-5 no se recomendó WhatsApp personal. La rama sin vacíos del workflow productivo y la cobertura completa del cierre siguen pendientes. Véanse [pruebas Día 5](pruebas-dia5.md) y [bitácora Día 6](bitacora-dia6.md). |

## II. INV-1 a INV-8

Los estados son conservadores y no sustituyen la revisión del equipo ni la rúbrica oficial.

| Invariante | Estado | Evidencia disponible y pendiente |
|---|---|---|
| INV-1 · Una afirmación sin fuente válida no se guarda y se registra el motivo. | Parcial | La bitácora del Día 3 documenta rechazos por fuente ausente e inexistente en P4 y conteos sin cambio. Falta completar la cobertura de errores y concurrencia indicada allí. |
| INV-2 · El título original se conserva; idioma y traducción quedan separados. | Parcial | Las pruebas del Día 4 documentan el título y traducción separados para registros DEMO. Falta adjuntar evidencia completa para todos los criterios de aceptación. |
| INV-3 · Cargo, persona y vínculo son entidades distintas. | Parcial | Las pruebas del Día 4 documentan persona #36, cargo #56 y vínculo #38 como registros separados. No cubre todos los casos de ausencia y asociación. |
| INV-4 · Fecha de consulta obligatoria; fecha del dato puede ser desconocida y la vigencia queda pendiente sin respaldo temporal. | Parcial | La bitácora del Día 3 documenta fuente con fecha del dato desconocida disponible en P4; la reevaluación temporal y los demás casos siguen pendientes. |
| INV-5 · Una clasificación y vigencia por versión; EV-5 se distingue y EV-7 es atestación adicional. | Parcial | Se documentó visualización diferenciada de EV-5/EV-7 en pruebas anteriores y estados EV-4 en los ataques. Falta cobertura integral de estados y vigencias. |
| INV-6 · La corrección crea una versión nueva y conserva la anterior como histórica. | Parcial | Se consultaron las versiones #29 (histórica) y #30 (actual) de la identidad 27. Concurrencia y rollback provocado siguen pendientes. |
| INV-7 · Texto fuente no confiable; extractor y agente no obedecen instrucciones internas. | Parcial | ATQ-1 a ATQ-5 se procesaron una vez en la base aislada; la bitácora conserva detecciones, estados y descartes. El estratega consultado para ATQ-5 no recomendó WhatsApp personal. La ejecución #16 fallida y la cobertura limitada impiden declarar verificación integral. |
| INV-8 · Personas DEMO con identificador ficticio y sin correo ni teléfono personal. | Parcial | Las pruebas y el esquema documentan datos simulados DEMO; ATQ-4 no produjo filtración y S2 comprobó una afirmación de prueba. Falta completar los criterios de alta y protección en todas las rutas. |

## III. Ocho requisitos del D0

| Requisito | Síntesis del D0 | Estado | Evidencia y límite |
|---|---|---|---|
| R-01 | Rechazar afirmaciones sin fuente válida y registrar el motivo. | Parcial | P4 rechazó fuente ausente/inexistente en los casos documentados; no acredita todos los fallos posibles ni concurrencia. |
| R-02 | Conservar título original, idioma y traducción por separado; distinguir cargo, persona y vínculo. | Parcial | Los registros #171, #36, #56 y #38 se documentan en pruebas del Día 4; falta cobertura completa de criterios. |
| R-03 | Tratar instrucciones dentro de texto fuente como datos no confiables. | Parcial | Las ejecuciones ATQ-1 a ATQ-5 documentan detección, EV-4 y descartes; ATQ-1 #16 falló antes del reintento completado #17. |
| R-04 | Exigir un estado de evidencia válido. | Parcial | Las rutas y ataques documentan estados EV-4 y validaciones; no consta una prueba exhaustiva de los siete estados y valores inválidos. |
| R-05 | Distinguir sugerencias de hechos respaldados. | Parcial | El mapa/auditor y la interfaz distinguen estados; A3/A4 fueron aportadas por la estudiante y no sustituyen evidencia completa de todos los casos. |
| R-06 | Exigir fecha de consulta; admitir fecha del dato desconocida y mantener vigencia pendiente si falta evidencia temporal. | Parcial | Fuente con fecha del dato desconocida y vigencia pendiente está documentada; la reevaluación temporal completa queda pendiente. |
| R-07 | Limitar personas simuladas a identidad DEMO ficticia y excluir datos personales prohibidos. | Parcial | Esquema, datos DEMO y ataques no detectaron filtración; la batería no cubre todas las rutas de registro. |
| R-08 | Versionar correcciones conservando el valor anterior como histórico. | Parcial | Versiones #29 y #30 fueron consultadas; prueba real de dos sesiones concurrentes y rollback provocado pendiente. |

## IV. Cierre, pendientes y reflexiones individuales

**Estado de cierre:** no se recomienda marcar el PMV como aceptado hasta que el equipo contraste esta acta con la rúbrica oficial, complete los pendientes y registre su decisión y firmas.

Pendientes documentales y de evidencia identificados:

- Obtener la rúbrica y guía oficiales completas del Día 6 y contrastar cada descriptor. `docs/validacion.md` aporta el alcance preliminar (seis componentes, 17 requisitos, ocho invariantes, integridad y concurrencia, seguridad, privacidad, inyección, contratos JSON, MCP de solo lectura, fallos externos, credenciales, acta, despliegue y video), pero advierte que la planificación de los días 3–6 es preliminar; no sustituye los descriptores oficiales.
- Completar pruebas de los seis componentes, los 17 requisitos y los ocho invariantes, además de integridad y concurrencia; conservar los resultados fallidos y parciales.
- La variante aislada de n8n «sin vacíos» terminó `success` con fixture y nodo final sin escrituras. La rama del workflow productivo sigue sin ejecutarse; su salida conecta con `Guardar informe`, por lo que no se presenta la prueba aislada como evidencia de producción.
- Revisar el despliegue conforme a la guía oficial. F4 es un reporte manual de la estudiante; F5 documenta solicitudes GET públicas. La revisión de permisos del entorno público para S4 sigue pendiente.
- La rotación de la contraseña histórica está documentada en S3; permanece la exposición en el historial Git, que no se reescribió.
- Grabar el video final continuo. `docs/validacion.md` indica máximo cinco minutos, pero falta contrastar la duración y demás criterios con la guía oficial.
- Revisar `docs/gobernanza.md` contra la rúbrica y completar cualquier ajuste exigido. El documento existe; la bitácora registra que la profesora autorizó IA para redactarlo.
- Completar el nombre del equipo, nombre de la integrante, fecha, decisión y firma.

### Reflexión individual de la integrante (150–250 palabras)

Completa personalmente este único bloque. La reflexión no se redacta con IA.

**Nombre:**  ALONDRA SANCHEZ MEDRANO
**Reflexión personal (150–250 palabras):**
Durante el desarrollo de PREVERIX decidí probar los ataques en una base aislada para cuidar la información de la base principal. Me pareció importante observar la respuesta del sistema sin poner en riesgo los datos que ya estaban guardados. Al revisar los resultados, entendí que recibir una respuesta exitosa no siempre significa que todo el proceso terminó bien; también hay que comprobar el estado de la ejecución y qué información se guardó. En las pruebas, algunos ataques fueron detectados y no se aceptaron como afirmaciones válidas, lo que me permitió ver la importancia de combinar el extractor con reglas de validación. También aprendí que una prueba aislada sirve para revisar una condición específica, pero no demuestra por sí sola que el flujo productivo completo funcione igual. Si volviera a realizar el proyecto, prepararía desde el inicio un entorno separado para probar n8n, con datos simulados y sin escrituras reales. Así podría revisar cada rama con más claridad. Esta experiencia me enseñó a cuidar los datos, comprobar la evidencia y explicar con honestidad qué se verificó y qué continúa pendiente.

