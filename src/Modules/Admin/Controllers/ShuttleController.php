<?php

namespace App\Modules\Admin\Controllers;

use App\Core\Controller;
use App\Modules\Shuttle\Models\Schedule;
use App\Modules\Shuttle\Models\Route;
use PDO;

class ShuttleController extends Controller {

    // Ideally add Middleware check here for Admin Role
    
    public function index() {
        $weekStart = date('Y-m-d');
        $weekEnd = date('Y-m-d', strtotime('+7 days'));
        
        $model = new Schedule();
        $sql = "SELECT s.*, r.origin, r.destination, v.plate_number, v.type as vehicle_type,
                (SELECT COUNT(*) FROM booking_seats bs JOIN bookings b ON bs.booking_id = b.id WHERE b.schedule_id = s.id AND b.status != 'cancelled') as booked_seats
                FROM schedules s
                JOIN routes r ON s.route_id = r.id
                JOIN vehicles v ON s.vehicle_id = v.id
                WHERE DATE(s.departure_time) BETWEEN :start AND :end
                ORDER BY s.departure_time ASC";
        
        $stmt = $model->getDb()->prepare($sql);
        $stmt->execute(['start' => $weekStart, 'end' => $weekEnd]);
        $schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->view('shuttle/index', [
            'title' => 'Shuttle Management',
            'schedules' => $schedules,
            'baseUrl' => $this->getBaseUrl()
        ]);
    }

    public function create() {
        $routeModel = new Route();
        $routes = $routeModel->getAllActive();
        
        // Quick vehicle fetch
        $vehicles = $routeModel->getDb()->query("SELECT * FROM vehicles WHERE status = 'active'")->fetchAll(PDO::FETCH_ASSOC);

        $this->view('shuttle/create', [
            'title' => 'Tambah Jadwal',
            'routes' => $routes,
            'vehicles' => $vehicles
        ]);
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /admin/shuttle'); // Updated URL
            exit;
        }

        $routeId = $_POST['route_id'];
        $vehicleId = $_POST['vehicle_id'];
        $date = $_POST['date'];
        $time = $_POST['time'];
        $price = $_POST['price'];

        $departureTime = "$date $time";
        
        // Estimate arrival (Mock logic: +3 hours)
        $arrivalTime = date('Y-m-d H:i:s', strtotime($departureTime) + (3 * 3600));

        $model = new Schedule();
        $stmt = $model->getDb()->prepare("INSERT INTO schedules (route_id, vehicle_id, departure_time, arrival_time, price, status, created_at) VALUES (?, ?, ?, ?, ?, 'scheduled', NOW())");
        
        try {
            $stmt->execute([$routeId, $vehicleId, $departureTime, $arrivalTime, $price]);
            header('Location: /admin/shuttle'); // Updated URL
        } catch (\Exception $e) {
            die("Error creating schedule: " . $e->getMessage());
        }
    }

    public function manifest($id) {
        $model = new Schedule();
        $schedule = $model->getWithDetails($id);
        
        if (!$schedule) {
            die("Schedule not found");
        }

        $stmt = $model->getDb()->prepare("SELECT b.*, bs.seat_number, bs.price as seat_price 
            FROM bookings b 
            JOIN booking_seats bs ON b.id = bs.booking_id 
            WHERE b.schedule_id = ? AND b.status != 'cancelled' 
            ORDER BY bs.seat_number ASC");
        
        $stmt->execute([$id]);
        $passengers = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->view('shuttle/manifest', [
            'title' => 'Manifest Penumpang',
            'schedule' => $schedule,
            'passengers' => $passengers
        ]);
    }
    
    // Quick helper
    private function getBaseUrl() { 
        // Based on Router logic, simple relative or root
        return ''; 
    }
}
