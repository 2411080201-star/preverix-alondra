<?php
declare(strict_types=1);

function conectar(): PDO
{
    $ruta = __DIR__ . '/config.php';
    if (!is_file($ruta) && !getenv('PREVERIX_DB_USER')) {
        throw new RuntimeException('Falta configurar la conexión en app/config.php.');
    }
    $config = is_file($ruta) ? require $ruta : require __DIR__.'/config.example.php';
    foreach (['host'=>'HOST','port'=>'PORT','database'=>'NAME','username'=>'USER','password'=>'PASSWORD'] as $campo=>$var) {
        $valor=getenv('PREVERIX_DB_'.$var);
        if ($valor!==false && $valor!=='') $config[$campo]=$valor;
    }
    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
        $config['host'],
        $config['port'],
        $config['database']
    );
    try {
        $pdo = new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        $pdo->exec("SET time_zone='+00:00'");
        return $pdo;
    } catch (PDOException $e) {
        throw new RuntimeException('No se pudo conectar con la base de datos. Revisa la configuración local.');
    }
}
