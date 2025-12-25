<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "Diagnostic Start\n";

$configFile = __DIR__ . '/../config/database.php';
if (!file_exists($configFile)) {
    die("Config file not found: $configFile\n");
}

$config = require $configFile;
echo "Loaded Config:\n";
print_r($config);

$dsn = "mysql:host={$config['host']};port={$config['port']}";
$user = $config['username'];
$pass = $config['password'];

echo "DSN: $dsn\n";
echo "User: $user\n";
echo "Password Length: " . strlen($pass) . "\n";
echo "Password provided: " . (empty($pass) ? "NO" : "YES") . "\n";

try {
    echo "Attempting connection...\n";
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connection SUCCESS!\n";
} catch (PDOException $e) {
    echo "Connection FAILED: " . $e->getMessage() . "\n";
    echo "Error Code: " . $e->getCode() . "\n";
}
