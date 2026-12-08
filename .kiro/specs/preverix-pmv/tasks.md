# PREVERIX · Plan preliminar de implementación

Plan de los Días 3 a 6 sujeto a las guías oficiales correspondientes. Los estados del Día 3 distinguen avance y evidencia pendiente; las casillas se marcan al cumplir todos los criterios. Los Días 4 a 6 permanecen pendientes. PHPUnit y Eris son opcionales.

## Día 3 · Base de evidencias y aplicación núcleo

- [ ] **D3.01** — Verificar XAMPP, PHP, MySQL/InnoDB, configurar PDO y separar presentación, controladores, validadores y repositorios.
  - Estado: Implementada y verificada parcialmente. La conexión y consultas PDO funcionan; resta probar el error de conexión y completar la separación prevista de capas.
  - Dependencias: Ninguna.
  - Requisitos: R-09, R-10. Invariantes: no aplica directamente.
  - Archivos o módulos previstos: config/, app/, public/.
  - Criterio de finalización: La aplicación local consulta MySQL mediante PDO parametrizado y muestra un error controlado ante una conexión inválida.
  - Evidencia esperada: Versiones del entorno y registro de conexión sin credenciales.

- [ ] **D3.02** — Construir las 19 tablas del diccionario con FK, estados, restricciones de identidad actual e índices de unicidad.
  - Estado: Implementada y parcialmente verificada. La instancia contiene 19 tablas y la semilla se utilizó. Faltan las pruebas registradas de unicidad concurrente y segundo expediente en una base aislada.
  - Dependencias: D3.01.
  - Requisitos: R-01, R-02, R-04, R-06, R-07, R-08, R-09, R-10, R-16, R-17. Invariantes: INV-1, INV-2, INV-3, INV-4, INV-5, INV-6, INV-8.
  - Archivos o módulos previstos: database/schema.sql.
  - Criterio de finalización: El esquema se crea en una base vacía; rechaza fuente inexistente, segunda versión actual y segundo expediente.
  - Evidencia esperada: Inventario SQL y resultados de intentos válidos e inválidos.

- [ ] **D3.03** — Diseñar la interfaz profesional y la navegación de las siete pantallas; desarrollar P-01 y P-02 con ficha, edición motivada e historial.
  - Estado: Parcialmente verificada. La ficha, edición e historial fueron comprobados. Quedan pruebas de rollback de historial y la navegación a las siete pantallas del diseño.
  - Dependencias: D3.01, D3.02.
  - Requisitos: R-09, R-10. Invariantes: no aplica directamente.
  - Archivos o módulos previstos: public/assets/, app/controllers/, historial_ficha.
  - Criterio de finalización: La ficha muestra alta, fecha de edición y valores anterior/nuevo. Sin motivo o tras fallo del historial se conserva la ficha anterior.
  - Evidencia esperada: Capturas del panel y consulta del historial.

- [ ] **D3.04** — Desarrollar P-03 para fuentes, afirmaciones, sus clasificaciones públicas, vigencia y atestación independiente.
  - Estado: Parcialmente verificada. V1 y V5 fueron comunicadas como superadas. Se registró por HTTP la fuente simulada #7 con fecha del dato NULL y se comprobó en P4. La reevaluación completa de vigencia sigue pendiente.
  - Dependencias: D3.02, D3.03.
  - Requisitos: R-01, R-04, R-05, R-06. Invariantes: INV-1, INV-4, INV-5.
  - Archivos o módulos previstos: EvidenciaController, validaciones_usuario, rechazos.
  - Criterio de finalización: Se rechazan fuentes inválidas; EV-5 permanece visible tras EV-7 y VIG-1 exige respaldo temporal justificado.
  - Evidencia esperada: Casos de aceptación y capturas de las etiquetas.

- [ ] **D3.05** — Implementar corrección transaccional e historial de versiones.
  - Estado: Parcialmente verificada. V4 fue comunicada como superada y se observó otra corrección. Faltan la prueba de concurrencia de dos sesiones y rollback provocado.
  - Dependencias: D3.04.
  - Requisitos: R-08. Invariantes: INV-6.
  - Archivos o módulos previstos: AfirmacionRepository, identidades_afirmacion.
  - Criterio de finalización: Dos correcciones sobre la misma versión dejan una nueva actual VIG-2, una histórica VIG-3 y un conflicto; el fallo intermedio revierte la operación.
  - Evidencia esperada: Registro de ambas sesiones y consulta de versiones.

- [ ] **D3.06** — Desarrollar P-04, altas separadas, directorio filtrable y mapa funcional con detalle de fuentes.
  - Estado: Parcialmente verificada. P2 y P3 consultan directorio y detalle, con vínculos opcionales. El mapa funcional y el alta de entidades siguen pendientes; las personas reales no están habilitadas en Día 3.
  - Dependencias: D3.04.
  - Requisitos: R-02, R-05, R-07, R-11, R-12. Invariantes: INV-2, INV-3, INV-5, INV-8.
  - Archivos o módulos previstos: DirectorioController, PersonaValidator, public/assets/js/.
  - Criterio de finalización: Se conservan título e idioma, funciona el filtro vacío y se admiten cargo y persona sin vínculo. La excepción de persona real se verifica con casos sintéticos de procedencia.
  - Evidencia esperada: Capturas de filtros, nodos y validaciones.

- [ ] **D3.07** — Inicializar las nueve celdas del D0 y registrar canales oficiales y cargos pertinentes para el hito R00.
  - Estado: Parcialmente implementada. Existen las nueve celdas y la fuente oficial del canal. La detección y registro automáticos del hito R00 aún no están implementados.
  - Dependencias: D3.03, D3.04, D3.06.
  - Requisitos: R-09, R-10, R-14. Invariantes: INV-1, INV-3.
  - Archivos o módulos previstos: celdas_matriz, afirmaciones, hitos, P-01/P-03.
  - Criterio de finalización: Existen nueve combinaciones únicas y tres prioridades críticas. Un canal respaldado con cero cargos registra R00 una sola vez con su fuente y versión.
  - Evidencia esperada: Matriz y caso reproducible de canal sin cargo.

- [ ] **D3.08** — Preparar datos de demostración permitidos y verificar los flujos básicos del núcleo.
  - Estado: Parcialmente verificada. Existe semilla y se comprobaron altas y correcciones. Falta comprobar el flujo de hitos y recopilar evidencias completas.
  - Dependencias: D3.05, D3.06, D3.07.
  - Requisitos: R-01, R-02, R-04, R-05, R-06, R-07, R-08, R-09, R-10, R-11, R-12. Invariantes: INV-1, INV-2, INV-3, INV-4, INV-5, INV-6, INV-8.
  - Archivos o módulos previstos: database/seeds/, tests/.
  - Criterio de finalización: Los casos sintéticos están identificados como demostración y permiten repetir altas, consultas, correcciones e hitos sin datos de contacto personales.
  - Evidencia esperada: Juego de demostración y registro de resultados observados.

- [ ] **D3.09** — Grabar el video del Día 3.
  - Estado: Pendiente. No consta video de hasta tres minutos ni su duración.
  - Dependencias: D3.08.
  - Requisitos: R-08, R-09, R-10, R-12. Invariantes: INV-3, INV-6.
  - Archivos o módulos previstos: Entrega audiovisual del Día 3.
  - Criterio de finalización: Duración máxima 3 minutos; muestra un expediente, su respaldo y el hito R00.
  - Evidencia esperada: Video y duración.

## Día 4 · Motor de inteligencia artificial

- [ ] **D4.01** — Configurar Gemini mediante variables de entorno y versionar las instrucciones y contratos.
  - Dependencias: D3.01.
  - Requisitos: R-03, R-13, R-14, R-16. Invariantes: INV-7.
  - Archivos o módulos previstos: config/, prompts/.
  - Criterio de finalización: Cada componente identifica la versión de su mandato y esquema; las claves quedan fuera de archivos versionados y de la interfaz.
  - Evidencia esperada: Inventario de plantillas y configuración con valores ocultos.

- [ ] **D4.02** — Implementar el registro de ejecuciones, la reserva atómica del presupuesto y los puntos de reanudación.
  - Dependencias: D3.02, D4.01.
  - Requisitos: R-03, R-13, R-15, R-16. Invariantes: INV-7.
  - Archivos o módulos previstos: EjecucionService, ejecuciones, registros_ejecucion.
  - Criterio de finalización: El límite queda fijo antes de enviar; cada intento consume saldo. Al agotarlo se conservan los resultados y la continuación enlaza el avance anterior.
  - Evidencia esperada: Contadores y secuencia de estados por id.

- [ ] **D4.03** — Desarrollar P-05 y el extractor Gemini con JSON, lista de campos permitidos, validación semántica y defensa contra instrucciones embebidas.
  - Dependencias: D3.04, D4.01, D4.02.
  - Requisitos: R-01, R-03, R-04, R-13. Invariantes: INV-1, INV-5, INV-7.
  - Archivos o módulos previstos: ExtractorIAService, GeminiClient, P-05.
  - Criterio de finalización: El texto se envía como dato. Solo se aceptan candidatos con respaldo, referencias y campos válidos; quedan motivos de los descartes.
  - Evidencia esperada: Ejemplos de entrada/salida y registros de rechazo.

- [ ] **D4.04** — Aplicar detección de duplicados, republicaciones y contradicciones a registros manuales y extraídos.
  - Dependencias: D3.04, D4.03.
  - Requisitos: R-01, R-04, R-13. Invariantes: INV-1, INV-5.
  - Archivos o módulos previstos: AfirmacionRepository, ExtractorIAService.
  - Criterio de finalización: Se descarta el duplicado exacto, se conserva la corroboración independiente y se marca el conflicto comparable EV-6 sin perder fuentes.
  - Evidencia esperada: Comparación de registros y fuentes antes/después.

- [ ] **D4.05** — Exponer las seis herramientas MCP Python del diseño con credenciales SELECT.
  - Dependencias: D3.06, D3.07.
  - Requisitos: R-11, R-14, R-16. Invariantes: INV-1, INV-3, INV-7.
  - Archivos o módulos previstos: mcp/server.py, mcp/tools/.
  - Criterio de finalización: El cliente MCP descubre y llama las seis herramientas; get_matriz distingue evaluadas y pendientes; parámetros inválidos son rechazados.
  - Evidencia esperada: Listado de herramientas y respuestas sintéticas.

- [ ] **D4.06** — Integrar y probar extractor, control de llamadas y lectura MCP.
  - Dependencias: D4.02, D4.03, D4.04, D4.05.
  - Requisitos: R-03, R-13, R-14, R-15. Invariantes: INV-1, INV-7.
  - Archivos o módulos previstos: tests/, P-05, mcp/.
  - Criterio de finalización: Cubrir JSON inválido con saldo 1 y 2, timeout y reanudación. Verificar como máximo un reintento, contador correcto y ausencia de duplicados.
  - Evidencia esperada: Bitácora de integración con entradas y resultados.

- [ ] **D4.07** — Grabar el video del Día 4.
  - Dependencias: D4.06.
  - Requisitos: R-03, R-13. Invariantes: INV-7.
  - Archivos o módulos previstos: Entrega audiovisual del Día 4.
  - Criterio de finalización: Duración máxima 3 minutos; muestra extracción, un rechazo registrado y una consulta MCP.
  - Evidencia esperada: Video y duración.

## Día 5 · Agentes y orquestación

- [ ] **D5.01** — Configurar n8n, el cliente MCP y los webhooks de persistencia PHP.
  - Dependencias: D4.02, D4.05.
  - Requisitos: R-14, R-15, R-16. Invariantes: INV-7.
  - Archivos o módulos previstos: workflows/, AuditorController, EstrategaController.
  - Criterio de finalización: Los flujos leen por MCP, reservan llamadas y escriben resultados únicamente mediante PHP.
  - Evidencia esperada: Exportaciones de flujos sin credenciales y trazas.

- [ ] **D5.02** — Implementar P-06 y el auditor de nueve celdas, vacíos y tareas correctivas.
  - Dependencias: D5.01, D3.07.
  - Requisitos: R-14, R-15. Invariantes: INV-1, INV-5.
  - Archivos o módulos previstos: workflows/auditor.json, AuditorService, celdas_matriz.
  - Criterio de finalización: Cada celda conserva conteo, cobertura y tarea si corresponde. Una interrupción conserva el avance y la reanudación procesa las pendientes.
  - Evidencia esperada: Matriz de ejecución parcial y matriz al reanudar.

- [ ] **D5.03** — Integrar el estratega y P-07 con entradas MCP y validar sus dos tipos de resultado.
  - Dependencias: D5.01, D5.02.
  - Requisitos: R-03, R-15, R-16. Invariantes: INV-5, INV-7.
  - Archivos o módulos previstos: workflows/estratega.json, EstrategaService, P-07.
  - Criterio de finalización: Cada acción respaldada cita versión y fuente y justifica pertinencia y confianza por separado. Ante indicios aislados devuelve investigación sin acciones; conserva celdas evaluadas.
  - Evidencia esperada: Respuestas de ambos casos y referencia al avance del auditor.

- [ ] **D5.04** — Registrar el plan publicado, el seguimiento manual de acciones y los hitos R00/R01.
  - Dependencias: D3.07, D5.03.
  - Requisitos: R-10, R-16. Invariantes: INV-1, INV-5.
  - Archivos o módulos previstos: acciones, ejecuciones, hitos, P-01/P-07.
  - Criterio de finalización: El id de ejecución identifica el plan publicado. Cambiar una acción no crea una RFQ; R01 exige respaldo oficial del hito real.
  - Evidencia esperada: Historial de la demostración con R01 pendiente cuando corresponda.

- [ ] **D5.05** — Generar el PDF del plan con las diez secciones y registrar cada intento.
  - Dependencias: D5.04.
  - Requisitos: R-05, R-16, R-17. Invariantes: INV-5, INV-8.
  - Archivos o módulos previstos: PDFService, reportes_pdf, P-07.
  - Criterio de finalización: Un plan publicado genera un enlace descargable y registra id, estado y fechas. Un fallo deja constancia; una salida solo de investigación no habilita PDF comercial.
  - Evidencia esperada: PDF sintético y registro de generación exitosa y fallida.

- [ ] **D5.06** — Comprobar el recorrido completo y grabar el video del Día 5.
  - Dependencias: D5.05.
  - Requisitos: R-09, R-10, R-13, R-14, R-15, R-16, R-17. Invariantes: INV-1, INV-5, INV-7.
  - Archivos o módulos previstos: tests/, entrega audiovisual del Día 5.
  - Criterio de finalización: El flujo ficha → evidencia → auditor → estratega → PDF conserva sus referencias; el video dura como máximo 3 minutos.
  - Evidencia esperada: Registro del recorrido y video con duración.

## Día 6 · Calidad y demostración

- [ ] **D6.01** — Verificar los seis componentes, los 17 requisitos y los ocho invariantes con su matriz de aceptación.
  - Dependencias: D5.06.
  - Requisitos: R-01, R-02, R-03, R-04, R-05, R-06, R-07, R-08, R-09, R-10, R-11, R-12, R-13, R-14, R-15, R-16, R-17. Invariantes: INV-1, INV-2, INV-3, INV-4, INV-5, INV-6, INV-7, INV-8.
  - Archivos o módulos previstos: tests/, docs/validacion.md.
  - Criterio de finalización: Cada criterio tiene resultado observado, evidencia y defecto cuando procede; se distingue pendiente de ejecutado.
  - Evidencia esperada: Matriz de aceptación trazable.

- [ ] **D6.02** — Verificar integridad, rollback y concurrencia con dos sesiones independientes.
  - Dependencias: D3.05, D5.05.
  - Requisitos: R-01, R-06, R-08, R-09, R-10, R-17. Invariantes: INV-1, INV-4, INV-6.
  - Archivos o módulos previstos: tests/, esquema MySQL.
  - Criterio de finalización: Repetir corrección simultánea, fallo al insertar la siguiente versión, doble alta y doble detección de hito; verificar restricciones e historial.
  - Evidencia esperada: Consultas y secuencia de operaciones reproducibles.

- [ ] **D6.03** — Evaluar seguridad, privacidad, contratos JSON, inyección y permisos MCP.
  - Dependencias: D4.06, D5.03.
  - Requisitos: R-02, R-03, R-04, R-05, R-07, R-13, R-14, R-16, R-17. Invariantes: INV-2, INV-3, INV-5, INV-7, INV-8.
  - Archivos o módulos previstos: mcp/, prompts/, tests/, PDFService.
  - Criterio de finalización: Comprobar rechazo de escritura con el usuario MCP, campos extra e instrucciones en fuentes y en datos MCP; revisar etiquetas y exclusión de datos personales en salidas.
  - Evidencia esperada: Casos sintéticos, resultados y permisos efectivos.

- [ ] **D6.04** — Simular fallos de servicios externos, comprobar cierres parciales y reanudación.
  - Dependencias: D4.06, D5.06.
  - Requisitos: R-03, R-13, R-14, R-15, R-16, R-17. Invariantes: INV-1, INV-7.
  - Archivos o módulos previstos: tests/, workflows/, registros_ejecucion.
  - Criterio de finalización: Cubrir timeout, JSON inválido, MCP indisponible y fallo PDF; se respetan presupuesto, trazabilidad y resultados previos.
  - Evidencia esperada: Bitácora de fallos y recuperación.

- [ ] **D6.05** — Corregir defectos observados y repetir los casos afectados.
  - Dependencias: D6.01, D6.02, D6.03, D6.04.
  - Requisitos: R-01, R-02, R-03, R-04, R-05, R-06, R-07, R-08, R-09, R-10, R-11, R-12, R-13, R-14, R-15, R-16, R-17. Invariantes: INV-1, INV-2, INV-3, INV-4, INV-5, INV-6, INV-7, INV-8.
  - Archivos o módulos previstos: Módulos afectados, tests/, docs/validacion.md.
  - Criterio de finalización: Cada defecto tiene reproducción, cambio y resultado de reevaluación, o queda registrado como abierto.
  - Evidencia esperada: Registro de defectos y reevaluaciones.

- [ ] **D6.06** — Revisar credenciales y preparar despliegue según la guía oficial del Día 6.
  - Dependencias: D6.05.
  - Requisitos: R-03, R-09, R-13, R-14, R-16, R-17. Invariantes: INV-7, INV-8.
  - Archivos o módulos previstos: Configuración, README.md, entrega de despliegue.
  - Criterio de finalización: Contrastar la guía recibida, verificar exclusión de secretos y acceso al entorno indicado; registrar las limitaciones que persistan.
  - Evidencia esperada: Lista de comprobación sin secretos y evidencia de despliegue autorizada.

- [ ] **D6.07** — Preparar acta de aceptación y video final.
  - Dependencias: D6.05, D6.06.
  - Requisitos: R-09, R-10, R-13, R-14, R-15, R-16, R-17. Invariantes: INV-1, INV-5, INV-6, INV-7, INV-8.
  - Archivos o módulos previstos: Acta académica y entrega audiovisual final.
  - Criterio de finalización: El acta identifica alcance, resultados, pendientes y decisión del responsable; el video final muestra el recorrido y dura como máximo 5 minutos.
  - Evidencia esperada: Acta revisada y video con duración.


### Verificación de alcance del Día 4 · 7 de diciembre de 2026

- [x] Contrato cerrado, biblioteca con plantilla v1 y rechazo comprobado de la plantilla vacía.
- [x] Migración incremental aplicada y registro repetible comprobado para DEMO-F-A/B/C.
- [x] Ocho reglas PHP ejercitadas con entradas controladas y MariaDB, incluyendo el único reintento de esquema, los descartes y cero altas al repetir A.
- [x] Pantalla P-05 y comprobación HTTP de carga y bloqueo previo a Gemini.
- [x] Dos herramientas MCP verificadas por el cliente stdio del SDK; permisos SELECT y error 1142 verificados.
- [ ] Prompt personal definitivo, credencial de Gemini y E1–E4 usando el proveedor.
- [ ] Capturas del chat de VS Code, veredicto E5 y video de cuatro minutos.

Las casillas D4.01–D4.07 del plan previo conservan sus criterios de cierre originales, incluidos controles más amplios de reanudación, contradicciones y seis herramientas MCP. Véanse los resultados concretos en docs/pruebas-dia4.md.
