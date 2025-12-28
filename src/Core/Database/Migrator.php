<?php

namespace App\Core\Database;

use App\Core\Model;
use PDO;

class Migrator extends Model {
    
    public function run() {
        $this->createMigrationsTable();
        $appliedMigrations = $this->getAppliedMigrations();

        $files = scandir(__DIR__ . '/../../../database/migrations');
        echo "Found files: " . implode(', ', $files) . PHP_EOL;

        $toApply = array_diff($files, $appliedMigrations);
        echo "To Apply: " . implode(', ', $toApply) . PHP_EOL;

        foreach ($toApply as $file) {
            if ($file === '.' || $file === '..') continue;

            $path = __DIR__ . '/../../../database/migrations/' . $file;
            echo "Loading: $path" . PHP_EOL;
            require_once $path;
            
            $className = $this->getClassNameFromFile($file);
            echo "Checking Class: $className" . PHP_EOL;
            
            if (class_exists($className)) {
                echo "Migrating: $file" . PHP_EOL;
                $migration = new $className();
                $migration->up();
                
                $this->logMigration($file);
                echo "Migrated:  $file" . PHP_EOL;
            } else {
                 echo "Class $className not found!" . PHP_EOL;
            }
        }
    }

    protected function createMigrationsTable() {
        $this->db->exec("CREATE TABLE IF NOT EXISTS migrations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            migration VARCHAR(255),
            crated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
    }

    protected function getAppliedMigrations() {
        $stmt = $this->db->prepare("SELECT migration FROM migrations");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    protected function logMigration($file) {
        $stmt = $this->db->prepare("INSERT INTO migrations (migration) VALUES (:migration)");
        $stmt->execute(['migration' => $file]);
    }

    protected function getClassNameFromFile($file) {
        // Remove .php
        $name = basename($file, '.php');
        // matches YYYY_MM_DD_HHMMSS_name
        if (preg_match('/^\d+_\d+_\d+_\d+_(.*)$/', $name, $matches)) {
            $name = $matches[1];
        }
        
        // Snake to PascalCase
        return str_replace('_', '', ucwords($name, '_'));
    }
}
