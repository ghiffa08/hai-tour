<?php
require_once __DIR__ . '/vendor/autoload.php';
use App\Core\Env;

try {
    Env::load(__DIR__ . '/.env');
    $pdo = new PDO("mysql:host=localhost;dbname=test_db;charset=utf8", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 1. Get Driver
    $driverNode = $pdo->query("SELECT id, name, email FROM users WHERE email = 'driver@haitour.id'")->fetch(PDO::FETCH_ASSOC);
    if (!$driverNode) die("Driver user not found.\n");
    
    $driverId = $driverNode['id'];
    echo "Driver: {$driverNode['name']} (ID: $driverId)\n";

    // 2. Check Messages
    echo "\n-- Messages in DB --\n";
    $msgs = $pdo->query("SELECT count(*) as cnt FROM chat_messages")->fetchColumn();
    echo "Total Messages: $msgs\n";

    // 3. Detailed Breakdown
    echo "\n-- Detailed Booking/Message/Driver Check --\n";
    $sql = "SELECT m.id as msg_id, m.booking_id, b.customer_name, b.schedule_id, s.driver_id as actual_driver_id
            FROM chat_messages m
            JOIN bookings b ON m.booking_id = b.id
            JOIN schedules s ON b.schedule_id = s.id
            LIMIT 5";
    $rows = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    
    foreach($rows as $r) {
        $match = ($r['actual_driver_id'] == $driverId) ? "MATCH" : "MISMATCH";
        echo "Msg #{$r['msg_id']} | Booking #{$r['booking_id']} | Schedule Driver ID: {$r['actual_driver_id']} | Status: $match\n";
    }

    // 4. Test Inbox Query Logic
    echo "\n-- Testing Inbox Query --\n";
    $sqlInbox = "SELECT b.id as booking_id
                 FROM bookings b
                 JOIN schedules s ON b.schedule_id = s.id
                 JOIN chat_messages m ON b.id = m.booking_id
                 WHERE s.driver_id = :driver_id
                 GROUP BY b.id";
    $stmt = $pdo->prepare($sqlInbox);
    $stmt->execute(['driver_id' => $driverId]);
    $inbox = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "Inbox Rows Found: " . count($inbox) . "\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
