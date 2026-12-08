-- Plantilla ejecutada por mcp/configurar.php con un hash generado localmente.
CREATE USER 'mcp_reader'@'localhost' IDENTIFIED BY PASSWORD '__HASH_LOCAL__';
GRANT SELECT ON preverix_db.cargos TO 'mcp_reader'@'localhost';
GRANT SELECT ON preverix_db.personas TO 'mcp_reader'@'localhost';
GRANT SELECT ON preverix_db.afirmaciones TO 'mcp_reader'@'localhost';
GRANT SELECT ON preverix_db.fuentes TO 'mcp_reader'@'localhost';
GRANT SELECT ON preverix_db.vinculos TO 'mcp_reader'@'localhost';
GRANT SELECT ON preverix_db.extraccion_detalles TO 'mcp_reader'@'localhost';
