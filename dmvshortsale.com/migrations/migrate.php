<?php
declare(strict_types=1);

// Can be run via browser: migrate.php?key=SECRET
// Or via CLI: php migrate.php --auto
$isCliAuto = (php_sapi_name() === 'cli' && in_array('--auto', $argv ?? []));

if (!$isCliAuto) {
    require_once __DIR__ . '/../config.php';
    require_once SHARED_PATH . '/Database.php';
    require_once SHARED_PATH . '/Migration.php';

    $db = new Database(DB_HOST, DB_NAME, DB_USER, DB_PASS);
    $migration = new Migration($db);
    $migration->run(__DIR__, MIGRATION_KEY);
} else {
    // CLI auto mode — used by Docker startup
    $configFile = __DIR__ . '/../config.php';
    if (!file_exists($configFile)) {
        echo "Config file not found: {$configFile}\n";
        exit(1);
    }
    require_once $configFile;
    require_once SHARED_PATH . '/Database.php';
    require_once SHARED_PATH . '/Migration.php';

    $db = new Database(DB_HOST, DB_NAME, DB_USER, DB_PASS);
    $migration = new Migration($db);
    $results = $migration->runCli(__DIR__);
    foreach ($results as $file) {
        echo "Executed: {$file}\n";
    }
    if (empty($results)) {
        echo "No pending migrations.\n";
    }
}
