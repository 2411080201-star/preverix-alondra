-- Ampliación aditiva para planes importados. Los registros anteriores conservan NULL.
USE preverix_db;
ALTER TABLE ejecuciones ADD COLUMN IF NOT EXISTS clave_aceptacion CHAR(64) NULL,
    ADD UNIQUE INDEX IF NOT EXISTS uq_plan_aceptado (clave_aceptacion);
ALTER TABLE acciones ADD COLUMN IF NOT EXISTS confianza_evidencia ENUM('EV-1','EV-2','EV-3','EV-4','EV-5','EV-6') NULL,
    ADD COLUMN IF NOT EXISTS es_verificacion BOOLEAN NULL,
    ADD COLUMN IF NOT EXISTS simulado BOOLEAN NULL;
CREATE TABLE IF NOT EXISTS accion_citas (
    id_accion INT UNSIGNED NOT NULL,
    id_afirmacion INT UNSIGNED NOT NULL,
    PRIMARY KEY (id_accion,id_afirmacion),
    FOREIGN KEY (id_accion) REFERENCES acciones(id_accion) ON DELETE RESTRICT,
    FOREIGN KEY (id_afirmacion) REFERENCES afirmaciones(id_afirmacion) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
GRANT INSERT (id_expediente,id_ejecucion,origen,paso,descripcion,canal,estado,pertinencia,confianza_evidencia,id_fuente_referencia,id_afirmacion_respaldo,es_verificacion,simulado)
    ON preverix_db.acciones TO 'preverix_app'@'localhost';
GRANT INSERT ON preverix_db.accion_citas TO 'preverix_app'@'localhost';
