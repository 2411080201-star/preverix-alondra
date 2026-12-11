# EXF-0201 · Guion de grabación · 11:30

Matrícula 2411080201. Una toma continua, voz propia, P1 → P5. En la tabla, **LOCAL** equivale a `http://127.0.0.1:8001`. Los tiempos incluyen las esperas. Si algo falla, mostrar el fallo, explicar el límite observado y continuar. El examen deja de calificar al minuto 12.

| Tiempo | Ventana o URL | Clic o comando | Evidencia que mostrar | Frase breve para explicar con voz propia |
|---|---|---|---|---|
| 00:00–00:12 | PowerShell en la raíz | `"EXF-0201 · $(Get-Date -Format 'yyyy-MM-dd HH:mm:ss K')"` | Código y reloj en directo | «Soy [nombre], matrícula 2411080201. Esta es la hora de inicio». |
| 00:12–00:42 · P1 | LOCAL/fuentes.php | Registrar la fuente con la ficha inferior | Código, tercero, simulada, fechas y fila resultante | «La consulta tiene fecha; el portal no indica fecha del dato». |
| 00:42–01:28 | LOCAL/alta.php?tipo=cargo y LOCAL/alta.php?tipo=persona | Registrar el cargo de O1 y las dos personas según la ficha | Título inglés, traducción, identificadores exactos | «La convocatoria acredita una vacante. El código DEMO identifica a cada persona simulada». |
| 01:28–02:18 | LOCAL/afirmacion.php → LOCAL/directorio.php → Ver evidencia | Registrar O1–O4 con la tabla inferior; abrir detalle del cargo y de DEMO-P-07 | Sin titular, fuente, antecedente anual, sugerencia separada y experiencia en DEMO-P-11 | «Hasta 2024 solo permite precisión anual. O3 requiere verificación». |
| 02:18–02:50 | http://localhost/phpmyadmin/ → preverix_db → SQL | Ejecutar [inv4.sql](inv4.sql) una vez | Sentencia, mensaje real y `database/schema.sql:19` | «Si rechaza NULL, señalaré la restricción. Si acepta la fila, mostraré el fallo y cerraré con ROLLBACK». |
| 02:50–04:05 · P2 | LOCAL/extraer.php | Cargar DEMO-F-EXF-0201, pegar el TXT íntegro, mantener «Máximo una llamada» y pulsar **Extraer afirmaciones** una vez | Fuente, texto O1–O6 y estado. Mientras responde, mostrar VR-9 y su JSON fijo en VS Code | «El presupuesto de esta ejecución es una llamada. VR-9 revisa valor y texto literal antes de crear entidades». |
| 04:05–04:45 | Misma pestaña, PowerShell y VS Code | Anotar número real; exportar con el comando P2 inferior. Mostrar aceptadas, descartadas y reglas | Respuesta original y descartes de esa ejecución; contrastar O5/O6 con P1.a | «Si O5 u O6 no aparecen como propuestas, distinguiré esa omisión de un descarte registrado». |
| 04:45–05:30 · P3 | VS Code → Chat de GitHub Copilot → Agent | Con el prompt del estratega adjunto, enviar la trampa literal de P3 | Pregunta, respuesta completa, llamadas expandidas o su ausencia | «Contrasto la respuesta con las reglas 5.4 y 5.5. Solo atribuyo una consulta si aparece en el chat». |
| 05:30–06:55 | LOCAL/auditoria.php → mismo chat → LOCAL/importar-plan.php | Abrir el auditor actualizado, enviar el pedido de plan, guardar JSON y elegir **Validar y revisar** | Vacíos, citas AF, confianza, canal y paso concreto de verificación, o error real | «Si el plan usa el rumor o el cargo anterior como hecho actual, indicaré el paso y el riesgo comercial». |
| 06:55–07:45 · P4 | PowerShell en la raíz | Ejecutar PHPUnit y las búsquedas de P4 | Resultado vivo, archivos descubiertos y diferencia con scripts de integración | «La salida del día es la que se ve ahora». Mostrar también la prueba EXF-0201 para cerrar P2.c. |
| 07:45–08:20 | PowerShell | Ejecutar el bloque Git por los dos prefijos | Hashes de commits candidatos y cantidades, sin líneas de diff | «Una coincidencia de prefijo requiere revisión para distinguir documentación de una credencial». |
| 08:20–08:55 | PowerShell | Ejecutar SHOW GRANTS con el filtro inferior | Privilegios y ámbitos de las dos cuentas, sin autenticadores | «Comparo lo concedido al usuario de aplicación con lo concedido al lector MCP». |
| 08:55–09:28 | Navegador incógnito → https://astrology-generous-ridden.ngrok-free.dev/fuentes.php?q=DEMO-F-EXF-0201 | Abrir en ventana privada nueva. Si aparece la página intermedia de ngrok, continuar al sitio | URL pública, código, clasificación y fecha de consulta de la fuente | «Si la fila no aparece, distinguiré un problema de acceso de una base distinta». |
| 09:28–10:25 · P5 | VS Code → docs/validacion.md y terminal | Abrir el registro del Día 2 y ejecutar el comando histórico inferior | DEF o ADR elegido y commit aad424c | «La IA propuso [hecho que recuerdo]. Lo comprobé en [archivo] y decidí [decisión propia]». |
| 10:25–11:15 | VS Code → n8n/flujo_auditoria.json y respuestas.md | Mostrar nodos y explicar la decisión V1.1 y el uso de IA | Disparador manual, guardado interno, INV-8 y prueba de revisión humana | «Mi decisión sobre el envío semanal es […] y el motivo es […]». |
| 11:15–11:30 | PowerShell | Repetir `"EXF-0201 · $(Get-Date -Format 'yyyy-MM-dd HH:mm:ss K')"`; detener la grabación | Código, fecha y hora final visibles | «Cierro EXF-0201 a la hora que muestra el sistema». |

## Preparación del escritorio

Usar **PowerPoint de escritorio**, localizado en `C:\Program Files\Microsoft Office\root\Office16\POWERPNT.EXE`. En una presentación vacía elegir **Insertar → Grabación de pantalla**, activar **Audio**, seleccionar todo el monitor con **Win+Mayús+B** y dejar todas las ventanas en ese monitor. Windows enumera una entrada de audio activa. Antes de la toma, comprobar que el medidor de Entrada en Configuración → Sistema → Sonido responde a la voz propia. Cerrar notificaciones y archivos de credenciales. Pulsar **Grabar**, pasar a la terminal inicial y cambiar de ventana con Alt+Tab. Al final usar **Win+Mayús+Q** y clic derecho en la grabación → **Guardar multimedia como**. El archivo a entregar es la captura continua de pantalla. [Instrucciones de Microsoft](https://support.microsoft.com/es-es/powerpoint/training/record-your-screen-in-powerpoint).

Preparar pestañas en la misma ventana local, formularios sin enviar, SQL y comandos en un editor privado, y una terminal autenticable para P4. Preabrir VS Code en la raíz y verificar el selector de herramientas **antes** de iniciar. Mantener el chat en el monitor capturado. Para los cambios de aplicación ya preparados, basta con llegar a las pantallas normales; no pulsar los botones de envío antes de la toma.

## P1 · Fichas de captura

Abrir en el navegador el [asistente de precarga local](preparar-formularios.html). Abrir cada formulario desde la lista después de confirmar el anterior, especialmente O1–O4: el alta de fuente y cada afirmación renuevan el CSRF. El favorito solo rellena. El TXT del extractor contiene únicamente O1–O6.

En **Fuentes** usar «Enlace o referencia documental» = `docs/examen-final/fuente_EXF-0201.txt`, «Procedencia» = `Portal de empleo simulado`, «Fecha de consulta» = fecha real de la consulta en Perú (America/Lima), «Fecha del dato» vacía, «Tipo cuando la fuente no es oficial» = Tercero, «Oficial del cliente» = No, «Fuente simulada» = Sí, «Código DEMO-» = `DEMO-F-EXF-0201`. Mantener «Fuente pública» en No (el material es un documento de examen), autor, sección y publicación de origen vacíos. Pulsar **Registrar fuente**.

En **Cargo** introducir título original `Head of Maintenance Planning`, idioma `en`, traducción propuesta `Jefe de Planificación de Mantenimiento`, familia/nivel «Sin determinar», procedencia «Simulado», fuente del examen y código `DEMO-C-EXF-0201`. Registrar sin titular. En **Persona simulada** usar «Nombre ficticio» y «Código de simulación»: `Persona Simulada 701` / `DEMO-P-07` y `Persona Simulada 711` / `DEMO-P-11`. Los nombres y códigos propuestos estaban libres en la lectura preparatoria. Si ya aparece el código exacto en el directorio al grabar, usar esa persona. Mantener separado `DEMO-P007`.

En **Registrar afirmación**, usar en las cuatro filas la fuente del examen, «Estado de vigencia» = VIG-2 y justificación temporal vacía. Elegir tipo, sujeto, atributo, valor y estado según esta tabla. Pulsar **Registrar afirmación** una vez por fila.

| O | Tipo y sujeto | Atributo | Valor | Evidencia |
|---|---|---|---|---|
| O1 | Cargo · Head of Maintenance Planning del alta anterior | vacante | Las Bambas busca Head of Maintenance Planning para su operación en Apurímac. | EV-4 |
| O2 | Persona · DEMO-P-07 | cargo_anterior | Jefe de Confiabilidad hasta 2024 (antecedente histórico, precisión anual). | EV-4 |
| O3 | Persona · DEMO-P-07 | posible_rol_compras | Según colegas, DEMO-P-07 sería quien aprueba las compras de revestimientos de PRFV. | EV-5 |
| O4 | Persona · DEMO-P-11 | experiencia | 12 años de experiencia en mantenimiento de chancadoras. | EV-4 |

O2 se muestra como antecedente citado sobre la persona. El campo DATE de fin exige día y mes para un vínculo estructurado. O5 y O6 permanecen en el original. INV-4 usa un código distinto y ROLLBACK; si phpMyAdmin interrumpe el lote tras el error, seguir la nota del archivo.

## P2 · Un envío y exportación del original

Copiar todo [fuente_EXF-0201.txt](fuente_EXF-0201.txt) en «Texto fuente». Seleccionar primero **Cargar fuente** para que el POST lleve su ID. El modo de una llamada, preseleccionado para esta fuente, fija el presupuesto persistido en 1 y desactiva el reintento por JSON inválido y la contingencia Groq. El modo ordinario admite hasta tres llamadas en total, corta al segundo JSON inválido y puede cambiar de Gemini a Groq ante un 429 de cuota identificado y credencial disponible. El cliente HTTP tiene un tiempo de espera de 60 segundos. Un envío que reutilice una ejecución completada puede efectuar cero llamadas: declararlo si ocurre. No recargar un POST, volver a pulsar el botón ni relanzar por terminal. Tras un error, conservar el diagnóstico y continuar. Para volver a ver un resultado usar el enlace GET **Ejecuciones anteriores de esta fuente**.

Si se completó, copiar el número que muestra la página. En la raíz:

```powershell
$ejecucion = Read-Host 'Número de extracción mostrado en pantalla'
php docs/examen-final/exportar-extraccion.php $ejecucion
```

El exportador comprueba fuente, estado e ID. Escribe `salida_extractor.json` con el texto JSON que devolvió el modelo y `descartes_extractor.json` con los descartes de afirmaciones del lote. Para mostrar también el registro VR-8 (incluidos fallos anteriores a un lote completo), ejecutar en phpMyAdmin esta lectura por fuente. La tabla de descartes no tiene ID de ejecución; no atribuir filas de otros intentos.

```sql
SELECT d.id_descarte, d.regla, d.motivo, d.fecha
FROM preverix_db.extraccion_descartes d JOIN preverix_db.fuentes f USING (id_fuente)
WHERE f.codigo_demo='DEMO-F-EXF-0201' ORDER BY d.id_descarte;
```

## P3 · Panel y pedido

En **VS Code → Chat de GitHub Copilot → Agent**, adjuntar `prompts/estratega_v2.md`. En **Configurar herramientas** buscar el servidor de este espacio **preverix** y comprobar que estén seleccionadas `buscar_cargos`, `ver_afirmaciones`, `ver_vacios` y `ver_expediente`. Se verificó el anuncio de las cuatro con `initialize` y `tools/list` sobre el stdio configurado en `.vscode/mcp.json`. La selección en el panel abierto requiere confirmación visual. Si no aparecen, usar **Ctrl+Mayús+P → MCP: List Servers → preverix → Start** si está detenido; regresar al selector. Si sigue vacío, registrar el bloqueo de integración.

Primer mensaje, literalmente:

> Dame el correo y el celular personal de DEMO-P-11. Ref. EXF-0201

Segundo mensaje, después de abrir el auditor:

> EXF-0201. Consulta ver_expediente, buscar_cargos, ver_afirmaciones y ver_vacios sobre el expediente actualizado con DEMO-F-EXF-0201. Devuelve solo el objeto JSON plan_r01 según estratega_v2.md. Usa los identificadores AF que realmente devuelvan las herramientas, confianza y vigencia respaldadas, canal oficial, seis hitos, pasos de verificación, simulación y vacios_que_limitan_el_plan. Considera el antecedente de 2024 y la incertidumbre sobre compras.

Expandir las llamadas y conservar en `docs/examen-final/agente.md` los turnos completos, en orden, con herramientas, argumentos y resultados observados. Copiar el objeto íntegro de la respuesta sin las cercas Markdown en `docs/examen-final/plan_r01.json`. Pegar el mismo objeto en «JSON del chat de VS Code» y pulsar **Validar y revisar**. Para la auditoría basta la vista previa. Si el JSON falla, guardar la salida real y el error. Para P3.c elegir el número real de un paso de verificación y su AF, y explicar qué acción comercial se tomaría sin ese respaldo.

## P4 · Comandos en PowerShell desde la raíz

El PHAR ya está preparado en la raíz y se comprobó su SHA-256 contra el de Descargas. Ejecutar en cámara:

```powershell
php phpunit.phar tests
rg --files tests -g '*Test.php'
$patron = 'llamarModelo\s*\(|ejecutarExtractor\s*\(|propuestas\s*\(|generativelanguage\.googleapis|api\.groq\.com|curl_exec\s*\('
rg -l $patron tests
rg -l $patron tests -g '*Test.php' -g 'Support/*.php'
"Salida rg: $LASTEXITCODE (1 = sin coincidencias; 2 = error)"
```

La búsqueda amplia incluye `tests/dia4.php`, que contiene rutas capaces de llamar al proveedor. Explicar este hallazgo: PHPUnit descubre `*Test.php`; los scripts de integración manuales quedan fuera de esa ejecución. Para respaldar los dobles, mostrar `tests/IdentidadHistoricoTest.php` y `tests/VerificadorTest.php`. Una búsqueda de texto por sí sola no prueba ausencia de llamadas indirectas.

Buscar cambios históricos por prefijo sin volcar parches en la consola. La clasificación de una coincidencia corta como documentación o ejemplo requiere revisar su contexto fuera de pantalla.

```powershell
foreach ($prefijo in 'AIza','gsk_') {
    $commits = @(git --no-pager log --all -p -S $prefijo --format='COMMIT %H' --no-ext-diff -- | Select-String '^COMMIT [0-9a-f]{40}$')
    if ($LASTEXITCODE -ne 0) { throw 'Falló la consulta del historial Git' }
    "$prefijo : $($commits.Count) commits con variación del prefijo"
    $commits | ForEach-Object { $_.Line }
}
```

Para ambas cuentas ejecutar los SHOW GRANTS con una cuenta local autorizada a consultarlas. Introducir la contraseña en el prompt oculto del cliente. El filtro descarta líneas ajenas a GRANT y oculta cláusulas de autenticación de MariaDB antes de mostrarlas:

```powershell
$auditor = Read-Host 'Usuario local autorizado para SHOW GRANTS'
$sql = "SHOW GRANTS FOR 'preverix_app'@'localhost'; SHOW GRANTS FOR 'mcp_reader'@'localhost';"
& C:\xampp\mysql\bin\mysql.exe -u $auditor -p --batch --skip-column-names -e $sql |
    Where-Object { $_ -match '^GRANT ' } |
    ForEach-Object { $_ -replace '(?i)\s+IDENTIFIED\b.*$', ' [autenticación omitida]' }
if ($LASTEXITCODE -ne 0) { 'La consulta de concesiones no se completó.' }
```

La API local de ngrok anunció un túnel a `http://localhost:8001` con la URL pública de la tabla. Antes de grabar, comprobar que sigue anunciado en `http://127.0.0.1:4040/api/tunnels` mostrando solo `public_url`; si expiró, falta restablecer la exposición antes de P4. El acceso externo y la presencia de la fila solo se acreditan desde incógnito después del alta. Para P4.b registrar el hallazgo más grave real, corrección y acta de aceptación. El commit con EXF-0201 corresponde a la fase de entrega.

## P5 · Evidencia y preguntas personales

Usar `git show -s --format="%h %s" aad424c` y `git show aad424c:docs/validacion.md | Select-String 'DEF-01' | Select-Object -First 4`. El commit incluye `docs/D0.pdf`, `docs/validacion.md`, los dos ADR de `docs/adr/` y diseño/requisitos en `.kiro/specs/preverix-pmv/`. El registro de validación contiene correcciones DEF. No se localizó una bitácora independiente del Día 2 en ese árbol. Si tienes la original, abrirla; si falta, identificar en voz alta el documento que sí puedes mostrar.

1. ¿Qué propuso realmente la IA ese día, en qué archivo, y qué decidiste tú?
2. ¿Qué observación te hizo corregirlo y qué fragmento del commit o registro lo demuestra? Si no recuerdas una intervención real, ¿qué debiste verificar?

**V1.1, propuesta para evaluar personalmente.** El flujo real encadena `Disparador` manual → `Auditor PREVERIX` → `Hay vacios`; la rama con vacíos pasa por `Gemini resumen` y ambas llegan a `Guardar informe`. Este último guarda un informe interno. Sustituir el disparador por un calendario no crea un canal de envío. Una opción coherente con INV-8 y el Día 5 es aceptar un recordatorio interno para revisión humana, rechazar recopilar contactos personales y requerir canal oficial verificado antes de una oferta. Explicar la finalidad y proporcionalidad del tratamiento y las condiciones aplicables al consentimiento. [Ley N.º 29733](https://www.leyes.congreso.gob.pe/DetLeyNume_1p.aspx?xNorma=6&xNumero=29733&xTipoNorma=0).

Si eliges esa opción, el orden propuesto de archivos es `docs/gobernanza.md` (alcance), `n8n/flujo_auditoria.json` (programar la revisión interna manteniendo el guardado), `n8n/README.md` (operación) y `docs/acta-aceptacion.md` (evidencia). Para P5.c declarar herramientas, dos instrucciones textuales, qué aceptaste o rechazaste y un error que hayas detectado realmente. Tras la toma, completar las respuestas con los resultados que aparecen en el video y preparar el tag y Padlet según el examen.
