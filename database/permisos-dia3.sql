-- Cuenta local existente. Ejecutar tras instalar las rutinas.
GRANT SELECT ON preverix_db.* TO 'preverix_app'@'localhost';
-- La instalación anterior daba permisos a nivel de tabla. Retirarlos si existen.
DELIMITER //
BEGIN NOT ATOMIC
 IF EXISTS (SELECT 1 FROM mysql.tables_priv WHERE Db='preverix_db' AND User='preverix_app' AND Host='localhost' AND Table_name='expedientes' AND FIND_IN_SET('Insert',Table_priv)) THEN
  REVOKE INSERT ON preverix_db.expedientes FROM 'preverix_app'@'localhost';
 END IF;
 IF EXISTS (SELECT 1 FROM mysql.tables_priv WHERE Db='preverix_db' AND User='preverix_app' AND Host='localhost' AND Table_name='expedientes' AND FIND_IN_SET('Update',Table_priv)) THEN
  REVOKE UPDATE ON preverix_db.expedientes FROM 'preverix_app'@'localhost';
 END IF;
 IF EXISTS (SELECT 1 FROM mysql.tables_priv WHERE Db='preverix_db' AND User='preverix_app' AND Host='localhost' AND Table_name='fuentes' AND FIND_IN_SET('Insert',Table_priv)) THEN
  REVOKE INSERT ON preverix_db.fuentes FROM 'preverix_app'@'localhost';
 END IF;
END//
DELIMITER ;
GRANT INSERT (id_expediente, cliente_objetivo, pais, sector, descripcion_oferta, areas_interes, ruta_activa, objetivo_r00, objetivo_r01, idiomas, profundidad, modo, formato_reporte, timestamp_creacion, fecha_modificacion),
 UPDATE (cliente_objetivo, pais, sector, descripcion_oferta, areas_interes, ruta_activa, objetivo_r00, objetivo_r01, idiomas, fecha_modificacion)
 ON preverix_db.expedientes TO 'preverix_app'@'localhost';
GRANT INSERT ON preverix_db.historial_ficha TO 'preverix_app'@'localhost';
GRANT INSERT ON preverix_db.celdas_matriz TO 'preverix_app'@'localhost';
GRANT INSERT ON preverix_db.rechazos TO 'preverix_app'@'localhost';
GRANT INSERT ON preverix_db.cargos TO 'preverix_app'@'localhost';
GRANT INSERT ON preverix_db.personas TO 'preverix_app'@'localhost';
GRANT INSERT ON preverix_db.vinculos TO 'preverix_app'@'localhost';
GRANT INSERT (url_referencia, autor, seccion, fecha_consulta, fecha_dato, id_origen_publicacion, procedencia, es_publica, es_oficial_cliente, es_simulada, codigo_demo)
 ON preverix_db.fuentes TO 'preverix_app'@'localhost';
GRANT EXECUTE ON PROCEDURE preverix_db.registrar_afirmacion TO 'preverix_app'@'localhost';
GRANT EXECUTE ON PROCEDURE preverix_db.corregir_afirmacion TO 'preverix_app'@'localhost';
GRANT EXECUTE ON PROCEDURE preverix_db.validar_afirmacion TO 'preverix_app'@'localhost';
GRANT EXECUTE ON PROCEDURE preverix_db.confirmar_vigencia TO 'preverix_app'@'localhost';
GRANT EXECUTE ON PROCEDURE preverix_db.revisar_fecha_fuente TO 'preverix_app'@'localhost';
GRANT EXECUTE ON PROCEDURE preverix_db.justificar_pertinencia TO 'preverix_app'@'localhost';
