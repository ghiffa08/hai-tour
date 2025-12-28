<?php
require_once __DIR__ . '/vendor/autoload.php';
use App\Core\Env;

try {
    Env::load(__DIR__ . '/.env');
    $pdo = new PDO(
        "mysql:host=" . Env::get('DB_HOST', 'localhost') . ";dbname=" . Env::get('DB_NAME', 'test_db'),
        Env::get('DB_USER', 'root'), 
        Env::get('DB_PASS', '')
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Checking columns for 'vehicles' table...\n";
    $cols = $pdo->query("DESCRIBE vehicles")->fetchAll(PDO::FETCH_COLUMN);

    if (!in_array('seat_layout', $cols)) {
        echo "Adding 'seat_layout' column (JSON)...\n";
        $pdo->exec("ALTER TABLE vehicles ADD COLUMN seat_layout JSON DEFAULT NULL AFTER capacity");
        echo "Column added successfully.\n";
    } else {
        echo "Column 'seat_layout' already exists.\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
