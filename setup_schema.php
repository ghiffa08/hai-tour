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
    
    // settings
    echo "Creating settings table...\n";
    $pdo->exec("CREATE TABLE IF NOT EXISTS settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL UNIQUE,
        val TEXT,
        type VARCHAR(50) DEFAULT 'text',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    
    // Seed settings
    $pdo->exec("INSERT INTO settings (name, val, type) VALUES ('site_title', 'HaiPHP Admin', 'text') ON DUPLICATE KEY UPDATE val=val");
    $pdo->exec("INSERT INTO settings (name, val, type) VALUES ('site_logo', '/stisla/assets/img/avatar/avatar-1.png', 'image') ON DUPLICATE KEY UPDATE val=val");

    // users columns
    echo "Updating users table...\n";
    $userCols = $pdo->query("DESCRIBE users")->fetchAll(PDO::FETCH_COLUMN);
    
    if (!in_array('name', $userCols)) $pdo->exec("ALTER TABLE users ADD COLUMN name VARCHAR(255) NOT NULL AFTER id");
    if (!in_array('phone', $userCols)) $pdo->exec("ALTER TABLE users ADD COLUMN phone VARCHAR(20) NULL AFTER email");
    if (!in_array('first_name', $userCols)) $pdo->exec("ALTER TABLE users ADD COLUMN first_name VARCHAR(255) NULL AFTER id");
    if (!in_array('last_name', $userCols)) $pdo->exec("ALTER TABLE users ADD COLUMN last_name VARCHAR(255) NULL AFTER first_name");
    if (!in_array('avatar', $userCols)) $pdo->exec("ALTER TABLE users ADD COLUMN avatar VARCHAR(255) NULL AFTER email");
    if (!in_array('status', $userCols)) $pdo->exec("ALTER TABLE users ADD COLUMN status TINYINT(1) DEFAULT 1 AFTER role_id");
    if (!in_array('last_login', $userCols)) $pdo->exec("ALTER TABLE users ADD COLUMN last_login DATETIME NULL");
    if (!in_array('last_login_ip', $userCols)) $pdo->exec("ALTER TABLE users ADD COLUMN last_login_ip VARCHAR(45) NULL");
    if (!in_array('google_id', $userCols)) $pdo->exec("ALTER TABLE users ADD COLUMN google_id VARCHAR(255) NULL UNIQUE AFTER email");

    // roles columns
    echo "Updating roles table...\n";
    $roleCols = $pdo->query("DESCRIBE roles")->fetchAll(PDO::FETCH_COLUMN);
    
    if (!in_array('guard_name', $roleCols)) $pdo->exec("ALTER TABLE roles ADD COLUMN guard_name VARCHAR(255) DEFAULT 'web' AFTER name");
    if (!in_array('description', $roleCols)) $pdo->exec("ALTER TABLE roles ADD COLUMN description TEXT NULL AFTER guard_name");
    
    // --- SHUTTLE APP TABLES ---
    
    echo "Creating vehicles table...\n";
    $pdo->exec("CREATE TABLE IF NOT EXISTS vehicles (
        id INT AUTO_INCREMENT PRIMARY KEY,
        plate_number VARCHAR(20) NOT NULL,
        type VARCHAR(50) NOT NULL, -- e.g. 'Hiace Premiere'
        capacity INT NOT NULL,
        status ENUM('active','maintenance','inactive') DEFAULT 'active',
        seat_layout JSON NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    
    // Ensure column exists if table already existed (for smooth migration)
    $vehCols = $pdo->query("DESCRIBE vehicles")->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('seat_layout', $vehCols)) $pdo->exec("ALTER TABLE vehicles ADD COLUMN seat_layout JSON NULL AFTER status");

    echo "Creating routes table...\n";
    $pdo->exec("CREATE TABLE IF NOT EXISTS routes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        origin VARCHAR(100) NOT NULL,
        destination VARCHAR(100) NOT NULL,
        distance_km DECIMAL(10,2) DEFAULT 0.00,
        estimated_duration INT DEFAULT 0, -- in minutes
        base_price DECIMAL(10,2) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    echo "Creating shuttle_points table...\n";
    $pdo->exec("CREATE TABLE IF NOT EXISTS shuttle_points (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        province_code VARCHAR(10),
        city_code VARCHAR(10),
        district_code VARCHAR(10),
        full_address TEXT,
        latitude DECIMAL(10,8),
        longitude DECIMAL(11,8),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");


    echo "Creating route_points table (optional stops)...\n";
    $pdo->exec("CREATE TABLE IF NOT EXISTS route_points (
        id INT AUTO_INCREMENT PRIMARY KEY,
        route_id INT NOT NULL,
        name VARCHAR(100) NOT NULL,
        address TEXT,
        latitude DECIMAL(10,8),
        longitude DECIMAL(11,8),
        ordering INT DEFAULT 0,
        FOREIGN KEY (route_id) REFERENCES routes(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    echo "Creating schedules table...\n";
    $pdo->exec("CREATE TABLE IF NOT EXISTS schedules (
        id INT AUTO_INCREMENT PRIMARY KEY,
        route_id INT NOT NULL,
        vehicle_id INT NOT NULL,
        driver_id INT DEFAULT NULL, -- Linked to users table
        departure_time DATETIME NOT NULL,
        arrival_time DATETIME NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        status ENUM('scheduled','boarding','departed','completed','cancelled') DEFAULT 'scheduled',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (route_id) REFERENCES routes(id) ON DELETE CASCADE,
        FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    echo "Creating bookings table...\n";
    $pdo->exec("CREATE TABLE IF NOT EXISTS bookings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        booking_code VARCHAR(20) NOT NULL UNIQUE,
        schedule_id INT NOT NULL,
        user_id INT DEFAULT NULL, -- Nullable for guest checkout
        customer_name VARCHAR(100) NOT NULL,
        customer_email VARCHAR(100) NOT NULL,
        customer_phone VARCHAR(20) NOT NULL,
        total_price DECIMAL(10,2) NOT NULL,
        payment_status ENUM('unpaid','paid','refunded') DEFAULT 'unpaid',
        status ENUM('pending','confirmed','cancelled') DEFAULT 'pending',
        pickup_type ENUM('pool','pickup') DEFAULT 'pool',
        pickup_latitude DECIMAL(10,8) NULL,
        pickup_longitude DECIMAL(11,8) NULL,
        pickup_address TEXT NULL,
        pickup_status ENUM('pending','picked_up','no_show') DEFAULT 'pending',
        expires_at DATETIME NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (schedule_id) REFERENCES schedules(id) ON DELETE CASCADE
        -- FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // Ensure pickup_status exists if table already existed (migration)
    $bookingCols = $pdo->query("DESCRIBE bookings")->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('pickup_status', $bookingCols)) $pdo->exec("ALTER TABLE bookings ADD COLUMN pickup_status ENUM('pending','picked_up','no_show') DEFAULT 'pending' AFTER pickup_address");

    echo "Creating booking_seats table...\n";
    $pdo->exec("CREATE TABLE IF NOT EXISTS booking_seats (
        id INT AUTO_INCREMENT PRIMARY KEY,
        booking_id INT NOT NULL,
        seat_number INT NOT NULL,
        passenger_name VARCHAR(100) NULL,
        price DECIMAL(10,2) NOT NULL,
        FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
        UNIQUE KEY unique_seat_schedule (booking_id, seat_number) -- Simplified unique constraint, ideally needs schedule_id check too but acceptable for now
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    echo "Creating chat_messages table...\n";
    $pdo->exec("CREATE TABLE IF NOT EXISTS chat_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        booking_id INT NOT NULL,
        sender_id INT NOT NULL, -- User ID of who sent the message
        message TEXT NOT NULL,
        is_read TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
        -- FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE -- Optional strict check
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    echo "Schema updated successfully!\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
