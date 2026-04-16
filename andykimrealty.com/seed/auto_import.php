<?php
/**
 * Auto-import seed data for andykimrealty.
 * Uses mysql CLI for blog imports (handles Korean UTF-8 properly).
 * Uses PDO for properties/fix_data (simpler SQL, no encoding issues).
 * Called from startup.sh during container boot.
 */
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once SHARED_PATH . '/Database.php';

$db = new Database(DB_HOST, DB_NAME, DB_USER, DB_PASS);
$pdo = $db->getPdo();

// Check if data already imported
$count = (int) $pdo->query("SELECT COUNT(*) FROM blogs")->fetchColumn();
if ($count > 10) {
    echo "Seed data already imported ({$count} blog posts). Skipping.\n";
    exit(0);
}

echo "Importing seed data...\n";

// --- 1. Blog posts via mysql CLI (handles Korean/special chars) ---
$blogFiles = [
    __DIR__ . '/andy_blogs.sql',
    __DIR__ . '/andy2_blogs.sql',
];

foreach ($blogFiles as $file) {
    if (!file_exists($file)) continue;
    $filename = basename($file);
    $cmd = sprintf(
        'mysql --default-character-set=utf8mb4 -u root %s < %s 2>&1',
        escapeshellarg(DB_NAME),
        escapeshellarg($file)
    );
    $output = [];
    $exitCode = 0;
    exec($cmd, $output, $exitCode);
    $blogCount = (int) $pdo->query("SELECT COUNT(*) FROM blogs")->fetchColumn();
    echo "  {$filename}: exit={$exitCode}, total blogs now={$blogCount}\n";
    if ($exitCode !== 0) {
        echo "    " . implode("\n    ", $output) . "\n";
    }
}

// --- 2. Properties + fix_data via PDO (simple SQL, no Korean) ---
$pdoFiles = [
    __DIR__ . '/andy_properties.sql',
    __DIR__ . '/fix_data.sql',
];

foreach ($pdoFiles as $file) {
    if (!file_exists($file)) continue;
    $filename = basename($file);
    $sql = file_get_contents($file);
    if ($sql === false) continue;

    $success = 0;
    $errors = 0;

    // Simple split on ;\n for property SQL (no Korean content)
    $statements = preg_split('/;\s*\n/', $sql);
    foreach ($statements as $stmt) {
        $stmt = trim($stmt);
        if (empty($stmt) || str_starts_with($stmt, '--')) continue;
        // Ensure trailing semicolon for exec
        $stmt = rtrim($stmt, ';');
        try {
            $pdo->exec($stmt);
            $success++;
        } catch (\PDOException $e) {
            if (!str_contains($e->getMessage(), 'Duplicate entry')) {
                $errors++;
                if ($errors <= 3) {
                    echo "  ERROR in {$filename}: " . substr($e->getMessage(), 0, 120) . "\n";
                }
            }
        }
    }
    echo "  {$filename}: {$success} OK, {$errors} errors\n";
}

// --- 3. Verify ---
$blogCount = (int) $pdo->query("SELECT COUNT(*) FROM blogs")->fetchColumn();
$propCount = (int) $pdo->query("SELECT COUNT(*) FROM properties")->fetchColumn();
echo "Import complete: {$blogCount} blog posts, {$propCount} properties\n";

if ($blogCount < 40) {
    echo "WARNING: Expected 45+ blog posts but only got {$blogCount}. Check seed SQL files.\n";
}
