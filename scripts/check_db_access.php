<?php
$config = require __DIR__ . '/../config/database.php';

echo "Checking access to DB: {$config['dbname']}\n";

try {
    $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['dbname']}";
    $pdo = new PDO($dsn, $config['username'], $config['password']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "SUCCESS: Connected to database '{$config['dbname']}'\n";
} catch (PDOException $e) {
    echo "FAILED: " . $e->getMessage() . "\n";
    echo "This means the database might not exist, or user '{$config['username']}' lacks permission.\n";
}
