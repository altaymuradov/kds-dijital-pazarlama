<?php

// Check if setup is needed
if (!file_exists(__DIR__ . '/../config/database.php')) {
    die('Database config missing.');
}

require_once __DIR__ . '/../app/core/App.php';
require_once __DIR__ . '/../app/core/Controller.php';

$app = new App();
