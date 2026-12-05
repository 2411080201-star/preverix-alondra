# ADR-001 · Integridad de las evidencias

**Estado de la decisión:** aprobada en el diseño del Día 2. Implementación y pruebas pendientes.

## 1. Contexto

Tanto el registro manual como el extractor de Gemini pueden proponer una afirmación sin fuente o con un identificador inexistente. Si ese dato llega al directorio o al plan R01, el responsable comercial pierde la posibilidad de comprobar su origen. R-01 e INV-1 exigen rechazar ambos casos, conservar intacta la colección de afirmaciones y dejar constancia del motivo. Un JSON bien formado acredita la estructura de la respuesta de Gemini, pero por sí solo no acredita su respaldo.

## 2. Decisión

El backend PHP aplicará la misma regla a los dos puntos de entrada. En el registro manual, `AfirmacionValidator.validarFuente()` exigirá una fuente principal y comprobará mediante PDO y parámetros enlazados que existe en `fuentes`. En el extractor, PHP validará primero el esquema del JSON, los campos permitidos y las reglas de negocio. El candidato deberá quedar asociado a la fuente registrada del texto de entrada antes de persistirse. El contenido producido por Gemini se tratará como una propuesta.

En MySQL, `afirmaciones.id_fuente_principal` será obligatorio y referenciará `fuentes.id_fuente`. La clave foránea con `ON DELETE RESTRICT` protegerá el vínculo incluso si la fuente cambia entre la comprobación de PHP y la escritura. La tabla `afirmacion_fuentes` admitirá fuentes adicionales. Cada versión seguirá necesitando su fuente principal.

Ante una fuente ausente o inexistente, PHP rechazará la operación y devolverá un motivo comprensible. El registro independiente en `rechazos` recogerá `timestamp_utc`, `motivo`, `id_expediente` y `usuario_id`, con el literal «anónimo» cuando corresponda. Si también falla ese registro, se mantendrá el rechazo y se informará de que la incidencia no pudo guardarse, conforme a R-01 CA-4. Los descartes propios de una extracción quedarán asociados a su ejecución en `registros_ejecucion`.

## 3. Alternativas descartadas

| Alternativa | Motivo del descarte |
|---|---|
| Validar únicamente en PHP | Otra ruta de escritura podría omitir el validador. Además, una consulta previa no impide que la fuente desaparezca antes de insertar la afirmación. |
| Validar únicamente en MySQL | La clave foránea comprueba existencia, pero no valida el contrato JSON, la procedencia de la fuente ni produce por sí sola el motivo y el contexto de rechazo que necesita el usuario. |
| Aceptar directamente la respuesta de Gemini | El modelo puede devolver referencias inexistentes, campos inesperados o contenido sin respaldo literal. Un candidato así podría influir en una recomendación comercial. |

## 4. Consecuencias

El expediente podrá remontar cada afirmación a un registro de fuente. Esto aporta trazabilidad, aunque verificar la pertinencia, vigencia y procedencia de la publicación seguirá siendo necesario. PHP y MySQL deberán mantener el mismo contrato cuando cambie el esquema. El registro de rechazos también tendrá un costo de mantenimiento y deberá poder fallar sin permitir una escritura inválida.

D3.02 y D3.04 prevén la integridad referencial y el alta manual. D4.03 y D4.06 cubren candidatos de IA y su integración. Las pruebas previstas incluyen fuente omitida, identificador inexistente, fuente válida, intento de eliminar una fuente referenciada y fallo al registrar el rechazo. Se comprobarán el resultado, el motivo y el conteo de afirmaciones según R-01 e INV-1. [Requisitos](../../.kiro/specs/preverix-pmv/requirements.md) · [Diseño](../../.kiro/specs/preverix-pmv/design.md) · [Tareas](../../.kiro/specs/preverix-pmv/tasks.md)
