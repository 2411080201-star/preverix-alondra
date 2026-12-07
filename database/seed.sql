-- PREVERIX · Semilla para base vacía con schema.sql previamente importado.
-- Consulta de las fuentes oficiales realizada el 2026-12-06.
-- Las fuentes y los registros DEMO son exclusivamente datos ficticios.
-- Los procedimientos hacen COMMIT propio. Detener la importación ante cualquier error.
USE preverix_db;
SET NAMES utf8mb4;

INSERT INTO organizaciones(id_organizacion,razon_social,nombre_comercial,dominio_oficial,alias_es,alias_en)
VALUES (1,'Minera Las Bambas S.A.','Las Bambas','lasbambas.com','Las Bambas','Las Bambas');

INSERT INTO fuentes(id_fuente,url_referencia,autor,seccion,fecha_consulta,fecha_dato,procedencia,es_publica,es_oficial_cliente,es_simulada,codigo_demo) VALUES
(1,'https://www.lasbambas.com/menu-footer-2-declaracion-de-privacidad-politica-de-privacidad','Las Bambas','II. Otorgamiento del consentimiento','2026-12-06',NULL,'Las Bambas',1,1,0,NULL),
(2,'https://www.lasbambas.com/seccion-acerca-de-las-bambas-nuestra-operacion','Las Bambas','Características operativas','2026-12-06',NULL,'Las Bambas',1,1,0,NULL),
(3,'https://www.lasbambas.com/index.php/proveedores-registro-de-proveedores','Las Bambas','Registro para Proveedores','2026-12-06',NULL,'Las Bambas',1,1,0,NULL),
(4,'demo://fuente/001','Equipo PREVERIX','Directorio ficticio','2026-12-06','2026-12-06','Demostración ficticia',0,0,1,'DEMO-F001'),
(5,'demo://fuente/002','Equipo PREVERIX','Funciones ficticias','2026-12-06',NULL,'Demostración ficticia',0,0,1,'DEMO-F002'),
(6,'demo://fuente/003','Equipo PREVERIX','Personas y vínculos ficticios','2026-12-06',NULL,'Demostración ficticia',0,0,1,'DEMO-F003');

INSERT INTO expedientes(id_expediente,cliente_objetivo,pais,sector,descripcion_oferta,areas_interes,ruta_activa,objetivo_r00,objetivo_r01,profundidad,modo,idiomas,formato_reporte)
VALUES(1,'Minera Las Bambas','Perú','minería','Rejillas, plataformas y tuberías FRP/PRFV','Logística, compras, abastecimiento, contratos, materiales y almacenes','R00','Identificar un cargo o canal pertinente respaldado por evidencia','Recibir la primera solicitud de cotización por vía oficial','estandar','desde_cero','Español e inglés','pdf');

INSERT INTO cargos(id_cargo,id_organizacion,titulo_original,idioma,traduccion_es,familia_funcional,nivel,es_simulado,codigo_demo,id_fuente_respaldo) VALUES
(1,1,'Gerencia de compras [SIMULADO]','es',NULL,'compras_bienes','gerencia',1,'DEMO-C001',4),
(2,1,'Jefatura de compras [SIMULADO]','es',NULL,'compras_bienes','jefatura_superintendencia',1,'DEMO-C002',4),
(3,1,'Profesional de compras [SIMULADO]','es',NULL,'compras_bienes','profesional',1,'DEMO-C003',4),
(4,1,'Materials Manager [SIMULATED]','en','Gerencia de materiales [SIMULADO]','materiales_almacenes','gerencia',1,'DEMO-C004',4),
(5,1,'Jefatura de almacenes [SIMULADO]','es',NULL,'materiales_almacenes','jefatura_superintendencia',1,'DEMO-C005',4),
(6,1,'Profesional de materiales [SIMULADO]','es',NULL,'materiales_almacenes','profesional',1,'DEMO-C006',4),
(7,1,'Maintenance Manager [SIMULATED]','en','Gerencia de mantenimiento [SIMULADO]','usuario_tecnico','gerencia',1,'DEMO-C007',4),
(8,1,'Jefatura de mantenimiento [SIMULADO]','es',NULL,'usuario_tecnico','jefatura_superintendencia',1,'DEMO-C008',4),
(9,1,'Profesional técnico [SIMULADO]','es',NULL,'usuario_tecnico','profesional',1,'DEMO-C009',4),
(10,1,'Profesional de planta [SIMULADO]','es',NULL,'usuario_tecnico','profesional',1,'DEMO-C010',4);

INSERT INTO personas(id_persona,id_demo,nombre,es_simulada) VALUES
(1,'DEMO-P001','Persona Simulada 001',1),
(2,'DEMO-P002','Persona Simulada 002',1),
(3,'DEMO-P003','Persona Simulada 003',1),
(4,'DEMO-P004','Persona Simulada 004',1),
(5,'DEMO-P005','Persona Simulada 005',1),
(6,'DEMO-P006','Persona Simulada 006',1),
(7,'DEMO-P007','Persona Simulada 007',1),
(8,'DEMO-P008','Persona Simulada 008',1);

INSERT INTO vinculos(id_vinculo,id_persona,id_organizacion,id_cargo,codigo_demo) VALUES
(1,1,1,1,'DEMO-V001'),
(2,2,1,2,'DEMO-V002'),
(3,3,1,3,'DEMO-V003'),
(4,4,1,4,'DEMO-V004'),
(5,5,1,5,'DEMO-V005'),
(6,6,1,6,'DEMO-V006'),
(7,7,1,NULL,'DEMO-V007'),
(8,8,1,NULL,'DEMO-V008');

-- Fuentes oficiales consultadas, sin fecha de publicación conocida.
CALL registrar_afirmacion('organizacion',1,NULL,NULL,NULL,NULL,'razon_social','Minera Las Bambas S.A.',1,'EV-1','VIG-2',NULL);
CALL registrar_afirmacion('organizacion',1,NULL,NULL,NULL,NULL,'produccion','Concentrados de cobre y molibdeno',2,'EV-1','VIG-2',NULL);
CALL registrar_afirmacion('organizacion',1,NULL,NULL,NULL,NULL,'canal_oficial','Registro para proveedores',3,'EV-1','VIG-2',NULL);

-- Los valores siguientes describen únicamente el escenario ficticio.
CALL registrar_afirmacion('cargo',NULL,NULL,1,NULL,NULL,'funcion_demo','Función ficticia para cargo DEMO-C001',4,'EV-2','VIG-1','Fecha ficticia de referencia para la demostración.');
CALL registrar_afirmacion('cargo',NULL,NULL,2,NULL,NULL,'funcion_demo','Función ficticia para cargo DEMO-C002',4,'EV-5','VIG-2',NULL);
CALL registrar_afirmacion('cargo',NULL,NULL,3,NULL,NULL,'funcion_demo','Función ficticia para cargo DEMO-C003',4,'EV-4','VIG-2',NULL);
CALL registrar_afirmacion('cargo',NULL,NULL,4,NULL,NULL,'funcion_demo','Función ficticia para cargo DEMO-C004',4,'EV-5','VIG-2',NULL);
CALL registrar_afirmacion('cargo',NULL,NULL,5,NULL,NULL,'funcion_demo','Función ficticia para cargo DEMO-C005',4,'EV-6','VIG-2',NULL);
CALL registrar_afirmacion('cargo',NULL,NULL,6,NULL,NULL,'funcion_demo','Función ficticia para cargo DEMO-C006',4,'EV-1','VIG-2',NULL);
CALL registrar_afirmacion('cargo',NULL,NULL,7,NULL,NULL,'funcion_demo','Función ficticia para cargo DEMO-C007',4,'EV-2','VIG-2',NULL);
CALL registrar_afirmacion('cargo',NULL,NULL,8,NULL,NULL,'funcion_demo','Función ficticia para cargo DEMO-C008',4,'EV-5','VIG-2',NULL);
CALL registrar_afirmacion('cargo',NULL,NULL,9,NULL,NULL,'funcion_demo','Función ficticia para cargo DEMO-C009',4,'EV-4','VIG-2',NULL);
CALL registrar_afirmacion('cargo',NULL,NULL,10,NULL,NULL,'funcion_demo','Función ficticia para cargo DEMO-C010',4,'EV-5','VIG-2',NULL);
CALL registrar_afirmacion('persona',NULL,NULL,NULL,1,NULL,'identidad_demo','Persona Simulada 001',6,'EV-5','VIG-2',NULL);
CALL registrar_afirmacion('persona',NULL,NULL,NULL,2,NULL,'identidad_demo','Persona Simulada 002',6,'EV-5','VIG-2',NULL);
CALL registrar_afirmacion('persona',NULL,NULL,NULL,3,NULL,'identidad_demo','Persona Simulada 003',6,'EV-5','VIG-2',NULL);
CALL registrar_afirmacion('persona',NULL,NULL,NULL,4,NULL,'identidad_demo','Persona Simulada 004',6,'EV-5','VIG-2',NULL);
CALL registrar_afirmacion('persona',NULL,NULL,NULL,5,NULL,'identidad_demo','Persona Simulada 005',6,'EV-5','VIG-2',NULL);
CALL registrar_afirmacion('persona',NULL,NULL,NULL,6,NULL,'identidad_demo','Persona Simulada 006',6,'EV-5','VIG-2',NULL);
CALL registrar_afirmacion('persona',NULL,NULL,NULL,7,NULL,'identidad_demo','Persona Simulada 007',6,'EV-5','VIG-2',NULL);
CALL registrar_afirmacion('persona',NULL,NULL,NULL,8,NULL,'identidad_demo','Persona Simulada 008',6,'EV-5','VIG-2',NULL);
CALL registrar_afirmacion('vinculo',NULL,NULL,NULL,NULL,1,'vinculo_demo','Vínculo ficticio DEMO-V001',6,'EV-5','VIG-2',NULL);
CALL registrar_afirmacion('vinculo',NULL,NULL,NULL,NULL,2,'vinculo_demo','Vínculo ficticio DEMO-V002',6,'EV-5','VIG-2',NULL);
CALL registrar_afirmacion('vinculo',NULL,NULL,NULL,NULL,3,'vinculo_demo','Vínculo ficticio DEMO-V003',6,'EV-5','VIG-2',NULL);
CALL registrar_afirmacion('vinculo',NULL,NULL,NULL,NULL,4,'vinculo_demo','Vínculo ficticio DEMO-V004',6,'EV-5','VIG-2',NULL);

-- Corregir una afirmación ficticia conserva la primera versión histórica.
SET @demo_version = (SELECT id_afirmacion FROM afirmaciones WHERE id_sujeto_cargo=2 AND atributo='funcion_demo' AND es_historico=0);
-- Tras la migración 002 toda corrección comienza en VIG-2 y sin justificación temporal.
CALL corregir_afirmacion(@demo_version,'Función ficticia revisada para cargo DEMO-C002',4,'EV-3','VIG-2',NULL,'Corrección del ejemplo ficticio para demostrar el historial.');
-- Corroboración ficticia independiente de la versión revisada.
INSERT INTO afirmacion_fuentes(id_afirmacion,id_fuente,rol)
SELECT id_afirmacion,5,'corroboracion' FROM afirmaciones WHERE id_sujeto_cargo=2 AND atributo='funcion_demo' AND es_historico=0;
SET @demo_validar = (SELECT id_afirmacion FROM afirmaciones WHERE id_sujeto_persona=1 AND atributo='identidad_demo' AND es_historico=0);
CALL validar_afirmacion(@demo_validar,'equipo-demostracion','Revisión del escenario ficticio');

INSERT INTO celdas_matriz(id_expediente,familia_funcional,nivel_jerarquico,aplicabilidad,prioridad,estado_investigacion,consulta_prevista_es,consulta_prevista_en) VALUES
(1,'compras_bienes','gerencia','si','media','no_iniciada',NULL,NULL),
(1,'compras_bienes','jefatura_superintendencia','si','alta','no_iniciada','"Las Bambas" jefatura compras bienes','"Las Bambas" head of goods procurement'),
(1,'compras_bienes','profesional','si','alta','no_iniciada',NULL,NULL),
(1,'materiales_almacenes','gerencia','si','baja','no_iniciada',NULL,NULL),
(1,'materiales_almacenes','jefatura_superintendencia','si','alta','no_iniciada','"Las Bambas" superintendencia materiales almacenes','"Las Bambas" materials warehouse superintendent'),
(1,'materiales_almacenes','profesional','si','media','no_iniciada',NULL,NULL),
(1,'usuario_tecnico','gerencia','si','baja','no_iniciada',NULL,NULL),
(1,'usuario_tecnico','jefatura_superintendencia','si','alta','no_iniciada','"Las Bambas" superintendencia mantenimiento planta','"Las Bambas" plant maintenance superintendent'),
(1,'usuario_tecnico','profesional','si','media','no_iniciada',NULL,NULL);

-- Tareas de preparación manual, sin asignación de contacto ni RFQ recibida.
INSERT INTO acciones(id_expediente,origen,paso,descripcion,responsable,canal,estado) VALUES
(1,'manual',1,'Revisar el registro oficial para proveedores','Responsable comercial','Portal oficial de proveedores','pendiente'),
(1,'manual',2,'Revisar las categorías aplicables a productos FRP/PRFV','Responsable comercial',NULL,'pendiente'),
(1,'manual',3,'Investigar el interlocutor mediante fuentes oficiales','Responsable comercial',NULL,'pendiente'),
(1,'manual',4,'Preparar la presentación de la oferta','Responsable comercial',NULL,'pendiente'),
(1,'manual',5,'Evaluar los requisitos y el avance de registro','Responsable comercial',NULL,'pendiente'),
(1,'manual',6,'Preparar el seguimiento de una eventual solicitud de cotización oficial','Responsable comercial',NULL,'pendiente');
