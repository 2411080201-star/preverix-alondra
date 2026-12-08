USE preverix_db;
SET NAMES utf8mb4;
ALTER TABLE fuentes ADD COLUMN IF NOT EXISTS tipo_extractor ENUM('cliente','profesional','tercero'),
 ADD COLUMN IF NOT EXISTS texto_fuente MEDIUMTEXT;
ALTER TABLE personas ADD COLUMN IF NOT EXISTS alias_literal VARCHAR(255) UNIQUE;
CREATE TABLE IF NOT EXISTS extraccion_detalles (
 id_afirmacion INT UNSIGNED PRIMARY KEY,
 id_fuente INT UNSIGNED NOT NULL,
 clave CHAR(64) NOT NULL, sujeto VARCHAR(255) NOT NULL, texto_literal TEXT NOT NULL,
 idioma ENUM('es','en') NOT NULL, traduccion_es TEXT, es_vacante BOOLEAN NOT NULL,
 FOREIGN KEY(id_fuente) REFERENCES fuentes(id_fuente),
 FOREIGN KEY(id_afirmacion) REFERENCES afirmaciones(id_afirmacion),
 UNIQUE(id_fuente,clave)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS extraccion_descartes (
 id_descarte INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 id_fuente INT UNSIGNED NOT NULL,
 contenido JSON NOT NULL, regla VARCHAR(8) NOT NULL, motivo TEXT NOT NULL,
 fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(id_fuente) REFERENCES fuentes(id_fuente)
) ENGINE=InnoDB;
-- La transacción pertenece al lote PHP. Las escrituras protegidas usan el definidor.
DELIMITER //
CREATE OR REPLACE TRIGGER fuente_extractor_revision BEFORE INSERT ON fuentes FOR EACH ROW
BEGIN
 IF NEW.revision_de IS NOT NULL THEN
  SET NEW.tipo_extractor=(SELECT tipo_extractor FROM fuentes WHERE id_fuente=NEW.revision_de);
  SET NEW.texto_fuente=(SELECT texto_fuente FROM fuentes WHERE id_fuente=NEW.revision_de);
 END IF;
END//
CREATE OR REPLACE TRIGGER fuente_extractor_inmutable BEFORE UPDATE ON fuentes FOR EACH ROW
BEGIN
 IF NOT(OLD.tipo_extractor <=> NEW.tipo_extractor AND BINARY OLD.texto_fuente <=> BINARY NEW.texto_fuente) THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Tipo y texto registrados son inmutables';
 END IF;
END//
CREATE OR REPLACE PROCEDURE insertar_extraida(IN tipo VARCHAR(20), IN sujeto_id INT UNSIGNED,
 IN fuente_id INT UNSIGNED, IN campo VARCHAR(100), IN dato TEXT, IN ev VARCHAR(4),
 IN huella CHAR(64), IN nombre_sujeto VARCHAR(255), IN literal_fuente TEXT,
 IN lengua VARCHAR(2), IN traduccion TEXT, IN vacante BOOLEAN)
SQL SECURITY DEFINER
BEGIN
 DECLARE raiz, nueva INT UNSIGNED;
 INSERT INTO identidades_afirmacion VALUES(NULL);
 SET raiz=LAST_INSERT_ID();
 INSERT INTO afirmaciones(id_afirmacion_raiz,version,sujeto_tipo,id_sujeto_cargo,id_sujeto_persona,
 id_sujeto_organizacion,id_sujeto_vinculo,atributo,valor,id_fuente_principal,estado_evidencia,estado_evidencia_original,estado_vigencia)
 VALUES(raiz,1,tipo,IF(tipo='cargo',sujeto_id,NULL),IF(tipo='persona',sujeto_id,NULL),
 IF(tipo='organizacion',sujeto_id,NULL),IF(tipo='vinculo',sujeto_id,NULL),campo,dato,fuente_id,ev,ev,'VIG-2');
 SET nueva=LAST_INSERT_ID();
 INSERT INTO extraccion_detalles VALUES(nueva,fuente_id,huella,nombre_sujeto,literal_fuente,lengua,traduccion,vacante);
END//
DELIMITER ;
GRANT EXECUTE ON PROCEDURE preverix_db.insertar_extraida TO 'preverix_app'@'localhost';
GRANT INSERT (tipo_extractor) ON preverix_db.fuentes TO 'preverix_app'@'localhost';
GRANT INSERT ON preverix_db.extraccion_descartes TO 'preverix_app'@'localhost';
GRANT INSERT, UPDATE ON preverix_db.ejecuciones TO 'preverix_app'@'localhost';
