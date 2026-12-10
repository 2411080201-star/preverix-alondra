# Pruebas de seguridad DÃ­a 6

## S1 â€” filtros del Directorio y formulario P4

Base comprobada desde la conexiÃ³n de la aplicaciÃ³n con `SELECT DATABASE()`: `preverix_dia6_ataques`.

- Directorio: `public/directorio.php`. Con el valor exacto `' OR '1'='1` en la bÃºsqueda de texto, la respuesta fue HTTP 200, sin resultados (0 cargos, 0 personas y 0 vÃ­nculos) ni mensajes de error SQL. El mismo valor en los filtros `familia`, `nivel`, `evidencia` y `vigencia` fue rechazado por validaciÃ³n de lista permitida; no mostrÃ³ registros ni errores SQL.
- P4: `public/afirmacion.php`. En un envÃ­o normal de prueba, el payload en el campo de sujeto fue rechazado como sujeto invÃ¡lido; la respuesta HTTP fue 200 con error de validaciÃ³n, sin error SQL ni reflejo del payload. Los conteos antes y despuÃ©s no cambiaron: 57 afirmaciones, 15 fuentes y 2 rechazos. No se creÃ³ un registro de prueba.
- La ruta de consulta usa parÃ¡metros enlazados para la bÃºsqueda textual y listas permitidas para los filtros enumerados.

## S2 — valor HTML

Completada en la base aislada `preverix_dia6_ataques`. Antes de registrar datos se verificó con la conexión normal `SELECT DATABASE()`, que `registrar_afirmacion` existe con `SQL SECURITY DEFINER`, que `root@localhost` existe y dispone de privilegios globales suficientes como DEFINER. Se concedió el permiso autorizado únicamente sobre `preverix_dia6_ataques.registrar_afirmacion` a `preverix_app@localhost`; la inspección de permisos confirmó el permiso específico y ausencia de EXECUTE a nivel de esquema o global. No se cambiaron permisos de `preverix_db`.

Mediante los formularios normales se creó la fuente simulada de tercero DEMO `DEMO-SEC-S2` (fuente #16) y la afirmación #193 para el cargo simulado #60, atributo `s2_xss`, estado EV-4, con valor literal `<script>alert(1)</script>`. La consulta de lectura confirmó esos datos en `preverix_dia6_ataques`. La vista `public/detalle.php?tipo=cargo&id=60` respondió HTTP 200; en el HTML de respuesta el valor aparece como `&lt;script&gt;alert(1)&lt;/script&gt;`, no aparece la secuencia cruda `<script>alert(1)</script>` y el HTML incluye la afirmación #193. La comprobación fue sobre la respuesta HTML; no se ejecutó el script en un navegador.

## S3 — seguimiento de la exposición histórica

La revisión del historial detectó una contraseña histórica asociada a la configuración de MySQL de `preverix_app@localhost` en `preverix_db`. Se rotó la credencial y se actualizó la configuración local ignorada. La conexión a `preverix_dia6_ataques` y el acceso a `preverix_db` se verificaron después; los permisos quedaron sin cambios. El valor secreto no se registra aquí.

## S4 — permisos del servidor MCP y despliegue público

**Cuenta MCP.** La configuración efectiva de `mcp/servidor.py` fija el usuario `mcp_reader`; la conexión de solo lectura confirmó `mcp_reader@localhost` en `preverix_db`. Sus concesiones observadas fueron `USAGE` y `SELECT` (incluido SELECT por columnas), sin permisos de escritura ni privilegios globales de escritura. No se intentaron operaciones de escritura.

**Cuenta de aplicación.** La aplicación se conectó a `preverix_db` como `preverix_app@localhost`. La bitácora registra que esta cuenta tenía permisos DML sobre la base aislada `preverix_dia6_ataques`; también se concedió y verificó `EXECUTE` solo sobre `preverix_dia6_ataques.insertar_extraida` y `preverix_dia6_ataques.registrar_afirmacion`, sin `EXECUTE` global. Al rotar la contraseña se comprobó que los permisos existentes de ambas bases no cambiaron, pero no quedó registrada una lista completa de concesiones actuales de `preverix_app` en `preverix_db`. Por eso no se afirma que esta cuenta esté limitada a lectura ni se concluye que carezca de permisos globales de escritura. No se intentaron operaciones de escritura como parte de S4 [bitácora Día 6](bitacora-dia6.md).

**Despliegue público.** `docs/despliegue.md` documenta que `https://astrology-generous-ridden.ngrok-free.dev` respondió HTTP 200 y mostró PREVERIX; la bitácora también registra el recorrido F5 por GET. Esto confirma accesibilidad en esas comprobaciones, pero no verifica controles de acceso ni permisos de las cuentas en el entorno público. La revisión de esos controles sigue pendiente; S4 no se considera completa por la sola respuesta HTTP 200.

## S6 — respuesta ante fallo controlado de conexión

Se inspeccionaron `app/database.php` y el controlador de la pantalla inicial. `conectar()` transforma el error PDO en un mensaje genérico; el controlador captura el fallo y no incluye la excepción ni el SQL en la página.

La comprobación se realizó en una copia temporal aislada de `app/` y `public/`, con configuración ficticia apuntando a `127.0.0.1:1`, `display_errors=1` y una carpeta temporal de sesiones. El servidor de prueba respondió HTTP 200 con el mensaje genérico. La respuesta no contenía rutas locales, detalles SQL/DSN, ni usuario, contraseña o configuración de prueba. Se cerró el servidor temporal y se eliminó la copia; no se tocó la configuración activa, MariaDB ni los datos. S6 comprobada para la pantalla inicial en este escenario controlado.
