<?php
require_once __DIR__ . '/vendor/autoload.php';
use App\Core\Env;

try {
    Env::load(__DIR__ . '/.env');
    $host = Env::get('DB_HOST', 'localhost');
    $dbname = Env::get('DB_NAME', 'test_db');
    $username = Env::get('DB_USER', 'root');
    $password = Env::get('DB_PASS', '');
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    
    echo "USERS Columns:\n";
    $stmt = $pdo->query("DESCRIBE users");
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $col) {
        echo $col['Field'] . "\n";
    }

    echo "\nROLES Columns:\n";
    $stmt = $pdo->query("DESCRIBE roles");
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $col) {
        echo $col['Field'] . "\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
