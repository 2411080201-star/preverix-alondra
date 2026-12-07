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
