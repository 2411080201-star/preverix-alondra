# ADR-002 · Historial versionado de afirmaciones

**Estado de la decisión:** aprobada en el diseño del Día 2. Implementación y pruebas pendientes.

## 1. Contexto

Una fuente posterior, una contradicción o un cambio de vigencia puede motivar la corrección de una afirmación. Para explicar una recomendación comercial anterior, PREVERIX debe conservar el valor consultado entonces y las fuentes de esa versión. R-08 e INV-6 exigen un historial consultable. La decisión D-03 del D0 plantea además qué ocurre si dos usuarios corrigen simultáneamente la misma versión. [D0, sección D](../D0.pdf)

## 2. Decisión

La identidad residirá en `identidades_afirmacion.id_identidad`. Cada versión será una fila de `afirmaciones`, identificada por `id_afirmacion` y enlazada a la misma identidad mediante `id_afirmacion_raiz`. El alta de la identidad y su primera versión formará una sola transacción InnoDB.

1. Para corregir, PHP recibirá el identificador de la versión editada, abrirá una transacción y bloqueará la fila estable de la identidad mediante `SELECT ... FOR UPDATE`.
2. Leerá la versión actual bajo bloqueo y comparará su identificador con el recibido. Si otra corrección ya la desplazó, revertirá la transacción y devolverá HTTP 409 para que el usuario recargue el dato.
3. Si coinciden, archivará primero la versión anterior con `es_historico = 1` y `estado_vigencia = VIG-3`. Conservará sus valores originales, fuentes y fecha de creación. Insertará la siguiente versión con `version` incrementada, `es_historico = 0` y vigencia inicial VIG-2. Vinculará las fuentes de la nueva versión antes de confirmar.
4. Un fallo al archivar, insertar o vincular las fuentes provocará el rollback de la operación completa. Si dos correcciones parten de la misma versión, la segunda esperará el bloqueo y detectará el conflicto al releer.

La base de datos exigirá `UNIQUE(id_afirmacion_raiz, version)`. Para garantizar como máximo una versión actual por identidad, la columna generada `identidad_actual` tomará el valor de `id_afirmacion_raiz` cuando `es_historico = 0` y `NULL` para las históricas. Un índice único sobre esa columna admitirá múltiples versiones históricas. El alta y la corrección atómicas garantizarán que al confirmar exista una versión actual.

## 3. Alternativas descartadas

| Alternativa | Riesgo para PREVERIX |
|---|---|
| Sobrescribir la afirmación | Se perderían el valor previo y la posibilidad de reconstruir qué evidencia sustentó un hito o una acción del plan. |
| Guardar el historial en archivos externos | Un fallo entre la escritura en MySQL y la del archivo dejaría datos divergentes. Las referencias históricas a fuentes quedarían fuera de la integridad relacional. |
| Crear versiones sin transacción | Un fallo entre archivar e insertar podría dejar la identidad sin versión actual o con una versión incompleta. |
| Verificar la versión actual únicamente en PHP | Dos peticiones podrían leer la misma versión antes de escribir. La comprobación previa no serializa las correcciones ni impone unicidad en MySQL. |

## 4. Consecuencias

El historial permitirá recuperar versiones y fuentes en orden, y explicar decisiones pasadas aunque una afirmación haya cambiado. El bloqueo serializará las correcciones de una misma identidad. El costo será conservar más filas e índices y gestionar las esperas y los conflictos de edición en la interfaz.

D3.02 prevé las restricciones, D3.05 el versionado y D6.02 la comprobación en dos sesiones independientes. Las pruebas deberán verificar que una corrección aceptada y otra concurrente desplazada dejan una única versión actual. También deberán provocar un fallo después del archivado y comprobar que se recuperan la versión actual anterior y sus vínculos. R-08 CA-3 a CA-5 añade la consulta ordenada y la protección de las históricas. [Requisitos](../../.kiro/specs/preverix-pmv/requirements.md) · [Diseño](../../.kiro/specs/preverix-pmv/design.md) · [Tareas](../../.kiro/specs/preverix-pmv/tasks.md)
