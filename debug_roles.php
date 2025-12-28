<?php
require_once __DIR__ . '/vendor/autoload.php';
use App\Core\Env;

try {
    Env::load(__DIR__ . '/.env');
    $pdo = new PDO("mysql:host=localhost;dbname=test_db;charset=utf8", 'root', '');
    
    $rows = $pdo->query("SELECT id, name FROM roles")->fetchAll(PDO::FETCH_ASSOC);
    foreach($rows as $r) {
        echo "ROLE: " . $r['id'] . "=" . $r['name'] . "\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
