<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') exit(1);
$ruta = dirname(__DIR__).'/.env.mcp';
$db = new PDO('mysql:host=127.0.0.1;dbname=preverix_db;charset=utf8mb4', getenv('MYSQL_ADMIN_USER') ?: 'root', getenv('MYSQL_ADMIN_PASSWORD') ?: '');
if (file_exists($ruta) || $db->query("SELECT COUNT(*) FROM mysql.user WHERE User='mcp_reader'")->fetchColumn()) {
    exit("Ya existe la configuración o la cuenta. Revisa sus permisos con el administrador.\n");
}
$clave = bin2hex(random_bytes(32));
$hash = '*'.strtoupper(sha1(sha1($clave,true)));
$sql = file_get_contents(__DIR__.'/../database/mcp-lector.sql');
$archivo = fopen($ruta, 'x');
if (!$archivo) throw new RuntimeException('No se pudo reservar .env.mcp');
fwrite($archivo, "MCP_DB_PASSWORD=$clave\n");
fclose($archivo);
$db->exec(str_replace('__HASH_LOCAL__',$hash,$sql));
$db->exec(file_get_contents(__DIR__.'/../database/mcp-lectura-dia5.sql'));
echo "Cuenta creada. Credencial local en .env.mcp\n";
