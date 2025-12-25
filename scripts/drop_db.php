<?php
require_once __DIR__ . '/../config/database.php';
$config = require __DIR__ . '/../config/database.php';

try {
    $dsn = "mysql:host={$config['host']};port={$config['port']}";
    $pdo = new PDO($dsn, $config['username'], $config['password']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Dropping database '{$config['dbname']}'...\n";
    $pdo->exec("DROP DATABASE IF EXISTS `{$config['dbname']}`");
    echo "Database dropped.\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
