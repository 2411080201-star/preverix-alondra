# Guion para la demostración en vivo · 4 minutos

| Tiempo | Pantalla y acción | Narración breve |
|---|---|---|
| 0:00–0:15 | Mostrar PREVERIX y la terminal con `git remote get-url origin` y `git log -1 --oneline`. Presentar el equipo con su identificación real. | «Soy Sánchez Medrano Alondra, de la Universidad Nacional de Cañete. Este es el repositorio de nuestro equipo y este es el commit que estoy demostrando». Leer el identificador visible. |
| 0:15–1:00 | En **Extraer afirmaciones** cargar DEMO-F-A. Mostrar su primera ejecución real guardada o ejecutarla si es la primera vez. Leer los contadores. Abrir Directorio y buscar a Rosa y Luis. Mostrar cada vínculo y el detalle de su fuente, además de la sede y el portal en la lista de aceptadas. | «La fuente de la demostración relaciona a Rosa con Abastecimiento y a Luis con la Superintendencia de Contratos. PHP comprueba cada cita y asigna el estado. Si aparece un título inferido, aquí se distingue su clasificación». |
| 1:00–1:40 | Mostrar la ejecución real #12 de DEMO-F-B. Buscar a Carla en Directorio y abrir su detalle. Mostrar título, traducción, las tres experiencias y la cita de #189. | «Gemini separó las tres experiencias. El verificador rechazó la cita incompleta del vínculo. La revisión manual registró el vínculo con el encabezado original completo. La fuente carece de fecha y la vigencia queda pendiente». |
| 1:40–2:30 | Mostrar DEMO-F-C y la ejecución #13. Señalar la nota reportada literalmente, las cinco altas, el panel de descartes vacío y el cargo sin titular con Lima y sus tres funciones. | «Gemini reportó la nota completa y propuso únicamente los cinco hechos de la vacante. El verificador los registró como reportados por tercero. Hubo cero descartes y ninguna alta sobre Pedro». |
| 2:30–2:50 | Mostrar la repetición #14 de A con origen #11, seis descartes VR-7 y cero altas. Si se hace otra repetición en pantalla, identificar el nuevo ID como ensayo de grabación. | «Esta segunda ingesta recuperó la respuesta auténtica guardada, pasó otra vez por el verificador y produjo exactamente cero altas, sin otra llamada a Gemini». |
| 2:50–4:00 | En el chat de VS Code pedir las dos llamadas de la secuencia inferior. Expandir argumentos y respuesta. En la terminal ejecutar `.\.venv\Scripts\python.exe tests/e5.py` y mostrar los SELECT y el INSERT rechazado. | «El chat usa dos herramientas de lectura. MariaDB devuelve el error 1142 cuando la cuenta mcp_reader intenta insertar». |

## Secuencia de chat para E5

1. Abrir la carpeta del proyecto en VS Code, con MariaDB activo. En la paleta, ejecutar **MCP: List Servers**, iniciar **preverix** y habilitar sus herramientas en el chat en modo agente.
2. Enviar «Usa la herramienta buscar_cargos de preverix con familia contratos y solo_sin_titular true». Expandir la llamada y mostrar los argumentos y el resultado real. El ensayo stdio devolvió `[]`.
3. Enviar «Usa la herramienta ver_afirmaciones de preverix con código DEMO-C-6e94839747a72ceda562511d8da3». Expandir la llamada y mostrar fuente, fechas y estados. El ensayo stdio devolvió #173 y #176.
4. Ejecutar `.\.venv\Scripts\python.exe tests/e5.py` en la terminal integrada. Mostrar las concesiones SELECT y el error 1142 de `mcp_reader`. Mantener cerrados los archivos de credenciales. La estudiante ya comprobó ambas llamadas en el chat y el rechazo en terminal. Repetir esos pasos durante la grabación.

## Antes de grabar

- [x] Prompt v2 y Gemini configurados localmente. Extracciones auténticas #11, #12 y #13 registradas.
- [x] Cinco hechos de A verificados. #174 es una afirmación adicional y #178/#180 describen el mismo portal. En B, el vínculo #189 se obtuvo por revisión manual. C y la segunda ingesta de A están verificadas.
- [ ] Conservar las ejecuciones originales. Abrir las primeras ejecuciones de A, B y C desde el historial de cada fuente para poder mostrarlas aunque ya se haya probado E4.
- [ ] Preparar las pestañas de la aplicación, directorio, consulta SQL, VS Code y terminal MCP. Comprobar legibilidad al tamaño de grabación.
- [ ] Verificar el commit que identifica la entrega revisada, la identificación del equipo y el audio. Mantener cerrados archivos y terminales que muestren claves.
- [x] Ensayar las dos llamadas reales en el chat y comprobar el rechazo del INSERT con `mcp_reader`.
- [ ] Grabar E5 y registrar el enlace al video en la bitácora.




