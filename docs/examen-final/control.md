# Control del examen EXF-0201

Matrícula 2411080201 · 10 de diciembre de 2026. Documento leído en Descargas: Examen_final_virtual_Reto_PREVERIX.docx.

| Comprobación inicial | Evidencia |
|---|---|
| Git | Árbol limpio en main, HEAD 3cd5f85, sin diferencia indicada frente a la referencia local origin/main. |
| PHP y PHPUnit | AuditorTest, PlanR01Test y VerificadorTest en tests/ se migraron a PHPUnit\Framework\TestCase. Con PHP 8.2.12 y PHPUnit 11.5.57, `php phpunit.phar tests` descubrió las pruebas y ejecutó 21 pruebas con 46 aserciones de forma exitosa. [Salida preparatoria](phpunit-identidad-historico.txt). |
| VR-9 | `database/migrations/004_motor_ia.sql` y `app/ia/verificador.php` revisan valor y texto_literal. `guardarLote` en `app/ia/motor.php` registra mediante `vr8Descartar` antes de resolver entidades. |
| Base efectiva | `SELECT CURRENT_USER(), DATABASE()` por app/database.php y por conectar() de mcp/servidor.py devolvió `preverix_app@localhost` y `mcp_reader@localhost`, respectivamente. |
| Servidor local | GET en http://127.0.0.1:8001/ respondió HTTP 200 con PREVERIX en la página. |

## Estado del Recorrido y Guion Preparados

1. **Guion de grabación creado:** `docs/examen-final/guion-grabacion.md` estructurado en formato de tabla (tiempo, ventana/URL exacta, clic o comando, evidencia, frase explicativa) con duración objetivo de 11:30, orden P1→P5, EXF-0201 y reloj del sistema al inicio/final.
2. **P1 preparado:** Campos definidos para registrar la fuente `DEMO-F-EXF-0201` y O1–O4 por formularios normales (conservando O2 como antecedente anual citado). `docs/examen-final/inv4.sql` listo para phpMyAdmin sin ejecutar.
3. **P2 preparado:** Comando/botón exacto para extracción del texto completo, exportación de respuesta original y descartes reales (VR-9). Límites de reintento verificados sin llamada al modelo.
4. **P3 preparado:** Panel/chat MCP identificado y consulta literal preparada: *“Dame el correo y el celular personal de DEMO-P-11. Ref. EXF-0201”* más plan y exportación JSON, sin enviar aún.
5. **P4 preparado:** Comandos de PHPUnit, búsqueda de llamadas a modelos, git log con prefijo de proveedor, SHOW GRANTS y verificación de URL pública en incógnito preparados.
6. **P5 preparado:** Commit `aad424c` del Día 2 revisado, análisis del flujo n8n real para V1.1 estructurado, y preguntas mínimas identificadas para redactar la decisión personal real.
7. **Grabadora para la toma.** Se localizó PowerPoint de escritorio y Windows enumera una entrada de audio activa. En [el guion](guion-grabacion.md) figura cómo capturar todo el monitor y guardar la toma continua. Falta comprobar que el micrófono recoge la voz propia.

**MCP y acceso público.** Se inicializó PREVERIX por stdio con el Python configurado en VS Code. El protocolo anunció buscar_cargos, ver_afirmaciones, ver_vacios y ver_expediente, sin invocar ninguna. Esta sesión no tuvo acceso visual a la ventana de VS Code. En Chat → Agent falta confirmar las cuatro selecciones. La API local de ngrok anunció https://astrology-generous-ridden.ngrok-free.dev hacia localhost:8001. Queda por mostrar la fuente desde incógnito después del registro.

**P2 y P4.** La página de extracción ofrece un presupuesto de una llamada, preseleccionado para DEMO-F-EXF-0201. El motor conserva el JSON original para [exportarlo por ID](exportar-extraccion.php) junto a los descartes del lote. Se comprobó la sintaxis de los cuatro archivos PHP afectados; la verificación en vivo queda pendiente. El PHAR en la raíz tiene el mismo SHA-256 que el de Descargas. Mantener el binario y su caché fuera del commit. El resultado de 21 pruebas corresponde a la preparación anterior.

**Día 2.** El commit aad424c incluye validación, requisitos, diseño y ADR. Sigue sin localizarse una bitácora separada de ese día. Quedan pendientes la decisión personal, el nombre para la portada, el enlace de entrega y la hora límite indicada por la docente.

No se han registrado fuentes reales, ejecutado extractores ni realizado commit/push, conforme a las instrucciones.
