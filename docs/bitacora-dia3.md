# Bitácora del Día 3

## A. Prompts literales y herramienta utilizada

Herramienta utilizada: Codex en Visual Studio Code.

### D3-01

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

### D3-02

```text
Actúa como arquitecto de software senior,
especialista en MariaDB 10.4.32, MySQL,
PHP e integridad de datos.

Apruebo la propuesta técnica anterior,
con las siguientes precisiones obligatorias.

Trabaja exclusivamente dentro del proyecto
PREVERIX abierto en Visual Studio Code.

==================================================
1. APROBACIÓN DEL MODELO RELACIONAL
==================================================

Apruebo conservar las 18 tablas existentes
y añadir sedes, para un total de 19 tablas.

Apruebo:

- Representación independiente de sedes.
- Autoridad de compra mediante afirmaciones
  respaldadas por fuentes.
- Acciones R01 de origen manual o estratega.
- Separación de registros reales y simulados.
- Personas exclusivamente simuladas.
- Códigos DEMO- para registros ficticios.
- Identidad estable de afirmaciones.
- Versionado transaccional.
- Control de concurrencia.
- Protección del historial.

No añadas tablas adicionales sin necesidad.

==================================================
2. CORRECCIÓN OBLIGATORIA DE INV-5
==================================================

La guía oficial del Día 3 exige que los campos
de evidencia y vigencia admitan exactamente
los siete y tres estados del caso mediante
restricciones ENUM o CHECK.

Implementa en afirmaciones:

estado_evidencia:
ENUM o CHECK con exactamente EV-1 a EV-7.

estado_evidencia_original:
Conserva la clasificación original EV-1 a EV-6.

estado_vigencia:
ENUM o CHECK con exactamente VIG-1 a VIG-3.

Conserva validaciones_usuario como tabla
independiente de atestaciones.

Cuando una afirmación sea validada por el usuario:

- Conservar su clasificación original.
- Registrar la atestación, fecha y motivo.
- Representar EV-7 como estado validado.
- Mantener visible el estado original.
- No convertir una inferencia en hecho confirmado.
- No convertir automáticamente VIG-2 en VIG-1.

Garantiza la coherencia entre ambos campos
y la atestación mediante operaciones controladas,
restricciones y transacciones.

Impide que una inserción o actualización directa
declare EV-7 sin una atestación correspondiente.

Una nueva versión no hereda automáticamente
la validación de la versión anterior.

Usa mecanismos compatibles con MariaDB 10.4.32.

==================================================
3. CONTROL DEL HISTORIAL
==================================================

Implementa INV-6 mediante:

- Identidad estable.
- Número de versión.
- Indicador histórico.
- Claves foráneas.
- UNIQUE por identidad y número de versión.
- Columna generada PERSISTENT con índice único
  para impedir dos versiones actuales.
- Transacciones InnoDB.
- Bloqueo de fila mediante SELECT FOR UPDATE.
- Rollback ante errores.
- Triggers que protejan los valores originales.

No permitir sobrescribir el valor de
una afirmación existente.

La transición a histórico debe estar permitida
únicamente como parte de una corrección controlada.

El índice único garantiza como máximo una versión
actual. Complementarlo con operaciones controladas
para conservar exactamente una versión actual
al finalizar correctamente la transacción.

Diseña las operaciones de alta y corrección
para poder utilizarlas posteriormente desde PDO.

Evita conflictos entre triggers y procedimientos.

Una nueva versión inicia en VIG-2 si todavía
no existe respaldo temporal suficiente.

Para la prueba oficial V4, debe poder obtener
VIG-1 cuando exista evidencia temporal suficiente
y justificación registrada.

No confundir versión actual con vigencia confirmada.

==================================================
4. DATOS SIMULADOS Y PRIVACIDAD
==================================================

Implementa restricciones para garantizar:

- Todas las personas son simuladas en el Día 3.
- Identificadores DEMO- obligatorios.
- Patrón Persona Simulada NNN.
- Cargos simulados con código DEMO-.
- Fuentes simuladas con código DEMO-.
- Ninguna columna de correo o teléfono.
- Las afirmaciones sobre sujetos simulados
  no utilizan fuentes reales para respaldar
  información inventada.

Aplica estas comprobaciones a:

- Fuentes principales.
- Fuentes adicionales.
- Vínculos.
- Cambios posteriores de procedencia.

No permitir que una modificación indirecta
vulnere las restricciones.

Los datos simulados no acreditan hitos
comerciales reales de Minera Las Bambas.

==================================================
5. INVARIANTES EN LA BASE DE DATOS
==================================================

Implementa los siete invariantes exigidos hoy:

INV-1:
Fuente obligatoria mediante NOT NULL y FK.

INV-2:
Título original, idioma y traducción separados.
La traducción admite NULL.

INV-3:
Cargo, persona y vínculo independientes.
Cargo opcional dentro del vínculo.

INV-4:
Fecha de consulta obligatoria.
Fecha del dato opcional.

INV-5:
Siete estados de evidencia y tres de vigencia
con restricciones explícitas de dominio.

INV-6:
Historial versionado y protección de valores
originales mediante restricciones y transacciones.

INV-8:
Simulación, códigos DEMO- y privacidad.

INV-7 corresponde al Día 4.

No implementar inteligencia artificial todavía.

==================================================
6. GENERAR DATABASE/SCHEMA.SQL
==================================================

Crea:

database/schema.sql

Motor objetivo:

MariaDB 10.4.32 sobre XAMPP.

Nombre de base de datos:

preverix_db

Utiliza:

- CREATE DATABASE IF NOT EXISTS.
- USE preverix_db.
- InnoDB.
- utf8mb4.
- Claves primarias.
- Claves foráneas explícitas.
- CHECK.
- ENUM.
- UNIQUE.
- Índices justificados.
- Triggers.
- Procedimientos almacenados cuando sean
  necesarios para garantizar la integridad.

Comprueba el orden real de creación de tablas.

Verifica las dependencias entre claves foráneas
y evita referencias a tablas aún inexistentes.

Si existen dependencias circulares, resuélvelas
de manera compatible mediante el orden de creación
y ALTER TABLE cuando corresponda.

No desactivar FOREIGN_KEY_CHECKS.

No ejecutar DROP DATABASE.

No ejecutar DROP TABLE sobre tablas existentes.

No modificar otras bases de datos del servidor.

No incluir contraseñas ni credenciales reales.

Si preverix_db ya existe y contiene tablas,
detente antes de importar o reemplazar datos.

==================================================
7. ENMIENDAS AL DISEÑO
==================================================

Actualiza únicamente las secciones necesarias de:

- design.md
- requirements.md
- reglas-preverix.md
- tech.md
- structure.md
- tasks.md
- validacion.md

Conserva los 17 identificadores de requisitos,
los ocho invariantes y los dos ADR.

Sincroniza:

- Diagrama entidad-relación.
- Diccionario de datos.
- Las 19 tablas.
- Restricciones.
- Contratos futuros afectados.
- Referencias a los estados de evidencia.
- Trazabilidad.
- Planificación de tareas.

Corrige las observaciones documentales pendientes
del Día 2 cuando exista información verificable,
sin inventar prompts ni evidencias.

No implementar Gemini, MCP ni n8n.

==================================================
8. BITÁCORA DEL DÍA 3
==================================================

Crea:

docs/bitacora-dia3.md

Con los cinco bloques obligatorios:

A. Prompts literales y herramienta utilizada.

B. Tres explicaciones de código.
   Dejar pendientes hasta disponer de fragmentos
   implementados y revisados por el equipo.

C. Estado de tareas.

D. Enmiendas al diseño.

E. Fuentes oficiales.

Registra literalmente el prompt D3-01
y el presente prompt D3-02.

En el bloque D documenta cada cambio con:

- Diseño anterior.
- Diseño actualizado.
- Motivo de la enmienda.
- Requisito o invariante relacionado.

No inventes resultados de pruebas.

==================================================
9. VERIFICACIÓN ANTES DE IMPORTAR
==================================================

Revisa el archivo schema.sql completo.

Comprueba:

- Las nueve entidades obligatorias.
- Las 19 tablas del diseño.
- Los siete invariantes del Día 3.
- Orden de creación.
- Compatibilidad con MariaDB 10.4.32.
- Restricciones de integridad.
- Ausencia de operaciones destructivas.
- Ausencia de credenciales.
- Coherencia del versionado.
- Códigos DEMO-.
- Compatibilidad con los datos semilla futuros.

Presenta una tabla:

Invariante | Tabla | Restricción implementada |
Archivo y línea | Prueba pendiente.

Entrega los pasos exactos para importar
schema.sql desde phpMyAdmin.

No importes el esquema todavía.

No generes seed.sql.
No implementes interfaces.
No ejecutes las tareas futuras.
No publiques cambios en GitHub.

No marques tareas como completadas hasta
que se realice la importación y se verifiquen
sus criterios de aceptación.

Al finalizar, presenta los archivos creados
y modificados, las restricciones implementadas
y las comprobaciones que debo realizar.
```

## B. Explicaciones de código

1. Pendiente de implementación y revisión por el equipo.
2. Pendiente de implementación y revisión por el equipo.
3. Pendiente de implementación y revisión por el equipo.

## C. Estado de tareas

La preparación del esquema está pendiente. Su importación y sus pruebas están pendientes de autorización y ejecución. No se ha marcado ninguna tarea como completada.

## D. Enmiendas al diseño

Las siguientes enmiendas fueron aprobadas en el prompt D3-02 y están pendientes de aplicación y verificación en los documentos y el esquema.

| Diseño anterior | Diseño actualizado aprobado | Motivo | Referencia |
|---|---|---|---|
| 18 tablas sin sede independiente | 19 tablas con sedes y relación con la organización | Registrar sedes con respaldo e integridad referencial | RN-02 |
| EV-7 se registra como atestación separada | Estado EV-1 a EV-7 en afirmaciones, clasificación original EV-1 a EV-6 y atestación independiente | Cumplir el dominio de la guía y conservar el origen | INV-5 |
| Acciones vinculadas a una ejecución | Acciones manuales o de estratega | Admitir acciones previas a la integración de IA | R-16 |
| Personas reales respaldadas o simuladas | Personas exclusivamente simuladas en el Día 3 | Aplicar la restricción de la guía diaria | INV-8 |
| Identidad estable y versionado definidos en diseño | Operaciones controladas y triggers compatibles con MariaDB | Conservar historial bajo concurrencia | INV-6 y R-08 |

## E. Fuentes oficiales

- [Restricciones de MariaDB](https://mariadb.com/docs/server/reference/sql-statements/data-definition/constraint)
- [Columnas generadas de MariaDB](https://mariadb.com/docs/server/reference/sql-statements/data-definition/create/generated-columns)
- [Bloqueos FOR UPDATE de MariaDB](https://mariadb.com/docs/server/reference/sql-statements/data-manipulation/selecting-data/for-update)

### Enmienda · Motivo de corrección

Herramienta: Codex en Visual Studio Code. La decisión anterior no persistía el motivo de corrección. La enmienda añade un campo nullable a la versión nueva y valida el motivo en la operación transaccional. Las versiones anteriores mantienen NULL si no se registró su motivo. El trigger protege el valor de modificaciones posteriores. Relación: R-08 e INV-6. La migración y sus pruebas quedan pendientes de ejecución.

### Prompt · Persistencia del motivo de corrección

Transcripción del mensaje recibido, con los saltos de línea normalizados.

```text
Actúa como arquitecto de software senior
y especialista en MariaDB 10.4.32.

Las cuatro pantallas de PREVERIX ya están
implementadas y la base de datos contiene
los datos semilla verificados.

Corrige exclusivamente la persistencia
del motivo de corrección de afirmaciones.

Lee:
- database/schema.sql
- database/seed.sql
- public/afirmacion.php
- public/detalle.php

Implementa:

1. Añadir motivo_correccion a afirmaciones.
2. Actualizar corregir_afirmacion para recibir
   y almacenar el motivo de forma transaccional.
3. Validar que el motivo no esté vacío.
4. Conservar las versiones históricas existentes.
5. Mantener el bloqueo de identidad,
   control de concurrencia y rollback.
6. Actualizar la llamada al procedimiento en PHP.
7. Mostrar el motivo en el historial de P3.
8. Actualizar seed.sql para utilizar la
   nueva firma del procedimiento.

Crea una migración:

database/migrations/001_motivo_correccion.sql

Debe ser compatible con MariaDB 10.4.32
y preservar todos los registros existentes.

Actualiza schema.sql para que las nuevas
instalaciones incluyan esta mejora.

Verifica la compatibilidad de los triggers
existentes con el nuevo campo.

No inventes motivos para registros históricos.

Conserva los permisos restringidos de
preverix_app e indica si se deben conceder
nuevamente los permisos EXECUTE.

Registra la enmienda y este prompt literal
en docs/bitacora-dia3.md.

RESTRICCIONES:

No eliminar tablas ni bases de datos.
No eliminar registros.
No sobrescribir valores históricos.
No modificar config.php.
No rediseñar las pantallas.
No integrar Gemini, MCP ni n8n.
No ejecutar la migración todavía.
No publicar en GitHub.

Prioriza guardar los archivos funcionales.

Al finalizar indica:
- Archivos modificados.
- Ruta de la migración.
- Pasos exactos para aplicarla.
- Consultas de verificación.
- Pruebas pendientes.

No inventes resultados exitosos.
```

### Defecto V4 · Vigencia heredada en una corrección

En la prueba funcional comunicada por la usuaria, la identidad 4 (DEMO-C001) tenía la versión 1, ID 4, en EV-2 y VIG-1. Tras la corrección, la versión 1 pasó a VIG-3 y la versión 2, ID 28, conservó EV-2 y quedó en VIG-1 con el motivo registrado. Esta observación procede del resultado comunicado; no se modificó la afirmación 28.

R-08 CA-1 exige que la versión nueva inicie en VIG-2. El formulario cargaba la vigencia y la justificación de la versión anterior y las enviaba al procedimiento, que insertaba ambos valores. La clasificación de evidencia se enviaba por el parámetro independiente p_evidencia.

La enmienda fija VIG-2 y justificación temporal NULL en el procedimiento, conserva la evidencia seleccionada y deja visibles en P4 los estados devueltos por la base. La migración 002 sustituye el procedimiento sin cambiar datos anteriores. La prueba de regresión queda pendiente de aplicar la migración y ejecutarla en un entorno autorizado.

### P4 · Validación de vigencia durante la corrección

Se informó que la corrección de la afirmación 29 mostraba «Selecciona estados de evidencia y vigencia válidos». En modo corregir, el formulario muestra VIG-2 como texto y no envía un campo de vigencia. El bucle de lectura de POST sustituía el valor inicial por una cadena vacía y la validación posterior lo rechazaba.

La corrección conserva los campos de identidad en el servidor, asigna VIG-2 y justificación vacía al procesar POST y envía NULL como justificación al procedimiento. La evidencia seleccionada y el motivo siguen sujetos a validación. El registro nuevo mantiene la selección de VIG-1 y sus comprobaciones.

Para el fallo de registro informado, la revisión del código no permite identificar una causa única sin el mensaje concreto o el registro del servidor. El formulario exige sujeto y fuente existentes, fuente simulada para sujeto simulado, fecha del dato, evidencia EV-1 a EV-4 y justificación para VIG-1. Las pruebas de escritura y el diagnóstico del fallo de registro quedan pendientes.

### P4 · Error de registro por cantidad de parámetros

El intento HTTP con cargo 1, fuente DEMO-F001, atributo prueba_registro_p4, EV-5 y VIG-2 produjo con la cuenta preverix_app@localhost la excepción PDO `SQLSTATE[HY093]: Invalid parameter number`. La consulta de information_schema confirmó doce parámetros en registrar_afirmacion. PHP declaraba trece marcadores y enviaba doce valores. Se corrigió la llamada a doce marcadores sin modificar el procedimiento ni sus permisos.

Pruebas reales del 6 de diciembre de 2026: el registro HTTP EV-5/VIG-2 creó la afirmación 31, identidad 28; el registro EV-2/VIG-1 creó la afirmación 32, identidad 29. La corrección HTTP de la afirmación 31 creó la afirmación 33, versión 2 de la identidad 28, con EV-5, VIG-2 y motivo registrado. La consulta posterior confirmó la versión 1 histórica VIG-3 con valor original conservado y la versión 2 actual. Los tres registros son datos de prueba ficticios y permanecen en la base.

## Cierre documental y evidencia disponible · 6 de diciembre de 2026

### Objetivo y alcance

Construir la base de evidencias y las cuatro pantallas del núcleo para el expediente de Minera Las Bambas. Se utilizaron Kiro y Codex en Visual Studio Code, PHP/PDO, XAMPP, MariaDB 10.4.32 y phpMyAdmin. Los prompts D3-01 y D3-02 están registrados literalmente en el bloque A. Los mensajes posteriores disponibles se conservan en la conversación; no se reconstruyen como citas literales si no consta el texto completo.

### Implementación y decisiones

El proyecto contiene `database/schema.sql`, `database/seed.sql`, las migraciones 001 y 002, `app/database.php`, `app/config.example.php`, cuatro páginas PHP y sus recursos. La instancia consultada tiene 19 tablas y 3 procedimientos. El esquema local declara 14 triggers. La cuenta `preverix_app@localhost` no tiene permiso TRIGGER y devuelve cero filas visibles en `information_schema.triggers`; el conteo de la instancia requiere una consulta administrativa. La verificación inicial de 14 triggers fue comunicada por el equipo.

P1 consulta y edita la ficha con motivo e historial. P2 consulta cargos y personas con filtros y relaciones opcionales. P3 muestra fuentes y versiones por identidad. P4 registra, corrige y atestigua mediante procedimientos. La sede tiene tabla independiente. `estado_evidencia_original` conserva EV-1 a EV-6, `estado_evidencia` puede reflejar EV-7 y `validaciones_usuario` registra la atestación. El motivo de corrección pertenece a la nueva versión. Las personas semilla son simuladas. Las acciones manuales no dependen de una ejecución IA.

### Tres explicaciones de código para revisión del equipo

1. En `public/index.php`, la edición de ficha bloquea la fila, compara la versión mostrada con la almacenada y registra los cambios y el motivo en la misma transacción. Si ocurre un error, el rollback evita confirmar solo una parte. La ejecución del caso de fallo sigue pendiente.
2. En `database/schema.sql`, `corregir_afirmacion` bloquea la identidad con `FOR UPDATE`, comprueba la versión esperada, archiva la anterior y crea la nueva con VIG-2 y motivo. El índice único sobre la identidad actual impide dos filas actuales. La prueba de dos sesiones y rollback provocado sigue pendiente.
3. En `public/afirmacion.php`, PDO envía doce parámetros a `registrar_afirmacion` y siete a `corregir_afirmacion`. Los valores de sujetos no elegidos y la justificación temporal ausente se pasan como NULL. CSRF y validaciones PHP preceden a la llamada. La revisión de estas explicaciones por el equipo queda pendiente.

### Problemas y soluciones

- V4 mostró una nueva versión VIG-1 heredada. La migración 002 obliga VIG-2 y justificación temporal NULL. El ajuste PHP evita depender de un selector no enviado.
- El formulario de corrección reemplazaba VIG-2 por una cadena vacía al leer POST. PHP fija ahora el valor en el servidor.
- El registro devolvió `SQLSTATE[HY093]: Invalid parameter number`: la llamada tenía 13 marcadores para 12 valores. Se corrigió a 12.
- La migración 001 incorporó `motivo_correccion` y la 002 ajustó la vigencia. El equipo informó que ambas fueron aplicadas. No se ejecutaron de nuevo durante este cierre.

### Pruebas oficiales comunicadas

| Prueba | Resultado comunicado por el equipo | Evidencia adicional comprobada durante este cierre |
|---|---|---|
| V1 | Rechazo sin fuente desde P4 y procedimiento; 27 afirmaciones antes y después del intento. | La base consultada tiene cero afirmaciones con fuente principal NULL. El conteo actual es 33 después de pruebas adicionales. |
| V2 | Títulos originales en inglés y traducciones separadas para Materials Manager y Maintenance Manager. | Los registros constan en la semilla. La captura de la vista debe incorporarse manualmente. |
| V3 | 10 cargos, 8 personas, 8 vínculos, 6 con cargo, 2 sin cargo y 4 cargos sin titular. | Los seis conteos se consultaron en MariaDB durante el cierre. |
| V4 | Identidad 27: ID 29 histórica VIG-3 e ID 30 actual VIG-2; motivo registrado y justificación nueva NULL. | Una consulta de solo lectura confirmó esos identificadores, versiones, estados y justificaciones. No se reejecutó la corrección. |
| V5 | EV-1 y EV-5 se distinguen; EV-7 conserva la clasificación original; etiquetas de simulación visibles. | La comprobación HTTP anterior mostró EV-5 y EV-7 con atestación para la persona 1. Falta adjuntar capturas de EV-1 y EV-5. |

### Pruebas adicionales y matriz de invariantes

Las pruebas HTTP anteriores crearon los registros ficticios 31 y 32 y la corrección 33. La consulta actual confirmó ID 31 histórico VIG-3 e ID 33 actual VIG-2 en identidad 28; ID 32 continúa en EV-2/VIG-1. Los seis archivos PHP públicos y de aplicación, excepto la configuración privada, pasaron la comprobación de sintaxis durante este cierre. La lectura del esquema confirma tres procedimientos y catorce declaraciones de triggers.

| Invariante | Estado y evidencia |
|---|---|
| INV-1 | Verificado para fuente ausente e inexistente en P4, con rechazos persistidos y conteo de afirmaciones intacto. Véase D3-12 al final. |
| INV-2 | V2 comunicada; falta adjuntar las capturas. |
| INV-3 | V3 comunicada; conteos de vínculos y cargos sin titular confirmados por consulta. |
| INV-4 | El esquema exige fecha de consulta y admite fecha del dato nula. Faltan pruebas de todos los casos de vigencia y reevaluación. |
| INV-5 | V5 comunicada y visualización EV-5/EV-7 comprobada previamente. Falta ampliar los casos de dominio y temporalidad. |
| INV-6 | V4 comunicada y estados de identidad 27 confirmados. Pendientes dos sesiones concurrentes y rollback provocado. |
| INV-7 | Pendiente del Día 4. |
| INV-8 | El esquema restringe personas a simuladas con DEMO y protege la procedencia de sujetos y fuentes. Faltan pruebas de todos los cambios indirectos y concurrencia. |

### Estado y evidencias pendientes

Las nueve tareas del Día 3 permanecen abiertas porque sus criterios completos no cuentan con evidencia suficiente. Faltan el hito automático R00, el mapa funcional previsto en el diseño, el registro de rechazos R-01, las pruebas de rollback y concurrencia y el video. La aplicación de la migración 001 y 002 fue informada por el equipo; no existe aquí una tabla de historial de migraciones que certifique por sí sola su aplicación. El D0 oficial conserva cuatro páginas. La guía y rúbrica completas del Día 3 no se encuentran entre los archivos inspeccionados.

Incorporar manualmente capturas o registros fechados de V1 a V5, evidencia de los permisos y conteo de triggers con cuenta administrativa, la conformidad del equipo sobre las tres explicaciones, el enlace al video de hasta tres minutos y su duración. No se han inventado capturas ni calificaciones.

### Prompt literal del cierre solicitado a Codex

```text
Actúa como arquitecto de software senior,
especialista en documentación técnica,
aseguramiento de calidad y auditoría académica.

Realiza el cierre técnico y documental del
Día 3 del proyecto PREVERIX.

================================================
CONTEXTO REAL DEL PROYECTO
================================================

Proyecto: PREVERIX.
Cliente objetivo: Minera Las Bambas.
Stack: PHP, XAMPP, MariaDB 10.4.32,
HTML, CSS y JavaScript sin frameworks.

Implementación realizada:

- Base de datos preverix_db.
- 19 tablas.
- 14 triggers según la verificación inicial.
- 3 procedimientos almacenados.
- Datos semilla oficiales y simulados.
- P1: Ficha del expediente.
- P2: Directorio de cargos y personas.
- P3: Detalle, evidencia e historial.
- P4: Registro, corrección y atestación EV-7.
- Migración 001: motivo de corrección.
- Migración 002: vigencia de nuevas versiones.
- Conexión PDO con consultas parametrizadas.
- Cuenta de aplicación con permisos limitados.
- Protección CSRF y escape HTML.

Verifica los conteos actuales antes de
incorporarlos a la documentación.

================================================
RESULTADOS FUNCIONALES COMPROBADOS
================================================

V1:
- Rechazo de afirmación sin fuente desde P4.
- Rechazo desde procedimiento almacenado.
- 27 registros antes y después del intento.
- Cero afirmaciones sin fuente.

V2:
- Título original y traducción independiente.
- Materials Manager.
- Maintenance Manager.
- Idioma original en inglés.

V3:
- 10 cargos.
- 8 personas.
- 8 vínculos.
- 6 vínculos con cargo.
- 2 vínculos sin cargo.
- 4 cargos sin titular.
- Personas y cargos visibles aunque
  no exista una relación completa.

V4:
- Historial versionado comprobado.
- Motivo de corrección almacenado.
- Defecto inicial: herencia incorrecta de VIG-1.
- Migración 002 aplicada.
- Corrección de validación PHP aplicada.
- Regresión exitosa para identidad 27.
- Afirmación 29, versión 1, histórica VIG-3.
- Afirmación 30, versión 2, actual VIG-2.
- Justificación temporal anterior conservada.
- Nueva justificación temporal NULL.

V5:
- EV-1 diferenciado visualmente de EV-5.
- EV-7 visible como validación adicional.
- Clasificación original conservada.
- Etiquetas de simulación visibles.

PRUEBAS ADICIONALES:

- Registro desde PHP corregido.
- Error SQLSTATE[HY093].
- Causa: 13 marcadores para 12 valores.
- Solución: 12 marcadores.

Resultados:
- Afirmación 31: EV-5/VIG-2.
- Afirmación 32: EV-2/VIG-1.
- Afirmación 33: corrección exitosa.
- Identidad 28 con dos versiones.
- Sintaxis PHP comprobada.

================================================
TAREA 1: INVENTARIO Y VERIFICACIÓN
================================================

Inspecciona los archivos reales del proyecto.

Comprueba:

- Archivos PHP.
- Recursos CSS y JavaScript.
- Esquema SQL.
- Datos semilla.
- Migraciones.
- Documentación.
- Rutas de navegación.
- Conteos de tablas, triggers y procedimientos.
- Consistencia del esquema para instalaciones nuevas.

Identifica cualquier discrepancia sin
inventar resultados ni eliminar información.

================================================
TAREA 2: SINCRONIZACIÓN DE ARQUITECTURA
================================================

Actualiza cuando corresponda:

.kiro/specs/preverix-pmv/requirements.md
.kiro/specs/preverix-pmv/design.md
.kiro/specs/preverix-pmv/tasks.md
.kiro/steering/product.md
.kiro/steering/tech.md
.kiro/steering/structure.md
.kiro/steering/reglas-preverix.md
docs/adr/
docs/validacion.md

Alinea el modelo ER, diccionario de datos,
procedimientos, restricciones, migraciones
y contratos con la implementación real.

Documenta la incorporación de la tabla
de sedes y el campo motivo_correccion.

Explica la separación entre evidencia,
atestación del usuario y vigencia.

Conserva las 17 identificaciones de requisitos
y los ocho invariantes.

No debilites los requisitos para justificar
defectos de implementación.

Distingue claramente el diseño del Día 2,
las enmiendas del Día 3 y las funcionalidades
previstas para los días posteriores.

No alteres el D0 oficial.

================================================
TAREA 3: ACTUALIZACIÓN DE TASKS.MD
================================================

Revisa las 29 tareas planificadas.

Marca exclusivamente las tareas del Día 3
cuyos criterios de finalización tengan
evidencia suficiente.

No marques como completadas tareas
de los Días 4, 5 y 6.

Diferencia:

- Implementada.
- Verificada funcionalmente.
- Parcialmente verificada.
- Pendiente.

Mantén la trazabilidad a requisitos,
invariantes y evidencias.

================================================
TAREA 4: BITÁCORA DEL DÍA 3
================================================

Completa docs/bitacora-dia3.md.

Incluye:

1. Objetivo del Día 3.
2. Herramientas utilizadas.
3. Prompts literales disponibles.
4. Implementación realizada.
5. Decisiones técnicas.
6. Problemas detectados.
7. Causas y soluciones.
8. Migraciones aplicadas.
9. Resultados reales de V1 a V5.
10. Pruebas adicionales.
11. Matriz de invariantes.
12. Evidencias y limitaciones.
13. Estado final del avance.

Registra los defectos de vigencia,
validación PHP y cantidad incorrecta
de marcadores PDO.

Conserva los registros históricos de errores.

No inventes prompts ni capturas.
Indica explícitamente cualquier evidencia
que deba incorporarse manualmente.

================================================
TAREA 5: ACTUALIZAR README.MD
================================================

Actualiza el README conservando los datos
académicos existentes.

Incluye:

- Descripción del proyecto.
- Estado real al finalizar el Día 3.
- Tecnologías utilizadas.
- Requisitos del entorno.
- Estructura actualizada.
- Instalación desde cero.
- Importación de schema.sql y seed.sql.
- Aplicación de migraciones para instalaciones
  existentes, indicando cuándo corresponde.
- Configuración de permisos mínimos.
- Configuración local mediante config.example.php.
- Comando de arranque del servidor PHP.
- URL de acceso.
- Descripción de P1 a P4.
- Resultados de pruebas.
- Enlaces a documentación.
- Funcionalidades pendientes.

No incluir contraseñas reales.

================================================
TAREA 6: SEGURIDAD DEL REPOSITORIO
================================================

Comprueba .gitignore.

Verifica que estén excluidos:

- app/config.php
- Credenciales.
- Archivos .env.
- Tokens y claves privadas.
- Cachés locales.
- Archivos temporales.
- Copias de seguridad con datos privados.

Comprueba git status y los archivos
que serían incluidos en el siguiente commit.

No muestres secretos en la respuesta.

================================================
RESTRICCIONES
================================================

- No eliminar bases de datos.
- No eliminar registros de prueba.
- No modificar versiones históricas.
- No volver a importar el esquema ni la semilla.
- No ejecutar migraciones ya aplicadas.
- No modificar config.php.
- No rediseñar las interfaces.
- No implementar Gemini.
- No implementar MCP.
- No implementar n8n.
- No adelantar actividades de los Días 4 a 6.
- No crear commits.
- No publicar en GitHub.
- No declarar aprobadas pruebas no ejecutadas.

Si detectas un defecto funcional adicional,
documéntalo y solicita aprobación antes
de modificar código o base de datos.

================================================
INFORME FINAL
================================================

Presenta:

1. Inventario de archivos modificados.
2. Estado de las nueve tareas del Día 3.
3. Resultados de las cinco pruebas oficiales.
4. Estado de los ocho invariantes.
5. Discrepancias documentales corregidas.
6. Pruebas adicionales pendientes.
7. Evidencias que debo incorporar manualmente.
8. Estado de seguridad del repositorio.
9. Hallazgos críticos antes de la entrega.
10. Veredicto técnico de preparación.

Si la guía y rúbrica oficiales del Día 3
están disponibles, contrasta los entregables
con ellas. En caso contrario, no inventes
criterios ni una calificación oficial.

Espera mi aprobación antes de publicar.
```

## R-01 · Registro de intentos rechazados

La causa fue que P4 agregaba el mensaje de validación cuando faltaba una fuente o su identificador no existía, pero no insertaba en `rechazos`. Se agregó una escritura parametrizada independiente con fecha UTC, expediente existente o NULL, usuario «anónimo» y motivo sin datos personales. Si la escritura falla, la interfaz mantiene el rechazo y comunica el fallo del registro. Ante una FK fallida por una fuente eliminada después de la validación, PHP vuelve a comprobar la fuente una vez que el procedimiento ha revertido su transacción.

Pruebas HTTP del 6 de diciembre de 2026 con `preverix_app@localhost`: fuente omitida y fuente inexistente fueron rechazadas; ante la falta de INSERT en `rechazos`, ambas mostraron el aviso de que no se pudo guardar el intento. La fuente válida DEMO-F001 creó la afirmación ficticia 35. La verificación de persistencia en `rechazos` queda pendiente hasta que la cuenta administradora conceda INSERT sobre esa tabla. No se ejecutó ninguna migración.

### Solicitud del usuario · Registro de rechazos

```text
Actúa como arquitecto de software senior
y especialista en PHP, PDO y MariaDB 10.4.32.

Autorizo corregir el hallazgo relacionado
con R-01 e INV-1 detectado durante el cierre
documental del Día 3 de PREVERIX.

PROBLEMA IDENTIFICADO:

P4 rechaza correctamente las afirmaciones
sin fuente, pero no registra el intento
rechazado en la tabla rechazos.

OBJETIVO:

Completar la trazabilidad de los rechazos
sin debilitar la integridad de las afirmaciones.

ARCHIVOS A REVISAR:

- public/afirmacion.php
- app/database.php
- database/schema.sql
- database/migrations/
- .kiro/specs/preverix-pmv/requirements.md
- .kiro/specs/preverix-pmv/design.md
- docs/adr/ADR-001-integridad-evidencia.md
- docs/bitacora-dia3.md

TAREAS:

1. Revisa R-01, INV-1 y el ADR-001.

2. Inspecciona la estructura real de
   la tabla rechazos.

3. Identifica los puntos donde se rechaza
   una afirmación sin fuente válida.

4. Implementa el registro del rechazo
   conforme a los campos existentes.

5. Registra el motivo, fecha y contexto
   permitido por el modelo.

6. Garantiza que el registro del rechazo
   no desaparezca por el rollback de una
   afirmación inválida.

7. Conserva las restricciones NOT NULL,
   claves foráneas y procedimientos.

8. No concedas permisos de escritura
   directa sobre afirmaciones.

9. Si se requieren permisos adicionales
   o una migración, justifica su necesidad
   y entrega el SQL correspondiente.

10. Conserva la validación del navegador.
    Comprueba también los rechazos que
    llegan realmente al servidor PHP.

11. Ejecuta pruebas controladas:

    A. Intento sin fuente.
    B. Intento con fuente inexistente.
    C. Registro con fuente válida.
    D. Consulta de la tabla rechazos.
    E. Comprobación de que no existen
       afirmaciones sin fuente.

12. Actualiza la bitácora con el prompt,
    causa, implementación y resultados.

13. Actualiza la trazabilidad de R-01
    e INV-1 según lo realmente comprobado.

RESTRICCIONES:

- No eliminar bases de datos.
- No eliminar registros existentes.
- No modificar el historial.
- No romper el registro ni la corrección.
- No modificar config.php.
- No revelar credenciales.
- No rediseñar la interfaz.
- No implementar Gemini, MCP ni n8n.
- No adelantar los Días 4, 5 y 6.
- No publicar en GitHub.

En esta etapa trabaja exclusivamente
en el registro de rechazos.

Al finalizar informa:

- Causa del defecto.
- Solución implementada.
- Archivos modificados.
- Permisos necesarios.
- Migración, si corresponde.
- Pruebas ejecutadas.
- Resultados observados.
- Pruebas pendientes.

No declares INV-1 completamente verificado
sin comprobar la persistencia del rechazo
en MariaDB.
```

### D3-12 · Comprobación de persistencia de rechazos

Tras la concesión comunicada por la usuaria, la conexión efectiva `preverix_app@localhost` mostró INSERT sobre `preverix_db.rechazos`. La concesión a `preverix_app@127.0.0.1` fue comunicada, pero esta conexión resolvió a localhost y no permite verificar esa cuenta por separado.

Dos peticiones HTTP con CSRF válido rechazaron respectivamente la fuente omitida y el identificador inexistente 4294967295. La consulta posterior encontró los rechazos 1 y 2 con `id_expediente=1`, usuario `anónimo`, timestamp UTC 2026-12-07 00:54:25 y los motivos correspondientes. La hora local fue 6 de diciembre a las 19:54:25 en Lima.

Antes y después de ambas peticiones había 35 afirmaciones; ninguna tenía `id_fuente_principal` nulo y ninguna tenía el atributo usado en los intentos inválidos. La afirmación válida 35 seguía referenciando la fuente 4. R-01 CA-1 a CA-3 e INV-1 quedan verificados para estos dos escenarios de P4; CA-4 se comprobó en la prueba anterior sin permiso. Permanece pendiente una prueba de carrera real en la que la fuente desaparezca entre la validación y la llamada.

### Gestión de fuentes · Día 3

Se incorporó `public/fuentes.php` para consultar, filtrar y registrar fuentes con referencia, procedencia, autor, sección, fechas, publicación de origen y clasificación. El formulario exige CSRF, el backend valida la información y utiliza PDO parametrizado. No hay operación de eliminación. La interfaz distingue información simulada de fuentes públicas u oficiales y no asigna vigencia ni autoridad a partir del alta.

Pruebas realizadas el 6 de diciembre de 2026: la sintaxis PHP pasó en las cinco pantallas; dos POST HTTP con CSRF rechazaron respectivamente una referencia vacía y una fuente a la vez simulada y oficial. La cuenta efectiva `preverix_app@localhost` no tenía INSERT sobre `fuentes`, y un POST válido devolvió el aviso de conexión o permisos sin registrar la fuente. La prueba de alta, fecha del dato NULL y aparición en P4 queda pendiente de conceder ese permiso mínimo.

### D3-13 · Verificación del alta de fuentes

El 6 de diciembre de 2026, tras la concesión comunicada por la usuaria, la conexión efectiva `preverix_app@localhost` mostró INSERT sobre `preverix_db.fuentes`. La cuenta `preverix_app@127.0.0.1` fue informada como autorizada, pero no se comprobó por separado porque la conexión se resolvió a localhost.

Una petición HTTP con CSRF válido creó la fuente #7, `DEMO-TEST-FUENTE`, con referencia `demo://prueba/fuentes`, clasificación simulada, oficial=0 y fecha del dato NULL. La pantalla de fuentes mostró «Simulada · DEMO-TEST-FUENTE» y P4 incluyó el código y la referencia en el selector. Los conteos pasaron de 6 a 7 fuentes; permanecieron 35 afirmaciones y 2 rechazos. Las pruebas anteriores rechazaron la referencia vacía y la combinación simulada/oficial. La fuente #7 es ficticia y se conserva para revisión.

La comprobación confirma el alta con fecha desconocida y su disponibilidad en P4. La reevaluación de afirmaciones al cambiar una fuente, la revisión de suficiencia temporal y los demás casos de INV-4 siguen pendientes.
