<?php
// Installer Script to set up database and tables

require_once __DIR__ . '/../app/core/Database.php';

echo "Starting Database Installation...\n";

try {
    // 1. Connect to MySQL Server (no specific DB) to create the DB
    $config = require __DIR__ . '/../config/database.php';
    $dsn = "mysql:host={$config['host']};port={$config['port']}"; // No dbname, no charset
    $pdo = new PDO($dsn, $config['username'], $config['password']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connected to MySQL server.\n";

    // Create Database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$config['dbname']}`");
    echo "Database '{$config['dbname']}' created or already exists.\n";

    // 2. Connect to the specific DB using our Singleton
    $db = Database::getInstance()->getConnection();

    // Read SQL file
    $sqlContent = file_get_contents(__DIR__ . '/../database/setup.sql');

    // Simple parser for extracting statements given the DELIMITER usage
    // 1. Remove delimiter lines for cleanup if needed, but better to split by them.
    // The file uses "DELIMITER //" ... "END //" ... "DELIMITER ;"

    // Normalize newlines
    $sqlContent = str_replace(["\r\n", "\r"], "\n", $sqlContent);

    // Split by "DELIMITER //"
    $parts = explode('DELIMITER //', $sqlContent);

    // Part 0: Standard SQL (Tables)
    if (isset($parts[0])) {
        $statements = explode(';', $parts[0]);
        foreach ($statements as $stmt) {
            $stmt = trim($stmt);
            if (!empty($stmt)) {
                $db->exec($stmt);
            }
        }
    }

    // Part 1: Trigger
    if (isset($parts[1])) {
        // The trigger ends with "//" then "DELIMITER ;" usually follows or EOF
        // Let's split by "//" to get the trigger body
        $triggerParts = explode('//', $parts[1]);
        if (isset($triggerParts[0])) {
            $triggerSql = trim($triggerParts[0]);
            if (!empty($triggerSql)) {
                $db->exec($triggerSql);
            }
        }
    }

    // Part 2: After the trigger (Insert statement)
    if (isset($parts[1])) {
        // The part after the trigger might contain the rest if exploded by DELIMITER //
        // Actually, the file has:
        // ...
        // DELIMITER //
        // ...
        // DELIMITER ;
        // INSERT ...

        // original explode was on 'DELIMITER //'
        // So $parts[1] contains:  "CREATE TRIGGER ... \n END // \n \n DELIMITER ; \n ... "

        // We need to support the rest of the file.
        // Let's re-parse properly.
    }

    // BETTER APPROACH: Just hardcode execution for this file structure since a generic parser is hard.
    /*
        State machine:
        1. Buffer lines until DELIMITER command.
        2. If delimiter is ;, split by ;
        3. If delimiter is //, buffer until //
    */

    // For now, let's just use the robust splits for THIS specific file content manually logic above was close but incomplete.
    // Let's retry with a simpler "split by ;" but ignore specific blocks? No.
    // Let's use the split logic:

    $commands = [];
    $lines = explode("\n", $sqlContent);
    $delimiter = ';';
    $buffer = '';

    foreach ($lines as $line) {
        $trimLine = trim($line);
        if (strpos($trimLine, 'DELIMITER') === 0) {
            $delimiter = trim(substr($trimLine, 9));
            continue;
        }

        if (empty($trimLine) || strpos($trimLine, '--') === 0) {
            continue;
        }

        $buffer .= $line . "\n";

        if (substr(trim($buffer), -strlen($delimiter)) === $delimiter) {
            // Found command end
            $sql = substr(trim($buffer), 0, -strlen($delimiter));
            if (!empty($sql)) {
                $db->exec($sql);
            }
            $buffer = '';
        }
    }

    echo "Database structure and triggers created successfully!\n";

    // Check if data exists
    $stmt = $db->query("SELECT COUNT(*) as count FROM campaigns");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row['count'] == 0) {
        echo "Seeding data...\n";
        require_once __DIR__ . '/seeder.php';
        seedData($db);
        echo "Data seeded successfully!\n";
    } else {
        echo "Data already exists. Skipping seeder.\n";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    file_put_contents('install_log.txt', $e->getMessage());
}
