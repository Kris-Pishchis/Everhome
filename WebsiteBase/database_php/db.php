<?php
    $host = 'localhost';
    $user = 'root';
    $pass = 'root';
    $name = 'everhome_final';
    $port = 3306;
    $charset = 'utf8mb4';
    $dsn = "mysql:host=$host;dbname=$name;port=$port;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, $user, $pass, $options);
    } catch (\PDOException $e) {
        throw new \PDOException($e->getMessage(), (int)$e->getCode());
    }
    
?>