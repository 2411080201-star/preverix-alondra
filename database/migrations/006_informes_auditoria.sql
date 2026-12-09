USE preverix_db;
CREATE TABLE IF NOT EXISTS informes_auditoria (
    id_informe INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ejecucion_n8n VARCHAR(128) NOT NULL UNIQUE,
    resumen VARCHAR(1000) NOT NULL,
    fecha TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_resumen_auditoria CHECK (CHAR_LENGTH(TRIM(resumen)) BETWEEN 1 AND 1000)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
GRANT SELECT, INSERT ON preverix_db.informes_auditoria TO 'preverix_app'@'localhost';
