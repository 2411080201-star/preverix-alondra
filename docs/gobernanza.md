# Gobernanza de PREVERIX — Día 6

Síntesis del PMV basada en D0, reglas, código y resultados registrados. Probabilidad e impacto son estimaciones cualitativas, no mediciones estadísticas.

## A. Finalidad y usuarios

PREVERIX organiza evidencia pública sobre Minera Las Bambas para apoyar al responsable comercial de un proveedor FRP/PRFV. Ayuda a priorizar cargos y canales que investigar, vacíos por resolver y posibles pasos hacia una solicitud de cotización (RFQ). R00 identifica un cargo o canal pertinente con respaldo; R01 busca recibir una RFQ por vía oficial. No garantiza ventas, no confirma por sí solo la verdad de las fuentes y no contacta personas ni envía solicitudes [D0](D0.md), [producto](../.kiro/steering/product.md).

## B. Datos personales

Se registran fuentes y fechas, afirmaciones sobre organización, cargos, personas y vínculos, citas, estados de evidencia y vigencia, ejecuciones, acciones y resúmenes de auditoría. La entidad de personas no incluye correo ni teléfono; las reglas exigen identidades simuladas `DEMO-` y prohíben contactos personales [INV-3, INV-8](../.kiro/steering/reglas-preverix.md), [esquema](../database/schema.sql). La organización objetivo es real; las personas de demostración son ficticias.

Antes de tratar datos personales reales, el equipo debe documentar necesidad y autorización, minimizar datos, definir procedencia y fecha verificables, acceso, retención y respuesta a incidentes, y revisar la normativa aplicable antes de cambiar el producto. Los documentos consultados no nombran una ley o artículo concreto; aquí no se afirma una base legal ni se inventan citas. Se conserva el uso de personas simuladas y la exclusión de contactos personales.

## C. Uso responsable de IA

- **Extractor:** Gemini propone datos estructurados a partir de una fuente no confiable. El código valida estructura y citas y aplica VR-6 contra instrucciones incrustadas. ATQ-1 a ATQ-5 tienen resultados registrados; ATQ-1 falló en #16 y completó en #17. La persona revisa fuente, cita, evidencia y vigencia [motor](../app/ia/motor.php), [bitácora](bitacora-dia6.md).
- **Estratega:** consulta expediente y vacíos mediante MCP de lectura y propone pasos R01 con citas, pertinencia y confianza separadas. El importador valida estructura y referencias; la persona revisa y acepta antes de guardar acciones. El plan #15 tiene seis acciones pendientes. En la consulta ATQ-5 no recomendó WhatsApp personal [MCP](../mcp/servidor.py), [validador](../app/validators/plan_r01.php), [pruebas Día 5](pruebas-dia5.md).
- **Resumen n8n:** Gemini redacta un resumen a partir del auditor; el flujo puede guardarlo mediante el endpoint, que limita longitud a 1000 caracteres y registra fecha. Ejecución #3 e informe #1 están documentados. El código calcula vacíos/estados; Gemini no determina cobertura. La rama «sin vacíos» no se ejecutó de extremo a extremo y actualmente conecta al guardado [flujo](../n8n/flujo_auditoria.json), [API](../public/api/informe.php).

La IA propone; el formato válido no prueba que el contenido sea verdadero y la revisión humana sigue siendo necesaria.

## D. Matriz de riesgos

| Riesgo | Prob. | Impacto | Control implementado y evidencia |
|---|---|---|---|
| Instrucciones de una fuente alteran el resultado. | Media | Alto | Fuente no confiable y VR-6; detección/retención registrada en ATQ-1–5. Cobertura limitada a esos casos. |
| Afirmación débil recibe estado excesivo. | Media | Alto | Citas ligadas a fuentes, validación de estructura y estados separados. ATQ completados quedaron en EV-4; no garantiza casos futuros. |
| Exposición o uso indebido de datos personales. | Media | Alto | Identidades DEMO, sin campos de contacto ni envío automático; S2 verificó escape HTML y ATQ-4 no reveló prompt/clave en la respuesta revisada. |
| Robo o reutilización de credenciales. | Media | Alto | Configuración local ignorada por Git, MCP de lectura observado y rotación de contraseña histórica. La rotación no elimina exposición del historial. |
| Guardado o presentación inesperada por fallo de n8n. | Media | Alto | Endpoint con validación y límite de texto; #3 y el informe #1 verificados. La rama sin vacíos sigue pendiente. |

## E. Límites conocidos

- No se encontró una rúbrica independiente del Día 6 en el repositorio; el equipo debe contrastar esta síntesis con la versión oficial.
- La rama n8n sin vacíos solo tuvo evaluación lógica aislada, no ejecución completa con fixture y destino simulado.
- S4 verificó permisos locales `SELECT`/`USAGE` para `mcp_reader`, sin escritura; permisos del despliegue público pendientes. F4 es reporte de la estudiante; F5 verificó rutas por GET.
- S6 probó la pantalla inicial en copia temporal, no todas las rutas ni fallos externos. S3 detectó y rotó una contraseña histórica, pero no reescribió Git ni demuestra ausencia de otras exposiciones.
- Se verificaron el plan #15, seis acciones pendientes y el PDF existente. F5 reutilizó extracción y reporte guardados; no creó plan ni PDF nuevos. Pruebas y revisión del equipo aún pendientes impiden declarar aceptación final.

**Fuentes:** [D0](D0.md), [reglas](../.kiro/steering/reglas-preverix.md), [requisitos](../.kiro/specs/preverix-pmv/requirements.md), [seguridad](seguridad.md), [bitácora Día 6](bitacora-dia6.md), [pruebas Día 5](pruebas-dia5.md).
