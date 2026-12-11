-- EXF-0201 · P1.b · Prueba pendiente en phpMyAdmin sobre preverix_db.
-- Única infracción prevista: fecha_consulta DATE NOT NULL (database/schema.sql:19).
-- Usar una cuenta con INSERT sobre fuentes. Copiar el mensaje real al ejecutar.
START TRANSACTION;

INSERT INTO preverix_db.fuentes
    (url_referencia, procedencia, fecha_consulta, fecha_dato,
     es_publica, es_oficial_cliente, es_simulada, codigo_demo, tipo_extractor)
VALUES
    ('Referencia documental simulada para INV-4', 'Portal de empleo simulado',
     NULL, NULL, 0, 0, 1, 'DEMO-F-INV4-0201', 'tercero');

-- Si el cliente detiene el lote al primer error, cerrar la transacción
-- con el siguiente ROLLBACK en la misma sesión, sin confirmar cambios.
ROLLBACK;
