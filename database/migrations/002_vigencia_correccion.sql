-- Aplicar después de 001_motivo_correccion.sql, con escrituras detenidas.
-- Sustituye únicamente el procedimiento; no modifica afirmaciones existentes.
USE preverix_db;
SET NAMES utf8mb4;
SET SESSION sql_mode = CONCAT_WS(',', NULLIF(@@SESSION.sql_mode,''), 'STRICT_ALL_TABLES');
DELIMITER //
CREATE OR REPLACE PROCEDURE corregir_afirmacion(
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
