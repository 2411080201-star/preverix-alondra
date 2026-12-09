-- Para la cuenta MCP ya creada. Reaplicable, sin rotación de credenciales.
GRANT SELECT (id_expediente, cliente_objetivo, descripcion_oferta, ruta_activa, objetivo_r00, objetivo_r01)
    ON preverix_db.expedientes TO 'mcp_reader'@'localhost';
GRANT SELECT (id_expediente, id_accion, origen, paso, descripcion, estado)
    ON preverix_db.acciones TO 'mcp_reader'@'localhost';
GRANT SELECT (id_expediente, id_celda, familia_funcional, nivel_jerarquico, aplicabilidad, consulta_prevista_es, consulta_prevista_en)
    ON preverix_db.celdas_matriz TO 'mcp_reader'@'localhost';
