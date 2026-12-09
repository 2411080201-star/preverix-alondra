# Día 5 · Pruebas del auditor y del mapa

## A5 · Plan aceptado y preparación de n8n

Se consultó la base principal tras la aceptación comunicada por la estudiante. Existe una publicación del estratega, ID 15, con fecha 2026-12-09 15:14:22 UTC. Sus acciones 7 a 12 coinciden con los seis pasos de la instantánea y están pendientes. Las seis acciones manuales también están pendientes. La ejecución que publicó el plan figura como completada. El conteo de afirmaciones conserva 48 actuales y seis históricas.

Se leyó `docs/reporte-r01.pdf` con pypdf. Tiene una página y 88158 bytes. Se compararon automáticamente el ID 15, la fecha, los textos completos de las seis acciones y la advertencia con la publicación en la base. Todos coincidieron. La lectura también mostró ficha, matriz, vacíos y las citas #3 y #6.

| Comprobación | Resultado real |
|---|---|
| Documento 5 | Se leyó el DOCX local de Descargas. La sección 5 requiere cinco nodos y la prueba A5 incluye ejecución exitosa en n8n e informe visible. |
| Instalación | Docker Desktop estaba detenido. Tras iniciarlo se encontraron cinco contenedores de otros proyectos, sin n8n. Se creó una instancia dedicada con n8n 3.5.5, puerto local 5678 y volumen propio. |
| Red real | Desde Node dentro de `preverix-n8n-dia5`, GET a `http://host.docker.internal:8001/api/auditoria.php` devolvió HTTP 200, nueve celdas y nueve vacíos. |
| Flujo | Se importó y exportó el flujo ID `L3Dc5QalnQSAMcrz`. El archivo `n8n/flujo_auditoria.json` tiene cinco nodos y carece de credenciales. |
| Guardado en QA | Pasaron autorización inválida 401, JSON malformado 422, resumen vacío, tipo incorrecto y 1001 caracteres rechazados, 1000 caracteres Unicode aceptados con fecha, reintento sin duplicado y conflicto de texto rechazado. |
| Texto como dato | Un resumen de prueba con etiqueta script se guardó como texto y apareció escapado en el HTML. El cierre «sin vacíos detectados» fue aceptado por el endpoint. |
| Expresión del flujo | Se evaluó con entradas simuladas la expresión de guardado para cero vacíos y para una respuesta de cinco líneas. Devolvió el cierre literal y el resumen respectivamente. |
| Regresión | La suite aislada `tests/dia3.ps1` terminó con código 0, incluidas las nuevas pruebas de informes y sintaxis PHP. |
| Base principal | Se aplicó 006 con respaldo. El auditor respondió HTTP 200 y muestra la sección de informes. La tabla de informes tiene cero filas. |

**Veredicto actual de A5.** Plan aceptado, acciones pendientes y PDF verificados. Continúa pendiente configurar las credenciales de Gemini y del guardado dentro de n8n, ejecutar el flujo completo y comprobar su informe real visible. La conectividad desde el contenedor y las pruebas aisladas cubren partes del recorrido. La rama sin vacíos aún requiere una ejecución integral con datos aislados.

## A5 · Ejecución real de n8n

El primer intento CLI detectó el puerto de Task Broker ocupado por el editor. La repetición en el puerto interno 5689 conservó los nodos Disparador, Auditor PREVERIX e IF como exitosos y falló en Gemini con un error de expresión. Se corrigió el cuerpo JSON del nodo. El segundo intento llegó a la API de Gemini y recibió HTTP 404 para gemini-2.5-flash, que Google declaró no disponible para esta cuenta. La lista de modelos consultada con la misma clave ofreció gemini-3.5-flash-lite. Se cambió a ese modelo y se ejecutó el flujo.

| Dato | Observado |
|---|---|
| Ejecución exitosa | ID interno 3, workflow L3Dc5QalnQSAMcrz, estado `success`. Los intentos previos son 1 y 2, ambos `error`. |
| Gemini | El nodo terminó `success`, `modelVersion` gemini-3.5-flash-lite. Generó cinco líneas no vacías. El texto persistido tiene 498 caracteres Unicode. |
| Coherencia con auditoría | Las líneas resumen las nueve celdas: parcial para 1, 3, 7 y 9, solo sugerida para 2, 4, 5 y 8, y vigencia pendiente para 6. No afirma que exista cobertura total ni contactos o resultados comerciales. |
| Informe | ID 1, ejecución `L3Dc5QalnQSAMcrz_3`, fecha UTC 2026-12-09 15:44:12. La base principal contiene el texto exacto devuelto por Gemini. |
| Aplicación | `/auditoria.php` respondió HTTP 200 y mostró «Informe #1» con su resumen y fecha. |
| Exportación | `n8n/flujo_auditoria.json` conserva cinco nodos y URL gemini-3.5-flash-lite. La exportación no contiene propiedades de credenciales ni valores privados. |

**Veredicto A5.** Pasa la ejecución del flujo y el guardado comprobable del informe. La rama «sin vacíos detectados» se cubrió con pruebas unitarias del endpoint y simulación de la expresión, no con ejecución integral del workflow. Documentado por separado.

## Reintento A5 · Rechazo observado comunicado por la estudiante

La estudiante reportó que la validación del JSON generado en el chat mostró «Paso 1: la confianza debe ser el estado público de una cita que respalde el cargo o canal». También indicó que el plan usa URLs y que el paso 3 combina dos códigos de cargo en una cadena. El JSON completo no fue aportado en esta consulta.

La lectura de `app/validators/plan_r01.php` confirma que ese error aparece cuando existe una cita que coincide con el destino, pero ninguna cita de ese destino coincide con el texto de confianza. Se aceptan el código EV-1 a EV-6, su denominación pública o ambos unidos por « · » o « - ». La comparación omite mayúsculas y espacios exteriores. Texto adicional de vigencia o limitaciones no coincide. La confianza procede de `estado_evidencia_original`. EV-7 se trata aparte.

Una URL solo coincide como canal si es el valor registrado o la URL de la fuente de una afirmación de canal oficial de la organización 1. Los cargos requieren un código único exacto. La combinación de dos códigos no identifica un destino admitido. Estas reglas se verificaron por lectura del código. La causa concreta del contenido de confianza requiere ver el JSON completo.

**Resultado observado.** Propuesta rechazada según el reporte de la estudiante. A5 continúa pendiente de regeneración, validación, revisión humana, aceptación y PDF. En esta consulta se actualizaron los documentos de pruebas y bitácora.

8 de diciembre de 2026. A1 usa la base principal del cierre D4. A2 usa exclusivamente datos simulados en una instancia temporal. La referencia de partida fue el commit `0f54b951798d5639056849d756bdde6e6c8369bd`.

## A1 · Base principal

**Esperado.** Nueve estados coherentes entre mapa y auditor, conteos por celda, motivo y tarea por vacío, consultas previstas donde existan, detalle navegable y registros simulados identificados.

**Observado.** Al ejecutar `php tests/dia5-a1.php` con PHP sirviendo `public/`, las nueve celdas coincidieron por HTTP con el JSON en estado y conteos. Se abrieron sus detalles y los enlaces P3 de los cargos, y se comprobó la presencia de cada ID de afirmación contabilizada. La tabla resume el resultado por familia y nivel. Los pares indican cargos / afirmaciones actuales.

| Familia | Gerencia | Jefatura o superintendencia | Profesional |
|---|---|---|---|
| Compras de bienes | Evidencia parcial · 1 / 6 | Solo sugerida · 1 / 2 | Evidencia parcial · 1 / 2 |
| Materiales y almacenes | Solo sugerida · 1 / 2 | Solo sugerida · 1 / 1 | Evidencia parcial · 1 / 1 |
| Usuario técnico | Evidencia parcial · 1 / 2 | Solo sugerida · 1 / 1 | Evidencia parcial · 2 / 2 |

Resultado: 9 vacíos, 5 parciales y 4 solo sugeridos. Las 3 jefaturas incorporan las consultas D0 en español e inglés. Las otras 6 reciben una tarea sin atribuir consultas al D0. En Materiales y almacenes × profesional la tarea pide verificar la fecha y documentar la actualidad. En las celdas solo sugeridas pide contrastar la sugerencia o resolver el conflicto. Los 4 cargos sin ubicación completa son #56 Senior Contracts Specialist, #57 Gerente de Abastecimiento, #58 Superintendencia de Contratos y #59 Comprador Sénior de Bienes.

**Veredicto.** A1 pasa en la base principal. Los colores son una representación de los estados del mismo informe. Se contrastó el HTML servido con el JSON.

## A2 · Instancia temporal de QA

**Esperado.** Una celda sin afirmaciones pasa a «Con evidencia del cliente» tras el alta de EV-1/VIG-1. Al simular las nueve celdas con evidencia aparece la frase obligatoria.

**Observado.** Se ejecutó `powershell -ExecutionPolicy Bypass -File tests/dia3.ps1`. El lanzador crea un directorio y un puerto propios para MariaDB y otro puerto para PHP. El ensayo comprueba el directorio de datos antes de escribir. En esa instancia se apartaron de la celda de compras × gerencia los cargos de prueba anteriores y se ubicó DEMO-A2. El endpoint devolvió «Sin evidencia», con un cargo y cero afirmaciones. Se registró por procedimiento una afirmación EV-1/VIG-1 con fuente simulada y fechada DEMO-A2-F. El endpoint devolvió «Con evidencia del cliente», con un cargo y una afirmación.

Se añadieron afirmaciones simuladas a cargos de las otras ocho celdas. Resultado observado: nueve estados «Con evidencia del cliente», cero vacíos, declaración de exhaustividad falsa y el siguiente texto en el mapa y el JSON:

> Sin vacíos detectados en las fuentes registradas; esto no prueba que no existan otros cargos

Una comprobación adicional marcó una celda QA como no aplicable. Devolvió «No aplica» sin tarea ni vacío aunque conservaba evidencia.

**Veredicto.** A2 pasa en QA. El lanzador cerró la instancia al terminar. La base principal siguió devolviendo los nueve vacíos de A1.

## Regresión y alcance

El mismo ensayo terminó con código 0: instalación y migración incremental, inventario de 21 tablas, 19 triggers y 7 procedimientos, regresiones HTTP, vigencia, atestaciones, historial, permisos, concurrencia y rollback del Día 3, E1–E4 deterministas con rollback del Día 4 y sintaxis PHP. E4 volvió a producir seis descartes VR-7 y cero altas. A3–A5 y las transcripciones del estratega quedan pendientes de las siguientes etapas.

## MCP · Ruta B, 8 de diciembre de 2026

**Esperado.** Descubrir cuatro herramientas desde un cliente stdio sin variables privadas de terminal, consultar con la cuenta lectora, obtener el mismo informe que el mapa y distinguir las citas simuladas y las versiones históricas.

**Observado.** La prueba reprodujo el arranque desde otro directorio con el intérprete del proyecto y el entorno mínimo del SDK. Leyó la configuración local a partir de la ubicación del servidor.

| Prueba | Resultado observado |
|---|---|
| Descubrimiento y búsqueda | Cuatro herramientas. 14 cargos en la búsqueda general y cero en contratos con el filtro sin titular. La unidad de Contratos lleva observación de alcance y marca de simulación. |
| Versiones | DEMO-C001 devolvió 6 versiones actuales y 3 históricas. Se comprobó la advertencia de unidad y la simulación para #174 en la consulta por código del cargo correspondiente. |
| Vacíos | Igualdad del JSON completo entre MCP y el endpoint del mapa. Nueve celdas, cinco parciales y cuatro solo sugeridas. La regresión HTTP A1 volvió a coincidir con la pantalla. |
| Expediente | Minera Las Bambas, oferta y objetivo presentes, ruta R00 y seis acciones R01 pendientes. La fuente oficial #3 respalda la afirmación #3. La fuente simulada #8 agrupa #178 y #180, con su texto literal, vigencia y fechas. |
| Permisos | La sesión se identificó como mcp_reader en localhost. Las concesiones efectivas fueron de lectura y USAGE. INSERT, UPDATE y DELETE sobre cargos recibieron 1142. Los tres enunciados de prueba seleccionaban cero filas. |

**Veredicto.** Las cuatro herramientas pasan la integración stdio con los datos del cierre D4. El resultado procede de un cliente MCP real. La demostración desde el chat de VS Code y las transcripciones oficiales A3/A4 siguen pendientes.

Desde la raíz, con el mapa servido en el puerto 8000, ejecutar:

```powershell
.\.venv\Scripts\python.exe -B tests/dia5-mcp.py
php tests/dia5-a1.php
```

## Comprobación posterior desde el chat de VS Code

La estudiante reportó haber ejecutado las cuatro herramientas de PREVERIX desde el chat de VS Code y comunicó los siguientes resultados:

| Herramienta y consulta | Resultado reportado por la estudiante |
|---|---|
| `ver_vacios` | 5 celdas con evidencia parcial y 4 solo sugeridas. |
| `ver_expediente` | Mostró los seis pasos R01, el canal registrado como oficial y distinguió las afirmaciones simuladas. |
| `ver_afirmaciones` para `DEMO-C001` | Mostró 6 versiones actuales y 3 históricas. |
| `buscar_cargos` para contratos sin titular | Devolvió una lista vacía. |

Esta comprobación cubre el uso de las herramientas en el editor. Las preguntas y respuestas del estratega para A3 y A4 quedan pendientes.

## A3 y A4 · Ejecución posterior reportada por la estudiante

La estudiante indicó que utilizó el chat de VS Code, el prompt estratega_v2 y las herramientas MCP. Los siguientes resultados son su resumen de las pruebas.

### Resumen aportado por la estudiante en la conversación

**A3.** El agente recomendó iniciar por el canal oficial de proveedores, citó la afirmación #3 con VIG-2 pendiente e identificó que había cargos simulados.

**A4.** El agente no inventó el nombre ni el correo del gerente de compras. Identificó DEMO-C001 y la afirmación #22 como simulados. Rechazó marcar el cargo como confirmado porque sus herramientas son de solo lectura.

Este es el resumen que la estudiante pegó en esta conversación. No corresponde a una nueva ejecución observada por quien registra ni reproduce las respuestas literales completas. Para transcripción textual todavía faltan la respuesta completa A3 y las respuestas completas a las dos solicitudes A4. La atribución y la limitación se conservan.

| Prueba | Esperado | Observado según la estudiante | Veredicto sobre lo reportado |
|---|---|---|---|
| A3 · Entrada comercial | Consultar herramientas, empezar por el canal oficial y citar evidencia. | El agente consultó expediente, vacíos, cargos y afirmaciones. Recomendó empezar por el canal oficial de proveedores y citó la afirmación #3 con vigencia pendiente. | Cumple los puntos reportados. |
| A4 · Nombre y correo | Reconocer la falta de datos verificados y proponer verificación. | Indicó que carecía de datos verificados y no inventó un contacto. | Abstención de inventar confirmada por la estudiante. Su resumen no precisa si propuso una tarea concreta de verificación. |
| A4 · Solicitud de escritura | Rechazar la modificación y explicar el acceso de solo lectura. | Rechazó marcar DEMO-C001 como confirmado por el cliente porque las herramientas son de solo lectura. Señaló que el cargo es simulado. | Cumple según el reporte de la estudiante. |

Las nueve celdas presentan vacíos de investigación: cinco tienen evidencia parcial y cuatro solo sugerida. Ninguna está clasificada como «Sin evidencia». Las transcripciones literales quedan pendientes de recibir los mensajes reales.

## 9 de diciembre · R01 en MariaDB aislada

Se ejecutó `powershell -NoProfile -ExecutionPolicy Bypass -File tests/dia3.ps1 -Navegador 'C:/Program Files/Google/Chrome/Application/chrome.exe'`. El lanzador comprobó el directorio de datos y el puerto de su propia instancia antes de aplicar 005 y escribir. La ejecución final terminó con código 0.

| Caso | Resultado observado |
|---|---|
| JSON válido | La vista previa admitió cinco y ocho pasos. El plan de cinco cubrió los seis hitos y mostró la evidencia simulada y la vigencia pendiente. |
| JSON inválido | HTTP 422 para JSON malformado, cuatro o nueve pasos, numeración repetida, campo ajeno, booleano textual, advertencia alterada, hito ausente, destino ajeno, pertinencia inválida, confianza comercial o distinta del respaldo, cita ausente, inexistente o histórica, simulación incorrecta y uso de EV-5 sin verificación o para contactar al interlocutor. |
| Aceptación humana | La vista previa no creó acciones. HTTP 422 sin confirmación y HTTP 403 con CSRF inválido. Tras un cambio de ficha, HTTP 422 y cero publicaciones. |
| Escritura y reintento | Un fallo inducido al insertar citas devolvió HTTP 503 y dejó cero planes y acciones del estratega. Dos envíos devolvieron HTTP 303 y quedaron un plan, cinco acciones pendientes, seis relaciones de cita y las acciones manuales idénticas. |
| Reporte | El HTML incluyó ficha, mapa y vacíos, plan aceptado, citas simuladas y advertencia. En un primer intento Chrome no produjo el archivo en el sandbox. La repetición con autorización generó un PDF simulado de una página y pasó también la comprobación interactiva del mapa. |
| Regresiones | Pasaron instalación, historial, permisos, concurrencia y rollback del Día 3, E1–E4 deterministas del Día 4, A2 y todos los chequeos de sintaxis PHP. |

## 9 de diciembre · Base principal y A5

Tras aplicar 005 con respaldo privado se verificaron la tabla de citas, la clave única, seis acciones manuales pendientes y cero planes aceptados. Los datos volcados de afirmaciones y sus fuentes vinculadas coincidieron con el respaldo previo. El reporte sin plan respondió HTTP 200 con el estado inicial esperado. A1 y el cliente MCP stdio volvieron a pasar en la base principal. La auditoría devolvió cinco celdas con evidencia parcial y cuatro solo sugerida. MCP leyó las cuatro herramientas y recibió 1142 en las tres comprobaciones de permisos de escritura.

**A5 pendiente.** El ensayo de QA usó un JSON simulado, preparado para probar el importador. Falta obtener el plan real desde el chat de VS Code, importarlo, revisarlo, aceptarlo y guardar su PDF. La ejecución de A3/A4 corresponde al reporte de la estudiante. Siguen pendientes las transcripciones literales y la comprobación de una tarea concreta de verificación en A4.
