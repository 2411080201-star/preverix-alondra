# PREVERIX

*Mejor prever que corregir.*

Universidad Nacional de Cañete · Escuela Profesional de Ingeniería de Sistemas  
Inteligencia Artificial · VI ciclo · 2026-II  
**Estudiante:** Sánchez Medrano Alondra  
**Docente:** Dra. Amanda Durán Carhuamaca

## Descripción del PMV

PREVERIX organiza evidencia comercial para un proveedor que busca abrir una cuenta nueva.  
La ficha reúne el contexto del cliente, la oferta y el hito que se quiere alcanzar.  
Cada afirmación enlaza sus fuentes y distingue evidencia pública, inferencia, validación y vigencia.  
El directorio y la matriz de investigación muestran qué cargos y canales tienen respaldo y dónde falta investigar.  
Con evidencia suficiente, el estratega propone un plan de acción y un reporte PDF para revisión del responsable comercial.

## Caso de estudio y alcance

El caso comprende un único expediente del sector **minería**. El proveedor ofrece rejillas, plataformas y tuberías de **FRP/PRFV** a **Minera Las Bambas**, en Perú, y aún no le ha vendido. En **R00**, el hito es identificar al menos un cargo o un canal oficial pertinente respaldado por evidencia. En **R01**, el hito comercial es recibir la primera solicitud de cotización (RFQ) por vía oficial. Generar el plan es un paso previo a ese hito.

| Componente | Función prevista |
|---|---|
| C-01 · Ficha del expediente | Registrar el caso, las rutas y el historial de edición. |
| C-02 · Base de evidencias | Vincular fuentes y afirmaciones, evaluar la vigencia y conservar versiones. |
| C-03 · Directorio y mapa funcional | Consultar cargos, personas y vínculos como entidades distintas. |
| C-04 · Extractor IA | Extraer candidatos de texto aportado manualmente y validar la respuesta JSON. |
| C-05 · Auditor | Contrastar las nueve celdas de la matriz con la evidencia y proponer tareas para los vacíos. |
| C-06 · Agente estratega | Proponer acciones con pertinencia y confianza independientes. Si falta respaldo, devolver tareas de investigación. |

## Arquitectura y tecnologías

La interfaz de **HTML, CSS y JavaScript sin frameworks** comunica las siete pantallas con **PHP sobre XAMPP**. PHP valida las entradas, controla las transacciones y concentra las escrituras en **MySQL** mediante PDO. **Gemini API** recibe datos de entrada y devuelve propuestas estructuradas. **n8n** orquesta el auditor y el estratega, que consultan el expediente mediante herramientas **MCP en Python de solo lectura**. Los diagramas se mantienen en **Mermaid**. **Git y GitHub** están previstos para el control de versiones y la entrega.

## Estado y hoja de ruta

D0 elaborado. Día 3 en avance técnico y cierre documental, con 17 requisitos, ocho invariantes y 19 tablas. Los avances y pendientes se detallan en la bitácora y el plan.

| Día | Entrega |
|---|---|
| 1 | Documento base del caso, alcance, decisiones y matriz de investigación. |
| 2 | Especificación, diseño, trazabilidad, ADR y plan de trabajo. |
| 3 | Base de evidencias, ficha, directorio y aplicación núcleo · 9 tareas. |
| 4 | Extractor, control de llamadas e integración MCP · 7 tareas. |
| 5 | Auditor, estratega, orquestación y PDF · 6 tareas. |
| 6 | Calidad, concurrencia, privacidad, aceptación y demostración · 7 tareas. |

La planificación de los Días 3 a 6 es preliminar hasta recibir sus guías oficiales. La pantalla `fuentes.php` permite consultar y registrar fuentes. La prueba HTTP registró la fuente simulada #7 con fecha del dato NULL y confirmó su disponibilidad en P4. La reevaluación completa de vigencia permanece pendiente.

## Estado de implementación y arranque local

El núcleo del Día 3 incluye P1 Ficha, P2 Directorio, P3 Detalle con evidencia e historial, P4 Registro, corrección y atestación EV-7, y una pantalla de consulta y registro de fuentes. La instancia consultada contiene 19 tablas, 3 procedimientos, 10 cargos, 8 personas y 8 vínculos. El archivo de esquema declara 14 triggers; la cuenta de aplicación no permite corroborar su conteo efectivo. El mapa funcional y el hito R00 automático siguen pendientes. Los componentes Gemini, MCP y n8n corresponden a etapas posteriores.

### Entorno

Windows, XAMPP con PHP y extensiones PDO MySQL y mbstring, MariaDB 10.4.32 y phpMyAdmin. El servidor PHP debe usar `public/` como raíz. La interfaz requiere acceso a Google Fonts para cargar DM Sans y utiliza una fuente alternativa si no está disponible.

### Instalación desde cero

1. Inicia Apache y MariaDB desde XAMPP. Verifica que el nombre `preverix_db` no pertenezca a una instalación con datos existentes.
2. En phpMyAdmin, con una cuenta administradora, importa [database/schema.sql](database/schema.sql). Luego importa [database/seed.sql](database/seed.sql) una sola vez en la base vacía. La semilla usa identificadores fijos y procedimientos con confirmación propia; si falla, revisa el punto de interrupción antes de reintentar.
3. El esquema actual ya incorpora las migraciones 001 y 002. En una instalación existente anterior a esos cambios, respalda la base y aplica [001](database/migrations/001_motivo_correccion.sql) y luego [002](database/migrations/002_vigencia_correccion.sql) solo si corresponden. No las ejecutes de nuevo sobre una instalación actualizada. La recreación de una rutina con `SQL SECURITY DEFINER` requiere una cuenta definidora con privilegios adecuados.
4. Crea una cuenta local de aplicación con contraseña propia mediante phpMyAdmin. Concede únicamente los permisos siguientes, adaptando el host al de esa cuenta.

```sql
GRANT SELECT ON preverix_db.* TO 'preverix_app'@'localhost';
GRANT INSERT, UPDATE ON preverix_db.expedientes TO 'preverix_app'@'localhost';
GRANT INSERT ON preverix_db.historial_ficha TO 'preverix_app'@'localhost';
GRANT INSERT ON preverix_db.celdas_matriz TO 'preverix_app'@'localhost';
GRANT INSERT ON preverix_db.fuentes TO 'preverix_app'@'localhost';
GRANT EXECUTE ON PROCEDURE preverix_db.registrar_afirmacion TO 'preverix_app'@'localhost';
GRANT EXECUTE ON PROCEDURE preverix_db.corregir_afirmacion TO 'preverix_app'@'localhost';
GRANT EXECUTE ON PROCEDURE preverix_db.validar_afirmacion TO 'preverix_app'@'localhost';
```

R-01 registra los intentos sin fuente en `rechazos`. Concede también `GRANT INSERT ON preverix_db.rechazos TO 'preverix_app'@'localhost';`. No concedas escritura directa sobre afirmaciones, identidades ni atestaciones.

5. Copia [app/config.example.php](app/config.example.php) a `app/config.php` y configura allí el host, puerto, base, usuario y contraseña locales. El archivo está excluido por `.gitignore`. El host de la cuenta y el de conexión deben coincidir con la configuración de MariaDB.
6. En PowerShell, desde la carpeta del proyecto, ejecuta:

```powershell
& 'C:\xampp\php\php.exe' -S 127.0.0.1:8000 -t public
```

Abre http://127.0.0.1:8000/ y usa Ctrl+C para detener el servidor.

### Pruebas del Día 3

V1 a V5 fueron comunicadas como verificadas por el equipo. El historial observado de la identidad 27 confirma las versiones 29 y 30. También se verificaron por HTTP los registros 31 y 32 y su corrección 33. Las pruebas de concurrencia con dos sesiones, rollback provocado, permisos efectivos de escritura protegida y video siguen pendientes. [Bitácora del Día 3](docs/bitacora-dia3.md)

## Documentación

| Consulta | Archivo |
|---|---|
| Caso y decisiones de partida | [D0 oficial](docs/D0.pdf) |
| Trazabilidad, correcciones y registro de uso de IA | [Validación](docs/validacion.md) |
| Propósito, componentes y exclusiones | [Producto](.kiro/steering/product.md) |
| Tecnologías e integración | [Stack tecnológico](.kiro/steering/tech.md) |
| Organización de archivos y convenciones | [Estructura](.kiro/steering/structure.md) |
| Reglas, invariantes y estados | [Reglas PREVERIX](.kiro/steering/reglas-preverix.md) |
| Historias y criterios de aceptación | [Requisitos](.kiro/specs/preverix-pmv/requirements.md) |
| Arquitectura, datos y contratos | [Diseño](.kiro/specs/preverix-pmv/design.md) |
| Dependencias y evidencias previstas | [Tareas](.kiro/specs/preverix-pmv/tasks.md) |
| Fuente principal obligatoria | [ADR-001 · Integridad de evidencias](docs/adr/ADR-001-integridad-evidencia.md) |
| Correcciones concurrentes e historial | [ADR-002 · Historial versionado](docs/adr/ADR-002-historial-versionado.md) |
| Exclusiones de archivos locales y credenciales | [Reglas de Git](.gitignore) |

## Seguridad, privacidad y exclusiones

La información de la organización requiere fuentes oficiales y públicas del cliente con enlace y fecha de consulta. Las personas de demostración llevan identificador `DEMO-` y nombre ficticio. Registrar un nombre real exige una publicación oficial y pública del cliente que lo mencione expresamente. Se excluyen los datos personales no autorizados, incluidos correos y teléfonos personales. Las credenciales de MySQL y Gemini se mantienen fuera del repositorio y MCP utiliza un usuario con permisos exclusivos de lectura.

El alcance excluye múltiples clientes, extracción masiva, perfiles de redes sociales, contacto con terceros, envíos automáticos, pagos y generación de RFQ ficticias.

## Asistencia utilizada

Kiro asistió en la especificación y el diseño. Al alcanzar su límite mensual durante la generación de `tasks.md`, el trabajo documental continuó con Codex en Visual Studio Code, conforme a la contingencia autorizada para el Día 2.


## Día 4 · Motor de IA

La pantalla **Extraer afirmaciones** procesa fuentes del expediente. Gemini propone JSON y PHP decide sobre literalidad, inferencia, evidencia, vigencia, experiencia, vacantes, instrucciones incrustadas y duplicados. El directorio muestra los sujetos aceptados y su evidencia. La cuenta MCP accede al directorio mediante dos herramientas stdio.

| Componentes | Ubicación |
|---|---|
| Esquema, cliente HTTP, verificador y persistencia | app/ia/ |
| Plantilla personal versionada | prompts/extractor_v1.md |
| Migración y tres fuentes DEMO | database/migrations/004_motor_ia.sql y database/fuentes-dia4.sql |
| Interfaz y directorio | public/extraer.php, public/directorio.php, public/detalle.php |
| Servidor Python y configuración de editor | mcp/ y .vscode/mcp.json |
| Pruebas ejecutables | tests/dia4.php y tests/e5.py |

### Preparación local

En este equipo ya se aplicaron 003, 004, permisos y fuentes. En otra instalación con el Día 3 actualizado y la cuenta preverix_app creada, ejecutar desde la raíz con autorización administrativa:

```powershell
& C:\xampp\mysql\bin\mysql.exe -u root -p -e "source database/migrations/004_motor_ia.sql"
& C:\xampp\mysql\bin\mysql.exe -u root -p -e "source database/fuentes-dia4.sql"
```

En instalaciones antiguas comprueba primero la columna fuentes.revision_de. Si falta, importa 003_directorio_evidencia.sql y permisos-dia3.sql antes de 004. Para instalaciones nuevas, schema.sql ya incorpora 001–003. Usa las instrucciones de instalación del Día 3, incluye sus permisos definitivos y luego 004. Conserva la base existente.

1. Redacta personalmente el contenido de los seis apartados de prompts/extractor_v1.md. Para una revisión guarda extractor_v2.md, cambia EXTRACTOR_VERSION a 2 y documenta la diferencia. La plantilla vacía bloquea la llamada.
2. Usa app/config.php para la conexión existente o las variables PREVERIX_DB_* de .env.example. PHP lee el entorno del proceso; el archivo de ejemplo sirve como inventario. Gemini utiliza GEMINI_API_KEY y GEMINI_MODEL. Groq requiere GROQ_API_KEY y un modelo compatible con JSON Schema estricto. El servicio solo intenta Groq ante una respuesta HTTP 429 con QuotaFailure identificable como cuota diaria, mensual o de crédito.
3. Desde PowerShell en la raíz, introduce la clave sin eco e inicia PHP. Para transmitir la clave a un servidor de desarrollo que ya estaba abierto, detén ese proceso con Ctrl+C y arráncalo desde la sesión configurada.

```powershell
$env:GEMINI_API_KEY = [System.Net.NetworkCredential]::new('', (Read-Host 'Clave Gemini' -AsSecureString)).Password
$env:EXTRACTOR_VERSION = '1'
php -d display_errors=0 -S 127.0.0.1:8000 -t public
```

Abre [Extraer afirmaciones](http://127.0.0.1:8000/extraer.php), selecciona la fuente y pulsa **Cargar fuente**. La pantalla conserva las ejecuciones anteriores para la demostración. Cada resultado identifica su proveedor y el número de ejecución.

```powershell
php tests/dia4.php
php tests/dia4.php --gemini
.\.venv\Scripts\python.exe tests/e5.py
```

Los candidatos de la prueba determinista se procesan con rollback. La opción --gemini persiste resultados reales y requiere que la terminal de pruebas también tenga acceso a la variable de entorno. La configuración del MCP y la secuencia de chat están en [mcp/README.md](mcp/README.md). Resultados, limitaciones, cambios y guion en [pruebas del Día 4](docs/pruebas-dia4.md), [bitácora](docs/bitacora-dia4.md) y [guion de cuatro minutos](docs/guion-video-dia4.md).
