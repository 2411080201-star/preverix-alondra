# PREVERIX – Estructura de archivos y convenciones

## Estructura obligatoria del Día 2

La entrega del Día 2 comprende los 13 archivos del siguiente árbol. `docs/D0.md` sirve como copia auxiliar de trabajo y `.kiro/specs/preverix-pmv/.config.kiro` contiene metadatos locales del editor. Ambos se conservan localmente y figuran en `.gitignore`. Las carpetas de implementación corresponden a los Días 3–6.

```
preverix-equipoN/
│
├── README.md                          # Presentación académica, arquitectura, estado y hoja de ruta
├── .gitignore                         # Excluye credenciales, .env, vendor/ y directorios XAMPP generados
│
├── .kiro/
│   ├── steering/
│   │   ├── product.md                 # Propósito, componentes PMV, alcance y criterios de éxito
│   │   ├── tech.md                    # Stack, arquitectura, integraciones y seguridad
│   │   ├── structure.md               # Este archivo: estructura y convenciones
│   │   └── reglas-preverix.md         # RN, INV, estados de evidencia, vigencia y regla de datos
│   └── specs/
│       └── preverix-pmv/
│           ├── requirements.md        # 17 requisitos R-01 a R-17 con criterios de aceptación
│           ├── design.md              # Diseño modular: esquema BD, contratos de módulos, flujos
│           └── tasks.md               # Lista de tareas de implementación por día
│
└── docs/
    ├── D0.pdf                         # Documento base oficial (no modificar)
    ├── validacion.md                  # Tabla de trazabilidad: INV → requisito → prueba
    └── adr/
        ├── ADR-001-integridad-evidencia.md   # Fuente obligatoria en PHP y MySQL
        └── ADR-002-historial-versionado.md   # Versionado transaccional y concurrencia
```

---

## Estructura de implementación (Días 3–6)

Estas carpetas se crearán durante la implementación. Se documentan aquí para fijar la organización antes de comenzar a codificar.

```
preverix-equipoN/
│
├── public/                            # Archivos accesibles desde el navegador
│   ├── index.php                      # Punto de entrada principal
│   ├── assets/
│   │   ├── css/                       # Hojas de estilo
│   │   └── js/                        # Scripts JavaScript sin frameworks
│   └── [paginas por modulo]/
│
├── app/                               # Lógica de aplicación PHP (no accesible directamente)
│   ├── controllers/                   # Controladores por módulo
│   ├── models/                        # Modelos de acceso a datos (PDO)
│   ├── validators/                    # Validaciones de entrada por entidad
│   └── services/                      # Servicios: extractor IA, generador PDF, exportador
│
├── config/                            # Configuración del sistema
│   ├── database.php                   # Parámetros de conexión leídos desde variables de entorno
│   └── app.php                        # Constantes de la aplicación (límites, estados, prefijos)
│
├── database/                          # Esquema y datos iniciales
│   ├── schema.sql                     # DDL completo: tablas, índices, restricciones
│   └── seeds/                         # Datos de prueba y registros DEMO-
│
├── mcp/                               # Servidor MCP Python (solo lectura)
│   ├── server.py                      # Punto de entrada del servidor MCP
│   ├── tools/                         # Herramientas de consulta expuestas al agente
│   └── requirements.txt               # Dependencias Python
│
├── prompts/                           # Plantillas de prompts para Gemini
│   ├── extractor.md                   # Prompt del extractor IA (C-04)
│   └── estratega.md                   # Prompt del agente estratega (C-06)
│
├── workflows/                         # Definiciones de flujos n8n
│   ├── auditor.json                   # Flujo del auditor (C-05)
│   └── estratega.json                 # Flujo del agente estratega (C-06)
│
└── tests/                             # Pruebas funcionales manuales por requisito
    ├── R-01-afirmacion-sin-fuente.md
    ├── R-02-cargo-separado-de-persona.md
    ├── R-03-prompt-injection.md
    ├── R-04-estados-de-evidencia.md
    ├── R-05-inferencia-vs-hecho.md
    ├── R-06-vigencia-fuente.md
    ├── R-07-persona-simulada.md
    └── R-08-versionado-afirmacion.md
```

---

## Convenciones de nomenclatura

### Archivos y carpetas

| Ámbito | Convención | Ejemplo |
|---|---|---|
| Archivos PHP | `snake_case.php` | `base_evidencias.php` |
| Archivos JS | `snake_case.js` | `mapa_funcional.js` |
| Archivos CSS | `snake_case.css` | `estilos_directorio.css` |
| Archivos Markdown | `kebab-case.md` | `ADR-001-integridad-evidencia.md` |
| Carpetas | `snake_case` | `app/controllers/` |
| Archivos de prompt | `kebab-case.md` | `extractor.md` |
| Archivos de workflow n8n | `kebab-case.json` | `auditor.json` |

### Clases PHP

| Tipo | Convención | Ejemplo |
|---|---|---|
| Controladores | `PascalCase` + sufijo `Controller` | `BaseEvidenciasController` |
| Modelos | `PascalCase` + sufijo `Model` | `AfirmacionModel` |
| Validadores | `PascalCase` + sufijo `Validator` | `FuenteValidator` |
| Servicios | `PascalCase` + sufijo `Service` | `ExtractorIAService` |

### Funciones PHP

| Tipo | Convención | Ejemplo |
|---|---|---|
| Funciones y métodos | `camelCase` | `registrarAfirmacion()` |
| Funciones privadas | `camelCase` con prefijo descriptivo | `validarEstadoEvidencia()` |

### Tablas MySQL

| Ámbito | Convención | Ejemplo |
|---|---|---|
| Nombre de tabla | `snake_case`, plural | `afirmaciones`, `fuentes`, `cargos` |
| Clave primaria | `id_` + nombre de tabla en singular | `id_afirmacion`, `id_fuente` |
| Clave foránea | `id_` + tabla referenciada en singular | `id_fuente`, `id_cargo` |
| Campos de estado | `estado_` + dominio | `estado_evidencia`, `estado_vigencia` |
| Campos de fecha | `fecha_` + descripción | `fecha_consulta`, `fecha_dato`, `fecha_inicio` |
| Campos de texto libre | nombre descriptivo en `snake_case` | `titulo_original`, `traduccion_es` |
| Campos booleanos | prefijo `es_` o `tiene_` | `es_actual`, `es_historico` |

### Identificadores de entidades

| Entidad | Prefijo | Ejemplo |
|---|---|---|
| Persona simulada | `DEMO-` | `DEMO-001`, `DEMO-JC` |
| Ejecución | Clave numérica `id_ejecucion`; para un plan publicado se usa esta misma clave como `id_plan_r01` | `203` (ejemplo sintético) |
| Versión de afirmación | Campo `version` entero autoincremental por `id_afirmacion` raíz | `1`, `2`, `3` |

### Estados (valores controlados)

Los valores de los campos `estado_evidencia` y `estado_vigencia` se definen como constantes en `config/app.php` y se corresponden exactamente con los enumerados en `reglas-preverix.md`. No se aceptan valores distintos a los definidos.

---

## Convenciones de commits Git

```
dia-N: descripción breve en español
```

Ejemplos:
- `dia-1: agrego estructura base y steering`
- `dia-2: completo requirements, design y tasks`
- `dia-3: implemento esquema BD y modulo ficha`

Un commit significativo por día como mínimo. Los commits intermedios pueden tener mensajes descriptivos libres.

---

## Contenido mínimo de los ADR

Ambos registros contienen contexto, decisión, alternativas descartadas y consecuencias. Describen el diseño aprobado y las pruebas previstas.

- [ADR-001 · Integridad de evidencias](../../docs/adr/ADR-001-integridad-evidencia.md) documenta la validación de la fuente en PHP y su integridad referencial en MySQL para R-01 e INV-1.
- [ADR-002 · Historial versionado](../../docs/adr/ADR-002-historial-versionado.md) documenta la identidad estable, el bloqueo y la unicidad por versión para R-08, INV-6 y D-03 del D0.

---

## Contenido mínimo de README.md

Presentación académica, descripción del PMV en cinco líneas, caso, seis componentes, arquitectura, stack, estado real, hoja de ruta, enlaces a la documentación, asistencia de IA, seguridad, privacidad y exclusiones. Las instrucciones de instalación y arranque se incorporarán cuando existan los módulos correspondientes.

---

## Contenido mínimo de .gitignore

Las [reglas de exclusión](../../.gitignore) cubren archivos de entorno, credenciales y claves privadas, dependencias, cachés, temporales, configuración privada de editores, reportes generados y auxiliares locales. La excepción para `.env.example` se reserva a plantillas revisadas que solo contengan marcadores sin secretos.

## Archivos presentes del Día 3

La implementación disponible está en `app/database.php`, `app/config.example.php`, `public/index.php`, `public/directorio.php`, `public/detalle.php`, `public/afirmacion.php` y `public/assets/`. El esquema y la semilla están en `database/schema.sql` y `database/seed.sql`; las migraciones incrementales están en `database/migrations/`. `docs/bitacora-dia3.md` registra avances y pruebas. La estructura de implementación descrita arriba sigue siendo una propuesta de organización, no evidencia de que todas sus carpetas existan.
