# Solicitud D3-01 conservada

El texto siguiente fue incorporado al archivo antes de este cierre y se conserva como registro.

```text
Actúa como arquitecto de software senior y
especialista en bases de datos relacionales,
MariaDB, MySQL y PHP.

Continuamos el Día 3 del reto PREVERIX.

ENTORNO VERIFICADO:

- Sistema operativo: Windows.
- Servidor: XAMPP.
- Apache operativo.
- Motor: MariaDB 10.4.32.
- phpMyAdmin operativo.
- Repositorio Git sincronizado.
- Último commit del Día 2: aad424c.
- Base de datos propuesta: preverix_db.

Trabaja exclusivamente dentro de la carpeta
PREVERIX abierta en Visual Studio Code.

Lee los documentos existentes:

- docs/D0.md
- .kiro/steering/product.md
- .kiro/steering/tech.md
- .kiro/steering/structure.md
- .kiro/steering/reglas-preverix.md
- .kiro/specs/preverix-pmv/requirements.md
- .kiro/specs/preverix-pmv/design.md
- .kiro/specs/preverix-pmv/tasks.md
- docs/validacion.md
- Los dos ADR.

==================================================
1. OBJETIVO DEL DÍA 3
==================================================

Construir la base de evidencias y la aplicación
núcleo de PREVERIX.

Hoy se implementarán cuatro pantallas:

P1: Ficha del expediente.
P2: Directorio.
P3: Detalle con evidencia.
P4: Registrar o corregir afirmación.

No implementar Gemini, MCP ni n8n todavía.

==================================================
2. ENTIDADES OBLIGATORIAS
==================================================

- Organización.
- Cargo.
- Persona.
- Vínculo.
- Fuente.
- Afirmación.
- Expediente.
- Celda de matriz.
- Acción.

Conserva las entidades auxiliares justificadas
en design.md.

Si el diseño necesita cambios para cumplir
la guía del Día 3, propón enmiendas explícitas.

Revisa también las observaciones pendientes
de la auditoría del Día 2.

==================================================
3. INVARIANTES EXIGIDOS EN LA BASE DE DATOS
==================================================

INV-1:
La referencia a la fuente de una afirmación
debe ser NOT NULL y tener clave foránea.

INV-2:
Título original, idioma y traducción
en campos separados.
La traducción admite NULL.

INV-3:
Cargo, persona y vínculo son tablas distintas.
El cargo del vínculo admite NULL.
Persona no contiene un campo cargo.

INV-4:
Fecha de consulta obligatoria.
Fecha del dato opcional.

INV-5:
Restricciones ENUM o CHECK que admitan
exactamente los siete estados de evidencia
y los tres estados de vigencia.

Estados de evidencia:

EV-1: Confirmado por el cliente.
EV-2: Declarado por el profesional.
EV-3: Corroborado por fuentes independientes.
EV-4: Reportado por tercero.
EV-5: Sugerido por PREVERIX.
EV-6: Pendiente o en conflicto.
EV-7: Validado por el usuario.

Estados de vigencia:

VIG-1: Vigente con evidencia.
VIG-2: Vigencia pendiente.
VIG-3: Histórico.

Armoniza esta exigencia con la representación
anterior de EV-7, sin perder la clasificación
original de evidencia pública.

INV-6:
Número de versión e indicador de histórico.

La aplicación nunca sobrescribe el valor
original de una afirmación.

Utiliza transacciones InnoDB, identidad estable,
bloqueo de fila, unicidad de versión actual
y rollback.

Propón restricciones y triggers compatibles
con MariaDB 10.4.32 para impedir modificaciones
directas de valores que deban conservarse.

INV-8:
Todos los registros simulados llevan código DEMO-.

Todas las personas del Día 3 son simuladas.

Los cargos y fuentes no respaldados oficialmente
también deben llevar código DEMO-.

Las afirmaciones sobre personas simuladas
deben apuntar a fuentes simuladas.

No existen columnas de correo ni teléfono.

INV-7 se probará durante el Día 4.

==================================================
4. DATOS SEMILLA QUE DEBERÁ ADMITIR EL ESQUEMA
==================================================

- 1 organización real.
- 6 fuentes: 3 oficiales y 3 simuladas.
- 10 cargos como mínimo.
- 8 personas simuladas.
- 8 vínculos: 6 con cargo y 2 sin cargo.
- 25 afirmaciones como mínimo.
- 9 celdas de investigación.
- 1 expediente.
- 6 acciones R01 pendientes.

Debe permitir cargos sin titular y personas
sin cargo conocido.

Debe permitir dos cargos con título original
en inglés y traducción al español.

Debe admitir los siete estados de evidencia,
los tres estados de vigencia y una afirmación
con dos versiones.

Las seis acciones R01 deben poder registrarse
sin depender de una ejecución de IA que
todavía no existe.

==================================================
5. COMPATIBILIDAD Y SEGURIDAD
==================================================

Todo el esquema debe ser compatible con
MariaDB 10.4.32 sobre XAMPP.

Utiliza:

- InnoDB.
- utf8mb4.
- Claves primarias.
- Claves foráneas.
- Restricciones CHECK.
- ENUM cuando corresponda.
- Índices UNIQUE.
- Transacciones.
- Triggers cuando estén justificados.

Evita características exclusivas de MySQL 8
que no sean compatibles con MariaDB 10.4.

Verifica que las restricciones sean realmente
aplicables en esa versión.

No desactivar comprobaciones de integridad.

No modificar ni eliminar las bases de datos
existentes en el servidor.

No ejecutar DROP DATABASE.

==================================================
6. RESPUESTA OBLIGATORIA ANTES DE IMPLEMENTAR
==================================================

Antes de escribir database/schema.sql, presenta:

A. Tabla de invariantes:

Invariante | Tabla | Restricción SQL |
Garantía | Prueba prevista.

B. Lista de tablas que conservarás.

C. Enmiendas necesarias al diseño del Día 2:

Diseño anterior | Cambio propuesto | Motivo.

D. Orden de creación de las tablas.

E. Compatibilidad con MariaDB 10.4.32.

F. Riesgos o contradicciones pendientes.

G. Mecanismo para registrar los siete estados
de evidencia y las tres vigencias.

H. Mecanismo de control de versiones.

No crees ni modifiques archivos todavía.

No generes schema.sql hasta mi confirmación.

No generes seed.sql.

No implementes interfaces.

No inventes fuentes oficiales.

Espera mi aprobación.
```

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

## Seguimiento del Día 3

El esquema implementado incorpora `motivo_correccion` en la nueva versión. Las migraciones 001 y 002 añadieron el motivo y fijaron VIG-2 y justificación temporal NULL al corregir. La instancia consultada muestra la identidad 27 con la versión 1 histórica y la versión 2 actual. Las pruebas con dos sesiones concurrentes y rollback provocado permanecen pendientes. El texto de estado inicial de este ADR conserva el momento en que se aprobó la decisión del Día 2.
