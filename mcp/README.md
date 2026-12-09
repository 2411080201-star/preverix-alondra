# Servidor MCP de PREVERIX · Ruta B

Desde la raíz del repositorio en PowerShell, con MariaDB iniciada en XAMPP, configura el entorno en un equipo nuevo.

```powershell
py -m venv .venv
.\.venv\Scripts\python.exe -m pip install -r mcp/requirements.txt
php mcp/configurar.php
.\.venv\Scripts\python.exe tests/e5.py
```

En el equipo de la entrega se utilizó Python 3.14 y ya existen el entorno, la cuenta y el archivo local de credenciales. Si el alias `py` falla, el ejecutable instalado es `& "$env:LOCALAPPDATA/Python/pythoncore-3.14-64/python.exe"`. El instalador PHP toma `MYSQL_ADMIN_USER` y `MYSQL_ADMIN_PASSWORD` del entorno administrativo local. Ejecuta la plantilla `database/mcp-lector.sql` con una clave aleatoria e impide reutilizar una cuenta preexistente. La contraseña queda en `.env.mcp`, excluido de Git. El servidor usa exclusivamente `mcp_reader`.

## Actualizar una instalación del Día 4

En esta instalación ya se aplicó la ampliación. Para otro equipo con la cuenta del Día 4, ejecuta desde la raíz con una cuenta administrativa autorizada para conceder permisos:

```powershell
& C:\xampp\mysql\bin\mysql.exe -u ADMINISTRADOR -p -e "source database/mcp-lectura-dia5.sql"
```

Sustituye ADMINISTRADOR por la cuenta de aprovisionamiento. El comando solicita la contraseña sin incorporarla al historial. La ampliación es reaplicable y concede lectura de las columnas necesarias de tres tablas. Se conservan las seis concesiones de lectura del Día 4. La instalación nueva mediante configurar.php ya aplica ambos scripts. El servidor y el adaptador de auditoría se conectan como mcp_reader.

## Reiniciar en VS Code y probar en el chat

1. Abre la carpeta raíz del proyecto en VS Code y comprueba que MariaDB esté iniciada. La configuración de .vscode/mcp.json utiliza el Python de .venv. El servidor localiza .env.mcp a partir del archivo servidor.py. Para ver_vacios también debe estar disponible PHP con PDO MySQL en PATH o en C:\xampp\php\php.exe.
2. Pulsa Ctrl+Shift+P, ejecuta **MCP: List Servers**, elige **preverix** y selecciona **Restart**. Si figura detenido, selecciona **Start**. También puedes abrir .vscode/mcp.json y usar los controles sobre el nombre del servidor.
3. Abre el chat en modo agente, abre el selector de herramientas y habilita las cuatro de preverix. Para la demostración de solo lectura puedes dejar seleccionadas únicamente estas cuatro. Envía los mensajes de la tabla por separado y expande cada llamada para ver argumentos y resultado.

| Herramienta | Mensaje de prueba | Resultado del ensayo stdio con la base del cierre D4 |
|---|---|---|
| buscar_cargos | «Usa buscar_cargos para buscar la familia contratos con solo_sin_titular=true». | Lista vacía. La búsqueda general encontró 14 cargos. |
| ver_afirmaciones | «Usa ver_afirmaciones para DEMO-C001. Separa versiones actuales e históricas e indica origen, atestación y simulación». | Seis actuales y tres históricas. |
| ver_vacios | «Usa ver_vacios. Muéstrame las nueve celdas con estado, motivo y tarea correctiva». | Cinco celdas parciales y cuatro solo sugeridas. |
| ver_expediente | «Usa ver_expediente. Muestra la ficha, los seis pasos y el canal oficial de proveedores. Distingue fuentes oficiales y simuladas y cita los IDs». | Ruta R00, seis pasos pendientes. Afirmación #3 de la fuente oficial #3. Afirmaciones #178 y #180 de una misma fuente simulada #8. |

## Repetir la comprobación

Para ejecutar A5, abre el chat en modo agente con las cuatro herramientas de PREVERIX habilitadas y adjunta `prompts/estratega_v2.md` (o pega su contenido). Pide que consulte las cuatro herramientas y devuelva únicamente el objeto JSON del plan R01 para la oferta FRP. Indica que use los códigos de afirmación tal como aparecen en las herramientas, el código exacto del cargo o la denominación registrada del canal, y que nombre los seis hitos en el texto de las acciones. Para el caso actual, verifica que la afirmación #3 figure con vigencia pendiente si se usa como respaldo.

Con MariaDB activa y la migración 005 aplicada, inicia PHP con `php -S 127.0.0.1:8000 -t public`. En `http://127.0.0.1:8000/importar-plan.php`, pega el objeto JSON sin las marcas del bloque de código y pulsa **Validar y revisar**. Revisa los hitos, los destinos, las citas, la vigencia, las marcas de simulación y los vacíos. Si hay errores, corrige la propuesta y vuelve a validarla. Marca la confirmación y pulsa **Aceptar plan**. En **Reporte R01**, pulsa **Imprimir / Guardar como PDF** y elige **Guardar como PDF** en el navegador. Conserva la salida del chat y el PDF como evidencia del ensayo.

La migración aditiva está en `database/migrations/005_plan_r01.sql`. Para una instalación del Día 4 con la cuenta de la aplicación creada, respalda la base y aplica el script desde la raíz con una cuenta administradora.

```powershell
& C:\xampp\mysql\bin\mysql.exe -u ADMINISTRADOR -p -e "source database/migrations/005_plan_r01.sql"
```

Para contrastar con la web, inicia el servidor PHP del proyecto si aún no está escuchando: `php -S 127.0.0.1:8000 -t public`. Desde otra terminal de la raíz ejecuta:

```powershell
.\.venv\Scripts\python.exe -B tests/dia5-mcp.py
php tests/dia5-a1.php
```

La primera prueba arranca un proceso MCP nuevo con el entorno mínimo del SDK, comprueba la identidad y los permisos, y compara el JSON completo de MCP con el endpoint web. La segunda contrasta el JSON con el HTML y los enlaces P3. Las operaciones de prueba sobre permisos seleccionan cero filas. Los resultados se registran en [pruebas-dia5.md](../docs/pruebas-dia5.md).

Para el ensayo histórico del Día 4 sigue disponible `tests/e5.py`. Para arrancar el proceso stdio directamente usa `.\.venv\Scripts\python.exe mcp/servidor.py`. Espera un cliente MCP por stdin y termina con Ctrl+C.
