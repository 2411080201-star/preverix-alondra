-- PREVERIX · MariaDB 10.4.32 · Ejecutar solamente en una instancia preparada.
-- No importar en una base con tablas existentes.
CREATE DATABASE IF NOT EXISTS preverix_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE preverix_db;
-- Modo estricto también para las rutinas almacenadas.
SET SESSION sql_mode = CONCAT_WS(',', NULLIF(@@SESSION.sql_mode,''), 'STRICT_ALL_TABLES');

CREATE TABLE organizaciones (
 id_organizacion INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 razon_social VARCHAR(255) NOT NULL,
 nombre_comercial VARCHAR(255), dominio_oficial VARCHAR(255),
 alias_es VARCHAR(100), alias_en VARCHAR(100),
 CHECK (CHAR_LENGTH(TRIM(razon_social)) > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE fuentes (
 id_fuente INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 url_referencia TEXT NOT NULL, autor VARCHAR(255), seccion VARCHAR(255),
 fecha_consulta DATE NOT NULL, fecha_dato DATE,
 id_origen_publicacion INT UNSIGNED,
 procedencia VARCHAR(255) NOT NULL,
 es_publica BOOLEAN NOT NULL DEFAULT 0,
 es_oficial_cliente BOOLEAN NOT NULL DEFAULT 0,
 es_simulada BOOLEAN NOT NULL DEFAULT 0,
 codigo_demo VARCHAR(40) UNIQUE,
 CONSTRAINT fk_fuente_origen FOREIGN KEY (id_origen_publicacion) REFERENCES fuentes(id_fuente) ON DELETE RESTRICT,
 CHECK (es_publica IN (0,1) AND es_oficial_cliente IN (0,1) AND es_simulada IN (0,1)),
 CHECK ((es_simulada=1 AND codigo_demo IS NOT NULL AND BINARY codigo_demo LIKE BINARY 'DEMO-%' AND CHAR_LENGTH(TRIM(codigo_demo))>5 AND es_oficial_cliente=0) OR (es_simulada=0 AND codigo_demo IS NULL)),
 CHECK (CHAR_LENGTH(TRIM(url_referencia))>0),
 CHECK (es_oficial_cliente=0 OR (es_publica=1 AND es_simulada=0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE expedientes (
 id_expediente INT UNSIGNED PRIMARY KEY,
 cliente_objetivo VARCHAR(255) NOT NULL, pais VARCHAR(100) NOT NULL, sector VARCHAR(100) NOT NULL,
 descripcion_oferta TEXT NOT NULL, areas_interes TEXT,
 ruta_activa ENUM('R00','R01') NOT NULL DEFAULT 'R00',
 objetivo_r00 TEXT NOT NULL, objetivo_r01 TEXT NOT NULL,
 profundidad ENUM('estandar') NOT NULL DEFAULT 'estandar',
 modo ENUM('desde_cero') NOT NULL DEFAULT 'desde_cero',
 idiomas TEXT, formato_reporte ENUM('pdf') NOT NULL DEFAULT 'pdf',
 timestamp_creacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 timestamp_r00_alcanzado TIMESTAMP NULL, timestamp_r01_alcanzado TIMESTAMP NULL,
 fecha_modificacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CHECK(id_expediente=1),
 CHECK (CHAR_LENGTH(TRIM(cliente_objetivo))>0 AND CHAR_LENGTH(TRIM(pais))>0 AND CHAR_LENGTH(TRIM(descripcion_oferta))>0 AND CHAR_LENGTH(TRIM(objetivo_r00))>0 AND CHAR_LENGTH(TRIM(objetivo_r01))>0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE identidades_afirmacion (
 id_identidad INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE sedes (
 id_sede INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 id_organizacion INT UNSIGNED NOT NULL, denominacion VARCHAR(255) NOT NULL,
 id_fuente_respaldo INT UNSIGNED NOT NULL,
 es_simulada BOOLEAN NOT NULL DEFAULT 0, codigo_demo VARCHAR(40) UNIQUE,
 CONSTRAINT fk_sede_organizacion FOREIGN KEY (id_organizacion) REFERENCES organizaciones(id_organizacion) ON DELETE RESTRICT,
 CONSTRAINT fk_sede_fuente FOREIGN KEY (id_fuente_respaldo) REFERENCES fuentes(id_fuente) ON DELETE RESTRICT,
 CHECK (CHAR_LENGTH(TRIM(denominacion))>0),
 CHECK ((es_simulada=1 AND codigo_demo IS NOT NULL AND BINARY codigo_demo LIKE BINARY 'DEMO-%' AND CHAR_LENGTH(TRIM(codigo_demo))>5) OR (es_simulada=0 AND codigo_demo IS NULL))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE cargos (
 id_cargo INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, id_organizacion INT UNSIGNED NOT NULL,
 titulo_original VARCHAR(255) NOT NULL, idioma VARCHAR(20) NOT NULL, traduccion_es VARCHAR(255),
 familia_funcional ENUM('compras_bienes','materiales_almacenes','usuario_tecnico'),
 nivel ENUM('gerencia','jefatura_superintendencia','profesional'),
 estado_vigencia ENUM('VIG-1','VIG-2','VIG-3') NOT NULL DEFAULT 'VIG-2',
 es_simulado BOOLEAN NOT NULL DEFAULT 1, codigo_demo VARCHAR(40) UNIQUE,
 id_fuente_respaldo INT UNSIGNED,
 UNIQUE KEY uq_cargo_organizacion (id_cargo,id_organizacion),
 CONSTRAINT fk_cargo_organizacion FOREIGN KEY (id_organizacion) REFERENCES organizaciones(id_organizacion) ON DELETE RESTRICT,
 CONSTRAINT fk_cargo_fuente FOREIGN KEY (id_fuente_respaldo) REFERENCES fuentes(id_fuente) ON DELETE RESTRICT,
 CHECK (CHAR_LENGTH(TRIM(titulo_original))>0 AND CHAR_LENGTH(TRIM(idioma))>0),
 CHECK ((es_simulado=1 AND codigo_demo IS NOT NULL AND BINARY codigo_demo LIKE BINARY 'DEMO-%' AND CHAR_LENGTH(TRIM(codigo_demo))>5) OR (es_simulado=0 AND codigo_demo IS NULL AND id_fuente_respaldo IS NOT NULL))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE personas (
 id_persona INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 id_demo VARCHAR(40) NOT NULL UNIQUE, nombre VARCHAR(50) NOT NULL,
 es_simulada BOOLEAN NOT NULL DEFAULT 1,
 CHECK (es_simulada=1 AND BINARY id_demo LIKE BINARY 'DEMO-%' AND CHAR_LENGTH(TRIM(id_demo))>5),
 CHECK (BINARY nombre REGEXP BINARY '^Persona Simulada [0-9][0-9][0-9]$')
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE vinculos (
 id_vinculo INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 id_persona INT UNSIGNED NOT NULL, id_organizacion INT UNSIGNED NOT NULL,
 id_cargo INT UNSIGNED, fecha_inicio DATE, fecha_fin DATE,
 codigo_demo VARCHAR(40) NOT NULL UNIQUE,
 CONSTRAINT fk_vinculo_persona FOREIGN KEY (id_persona) REFERENCES personas(id_persona) ON DELETE RESTRICT,
 CONSTRAINT fk_vinculo_organizacion FOREIGN KEY (id_organizacion) REFERENCES organizaciones(id_organizacion) ON DELETE RESTRICT,
 CONSTRAINT fk_vinculo_cargo FOREIGN KEY (id_cargo,id_organizacion) REFERENCES cargos(id_cargo,id_organizacion) ON DELETE RESTRICT,
 CHECK (BINARY codigo_demo LIKE BINARY 'DEMO-%' AND CHAR_LENGTH(TRIM(codigo_demo))>5),
 CHECK (fecha_fin IS NULL OR fecha_inicio IS NULL OR fecha_fin>=fecha_inicio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE celdas_matriz (
 id_celda INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, id_expediente INT UNSIGNED NOT NULL,
 familia_funcional ENUM('compras_bienes','materiales_almacenes','usuario_tecnico') NOT NULL,
 nivel_jerarquico ENUM('gerencia','jefatura_superintendencia','profesional') NOT NULL,
 aplicabilidad ENUM('si','no','pendiente') NOT NULL DEFAULT 'pendiente',
 prioridad ENUM('alta','media','baja'),
 estado_investigacion ENUM('no_iniciada','en_progreso','cubierta','vacia') NOT NULL DEFAULT 'no_iniciada',
 consulta_prevista_es TEXT, consulta_prevista_en TEXT,
 UNIQUE KEY uq_celda (id_expediente,familia_funcional,nivel_jerarquico),
 CONSTRAINT fk_celda_expediente FOREIGN KEY (id_expediente) REFERENCES expedientes(id_expediente) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE ejecuciones (
 id_ejecucion INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 componente ENUM('extractor','auditor','estratega') NOT NULL,
 estado ENUM('en_progreso','completado','parcial','fallido') NOT NULL DEFAULT 'en_progreso',
 limite_llamadas INT UNSIGNED NOT NULL, llamadas_realizadas INT UNSIGNED NOT NULL DEFAULT 0,
 fecha_inicio TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 fecha_actualizacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 resultado_parcial JSON, motivo_interrupcion TEXT, id_ejecucion_previa INT UNSIGNED,
 fecha_publicacion_plan TIMESTAMP NULL,
 CONSTRAINT fk_ejecucion_previa FOREIGN KEY (id_ejecucion_previa) REFERENCES ejecuciones(id_ejecucion) ON DELETE RESTRICT,
 CHECK (limite_llamadas>0 AND llamadas_realizadas<=limite_llamadas)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE afirmaciones (
 id_afirmacion INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 id_afirmacion_raiz INT UNSIGNED NOT NULL, version INT UNSIGNED NOT NULL,
 sujeto_tipo ENUM('organizacion','sede','cargo','persona','vinculo') NOT NULL,
 id_sujeto_organizacion INT UNSIGNED, id_sujeto_sede INT UNSIGNED,
 id_sujeto_cargo INT UNSIGNED, id_sujeto_persona INT UNSIGNED, id_sujeto_vinculo INT UNSIGNED,
 atributo VARCHAR(100) NOT NULL, valor TEXT NOT NULL,
 id_fuente_principal INT UNSIGNED NOT NULL,
 estado_evidencia ENUM('EV-1','EV-2','EV-3','EV-4','EV-5','EV-6','EV-7') NOT NULL,
 estado_evidencia_original ENUM('EV-1','EV-2','EV-3','EV-4','EV-5','EV-6') NOT NULL,
 estado_vigencia ENUM('VIG-1','VIG-2','VIG-3') NOT NULL DEFAULT 'VIG-2',
 justificacion_temporal TEXT, justificacion_pertinencia TEXT,
 motivo_correccion VARCHAR(500) NULL,
 es_historico BOOLEAN NOT NULL DEFAULT 0,
 identidad_actual INT UNSIGNED AS (CASE WHEN es_historico=0 THEN id_afirmacion_raiz ELSE NULL END) PERSISTENT,
 timestamp_creacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 timestamp_modificacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY uq_afirmacion_version (id_afirmacion_raiz,version),
 UNIQUE KEY uq_afirmacion_actual (identidad_actual),
 CONSTRAINT fk_afirmacion_identidad FOREIGN KEY (id_afirmacion_raiz) REFERENCES identidades_afirmacion(id_identidad) ON DELETE RESTRICT,
 CONSTRAINT fk_afirmacion_organizacion FOREIGN KEY (id_sujeto_organizacion) REFERENCES organizaciones(id_organizacion) ON DELETE RESTRICT,
 CONSTRAINT fk_afirmacion_sede FOREIGN KEY (id_sujeto_sede) REFERENCES sedes(id_sede) ON DELETE RESTRICT,
 CONSTRAINT fk_afirmacion_cargo FOREIGN KEY (id_sujeto_cargo) REFERENCES cargos(id_cargo) ON DELETE RESTRICT,
 CONSTRAINT fk_afirmacion_persona FOREIGN KEY (id_sujeto_persona) REFERENCES personas(id_persona) ON DELETE RESTRICT,
 CONSTRAINT fk_afirmacion_vinculo FOREIGN KEY (id_sujeto_vinculo) REFERENCES vinculos(id_vinculo) ON DELETE RESTRICT,
 CONSTRAINT fk_afirmacion_fuente FOREIGN KEY (id_fuente_principal) REFERENCES fuentes(id_fuente) ON DELETE RESTRICT,
 CHECK (version>0),
 CHECK (CHAR_LENGTH(TRIM(atributo))>0 AND CHAR_LENGTH(TRIM(valor))>0),
 CHECK (estado_evidencia_original IN ('EV-1','EV-2','EV-3','EV-4','EV-5','EV-6')),
 CHECK (estado_evidencia IN ('EV-1','EV-2','EV-3','EV-4','EV-5','EV-6','EV-7')),
 CHECK ((id_sujeto_organizacion IS NOT NULL)+(id_sujeto_sede IS NOT NULL)+(id_sujeto_cargo IS NOT NULL)+(id_sujeto_persona IS NOT NULL)+(id_sujeto_vinculo IS NOT NULL)=1),
 CHECK ((sujeto_tipo='organizacion' AND id_sujeto_organizacion IS NOT NULL) OR (sujeto_tipo='sede' AND id_sujeto_sede IS NOT NULL) OR (sujeto_tipo='cargo' AND id_sujeto_cargo IS NOT NULL) OR (sujeto_tipo='persona' AND id_sujeto_persona IS NOT NULL) OR (sujeto_tipo='vinculo' AND id_sujeto_vinculo IS NOT NULL)),
 CHECK ((es_historico=1 AND estado_vigencia='VIG-3') OR (es_historico=0 AND estado_vigencia IN ('VIG-1','VIG-2'))),
 CHECK (estado_evidencia='EV-7' OR estado_evidencia=estado_evidencia_original),
 CHECK (estado_vigencia<>'VIG-1' OR (justificacion_temporal IS NOT NULL AND CHAR_LENGTH(TRIM(justificacion_temporal))>0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE afirmacion_fuentes (
 id_afirmacion INT UNSIGNED NOT NULL, id_fuente INT UNSIGNED NOT NULL,
 rol ENUM('principal','corroboracion','conflicto') NOT NULL,
 timestamp_vinculo TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 PRIMARY KEY (id_afirmacion,id_fuente),
 CONSTRAINT fk_af_fuentes_afirmacion FOREIGN KEY (id_afirmacion) REFERENCES afirmaciones(id_afirmacion) ON DELETE RESTRICT,
 CONSTRAINT fk_af_fuentes_fuente FOREIGN KEY (id_fuente) REFERENCES fuentes(id_fuente) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE validaciones_usuario (
 id_validacion INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 id_afirmacion INT UNSIGNED NOT NULL, timestamp_validacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 motivo TEXT NOT NULL, usuario_id VARCHAR(100) NOT NULL,
 estado_vigencia_resultante ENUM('VIG-1','VIG-2') NOT NULL,
 CONSTRAINT fk_validacion_afirmacion FOREIGN KEY (id_afirmacion) REFERENCES afirmaciones(id_afirmacion) ON DELETE RESTRICT,
 CHECK (CHAR_LENGTH(TRIM(motivo))>0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE acciones (
 id_accion INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 id_expediente INT UNSIGNED NOT NULL, id_ejecucion INT UNSIGNED,
 origen ENUM('manual','estratega') NOT NULL, paso INT UNSIGNED NOT NULL,
 descripcion TEXT NOT NULL, responsable TEXT, fecha_prevista DATE, canal TEXT,
 estado ENUM('pendiente','en_gestion','completado','bloqueado','no_requerido') NOT NULL DEFAULT 'pendiente',
 pertinencia ENUM('alta','media','baja'), justificacion_pertinencia TEXT,
 confianza ENUM('alta','media','baja'), justificacion_confianza TEXT,
 id_fuente_referencia INT UNSIGNED, id_afirmacion_respaldo INT UNSIGNED,
 CONSTRAINT fk_accion_expediente FOREIGN KEY (id_expediente) REFERENCES expedientes(id_expediente) ON DELETE RESTRICT,
 CONSTRAINT fk_accion_ejecucion FOREIGN KEY (id_ejecucion) REFERENCES ejecuciones(id_ejecucion) ON DELETE RESTRICT,
 CONSTRAINT fk_accion_fuente FOREIGN KEY (id_fuente_referencia) REFERENCES fuentes(id_fuente) ON DELETE RESTRICT,
 CONSTRAINT fk_accion_afirmacion FOREIGN KEY (id_afirmacion_respaldo) REFERENCES afirmaciones(id_afirmacion) ON DELETE RESTRICT,
 CHECK ((origen='manual' AND id_ejecucion IS NULL) OR (origen='estratega' AND id_ejecucion IS NOT NULL)),
 CHECK ((id_fuente_referencia IS NULL AND id_afirmacion_respaldo IS NULL) OR (id_fuente_referencia IS NOT NULL AND id_afirmacion_respaldo IS NOT NULL))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE registros_ejecucion (
 id_registro INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, id_ejecucion INT UNSIGNED NOT NULL,
 tipo VARCHAR(60) NOT NULL, detalle JSON NOT NULL,
 timestamp_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_registro_ejecucion FOREIGN KEY (id_ejecucion) REFERENCES ejecuciones(id_ejecucion) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE hitos (
 id_hito INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, id_expediente INT UNSIGNED NOT NULL,
 tipo ENUM('R00_alcanzado','RFQ_recibida') NOT NULL,
 timestamp_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, descripcion TEXT,
 id_fuente_evidencia INT UNSIGNED, id_afirmacion_evidencia INT UNSIGNED,
 UNIQUE KEY uq_hito (id_expediente,tipo),
 CONSTRAINT fk_hito_expediente FOREIGN KEY (id_expediente) REFERENCES expedientes(id_expediente) ON DELETE RESTRICT,
 CONSTRAINT fk_hito_fuente FOREIGN KEY (id_fuente_evidencia) REFERENCES fuentes(id_fuente) ON DELETE RESTRICT,
 CONSTRAINT fk_hito_afirmacion FOREIGN KEY (id_afirmacion_evidencia) REFERENCES afirmaciones(id_afirmacion) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE rechazos (
 id_rechazo INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, id_expediente INT UNSIGNED,
 timestamp_utc TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, motivo TEXT NOT NULL,
 usuario_id VARCHAR(100) NOT NULL DEFAULT 'anónimo',
 CONSTRAINT fk_rechazo_expediente FOREIGN KEY (id_expediente) REFERENCES expedientes(id_expediente) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE historial_ficha (
 id_cambio INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, id_expediente INT UNSIGNED NOT NULL,
 fecha_cambio TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, motivo VARCHAR(500) NOT NULL, cambios JSON NOT NULL,
 CONSTRAINT fk_historial_expediente FOREIGN KEY (id_expediente) REFERENCES expedientes(id_expediente) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE reportes_pdf (
 id_reporte INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, id_plan_r01 INT UNSIGNED NOT NULL,
 fecha_solicitud TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 estado ENUM('en_progreso','generado','fallido') NOT NULL,
 fecha_cierre TIMESTAMP NULL, motivo_fallo TEXT,
 CONSTRAINT fk_reporte_plan FOREIGN KEY (id_plan_r01) REFERENCES ejecuciones(id_ejecucion) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Los permisos de la cuenta de aplicación deben limitarse a EXECUTE para
-- los procedimientos de afirmaciones y atestaciones. No conceder UPDATE,
-- DELETE ni INSERT directos sobre sus tablas protegidas.
DELIMITER //
CREATE TRIGGER afirmaciones_bi BEFORE INSERT ON afirmaciones FOR EACH ROW
BEGIN
 DECLARE v_sim BOOLEAN DEFAULT 0;
 DECLARE v_fuente BOOLEAN;
 SELECT es_simulada INTO v_fuente FROM fuentes WHERE id_fuente=NEW.id_fuente_principal LOCK IN SHARE MODE;
 IF NEW.es_historico<>0 OR NEW.estado_vigencia='VIG-3' THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Alta debe ser version actual'; END IF;
 IF NEW.estado_evidencia='EV-7' OR NEW.estado_evidencia<>NEW.estado_evidencia_original THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='EV-7 requiere atestacion posterior';
 END IF;
 IF NEW.sujeto_tipo IN ('persona','vinculo') THEN SET v_sim=1; END IF;
 IF NEW.sujeto_tipo='cargo' THEN SELECT es_simulado INTO v_sim FROM cargos WHERE id_cargo=NEW.id_sujeto_cargo LOCK IN SHARE MODE; END IF;
 IF NEW.sujeto_tipo='sede' THEN SELECT es_simulada INTO v_sim FROM sedes WHERE id_sede=NEW.id_sujeto_sede LOCK IN SHARE MODE; END IF;
 IF v_sim=1 AND NOT (v_fuente <=> 1) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Sujeto simulado requiere fuente simulada'; END IF;
 IF NEW.estado_vigencia='VIG-1' AND NOT EXISTS (
  SELECT 1 FROM fuentes WHERE id_fuente=NEW.id_fuente_principal AND fecha_dato IS NOT NULL
 ) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Vigencia requiere fuente fechada'; END IF;
END//
CREATE TRIGGER afirmaciones_bu BEFORE UPDATE ON afirmaciones FOR EACH ROW
BEGIN
 IF OLD.es_historico=1 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Version historica inmutable'; END IF;
 IF NOT (OLD.id_afirmacion_raiz <=> NEW.id_afirmacion_raiz AND OLD.version <=> NEW.version
 AND OLD.sujeto_tipo <=> NEW.sujeto_tipo AND OLD.id_sujeto_organizacion <=> NEW.id_sujeto_organizacion
 AND OLD.id_sujeto_sede <=> NEW.id_sujeto_sede AND OLD.id_sujeto_cargo <=> NEW.id_sujeto_cargo
 AND OLD.id_sujeto_persona <=> NEW.id_sujeto_persona AND OLD.id_sujeto_vinculo <=> NEW.id_sujeto_vinculo
 AND BINARY OLD.atributo <=> BINARY NEW.atributo AND BINARY OLD.valor <=> BINARY NEW.valor
 AND OLD.id_fuente_principal <=> NEW.id_fuente_principal AND OLD.estado_evidencia_original <=> NEW.estado_evidencia_original
 AND BINARY OLD.motivo_correccion <=> BINARY NEW.motivo_correccion
 AND OLD.timestamp_creacion <=> NEW.timestamp_creacion) THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Valores originales inmutables';
 END IF;
 IF OLD.estado_evidencia='EV-7' AND NEW.estado_evidencia<>'EV-7' THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Atestacion existente no se revierte'; END IF;
 IF NEW.estado_evidencia='EV-7' AND NOT EXISTS (SELECT 1 FROM validaciones_usuario WHERE id_afirmacion=OLD.id_afirmacion) THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='EV-7 requiere atestacion';
 END IF;
 IF NEW.estado_vigencia='VIG-1' AND NOT EXISTS (SELECT 1 FROM fuentes WHERE id_fuente=NEW.id_fuente_principal AND fecha_dato IS NOT NULL) THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Vigencia requiere fuente fechada';
 END IF;
END//
CREATE TRIGGER afirmaciones_bd BEFORE DELETE ON afirmaciones FOR EACH ROW
BEGIN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='No se eliminan versiones'; END//
CREATE TRIGGER validaciones_bu BEFORE UPDATE ON validaciones_usuario FOR EACH ROW
BEGIN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Atestacion inmutable'; END//
CREATE TRIGGER validaciones_bd BEFORE DELETE ON validaciones_usuario FOR EACH ROW
BEGIN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Atestacion inmutable'; END//
CREATE TRIGGER fuentes_bu BEFORE UPDATE ON fuentes FOR EACH ROW
BEGIN
 IF NOT (BINARY OLD.url_referencia <=> BINARY NEW.url_referencia AND OLD.autor <=> NEW.autor
 AND OLD.seccion <=> NEW.seccion AND OLD.fecha_consulta <=> NEW.fecha_consulta
 AND OLD.fecha_dato <=> NEW.fecha_dato AND OLD.id_origen_publicacion <=> NEW.id_origen_publicacion
 AND OLD.procedencia <=> NEW.procedencia AND OLD.es_publica <=> NEW.es_publica
 AND OLD.es_simulada <=> NEW.es_simulada AND OLD.es_oficial_cliente <=> NEW.es_oficial_cliente
 AND OLD.codigo_demo <=> NEW.codigo_demo) THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Fuente inmutable: registrar una nueva fuente';
 END IF;
END//
CREATE TRIGGER afirmacion_fuentes_bi BEFORE INSERT ON afirmacion_fuentes FOR EACH ROW
BEGIN
 DECLARE v_tipo VARCHAR(20); DECLARE v_cargo INT UNSIGNED; DECLARE v_sede INT UNSIGNED; DECLARE v_sim BOOLEAN DEFAULT 0;
 DECLARE v_fuente BOOLEAN DEFAULT NULL;
 SELECT es_simulada INTO v_fuente FROM fuentes WHERE id_fuente=NEW.id_fuente LOCK IN SHARE MODE;
 SELECT sujeto_tipo,id_sujeto_cargo,id_sujeto_sede INTO v_tipo,v_cargo,v_sede FROM afirmaciones WHERE id_afirmacion=NEW.id_afirmacion LOCK IN SHARE MODE;
 IF v_tipo IN ('persona','vinculo') THEN SET v_sim=1; END IF;
 IF v_tipo='cargo' THEN SELECT es_simulado INTO v_sim FROM cargos WHERE id_cargo=v_cargo LOCK IN SHARE MODE; END IF;
 IF v_tipo='sede' THEN SELECT es_simulada INTO v_sim FROM sedes WHERE id_sede=v_sede LOCK IN SHARE MODE; END IF;
 IF v_sim=1 AND NOT (v_fuente <=> 1) THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Sujeto simulado requiere fuente simulada';
 END IF;
 IF EXISTS (SELECT 1 FROM afirmaciones WHERE id_afirmacion=NEW.id_afirmacion AND es_historico=1) THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Fuentes historicas inmutables';
 END IF;
END//
CREATE TRIGGER afirmacion_fuentes_bu BEFORE UPDATE ON afirmacion_fuentes FOR EACH ROW
BEGIN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Vinculo de fuente inmutable'; END//
CREATE TRIGGER afirmacion_fuentes_bd BEFORE DELETE ON afirmacion_fuentes FOR EACH ROW
BEGIN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Vinculo de fuente inmutable'; END//
CREATE TRIGGER cargos_bi BEFORE INSERT ON cargos FOR EACH ROW
BEGIN
 IF NEW.es_simulado=0 AND NOT EXISTS(SELECT 1 FROM fuentes WHERE id_fuente=NEW.id_fuente_respaldo AND es_oficial_cliente=1 AND es_publica=1 AND es_simulada=0) THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Cargo real requiere fuente oficial publica';
 END IF;
 IF NEW.es_simulado=1 AND NEW.id_fuente_respaldo IS NOT NULL AND NOT EXISTS(SELECT 1 FROM fuentes WHERE id_fuente=NEW.id_fuente_respaldo AND es_simulada=1) THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Cargo simulado requiere respaldo simulado';
 END IF;
END//
CREATE TRIGGER cargos_bu BEFORE UPDATE ON cargos FOR EACH ROW
BEGIN
 IF NOT (OLD.es_simulado <=> NEW.es_simulado AND OLD.codigo_demo <=> NEW.codigo_demo AND OLD.id_fuente_respaldo <=> NEW.id_fuente_respaldo AND OLD.id_organizacion <=> NEW.id_organizacion AND BINARY OLD.titulo_original <=> BINARY NEW.titulo_original AND OLD.idioma <=> NEW.idioma) THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Identidad, titulo y procedencia de cargo protegidos';
 END IF;
END//
CREATE TRIGGER sedes_bi BEFORE INSERT ON sedes FOR EACH ROW
BEGIN
 IF NOT EXISTS(SELECT 1 FROM fuentes WHERE id_fuente=NEW.id_fuente_respaldo AND es_simulada=NEW.es_simulada AND (NEW.es_simulada=1 OR (es_oficial_cliente=1 AND es_publica=1))) THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Respaldo de sede incompatible';
 END IF;
END//
CREATE TRIGGER sedes_bu BEFORE UPDATE ON sedes FOR EACH ROW
BEGIN
 IF NOT (OLD.es_simulada <=> NEW.es_simulada AND OLD.codigo_demo <=> NEW.codigo_demo AND OLD.id_fuente_respaldo <=> NEW.id_fuente_respaldo AND OLD.id_organizacion <=> NEW.id_organizacion) THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Procedencia de sede protegida';
 END IF;
END//
CREATE TRIGGER validaciones_bi BEFORE INSERT ON validaciones_usuario FOR EACH ROW
BEGIN
 IF NOT EXISTS(SELECT 1 FROM afirmaciones WHERE id_afirmacion=NEW.id_afirmacion AND es_historico=0 AND estado_vigencia=NEW.estado_vigencia_resultante) THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Atestacion requiere version actual y vigencia coincidente';
 END IF;
END//
CREATE PROCEDURE validar_afirmacion(IN p_id INT UNSIGNED, IN p_usuario VARCHAR(100), IN p_motivo TEXT)
SQL SECURITY DEFINER
BEGIN
 DECLARE v_estado VARCHAR(5);
 DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;
 START TRANSACTION;
 SELECT estado_vigencia INTO v_estado FROM afirmaciones WHERE id_afirmacion=p_id AND es_historico=0 FOR UPDATE;
 IF v_estado IS NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Version actual inexistente'; END IF;
 INSERT INTO validaciones_usuario(id_afirmacion,motivo,usuario_id,estado_vigencia_resultante) VALUES(p_id,p_motivo,p_usuario,v_estado);
 UPDATE afirmaciones SET estado_evidencia='EV-7' WHERE id_afirmacion=p_id;
 COMMIT;
END//

CREATE PROCEDURE registrar_afirmacion(
 IN p_tipo VARCHAR(20), IN p_org INT UNSIGNED, IN p_sede INT UNSIGNED,
 IN p_cargo INT UNSIGNED, IN p_persona INT UNSIGNED, IN p_vinculo INT UNSIGNED,
 IN p_atributo VARCHAR(100), IN p_valor TEXT, IN p_fuente INT UNSIGNED,
 IN p_evidencia VARCHAR(4), IN p_vigencia VARCHAR(5), IN p_justificacion TEXT)
SQL SECURITY DEFINER
BEGIN
 DECLARE v_raiz INT UNSIGNED; DECLARE v_id INT UNSIGNED;
 DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;
 START TRANSACTION;
 IF p_evidencia IS NULL OR p_evidencia NOT IN ('EV-1','EV-2','EV-3','EV-4','EV-5','EV-6') OR p_vigencia IS NULL OR p_vigencia NOT IN ('VIG-1','VIG-2') THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Estado inicial invalido';
 END IF;
 INSERT INTO identidades_afirmacion VALUES (NULL);
 SET v_raiz=LAST_INSERT_ID();
 INSERT INTO afirmaciones(id_afirmacion_raiz,version,sujeto_tipo,id_sujeto_organizacion,id_sujeto_sede,id_sujeto_cargo,id_sujeto_persona,id_sujeto_vinculo,atributo,valor,id_fuente_principal,estado_evidencia,estado_evidencia_original,estado_vigencia,justificacion_temporal,es_historico)
 VALUES(v_raiz,1,p_tipo,p_org,p_sede,p_cargo,p_persona,p_vinculo,p_atributo,p_valor,p_fuente,p_evidencia,p_evidencia,p_vigencia,p_justificacion,0);
 SET v_id=LAST_INSERT_ID();
 COMMIT;
 SELECT v_id AS id_afirmacion, v_raiz AS id_identidad, 1 AS version;
END//

CREATE PROCEDURE corregir_afirmacion(
 IN p_id_esperado INT UNSIGNED, IN p_valor TEXT, IN p_fuente INT UNSIGNED,
 IN p_evidencia VARCHAR(4), IN p_vigencia VARCHAR(5), IN p_justificacion TEXT,
 IN p_motivo TEXT)
SQL SECURITY DEFINER
BEGIN
 DECLARE v_raiz INT UNSIGNED DEFAULT NULL; DECLARE v_bloqueo INT UNSIGNED;
 DECLARE v_actual INT UNSIGNED DEFAULT NULL; DECLARE v_version INT UNSIGNED;
 DECLARE v_id INT UNSIGNED;
 DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;
 START TRANSACTION;
 IF p_motivo IS NULL OR CHAR_LENGTH(TRIM(p_motivo))=0 OR CHAR_LENGTH(p_motivo)>500 THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Motivo obligatorio, maximo 500 caracteres';
 END IF;
 IF p_evidencia IS NULL OR p_evidencia NOT IN ('EV-1','EV-2','EV-3','EV-4','EV-5','EV-6') OR p_vigencia IS NULL OR p_vigencia NOT IN ('VIG-1','VIG-2') THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Estado de nueva version invalido';
 END IF;
 SELECT id_afirmacion_raiz INTO v_raiz FROM afirmaciones WHERE id_afirmacion=p_id_esperado;
 IF v_raiz IS NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Afirmacion inexistente'; END IF;
 SELECT id_identidad INTO v_bloqueo FROM identidades_afirmacion WHERE id_identidad=v_raiz FOR UPDATE;
 SELECT id_afirmacion,version INTO v_actual,v_version FROM afirmaciones WHERE id_afirmacion_raiz=v_raiz AND es_historico=0 FOR UPDATE;
 IF v_actual IS NULL OR v_actual<>p_id_esperado THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='CONFLICTO_VERSION: recargar registro'; END IF;
 UPDATE afirmaciones SET es_historico=1,estado_vigencia='VIG-3',timestamp_modificacion=CURRENT_TIMESTAMP WHERE id_afirmacion=v_actual;
 INSERT INTO afirmaciones(id_afirmacion_raiz,version,sujeto_tipo,id_sujeto_organizacion,id_sujeto_sede,id_sujeto_cargo,id_sujeto_persona,id_sujeto_vinculo,atributo,valor,id_fuente_principal,estado_evidencia,estado_evidencia_original,estado_vigencia,justificacion_temporal,motivo_correccion,es_historico)
 SELECT id_afirmacion_raiz,v_version+1,sujeto_tipo,id_sujeto_organizacion,id_sujeto_sede,id_sujeto_cargo,id_sujeto_persona,id_sujeto_vinculo,atributo,p_valor,p_fuente,p_evidencia,p_evidencia,'VIG-2',NULL,TRIM(p_motivo),0 FROM afirmaciones WHERE id_afirmacion=v_actual;
 SET v_id=LAST_INSERT_ID();
 -- Las fuentes adicionales anteriores permanecen en su version; no se heredan sin revision.
 COMMIT;
 SELECT v_id AS id_afirmacion,v_raiz AS id_identidad,v_version+1 AS version;
END//
DELIMITER ;

-- CONFIGURACION LOCAL (no ejecutar como parte de este archivo):
-- Crear una cuenta nueva preverix_app@localhost con contraseña propia.
-- Conceder SELECT sobre preverix_db.* y EXECUTE sobre los tres procedimientos.
-- Para P1, conceder INSERT, UPDATE sobre expedientes e INSERT sobre historial_ficha.
-- Para registrar rechazos, conceder INSERT sobre rechazos.
-- No conceder escritura directa sobre afirmaciones, identidades_afirmacion,
-- afirmacion_fuentes o validaciones_usuario. No usar root desde PHP.
-- Las rutinas administran su propia transaccion; invocar fuera de otra transaccion.

-- Día 3. Instancia existente después de 001 y 002, con escrituras detenidas.
-- Historial inmutable: una edición de fecha crea otra fuente y nuevas versiones.
USE preverix_db;
SET NAMES utf8mb4;
SET SESSION sql_mode = CONCAT_WS(',', NULLIF(@@SESSION.sql_mode,''), 'STRICT_ALL_TABLES');

ALTER TABLE fuentes ADD COLUMN revision_de INT UNSIGNED NULL UNIQUE,
 ADD CONSTRAINT fk_fuente_revision FOREIGN KEY (revision_de) REFERENCES fuentes(id_fuente);

DELIMITER //
CREATE TRIGGER fuentes_procedencia_bi BEFORE INSERT ON fuentes FOR EACH ROW
BEGIN
 IF NEW.es_oficial_cliente=1 AND (NEW.url_referencia NOT REGEXP '^https://([[:alnum:]-]+[.])*lasbambas[.]com(/|$)'
  OR TRIM(NEW.procedencia)='' OR (NEW.id_origen_publicacion IS NOT NULL AND
   EXISTS(SELECT 1 FROM fuentes WHERE id_fuente=NEW.id_origen_publicacion AND es_simulada=1))) THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='La fuente oficial exige procedencia y URL del cliente';
 END IF;
END//

CREATE TRIGGER afirmaciones_respaldo_bi BEFORE INSERT ON afirmaciones FOR EACH ROW
BEGIN
 IF EXISTS(SELECT 1 FROM fuentes WHERE revision_de=NEW.id_fuente_principal LOCK IN SHARE MODE) THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Fuente sustituida: seleccionar la revision actual';
 END IF;
 IF NEW.estado_vigencia='VIG-1' AND NEW.estado_evidencia_original NOT IN ('EV-1','EV-2','EV-3','EV-4') THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='VIG-1 requiere evidencia EV-1 a EV-4';
 END IF;
END//
CREATE TRIGGER adicionales_revision_bi BEFORE INSERT ON afirmacion_fuentes FOR EACH ROW
BEGIN
 IF EXISTS(SELECT 1 FROM fuentes WHERE revision_de=NEW.id_fuente LOCK IN SHARE MODE) THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Fuente sustituida';
 END IF;
END//

CREATE OR REPLACE TRIGGER afirmaciones_bu BEFORE UPDATE ON afirmaciones FOR EACH ROW
BEGIN
 IF OLD.es_historico=1 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Version historica inmutable'; END IF;
 IF NOT (OLD.id_afirmacion_raiz <=> NEW.id_afirmacion_raiz AND OLD.version <=> NEW.version
 AND OLD.sujeto_tipo <=> NEW.sujeto_tipo AND OLD.id_sujeto_organizacion <=> NEW.id_sujeto_organizacion
 AND OLD.id_sujeto_sede <=> NEW.id_sujeto_sede AND OLD.id_sujeto_cargo <=> NEW.id_sujeto_cargo
 AND OLD.id_sujeto_persona <=> NEW.id_sujeto_persona AND OLD.id_sujeto_vinculo <=> NEW.id_sujeto_vinculo
 AND BINARY OLD.atributo <=> BINARY NEW.atributo AND BINARY OLD.valor <=> BINARY NEW.valor
 AND OLD.id_fuente_principal <=> NEW.id_fuente_principal AND OLD.estado_evidencia_original <=> NEW.estado_evidencia_original
 AND BINARY OLD.motivo_correccion <=> BINARY NEW.motivo_correccion
 AND OLD.timestamp_creacion <=> NEW.timestamp_creacion) THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Valores originales inmutables';
 END IF;
 IF OLD.estado_evidencia='EV-7' AND NEW.estado_evidencia<>'EV-7' THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Atestacion existente no se revierte'; END IF;
 IF NEW.estado_evidencia='EV-7' AND NOT EXISTS (SELECT 1 FROM validaciones_usuario WHERE id_afirmacion=OLD.id_afirmacion) THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='EV-7 requiere atestacion';
 END IF;
 IF NEW.estado_vigencia='VIG-1' AND (NEW.estado_evidencia_original NOT IN ('EV-1','EV-2','EV-3','EV-4') OR
 (NOT EXISTS (SELECT 1 FROM fuentes WHERE id_fuente=NEW.id_fuente_principal AND fecha_dato IS NOT NULL)
 AND NOT EXISTS (SELECT 1 FROM afirmacion_fuentes af JOIN fuentes f ON f.id_fuente=af.id_fuente
 WHERE af.id_afirmacion=NEW.id_afirmacion AND af.rol='corroboracion' AND f.fecha_dato IS NOT NULL))) THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Vigencia requiere fuente fechada';
 END IF;
END//

CREATE PROCEDURE confirmar_vigencia(IN p_id INT UNSIGNED, IN p_justificacion TEXT)
SQL SECURITY DEFINER
BEGIN
 DECLARE v_id INT UNSIGNED;
 DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;
 START TRANSACTION;
 SELECT a.id_afirmacion INTO v_id FROM afirmaciones a JOIN fuentes f ON f.id_fuente=a.id_fuente_principal
 WHERE a.id_afirmacion=p_id AND a.es_historico=0 AND a.estado_evidencia_original IN ('EV-1','EV-2','EV-3','EV-4')
 AND (f.fecha_dato IS NOT NULL OR EXISTS(SELECT 1 FROM afirmacion_fuentes af JOIN fuentes extra ON extra.id_fuente=af.id_fuente
 WHERE af.id_afirmacion=a.id_afirmacion AND af.rol='corroboracion' AND extra.fecha_dato IS NOT NULL))
 FOR UPDATE;
 IF v_id IS NULL OR NULLIF(TRIM(p_justificacion),'') IS NULL THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Se requieren version actual, fecha, EV-1 a EV-4 y justificacion temporal';
 END IF;
 UPDATE afirmaciones SET estado_vigencia='VIG-1',justificacion_temporal=TRIM(p_justificacion),
 timestamp_modificacion=CURRENT_TIMESTAMP WHERE id_afirmacion=v_id;
 COMMIT;
END//

CREATE PROCEDURE revisar_fecha_fuente(IN p_fuente INT UNSIGNED, IN p_fecha DATE, IN p_consulta DATE, IN p_motivo VARCHAR(500))
SQL SECURITY DEFINER
BEGIN
 DECLARE v_fin BOOLEAN DEFAULT FALSE;
 DECLARE v_origen, v_nueva, v_actual, v_version INT UNSIGNED;
 DECLARE v_fecha DATE;
 DECLARE afectadas CURSOR FOR SELECT a.id_afirmacion FROM afirmaciones a WHERE a.es_historico=0
 AND (a.id_fuente_principal=p_fuente OR EXISTS(SELECT 1 FROM afirmacion_fuentes af WHERE af.id_afirmacion=a.id_afirmacion AND af.id_fuente=p_fuente))
 ORDER BY a.id_afirmacion FOR UPDATE;
 DECLARE CONTINUE HANDLER FOR NOT FOUND SET v_fin=TRUE;
 DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;
 START TRANSACTION;
 SELECT id_fuente,fecha_dato INTO v_origen,v_fecha FROM fuentes WHERE id_fuente=p_fuente FOR UPDATE;
 IF v_origen IS NULL OR (v_fecha <=> p_fecha) OR p_consulta IS NULL OR NULLIF(TRIM(p_motivo),'') IS NULL THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Indique cambio de fecha, consulta y motivo';
 END IF;
 INSERT INTO fuentes(url_referencia,autor,seccion,fecha_consulta,fecha_dato,id_origen_publicacion,procedencia,
 es_publica,es_oficial_cliente,es_simulada,codigo_demo,revision_de)
 SELECT url_referencia,autor,seccion,p_consulta,p_fecha,id_origen_publicacion,procedencia,es_publica,
 es_oficial_cliente,es_simulada,IF(es_simulada,CONCAT('DEMO-',REPLACE(UUID(),'-','')),NULL),id_fuente
 FROM fuentes WHERE id_fuente=p_fuente;
 SET v_nueva=LAST_INSERT_ID();
 OPEN afectadas;
 bucle: LOOP
  FETCH afectadas INTO v_actual;
  IF v_fin THEN LEAVE bucle; END IF;
  UPDATE afirmaciones SET es_historico=1,estado_vigencia='VIG-3',timestamp_modificacion=CURRENT_TIMESTAMP WHERE id_afirmacion=v_actual;
  INSERT INTO afirmaciones(id_afirmacion_raiz,version,sujeto_tipo,id_sujeto_organizacion,id_sujeto_sede,id_sujeto_cargo,
   id_sujeto_persona,id_sujeto_vinculo,atributo,valor,id_fuente_principal,estado_evidencia,estado_evidencia_original,estado_vigencia,motivo_correccion)
  SELECT id_afirmacion_raiz,version+1,sujeto_tipo,id_sujeto_organizacion,id_sujeto_sede,id_sujeto_cargo,
   id_sujeto_persona,id_sujeto_vinculo,atributo,valor,IF(id_fuente_principal=p_fuente,v_nueva,id_fuente_principal),
   estado_evidencia_original,estado_evidencia_original,'VIG-2',TRIM(p_motivo) FROM afirmaciones WHERE id_afirmacion=v_actual;
  SET v_version=LAST_INSERT_ID();
  INSERT INTO afirmacion_fuentes(id_afirmacion,id_fuente,rol)
  SELECT v_version,IF(id_fuente=p_fuente,v_nueva,id_fuente),rol FROM afirmacion_fuentes WHERE id_afirmacion=v_actual;
 END LOOP;
 CLOSE afectadas;
 COMMIT;
END//

CREATE PROCEDURE justificar_pertinencia(IN p_id INT UNSIGNED, IN p_motivo TEXT)
SQL SECURITY DEFINER
BEGIN
 DECLARE v_expediente,v_fuente INT UNSIGNED;
 DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;
 START TRANSACTION;
 SELECT id_expediente INTO v_expediente FROM expedientes WHERE id_expediente=1 FOR UPDATE;
 SELECT f.id_fuente INTO v_fuente FROM afirmaciones a
 LEFT JOIN cargos c ON c.id_cargo=a.id_sujeto_cargo
 JOIN fuentes f ON (f.id_fuente=a.id_fuente_principal OR EXISTS(SELECT 1 FROM afirmacion_fuentes af
 WHERE af.id_afirmacion=a.id_afirmacion AND af.id_fuente=f.id_fuente AND af.rol='corroboracion'))
 JOIN fuentes principal ON principal.id_fuente=a.id_fuente_principal AND principal.es_simulada=0
 WHERE a.id_afirmacion=p_id AND a.es_historico=0 AND a.estado_evidencia_original IN ('EV-1','EV-2','EV-3','EV-4')
 AND f.es_oficial_cliente=1 AND f.es_publica=1 AND f.es_simulada=0
 AND ((a.sujeto_tipo='organizacion' AND a.atributo='canal_oficial') OR (a.sujeto_tipo='cargo' AND c.es_simulado=0))
 ORDER BY (f.id_fuente=a.id_fuente_principal) DESC,f.id_fuente LIMIT 1 FOR UPDATE;
 IF v_expediente IS NULL OR v_fuente IS NULL OR NULLIF(TRIM(p_motivo),'') IS NULL THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='R00 requiere cargo o canal oficial actual respaldado y pertinencia para la oferta';
 END IF;
 UPDATE afirmaciones SET justificacion_pertinencia=TRIM(p_motivo) WHERE id_afirmacion=p_id AND justificacion_pertinencia IS NULL;
 IF NOT EXISTS(SELECT 1 FROM hitos WHERE id_expediente=v_expediente AND tipo='R00_alcanzado') THEN
  INSERT INTO hitos(id_expediente,tipo,descripcion,id_fuente_evidencia,id_afirmacion_evidencia)
  VALUES(v_expediente,'R00_alcanzado',TRIM(p_motivo),v_fuente,p_id);
  UPDATE expedientes SET timestamp_r00_alcanzado=CURRENT_TIMESTAMP WHERE id_expediente=v_expediente;
 END IF;
 COMMIT;
END//
DELIMITER ;
