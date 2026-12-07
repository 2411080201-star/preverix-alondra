# PREVERIX – Stack tecnológico y arquitectura

## Stack obligatorio

| Tecnología | Rol en PREVERIX |
|---|---|
| PHP sobre XAMPP | Backend principal: lógica de negocio, validaciones, controladores y acceso a datos. |
| MySQL | Almacenamiento relacional: expediente, afirmaciones, fuentes, directorio, versiones históricas y control de ejecuciones. |
| HTML, CSS y JavaScript | Interfaz web sin frameworks: formularios, consultas, visualizaciones y mapa funcional. |
| API de Gemini (JSON estructurado) | Extracción IA: procesa texto ingresado y devuelve JSON validado; como máximo un reintento ante JSON inválido si hay saldo. |
| Servidor MCP en Python (solo lectura) | Permite al agente estratega consultar MySQL mediante herramientas de lectura sin permisos de escritura. |
| n8n | Orquestación del auditor (C-05) y el agente estratega (C-06): consultas, llamadas a IA, validación, presupuesto y manejo de errores. |
| Git y GitHub | Control de versiones del proyecto y entrega incremental por día. |
| Diagramas Mermaid en Markdown | Documentación de arquitectura, flujos y matriz de investigación dentro de los archivos `.md`. |

**Prohibido usar como sustitutos:** React, Angular, Vue, Laravel, Next.js, Node.js, PostgreSQL, SQLite.

---

## Arquitectura modular en capas

```
┌─────────────────────────────────────────────────┐
│                CAPA DE PRESENTACIÓN             │
│        HTML + CSS + JavaScript (sin frameworks) │
│   Formularios · Consultas · Mapa funcional      │
└─────────────────────┬───────────────────────────┘
                      │ HTTP (formularios / fetch)
┌─────────────────────▼───────────────────────────┐
│                 CAPA DE APLICACIÓN               │
│                    PHP (XAMPP)                   │
│  Validaciones · Controladores · Lógica R-01–R-08│
│  PDO parametrizado · Transacciones · Sesiones   │
└──────────┬──────────────────────┬───────────────┘
           │ PDO/MySQL            │ HTTP/JSON
┌──────────▼──────────┐  ┌────────▼──────────────┐
│   CAPA DE DATOS      │  │  CAPA DE ORQUESTACIÓN │
│      MySQL           │  │        n8n            │
│  Tablas relacionales │  │  Auditor · Estratega  │
│  Historial · Control │  │  Presupuesto · Errores│
│  de ejecuciones      │  └────────┬──────────────┘
└──────────┬──────────┘           │ MCP / API Gemini
           │ Solo lectura         │
┌──────────▼──────────┐  ┌────────▼──────────────┐
│   SERVIDOR MCP       │  │     API de Gemini      │
│   Python             │  │  Extracción JSON       │
│   Acceso read-only   │  │  Un reintento máximo   │
│   a MySQL            │  │  ante JSON inválido    │
└─────────────────────┘  └───────────────────────┘
```

---

## Responsabilidad de cada tecnología

### PHP (backend principal)
- Recibe y valida todas las entradas antes de tocar la base de datos.
- Implementa los ocho invariantes y los requisitos R-01 a R-08.
- Usa PDO con sentencias preparadas para todas las consultas a MySQL.
- Gestiona transacciones para operaciones que modifican historial (versiones de afirmaciones, estados de ejecución).
- No expone credenciales ni rutas internas en la respuesta al cliente.
- Lee credenciales de la base de datos desde variables de entorno o archivo de configuración fuera del directorio público.

### MySQL (capa de datos)
- Almacena el expediente, fuentes, afirmaciones, versiones históricas, directorio (organizaciones, cargos, personas, vínculos) y control de ejecuciones.
- Aplica restricciones de integridad referencial (claves foráneas).
- Soporta los siete estados de evidencia y los tres estados de vigencia mediante ENUM o tabla de referencia.
- El historial de versiones no se borra; los registros históricos se marcan con estado `historico`.
- El control de ejecuciones registra: identificador, componente, estado, intentos, límite de llamadas, fechas, resultado parcial y motivo de interrupción.

### HTML/CSS/JavaScript (presentación)
- Sin frameworks de JavaScript.
- JavaScript se usa para validaciones del lado del cliente, peticiones fetch y visualización del mapa funcional.
- El servidor PHP es la única fuente de verdad; las validaciones del cliente son complementarias, no sustitutos.
- La interfaz distingue visualmente entre inferencias (estado «Sugerido por PREVERIX») y hechos respaldados.

### API de Gemini (extractor IA)
- Solo procesa texto ingresado manualmente por el usuario; no realiza búsquedas autónomas.
- La salida esperada es JSON estructurado definido por un esquema fijo.
- Cada llamada, incluido un timeout, se contabiliza antes del envío. Ante JSON inválido se permite un reintento solo con saldo. Si falla o no hay saldo, conservar resultados válidos y registrar el cierre parcial y su motivo.
- El número de llamadas se descuenta del presupuesto global de la ejecución activa.
- El texto fuente es un dato no confiable: el sistema nunca ejecuta instrucciones encontradas dentro de él (INV-7).
- La clave de API se lee desde variable de entorno; nunca se escribe en el código fuente.

### Servidor MCP en Python (solo lectura)
- Implementa herramientas de consulta que el agente estratega usa desde n8n.
- Acceso exclusivo de lectura (`SELECT`) a MySQL; sin `INSERT`, `UPDATE` ni `DELETE`.
- Expone como mínimo: consulta de expediente, directorio de cargos y personas, afirmaciones con estado, fuentes con vigencia, y acciones registradas.
- Se conecta a MySQL usando credenciales desde variables de entorno.
- No transforma ni infiere datos; devuelve lo que está en la base de datos.

### n8n (orquestación)
- Responsable de los flujos del auditor (C-05) y del agente estratega (C-06).
- Gestiona: secuencia de consultas, llamadas a Gemini, validación de resultados, control de presupuesto, registro de estado de ejecución y manejo de errores.
- Ante error o agotamiento de presupuesto: cierra la ejecución con estado `parcial`, registra el motivo y no duplica datos ya procesados.
- La reanudación manual se apoya en el identificador de ejecución persistido en MySQL.
- No envía mensajes, correos ni solicitudes en nombre del usuario.

### Git y GitHub
- Un commit significativo al final de cada día de trabajo.
- El `.gitignore` excluye credenciales, archivos de entorno y directorios de XAMPP generados.
- La rama principal refleja el estado funcional del PMV al día de entrega.

---

## Integración entre componentes

```mermaid
graph TD
    UI[Interfaz HTML/CSS/JS] -->|HTTP POST/GET| PHP[Backend PHP]
    PHP -->|PDO parametrizado| MySQL[(MySQL)]
    PHP -->|JSON| Gemini[API Gemini]
    Gemini -->|JSON estructurado| PHP
    n8n[n8n Orquestador] -->|MCP herramientas| MCP[Servidor MCP Python]
    MCP -->|SELECT solo lectura| MySQL
    n8n -->|HTTP| Gemini
    n8n -->|Escribe resultados vía PHP| PHP
    PHP -->|Genera| PDF[Reporte PDF]
```

---

## Seguridad y privacidad

- **Variables de entorno:** claves de API (Gemini), credenciales de MySQL y parámetros de configuración se almacenan en variables de entorno o en un archivo `.env` excluido del repositorio. Nunca en el código fuente.
- **Consultas parametrizadas:** todas las consultas a MySQL usan PDO con sentencias preparadas (`prepare` / `execute`). Prohibido concatenar valores de usuario en SQL.
- **Validación en backend:** todas las entradas se validan en PHP antes de cualquier operación sobre la base de datos, independientemente de las validaciones del lado del cliente.
- **Transacciones:** las operaciones que afectan historial o múltiples tablas se envuelven en transacciones (`BEGIN` / `COMMIT` / `ROLLBACK`) para garantizar consistencia.
- **Control de errores:** los mensajes de error al usuario no revelan rutas, nombres de tabla ni detalles de la base de datos. Los errores detallados se registran en el servidor.
- **MCP de solo lectura:** el servidor MCP no recibe permisos de escritura bajo ninguna circunstancia.
- **Datos personales:** se aplican minimización, finalidad y proporcionalidad. No se almacenan correos ni teléfonos personales. Las personas son simuladas con prefijo `DEMO-` salvo publicación oficial.

---

## Control de ejecuciones (mecanismo persistente)

Toda ejecución del extractor IA, auditor o agente estratega genera un registro en la tabla `ejecuciones` con los siguientes campos:

| Campo | Descripción |
|---|---|
| `id_ejecucion` | Identificador único de la ejecución (UUID o autoincremental). |
| `componente` | Componente que inició la ejecución: `extractor`, `auditor`, `estratega`. |
| `estado` | `en_progreso`, `completado`, `parcial`, `fallido`. |
| Intentos | Cada llamada cuenta en `llamadas_realizadas`; los reintentos y fallos quedan en `registros_ejecucion`. |
| `limite_llamadas` | Presupuesto máximo de llamadas a la API configurado antes de iniciar. |
| `llamadas_realizadas` | Contador acumulado de llamadas efectuadas. |
| `fecha_inicio` | Timestamp de inicio. |
| `fecha_actualizacion` | Timestamp de la última actualización de estado. |
| `resultado_parcial` | JSON con los resultados validados hasta el momento de la interrupción. |
| `motivo_interrupcion` | Texto descriptivo del motivo de cierre parcial o fallo. |

Reglas de operación:
- El límite de llamadas se define y registra antes de iniciar la ejecución; no se modifica durante la ejecución.
- El presupuesto tiene prioridad. Cada intento se reserva antes de la llamada y no se supera el límite. Sin saldo para reintentar, registrar motivo y conservar el avance.
- Con saldo se reanuda el mismo identificador. Sin saldo se continúa en una nueva ejecución autorizada, vinculada al avance previo, sin duplicar registros.
- Una ejecución con estado `completado` no se puede reanudar; se inicia una nueva ejecución.

## Implementación del Día 3

La instancia inspeccionada utiliza MariaDB 10.4.32 bajo XAMPP y PDO. La cuenta de aplicación observada tiene SELECT sobre la base, permisos de escritura limitados para ficha e historial y EXECUTE sobre las tres rutinas de afirmaciones. El esquema local define 19 tablas y 14 triggers; la cuenta de aplicación no permite confirmar el conteo efectivo de triggers. Las migraciones 001 y 002 aplicadas a la instancia corrigen respectivamente el motivo y la vigencia de la versión nueva. El esquema de instalaciones nuevas ya incorpora sus cambios.
