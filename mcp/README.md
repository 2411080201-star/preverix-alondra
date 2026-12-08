# Servidor MCP del Día 4

Desde la raíz del repositorio en PowerShell, con MariaDB iniciada en XAMPP, configura el entorno en un equipo nuevo.

```powershell
py -m venv .venv
.\.venv\Scripts\python.exe -m pip install -r mcp/requirements.txt
php mcp/configurar.php
.\.venv\Scripts\python.exe tests/e5.py
```

En el equipo de la entrega se utilizó Python 3.14 y ya existen el entorno, la cuenta y el archivo local de credenciales. Si el alias `py` falla, el ejecutable instalado es `& "$env:LOCALAPPDATA/Python/pythoncore-3.14-64/python.exe"`. El instalador PHP toma `MYSQL_ADMIN_USER` y `MYSQL_ADMIN_PASSWORD` del entorno administrativo local. Ejecuta la plantilla `database/mcp-lector.sql` con una clave aleatoria e impide reutilizar una cuenta preexistente. La contraseña queda en `.env.mcp`, excluido de Git. El servidor usa exclusivamente `mcp_reader`.

## Inicio y demostración

1. Abre esta carpeta en VS Code. En la paleta de comandos ejecuta **MCP: List Servers**, selecciona **preverix** e inicia el servidor. La configuración en `.vscode/mcp.json` usa el intérprete del entorno virtual. `mcp/servidor.py` carga `.env.mcp` desde la raíz al arrancar. Reinicia el servidor si estaba activo al cambiar la configuración. Comprueba que el chat tenga habilitadas las dos herramientas del servidor.
2. Abre el chat en modo agente. Pregunta «¿Qué cargos de la familia contratos no tienen titular?». Expande la llamada a `buscar_cargos`. Comprueba los parámetros `familia="contratos"` y `solo_sin_titular=true`. Conserva el resultado real, incluida una lista vacía.
3. Pregunta «Usa ver_afirmaciones para mostrar la evidencia de DEMO-C001, con fuentes y fechas». Expande la llamada, muestra estados y conserva las capturas o la grabación.
4. En otra terminal ejecuta `.\.venv\Scripts\python.exe tests/e5.py`. Comprueba los permisos que imprime, el código MySQL 1142 y los resultados de las herramientas. La prueba abre una transacción y ejecuta rollback incluso si el permiso estuviera mal configurado. Oculta el material de autenticación de SHOW GRANTS.
5. Registra en `docs/pruebas-dia4.md` la fecha y referencia al video. Un cliente del SDK ya verificó el transporte stdio. La observación del chat queda a cargo de la estudiante.

Para iniciar directamente el proceso stdio en una terminal PowerShell:

```powershell
.\.venv\Scripts\python.exe mcp/servidor.py
```

El servidor espera mensajes de protocolo en stdin. Ctrl+C termina la sesión. Las seis concesiones SELECT corresponden a cargos, personas, vínculos, afirmaciones, fuentes y detalles de extracción. `buscar_cargos` devuelve el código EV de evidencia disponible y la vigencia del cargo. `ver_afirmaciones` incluye versiones históricas y las afirmaciones sobre vínculos relacionados. Desarrollo basado en el [SDK oficial de Python](https://github.com/modelcontextprotocol/python-sdk).
