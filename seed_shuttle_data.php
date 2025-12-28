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
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Cleaning up old shuttle data...\n";
    // Order matters if FK checks somehow persist or Cascade fails
    try {
        $pdo->exec("SET FOREIGN_KEY_CHECKS=0");
        
        echo "Deleting booking_seats...\n";
        $pdo->exec("DELETE FROM booking_seats");
        $pdo->exec("ALTER TABLE booking_seats AUTO_INCREMENT = 1");
        
        echo "Deleting bookings...\n";
        $pdo->exec("DELETE FROM bookings");
        $pdo->exec("ALTER TABLE bookings AUTO_INCREMENT = 1");
        
        echo "Deleting schedules...\n";
        $pdo->exec("DELETE FROM schedules");
        $pdo->exec("ALTER TABLE schedules AUTO_INCREMENT = 1");
        
        echo "Deleting vehicles...\n";
        $pdo->exec("DELETE FROM vehicles");
        $pdo->exec("ALTER TABLE vehicles AUTO_INCREMENT = 1");
        
        echo "Deleting route_points...\n";
        $pdo->exec("DELETE FROM route_points");
        $pdo->exec("ALTER TABLE route_points AUTO_INCREMENT = 1");

        echo "Deleting routes...\n";
        $pdo->exec("DELETE FROM routes");
        $pdo->exec("ALTER TABLE routes AUTO_INCREMENT = 1");
        
        $pdo->exec("SET FOREIGN_KEY_CHECKS=1");
    } catch (PDOException $e) {
        die("Cleanup Failed: " . $e->getMessage());
    }

    echo "Seeding Vehicles...\n";
    
    // Helper to generate coordinates
    $genLayout = function($capacity, $cols) {
        $layout = [];
        $padding = 20;
        $gapX = 80;
        $gapY = 80;
        $startY = 100;

        for ($i = 1; $i <= $capacity; $i++) {
            if ($i === 1) {
                // Co-pilot
                $x = $padding;
                $y = $padding;
            } else {
                $idx = $i - 2;
                $col = $idx % $cols;
                $row = floor($idx / $cols);
                $x = $padding + ($col * $gapX);
                $y = $startY + ($row * $gapY);
            }
            $layout[] = ['seat_number' => $i, 'x' => $x, 'y' => $y];
        }
        return json_encode($layout);
    };

    $layoutPremiere = $genLayout(10, 3);
    $layoutExecutive = $genLayout(14, 3); 
    $layoutElf = $genLayout(19, 4);

    $pdo->exec("INSERT INTO vehicles (plate_number, type, capacity, status, seat_layout) VALUES 
        ('D 1234 HTR', 'Hiace Premiere', 10, 'active', '$layoutPremiere'),
        ('B 5678 HTR', 'Hiace Executive', 14, 'active', '$layoutExecutive'),
        ('E 9012 HTR', 'Elf Long', 19, 'active', '$layoutElf')
    ");
    
    // Fetch IDs safely
    $vehicleId1 = $pdo->query("SELECT id FROM vehicles WHERE plate_number='D 1234 HTR'")->fetchColumn();
    $vehicleId2 = $pdo->query("SELECT id FROM vehicles WHERE plate_number='B 5678 HTR'")->fetchColumn();
    $vehicleId3 = $pdo->query("SELECT id FROM vehicles WHERE plate_number='E 9012 HTR'")->fetchColumn();

    echo "Seeding Routes...\n";
    $routes = [
        ['Bandung', 'Jakarta', 150.5, 180, 120000],
        ['Jakarta', 'Bandung', 150.5, 180, 120000],
        ['Bandung', 'Cirebon', 130.0, 200, 110000],
        ['Cirebon', 'Bandung', 130.0, 200, 110000],
        ['Jakarta', 'Cirebon', 220.0, 240, 175000],
    ];

    $stmtRoute = $pdo->prepare("INSERT INTO routes (origin, destination, distance_km, estimated_duration, base_price) VALUES (?, ?, ?, ?, ?)");
    
    foreach ($routes as $route) {
        $stmtRoute->execute($route);
    }
    
    // Get Route IDs
    $routeJakartaBandung = $pdo->query("SELECT id FROM routes WHERE origin='Jakarta' AND destination='Bandung'")->fetchColumn();
    $routeBandungJakarta = $pdo->query("SELECT id FROM routes WHERE origin='Bandung' AND destination='Jakarta'")->fetchColumn();
    $routeBandungCirebon = $pdo->query("SELECT id FROM routes WHERE origin='Bandung' AND destination='Cirebon'")->fetchColumn();

    echo "Seeding/Ensuring Driver User...\n";
    // 1. Ensure Role exists (simplified)
    $driverRoleId = $pdo->query("SELECT id FROM roles WHERE name='driver'")->fetchColumn();
    if (!$driverRoleId) {
        $pdo->exec("INSERT INTO roles (name) VALUES ('driver')");
        $driverRoleId = $pdo->lastInsertId();
    }

    // 2. Create Driver User
    $driverEmail = 'driver@haitour.id';
    $password = password_hash('password', PASSWORD_BCRYPT); // Default password
    $pdo->prepare("INSERT INTO users (name, email, password, role_id, status) VALUES (?, ?, ?, ?, 1) ON DUPLICATE KEY UPDATE id=LAST_INSERT_ID(id)")
        ->execute(['Budi Driver', $driverEmail, $password, $driverRoleId]);
    $driverId = $pdo->lastInsertId();
    
    // Also ensure Admin user
    $adminRoleId = $pdo->query("SELECT id FROM roles WHERE name='admin'")->fetchColumn();
    if (!$adminRoleId) {
        $pdo->exec("INSERT INTO roles (name) VALUES ('admin')");
        $adminRoleId = $pdo->lastInsertId();
    }
    $pdo->prepare("INSERT INTO users (name, email, password, role_id, status) VALUES (?, ?, ?, ?, 1) ON DUPLICATE KEY UPDATE id=LAST_INSERT_ID(id)")
            ->execute(['Admin', 'admin@haitour.id', $password, $adminRoleId]);

    // 3. Update Settings
    echo "Seeding Settings...\n";
    $pdo->exec("INSERT INTO settings (name, val, type) VALUES ('site_title', 'HAITOUR Admin', 'text') ON DUPLICATE KEY UPDATE val='HAITOUR Admin'");
    $pdo->exec("INSERT INTO settings (name, val, type) VALUES ('site_logo', '/stisla/assets/img/avatar/avatar-1.png', 'image') ON DUPLICATE KEY UPDATE val=val");

    // 4. Seeding Shuttle Points
    echo "Seeding Shuttle Points...\n";
    $pdo->exec("DELETE FROM shuttle_points");
    $pdo->exec("ALTER TABLE shuttle_points AUTO_INCREMENT = 1");
    
    $points = [
        ['Pool HAITOUR Pasteur', '32', '32.73', '32.73.01', 'Jl. Dr. Djunjunan No. 123, Bandung, Jawa Barat'],
        ['Pool HAITOUR Dipatiukur', '32', '32.73', '32.73.02', 'Jl. Dipati Ukur No. 50, Bandung, Jawa Barat'],
        ['Pool HAITOUR Buah Batu', '32', '32.73', '32.73.03', 'Jl. Buah Batu No. 200, Bandung, Jawa Barat'],
        ['Pool HAITOUR Cirebon', '32', '32.74', '32.74.01', 'Jl. Cipto Mangunkusumo No. 22, Cirebon, Jawa Barat'],
        ['Pool HAITOUR Fatmawati', '31', '31.74', '31.74.01', 'Jl. RS. Fatmawati No. 90, Jakarta Selatan'],
        ['Pool HAITOUR Kelapa Gading', '31', '31.72', '31.72.01', 'Jl. Boulevard Raya, Jakarta Utara'],
        ['Bandara Soekarno Hatta', '36', '36.71', '36.71.01', 'Terminal 3 Ultimate, Tangerang'],
        ['Bandara Husein Sastranegara', '32', '32.73', '32.73.04', 'Jl. Pajajaran, Bandung'],
        ['Rest Area KM 57', '32', '32.15', '32.15.01', 'Tol Jakarta-Cikampek KM 57'],
        ['Rest Area KM 102', '32', '32.09', '32.09.01', 'Tol Cipali KM 102'],
    ];

    $stmtPoint = $pdo->prepare("INSERT INTO shuttle_points (name, province_code, city_code, district_code, full_address) VALUES (?, ?, ?, ?, ?)");
    foreach ($points as $pt) {
        $stmtPoint->execute($pt);
    }

    echo "Seeding Schedules (Next 7 Days)...\n";
    $stmtSchedule = $pdo->prepare("INSERT INTO schedules (route_id, vehicle_id, driver_id, departure_time, arrival_time, price, status) VALUES (?, ?, ?, ?, ?, ?, 'scheduled')");
    
    $times = ['06:00:00', '09:00:00', '13:00:00', '17:00:00', '20:00:00'];
    $scheduleIds = [];
    
    for ($i = 0; $i < 7; $i++) {
        $date = date('Y-m-d', strtotime("+$i days"));
        
        foreach ($times as $time) {
            $departure = "$date $time";
            $arrival = date('Y-m-d H:i:s', strtotime($departure) + (3 * 3600)); // +3 hours mock
            
            // Randomize vehicle usage
             $vId = ($i % 2 == 0) ? $vehicleId1 : $vehicleId2;

            if ($routeBandungJakarta) {
                $stmtSchedule->execute([$routeBandungJakarta, $vId, $driverId, $departure, $arrival, 120000]);
                $scheduleIds[] = $pdo->lastInsertId();
            }
            
            if ($routeJakartaBandung) {
                $stmtSchedule->execute([$routeJakartaBandung, $vId, $driverId, $departure, $arrival, 120000]);
                 $scheduleIds[] = $pdo->lastInsertId();
            }

            if ($routeBandungCirebon && ($time == '09:00:00' || $time == '17:00:00')) { // Less freq
                $stmtSchedule->execute([$routeBandungCirebon, $vehicleId3, $driverId, $departure, $arrival, 110000]);
                 $scheduleIds[] = $pdo->lastInsertId();
            }
        }
    }

    echo "Seeding Dummy Bookings...\n";
    $firstNames = ['Agus', 'Budi', 'Citra', 'Dewi', 'Eko', 'Fajar', 'Gita', 'Hadi', 'Indah', 'Joko'];
    $lastNames = ['Susanto', 'Pratama', 'Dewi', 'Saputra', 'Wibowo', 'Kusuma', 'Sari', 'Wijaya', 'Lestari', 'Santoso'];

    $stmtBooking = $pdo->prepare("INSERT INTO bookings 
                (booking_code, schedule_id, customer_name, customer_email, customer_phone, total_price, status, payment_status, 
                pickup_type, pickup_latitude, pickup_longitude, pickup_address, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmtSeat = $pdo->prepare("INSERT INTO booking_seats (booking_id, seat_number, price) VALUES (?, ?, ?)");

    // Create bookings for 30% of schedules
    foreach ($scheduleIds as $schId) {
        if (rand(1, 100) > 30) continue;

        $numPassengers = rand(1, 3);
        $firstName = $firstNames[array_rand($firstNames)];
        $lastName = $lastNames[array_rand($lastNames)];
        $name = "$firstName POOL";
        $email = strtolower($firstName) . "@example.com";
        $phone = "0812" . rand(10000000, 99999999);
        $pickupType = rand(0, 1) ? 'pool' : 'pickup';
        $lat = $pickupType == 'pickup' ? -6.9175 + (rand(-100, 100) / 10000) : null;
        $lng = $pickupType == 'pickup' ? 107.6191 + (rand(-100, 100) / 10000) : null;
        $addr = $pickupType == 'pickup' ? 'Jl. Contoh Saja No. ' . rand(1, 100) : null;

        // Base price map (simplified)
        $pricePerSeat = 120000; 
        $totalPrice = $pricePerSeat * $numPassengers;
        $code = 'HTR-' . strtoupper(substr(md5(uniqid()), 0, 6));
        $status = rand(0, 1) ? 'confirmed' : 'pending';
        $payment = $status == 'confirmed' ? 'paid' : 'unpaid';

        $stmtBooking->execute([$code, $schId, $name, $email, $phone, $totalPrice, $status, $payment, $pickupType, $lat, $lng, $addr]);
        $bookingId = $pdo->lastInsertId();

        // Assign seats
        $seats = [];
        while(count($seats) < $numPassengers) {
            $s = rand(1, 14); // Assuming max 14 for now (safe range)
            if (!in_array($s, $seats)) $seats[] = $s;
        }

        foreach($seats as $seat) {
            try {
                $stmtSeat->execute([$bookingId, $seat, $pricePerSeat]);
            } catch (Exception $e) { /* Ignore duplicate seat collision for dummy data */ }
        }
    }

    echo "Seeding Complete! User: admin@haitour.id / password | Driver: driver@haitour.id / password\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
