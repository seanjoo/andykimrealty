<?php
/**
 * Auto-import seed data via PDO (handles encoding properly).
 * Called from startup.sh during container boot.
 */
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once SHARED_PATH . '/Database.php';

$db = new Database(DB_HOST, DB_NAME, DB_USER, DB_PASS);
$pdo = $db->getPdo();

// Check if data already imported
$count = $pdo->query("SELECT COUNT(*) FROM blogs")->fetchColumn();
if ((int)$count > 10) {
    echo "Seed data already imported ({$count} blog posts). Skipping.\n";
    exit(0);
}

echo "Importing seed data...\n";

$seedFiles = [
    __DIR__ . '/blogs.sql',
];

$totalSuccess = 0;
$totalErrors = 0;

foreach ($seedFiles as $file) {
    if (!file_exists($file)) {
        echo "  SKIP: " . basename($file) . " (not found)\n";
        continue;
    }

    $filename = basename($file);
    $sql = file_get_contents($file);

    // For SQL files with INSERT/UPDATE statements, we need to handle them carefully
    // Split on statement boundaries: ;\n at end of line (not semicolons inside strings)
    $statements = [];
    $current = '';
    $inString = false;
    $escape = false;

    for ($i = 0; $i < strlen($sql); $i++) {
        $char = $sql[$i];

        if ($escape) {
            $current .= $char;
            $escape = false;
            continue;
        }

        if ($char === '\\') {
            $current .= $char;
            $escape = true;
            continue;
        }

        if ($char === "'" && !$escape) {
            $inString = !$inString;
            $current .= $char;
            continue;
        }

        if ($char === ';' && !$inString) {
            $trimmed = trim($current);
            if (!empty($trimmed) && !str_starts_with($trimmed, '--')) {
                $statements[] = $trimmed;
            }
            $current = '';
            continue;
        }

        $current .= $char;
    }

    // Don't forget the last statement
    $trimmed = trim($current);
    if (!empty($trimmed) && !str_starts_with($trimmed, '--')) {
        $statements[] = $trimmed;
    }

    $success = 0;
    $errors = 0;

    foreach ($statements as $stmt) {
        if (empty($stmt) || str_starts_with($stmt, '--')) continue;

        try {
            $pdo->exec($stmt);
            $success++;
        } catch (\PDOException $e) {
            if (!str_contains($e->getMessage(), 'Duplicate entry')) {
                $errors++;
                // Only show first few errors per file
                if ($errors <= 3) {
                    echo "  ERROR in {$filename}: " . substr($e->getMessage(), 0, 100) . "\n";
                }
            }
        }
    }

    echo "  {$filename}: {$success} OK, {$errors} errors\n";
    $totalSuccess += $success;
    $totalErrors += $errors;
}

echo "Import complete: {$totalSuccess} statements, {$totalErrors} errors\n";

// Verify
$blogCount = $pdo->query("SELECT COUNT(*) FROM blogs")->fetchColumn();
echo "Database: {$blogCount} blog posts\n";
