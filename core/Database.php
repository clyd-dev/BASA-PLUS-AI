<?php

/**
 * BASA-PLUS-AI Database Connection
 * 
 * PDO-based database abstraction layer.
 * Designed for easy Laravel Eloquent migration.
 */

namespace Core;

use PDO;
use PDOStatement;

class Database
{
    public PDO $pdo;
    protected static ?Database $instance = null;

    public function __construct(array $config = [])
    {
        $host = $config['host'] ?? 'localhost';
        $port = $config['port'] ?? '3306';
        $dbname = $config['database'] ?? 'basa_plus_ai';
        $username = $config['username'] ?? 'root';
        $password = $config['password'] ?? '';
        $charset = $config['charset'] ?? 'utf8mb4';

        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}";
        
        try {
            $this->pdo = new PDO($dsn, $username, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (\PDOException $e) {
            throw new \Exception("Database connection failed: " . $e->getMessage());
        }

        self::$instance = $this;
    }

    /**
     * Get singleton instance
     */
    public static function getInstance(): ?Database
    {
        return self::$instance;
    }

    /**
     * Execute a query with optional bindings
     */
    public function query(string $sql, array $params = []): PDOStatement
    {
        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);
        return $statement;
    }

    /**
     * Fetch all results
     */
    public function fetchAll(string $sql, array $params = []): array
    {
        return $this->query($sql, $params)->fetchAll();
    }

    /**
     * Fetch single row
     */
    public function fetchOne(string $sql, array $params = []): ?array
    {
        $result = $this->query($sql, $params)->fetch();
        return $result ?: null;
    }

    /**
     * Fetch single column value
     */
    public function fetchColumn(string $sql, array $params = [], int $column = 0)
    {
        return $this->query($sql, $params)->fetchColumn($column);
    }

    /**
     * Insert record and return last insert ID
     */
    public function insert(string $table, array $data): int
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        
        $sql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";
        $this->query($sql, array_values($data));
        
        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Update record(s)
     */
    public function update(string $table, array $data, array $where): int
    {
        $setClause = implode(', ', array_map(fn($col) => "{$col} = ?", array_keys($data)));
        $whereClause = implode(' AND ', array_map(fn($col) => "{$col} = ?", array_keys($where)));
        
        $sql = "UPDATE {$table} SET {$setClause} WHERE {$whereClause}";
        $params = array_merge(array_values($data), array_values($where));
        
        $statement = $this->query($sql, $params);
        return $statement->rowCount();
    }

    /**
     * Delete record(s)
     */
    public function delete(string $table, array $where): int
    {
        $whereClause = implode(' AND ', array_map(fn($col) => "{$col} = ?", array_keys($where)));
        
        $sql = "DELETE FROM {$table} WHERE {$whereClause}";
        $statement = $this->query($sql, array_values($where));
        
        return $statement->rowCount();
    }

    /**
     * Begin transaction
     */
    public function beginTransaction(): bool
    {
        return $this->pdo->beginTransaction();
    }

    /**
     * Commit transaction
     */
    public function commit(): bool
    {
        return $this->pdo->commit();
    }

    /**
     * Rollback transaction
     */
    public function rollback(): bool
    {
        return $this->pdo->rollBack();
    }

    /**
     * Run migrations
     */
    public function runMigrations(): void
    {
        $this->createMigrationsTable();
        $appliedMigrations = $this->getAppliedMigrations();

        $migrationsPath = Application::$app->rootPath . '/database/migrations';
        $files = scandir($migrationsPath);
        $toApplyMigrations = [];

        foreach ($files as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }
            if (!in_array($file, $appliedMigrations)) {
                $toApplyMigrations[] = $file;
            }
        }

        foreach ($toApplyMigrations as $migration) {
            $migrationInstance = require $migrationsPath . '/' . $migration;
            
            $this->log("Applying migration: {$migration}");
            $migrationInstance->up();
            $this->saveMigration($migration);
            $this->log("Applied migration: {$migration}");
        }

        if (empty($toApplyMigrations)) {
            $this->log("All migrations are already applied.");
        }
    }

    /**
     * Create migrations tracking table
     */
    protected function createMigrationsTable(): void
    {
        $sql = "CREATE TABLE IF NOT EXISTS migrations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            migration VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        
        $this->pdo->exec($sql);
    }

    /**
     * Get list of applied migrations
     */
    protected function getAppliedMigrations(): array
    {
        $result = $this->fetchAll("SELECT migration FROM migrations");
        return array_column($result, 'migration');
    }

    /**
     * Save migration record
     */
    protected function saveMigration(string $migration): void
    {
        $this->insert('migrations', ['migration' => $migration]);
    }

    /**
     * Log message
     */
    protected function log(string $message): void
    {
        echo "[" . date('Y-m-d H:i:s') . "] {$message}" . PHP_EOL;
    }
}
