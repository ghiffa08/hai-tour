<?php
require_once __DIR__ . '/vendor/autoload.php';
use App\Core\Env;

try {
    Env::load(__DIR__ . '/.env');
    $pdo = new PDO("mysql:host=".Env::get('DB_HOST').";dbname=".Env::get('DB_NAME'), Env::get('DB_USER'), Env::get('DB_PASS'));
    
    $stmt = $pdo->query("SELECT id, type, seat_layout FROM vehicles LIMIT 3");
    $vehicles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($vehicles as $v) {
        echo "Vehicle: " . $v['type'] . "\n";
        echo "Layout: " . $v['seat_layout'] . "\n\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
