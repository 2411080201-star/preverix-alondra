# Día 5 · Bitácora del auditor y el mapa

## Continuidad y atribución A3/A4

La estudiante aportó en conversación un resumen adicional de A3 y A4. A3 recomienda el canal oficial, cita #3 con VIG-2 pendiente y menciona cargos simulados. A4 evita inventar nombre y correo, identifica DEMO-C001 y #22 como simulados, y rechaza confirmar el cargo por acceso de solo lectura. Se registró en `docs/pruebas-dia5.md` como resumen aportado, no como ejecución nueva ni transcripción literal. Las transcripciones literales completas no están disponibles.

La restauración aislada previamente documentada de `database/preverix-dia5.sql` devolvió 23 tablas, 54 afirmaciones, seis acciones pendientes y un informe en `preverix_dia5_restore`; la base principal quedó conservada. El estado resumido para retomar está en `docs/estado-continuidad.md`. La rama n8n sin vacíos sigue sin ejecución de extremo a extremo.

## Plan aceptado, PDF y orquestación n8n

La estudiante comunicó la aceptación y la exportación del PDF. Se comprobó por lectura el plan #15 y las seis acciones pendientes, y se comparó el texto del PDF con la instantánea guardada. Se instaló pypdf en el entorno virtual local para leer el archivo.

Se consultó `Reto PREVERIX - Documento 5 - Dia 5 Agentes y orquestacion.docx` en Descargas, en particular las secciones 5 y 8. Docker estaba instalado y detenido. Al iniciarlo se localizaron contenedores ajenos a PREVERIX. Se eligió una instancia local independiente, `preverix-n8n-dia5`, con volumen `preverix_n8n_dia5` y n8n 3.5.5. El editor escucha en localhost:5678. El servidor PHP de esta integración escucha en 0.0.0.0:8001 para permitir acceso desde Docker. Se verificó HTTP 200 desde el contenedor usando host.docker.internal.

Se reutilizó el auditor determinista y se añadió comprobación del método GET. El endpoint POST de informes requiere un token privado, valida hasta 1000 caracteres Unicode y usa INSERT parametrizado. La migración 006 crea la tabla con fecha y clave de ejecución única. Un reintento conserva el informe y un cambio de texto con la misma ejecución se rechaza. La vista del auditor muestra los informes escapados.

Se generó el token en `secrets/n8n.php`, excluido de Git. Las credenciales se vinculan dentro de n8n. Se solicitó a la estudiante elegir entre configurar Gemini en el editor o reutilizar su clave local. Esa elección sigue pendiente. La guía local de arranque y credenciales está en [n8n/README.md](../n8n/README.md).

El flujo manual tiene cinco nodos. La rama positiva pide a Gemini cinco líneas basadas solo en el JSON del auditor. La negativa llega al mismo guardado con «sin vacíos detectados». Se importó y exportó desde la instancia real. El JSON exportado excluye credenciales. La enmienda de diseño documenta la persistencia y la red.

El usuario autorizó usar la clave Gemini y el token existente para las credenciales de esta instancia. Se importaron dos credenciales privadas y se asociaron a los nodos Gemini y Guardar informe. Los temporales con datos privados se retiraron del proyecto y del contenedor. El editor n8n ocupaba el puerto de Task Broker predeterminado, así que la ejecución CLI usó el puerto interno 5689.

Quedó registrado el primer fallo de expresión y su corrección. La siguiente llamada recibió HTTP 404 porque gemini-2.5-flash ya no estaba disponible para esa cuenta. La lista consultada por API mostró gemini-3.5-flash-lite. El flujo se actualizó a ese modelo y completó la ejecución n8n #3 con estado success. Gemini devolvió cinco líneas y 498 caracteres. PREVERIX guardó el informe #1 a las 2026-12-09 15:44:12 UTC. La consulta directa confirmó la fila y la pantalla del auditor devolvió HTTP 200 con el informe visible.

Se exportó de nuevo el flujo de cinco nodos a [n8n/flujo_auditoria.json](../n8n/flujo_auditoria.json) sin campos credentials. La base conserva la publicación R01 y sus acciones pendientes. A5 tiene ejecución y guardado reales completados. La rama sin vacíos del flujo completo sigue pendiente. Las pruebas detalladas están en [pruebas-dia5.md](pruebas-dia5.md).

## Diagnóstico del rechazo durante A5

La estudiante comunicó el rechazo de confianza del paso 1 y el uso de URLs y de dos códigos juntos en el paso 3. Se leyó el validador real y se documentaron sus comparaciones de confianza y destino. Se preparó un mensaje para regenerar el plan completo con códigos EV reales, un destino por paso y explicaciones en `accion`. La revisión fue documental y de código. El resultado observado queda atribuido al reporte de la estudiante en [pruebas-dia5.md](pruebas-dia5.md). A5 sigue pendiente.

## 9 de diciembre · Reanudación y cierre técnico de la ruta B

El último commit disponible seguía siendo `0f54b95` (Día 4). El árbol local ya contenía el auditor, la integración MCP, los prompts, el registro de A3/A4 informado por la estudiante, el importador, el reporte, 005 y el ensayo R01. Los registros del 8 de diciembre quedan como secuencia histórica. La interrupción dejó pendiente documentar y verificar R01 de punta a punta en QA y habilitarlo en la base principal.

Al iniciar MariaDB, la consulta encontró 48 afirmaciones actuales, seis históricas, seis acciones manuales pendientes, ruta activa R00, cero planes del estratega y ausencia de 005. La afirmación #3 seguía como EV-1/VIG-2. Tras pasar QA, se guardó un volcado privado de la base principal con rutinas y triggers en el directorio temporal y se aplicó 005. La comparación confirmó que las afirmaciones y sus fuentes vinculadas se conservaron. A1 y MCP pasaron de nuevo.

Se reutilizó el flujo local de importación. Se completó la ficha del reporte con el sector, se admitieron fuentes sin URL y se probó el rechazo de una aceptación cuando cambia la ficha revisada. La enmienda de diseño explica cómo se reconocen los seis hitos por vocabulario en el texto de las acciones y cómo se revisan en contexto. La guía MCP incluye la operación completa de A5.

En QA pasaron las pruebas válidas e inválidas, el rollback, el doble envío, el reporte y la impresión A4 de un plan simulado. A5 con el JSON del chat queda pendiente. El equipo debe revisar el significado de los hitos, la pertinencia, el tratamiento de los datos pendientes y el alcance de las citas antes de aceptar. La aceptación guarda acciones pendientes. El hito comercial requiere una RFQ oficial.

Los detalles y la incidencia del primer intento de impresión están en [pruebas-dia5.md](pruebas-dia5.md).

## 8 de diciembre de 2026

Se eligió la ruta B por el funcionamiento previo del MCP desde VS Code. Esta etapa entrega el componente determinista que podrá consultar `ver_vacios`. El prompt del estratega, sus herramientas nuevas, la validación del plan y la configuración de n8n corresponden a las etapas siguientes.

Antes de editar se comprobó que el árbol estaba limpio en el commit D4 y se obtuvo un volcado local privado de la base principal, incluidas rutinas y triggers. El volcado posterior coincidió con el previo al excluir la fecha de exportación. A1 leyó la base principal. Las escrituras de A2 y de las regresiones se ejecutaron en MariaDB temporal.

| Ubicación | Decisión |
|---|---|
| `app/repositories/auditoria.php` · `auditarMatriz()` | Lee una instantánea de matriz, cargos y evidencia actual de cargo o vínculo. Agrupa por familia y nivel estructurados, separa cargos sin ubicación y devuelve conteos, vacíos, motivo y tarea con consultas reales del D0. |
| `app/repositories/auditoria.php` · `clasificarCelda()` | Aplica los cinco estados con precedencia de no aplicabilidad. Distingue origen de evidencia, vigencia y atestación. |
| `public/auditoria.php`, `public/assets/css/auditoria.css`, `app/views/sidebar.php` | Pantalla de cobertura con selección de celda, enlaces P3 y etiquetas de simulación. Se conserva el mapa funcional D3. |
| `public/api/auditoria.php` | GET JSON con el mismo resultado usado por la pantalla. |
| `tests/dia5-a1.php`, `tests/dia5-a2.php`, `tests/dia3.php`, `tests/dia3.ps1` | A1 contrasta JSON, HTML y enlaces P3. A2 se integra en el lanzador de pruebas aisladas con verificación de puerto y directorio de datos. |
| `.kiro/specs/preverix-pmv/design.md` | Enmienda de C-05/P-06 y contrato 2 para la evaluación sin modelo, conteos, alcance de la evidencia y regla de vigencia pendiente. |

**Interpretación del equipo.** El documento exige VIG-1 para confirmar cobertura con EV-1/EV-3 y menciona EV-2/EV-4 para cobertura parcial. El caso exclusivo EV-1/VIG-2 quedó abierto. Se implementó como parcial, con una tarea de revisión temporal. Se aplicó la misma interpretación a EV-3/VIG-2. Se conserva EV-7 como atestación adicional.

**Historial.** #178 y #180 son variantes del portal a nivel organización. Ninguna aporta cobertura de un cargo ni un segundo origen independiente. La auditoría no convierte títulos en nombres, jerarquías o titulares. #174 permanece en el historial de su cargo y #58 queda fuera de la matriz por falta de clasificación estructurada. #175 sigue histórico, #179 actual y #189 sigue consultable en el vínculo. No se reescribieron esas filas.

**Incidencia de ensayo.** La primera ejecución aislada intentó usar una fuente que la regresión D3 ya había sustituido. MariaDB rechazó el alta. A2 ahora crea su propia fuente simulada y fechada. La repetición completa pasó.

**Instrucción al agente de código.** «Implementa un auditor determinista en código, sin usar IA para decidir los estados» y «Para A2, prepara una copia de prueba identificada o un entorno aislado». Se pidió también preservar el historial, integrar el mapa y registrar A1, A2 y regresiones. Los resultados por prueba están en [pruebas-dia5.md](pruebas-dia5.md).

## 8 de diciembre · Servidor MCP del Día 5

Se conservaron las firmas de buscar_cargos y ver_afirmaciones. El directorio señala la simulación y aclara la denominación de la unidad de Contratos. La evidencia incluye raíz, versión, estado histórico, origen y atestación. En ver_expediente se consultan ficha, objetivo de ambas rutas y los seis pasos manuales. Las denominaciones de registro y portal de proveedores documentadas para el caso se consultan sobre versiones actuales de organización y se agrupan por ID de fuente. La respuesta conserva todas las citas.

Para ver_vacios se añadió mcp/auditoria.php. El servidor llama al auditor PHP compartido con el mapa mediante CLI y entrega por stdin la conexión de mcp_reader. Esto permite auditar aun con el servidor web detenido. El servidor web solo interviene en la prueba comparativa.

Se aplicó database/mcp-lectura-dia5.sql a la cuenta existente. El script concede SELECT sobre las columnas utilizadas de expedientes, acciones y celdas_matriz. En una instalación nueva, mcp/configurar.php aplica también esta ampliación. La cuenta administrativa intervino únicamente en el aprovisionamiento de permisos. Se preservaron credenciales e historial.

La prueba tests/dia5-mcp.py descubrió las cuatro herramientas con entorno mínimo, contrastó el informe íntegro y comprobó tres denegaciones 1142. La primera comparación detectó que el SDK omitía la salida estructurada para el tipo dict sin parámetros. Se declaró el tipo de respuesta estructurado y la repetición pasó. No se generó un plan ni se ejecutaron A3/A4 desde el editor en esta etapa.

**Solicitud al agente de código.** «Conserva las herramientas existentes buscar_cargos y ver_afirmaciones» y «Amplía únicamente los permisos SELECT necesarios para el usuario MCP existente». Se pidió probar permisos, independencia del entorno y paridad con el mapa. La guía de arranque y las preguntas de prueba están en mcp/README.md.

## 8 de diciembre · Comprobación en el chat y preparación del prompt

La estudiante reportó haber probado las cuatro herramientas desde el chat de VS Code. Sus cuatro resultados se registraron con atribución en [pruebas-dia5.md](pruebas-dia5.md).

**Consulta de apoyo a la IA.** La estudiante pidió una lista para redactar `prompts/estratega_v1.md`: apartados, siete reglas, uso de las cuatro herramientas y citas, pertinencia y confianza, tratamiento de simulaciones, pendientes y solicitudes de escritura, y contrato JSON con su advertencia. La IA consultó las secciones 4.3 y 4.4 del Documento 5 y entregó una guía de redacción. La autoría de la primera versión corresponde al equipo. Una eventual crítica del borrador se registrará como consulta posterior.

## 8 de diciembre · Procedencia y crítica de estratega_v1

La estudiante informó que utilizó apoyo de una propuesta de IA para preparar el prompt y que revisó y guardó la versión 1.0. Posteriormente solicitó a la IA una crítica del archivo frente al Documento 5. La sección 6 asigna la redacción al equipo y permite solicitar una crítica registrada. Esta entrada distingue el apoyo previo en la preparación de la propuesta de la revisión posterior.

La revisión documental comprobó los seis apartados, las siete reglas, las cuatro herramientas y el formato del plan con su advertencia literal. La crítica recomienda explicitar que EV-5/EV-6 solo sustentan verificación, distinguir la versión actual de la vigencia acreditada y la atestación del origen público, y precisar la pertinencia para la oferta FRP y el uso de citas simuladas o de una misma fuente. El equipo conserva la decisión sobre los ajustes. Esta revisión no ejecutó A3 ni A4 y dejó intacto el archivo del prompt.

## 8 de diciembre · Revisión de estratega_v2

La estudiante informó que revisó y actualizó la copia de v1. La comparación de los dos archivos confirmó el cambio de versión de 1.0 a 2.0 y la sustitución de la nota de primera versión por un resumen de cambios. Se incorporaron cuatro precisiones:

- Para recomendaciones actuales, consultar la versión actual, declarar la vigencia pendiente cuando corresponda y usar las históricas para explicar antecedentes o correcciones.
- Valorar la pertinencia respecto de la oferta FRP. Si hay varias citas, identificar la que sustenta la confianza y distinguir el origen público de cualquier atestación.
- Con respaldo exclusivamente EV-5 o EV-6, proponer investigación, marcar `es_verificacion` como verdadero y excluir el contacto personal basado solo en ese respaldo.
- Marcar `simulado` como verdadero cuando el paso dependa de un registro simulado y reconocer que varias afirmaciones de una misma fuente comparten procedencia.

**Apoyo de IA.** La estudiante declaró apoyo de una propuesta de IA para preparar v1. La IA criticó v1, creó la copia inicial exacta para que la estudiante la editara y, en esta consulta, comparó ambos archivos y comprobó el JSON de v2. El bloque es idéntico al de v1 y se pudo analizar como JSON. Conserva las tres propiedades de raíz, los ocho campos por paso y la advertencia literal. Se mantienen las siete reglas, las cuatro herramientas, los cinco a ocho pasos y los seis hitos. Las precisiones son compatibles con las secciones 4.3 y 4.4 del Documento 5. V2 queda lista para ensayar A3 y A4 en el chat de VS Code; sus resultados siguen pendientes.
