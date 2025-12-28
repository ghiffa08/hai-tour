<?php
require_once __DIR__ . '/vendor/autoload.php';
use App\Core\Env;

try {
    Env::load(__DIR__ . '/.env');
    $pdo = new PDO("mysql:host=localhost;dbname=test_db;charset=utf8", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Updating schedules...\n";
    // Update all schedules assigned to ID 7 to ID 2 (current logged in driver in debug)
    // In a real app we wouldn't do this blindly, but this is to fix the test data state
    $count = $pdo->exec("UPDATE schedules SET driver_id = 2 WHERE driver_id = 7");
    
    echo "Updated $count schedules from Driver ID 7 to Driver ID 2.\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
