<?php
$hosts = ['127.0.0.1', 'localhost', '::1'];
$port = 3306;
$user = 'root';
$pass = '';

echo "Testing MySQL Connections...\n";

foreach ($hosts as $host) {
    echo "------------------------------------------------\n";
    echo "Trying host: $host:$port\n";
    try {
        $dsn = "mysql:host=$host;port=$port";
        $pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "SUCCESS: Connected to $host\n";
    } catch (PDOException $e) {
        echo "FAILED: " . $e->getMessage() . "\n";
    }
}
