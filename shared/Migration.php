<?php
declare(strict_types=1);

class Migration
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function run(string $migrationsDir, ?string $secretKey = null): array
    {
        if ($secretKey !== null) {
            $providedKey = $_GET['key'] ?? '';
            if (!hash_equals($secretKey, $providedKey)) {
                http_response_code(403);
                echo '<h1>403 Forbidden</h1><p>Invalid migration key.</p>';
                exit;
            }
        }

        $this->ensureMigrationsTable();

        $executedMigrations = $this->getExecutedMigrations();

        $migrationFiles = $this->getMigrationFiles($migrationsDir);

        $executed = [];

        echo '<!DOCTYPE html><html><head><title>Database Migrations</title>';
        echo '<style>body{font-family:monospace;padding:20px;max-width:800px;margin:0 auto}';
        echo '.success{color:#28a745}.skip{color:#6c757d}.error{color:#dc3545}';
        echo 'h1{border-bottom:2px solid #333;padding-bottom:10px}</style></head><body>';
        echo '<h1>Database Migrations</h1>';

        if (empty($migrationFiles)) {
            echo '<p>No migration files found in directory.</p>';
            echo '</body></html>';
            return $executed;
        }

        $pdo = $this->db->getPdo();

        foreach ($migrationFiles as $filename) {
            if (in_array($filename, $executedMigrations, true)) {
                echo "<p class=\"skip\">SKIP: {$filename} (already executed)</p>";
                continue;
            }

            $filepath = rtrim($migrationsDir, '/') . '/' . $filename;
            $sql = file_get_contents($filepath);

            if ($sql === false) {
                echo "<p class=\"error\">ERROR: Could not read {$filename}</p>";
                continue;
            }

            try {
                $pdo->exec($sql);

                $this->db->insert(
                    "INSERT INTO migrations (filename, executed_at) VALUES (:filename, NOW())",
                    ['filename' => $filename]
                );

                $executed[] = $filename;
                echo "<p class=\"success\">OK: {$filename}</p>";
            } catch (PDOException $e) {
                echo "<p class=\"error\">ERROR: {$filename} - " . htmlspecialchars($e->getMessage()) . "</p>";
            }
        }

        if (empty($executed)) {
            echo '<p>No pending migrations to execute.</p>';
        } else {
            echo '<p><strong>' . count($executed) . ' migration(s) executed successfully.</strong></p>';
        }

        echo '</body></html>';

        return $executed;
    }

    /**
     * Run migrations from CLI (no HTML output, no key check).
     */
    public function runCli(string $migrationsDir): array
    {
        $this->ensureMigrationsTable();
        $executedMigrations = $this->getExecutedMigrations();
        $migrationFiles = $this->getMigrationFiles($migrationsDir);
        $executed = [];
        $pdo = $this->db->getPdo();

        foreach ($migrationFiles as $filename) {
            if (in_array($filename, $executedMigrations, true)) {
                continue;
            }

            $filepath = rtrim($migrationsDir, '/') . '/' . $filename;
            $sql = file_get_contents($filepath);

            if ($sql === false) {
                continue;
            }

            try {
                $pdo->exec($sql);
                $this->db->insert(
                    "INSERT INTO migrations (filename, executed_at) VALUES (:filename, NOW())",
                    ['filename' => $filename]
                );
                $executed[] = $filename;
            } catch (PDOException $e) {
                echo "ERROR: {$filename} - " . $e->getMessage() . "\n";
            }
        }

        return $executed;
    }

    private function ensureMigrationsTable(): void
    {
        $this->db->getPdo()->exec("
            CREATE TABLE IF NOT EXISTS migrations (
                id INT AUTO_INCREMENT PRIMARY KEY,
                filename VARCHAR(255) NOT NULL UNIQUE,
                executed_at DATETIME NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
    }

    private function getExecutedMigrations(): array
    {
        $rows = $this->db->fetchAll("SELECT filename FROM migrations ORDER BY id ASC");
        return array_column($rows, 'filename');
    }

    private function getMigrationFiles(string $dir): array
    {
        if (!is_dir($dir)) {
            return [];
        }

        $files = [];

        foreach (scandir($dir) as $file) {
            if (pathinfo($file, PATHINFO_EXTENSION) === 'sql') {
                $files[] = $file;
            }
        }

        sort($files, SORT_NATURAL);

        return $files;
    }
}
