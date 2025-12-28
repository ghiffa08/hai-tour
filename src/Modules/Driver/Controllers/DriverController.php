<?php

namespace App\Modules\Driver\Controllers;

use App\Core\Controller;
use App\Modules\Auth\Middleware\AuthMiddleware;
use App\Modules\Shuttle\Models\Schedule;
use PDO;

class DriverController extends Controller {

    public function getMiddleware() {
        return [AuthMiddleware::class];
    }

    public function index() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $driverId = $_SESSION['user_id'];
        
        // Fetch Today's Schedules
        $model = new Schedule();
        $date = date('Y-m-d');
        
        // Custom query to get assigned trips
        $sql = "SELECT s.*, r.origin, r.destination, r.estimated_duration, v.plate_number 
                FROM schedules s
                JOIN routes r ON s.route_id = r.id
                JOIN vehicles v ON s.vehicle_id = v.id
                WHERE s.driver_id = :driver_id
                AND DATE(s.departure_time) >= :date
                ORDER BY s.departure_time ASC";
        
        $stmt = $model->getDb()->prepare($sql);
        $stmt->execute(['driver_id' => $driverId, 'date' => $date]);
        $trips = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->view('index', [
            'title' => 'Driver Console',
            'trips' => $trips
        ]);
    }

    public function trip($id) {
        $model = new Schedule();
        // Custom query to fetch plate_number which is missing in getWithDetails
        $sql = "SELECT s.*, r.origin, r.destination, s.departure_time, v.plate_number, v.type as vehicle_type 
                FROM schedules s
                JOIN routes r ON s.route_id = r.id
                JOIN vehicles v ON s.vehicle_id = v.id
                WHERE s.id = :id";
        
        $stmt = $model->getDb()->prepare($sql);
        $stmt->execute(['id' => $id]);
        $trip = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$trip) {
            echo "Trip not found";
            return;
        }

        // Fetch Passengers
        $sqlPassengers = "SELECT b.id, b.booking_code, b.customer_name, b.customer_phone, 
                                 bs.seat_number, b.pickup_type, b.pickup_address, 
                                 b.pickup_latitude, b.pickup_longitude, b.pickup_status
                          FROM bookings b
                          JOIN booking_seats bs ON b.id = bs.booking_id
                          WHERE b.schedule_id = :id AND b.status IN ('confirmed', 'pending')
                          ORDER BY bs.seat_number ASC";
        
        $stmtP = $model->getDb()->prepare($sqlPassengers);
        $stmtP->execute(['id' => $id]);
        $passengers = $stmtP->fetchAll(PDO::FETCH_ASSOC);

        // Coordinate Lookup (Mocking Geocoding Service)
        // In production, this should come from the 'shuttle_points' table or 'routes' lat/long columns
        $cityCoords = [
            'Jakarta' => ['lat' => -6.1751, 'lng' => 106.8650],
            'Bandung' => ['lat' => -6.9175, 'lng' => 107.6191],
            'Cirebon' => ['lat' => -6.7320, 'lng' => 108.5523],
            'Semarang' => ['lat' => -6.9667, 'lng' => 110.4167],
            'Surabaya' => ['lat' => -7.2575, 'lng' => 112.7521],
            'Yogyakarta' => ['lat' => -7.7955, 'lng' => 110.3695],
            'Solo' => ['lat' => -7.5697, 'lng' => 110.8249],
            'Malang' => ['lat' => -7.9797, 'lng' => 112.6304],
            'Bogor' => ['lat' => -6.5971, 'lng' => 106.8060],
            'Bekasi' => ['lat' => -6.2383, 'lng' => 106.9756],
            'Tangerang' => ['lat' => -6.1732, 'lng' => 106.6300]
        ];

        // Helper to fuzzy find coords
        $getCoords = function($city) use ($cityCoords) {
            foreach ($cityCoords as $name => $coords) {
                if (stripos($city, $name) !== false) return $coords;
            }
            return $cityCoords['Jakarta']; // Default fallback
        };

        $originCoords = $getCoords($trip['origin']);
        $destCoords = $getCoords($trip['destination']);

        $this->view('trip', [
            'title' => 'Trip #' . $id,
            'trip' => $trip,
            'passengers' => $passengers,
            'originCoords' => $originCoords,
            'destCoords' => $destCoords
        ]);
    }
    public function inbox() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $driverId = $_SESSION['user_id'];
        
        $model = new Schedule();
        // Fetch active chats:
        // Join chat_messages with bookings.
        // Where booking.driver_id is current driver (or via schedule).
        // Group by booking_id.
        // Show ALL chats for this driver's schedules
        $sql = "SELECT b.id as booking_id, b.booking_code, b.customer_name, 
                       MAX(m.created_at) as last_message_time,
                       (SELECT message FROM chat_messages WHERE booking_id = b.id ORDER BY created_at DESC LIMIT 1) as last_message,
                       (SELECT COUNT(*) FROM chat_messages WHERE booking_id = b.id AND is_read = 0 AND sender_id != :driver_id) as unread_count
                FROM bookings b
                JOIN schedules s ON b.schedule_id = s.id
                JOIN chat_messages m ON b.id = m.booking_id
                WHERE s.driver_id = :driver_id
                GROUP BY b.id
                ORDER BY last_message_time DESC";

        $stmt = $model->getDb()->prepare($sql);
        $stmt->execute(['driver_id' => $driverId]);
        $chats = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->view('inbox', [
            'title' => 'Pesan Masuk',
            'chats' => $chats
        ]);
    }
    public function updatePickupStatus($bookingId) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }

        $status = $_POST['status'] ?? 'pending';
        // Validate ENUM
        if (!in_array($status, ['pending', 'picked_up', 'no_show'])) {
            echo json_encode(['success' => false, 'message' => 'Invalid status']);
            return;
        }

        $model = new Schedule(); // Using Schedule model to access DB
        $stmt = $model->getDb()->prepare("UPDATE bookings SET pickup_status = :status WHERE id = :id");
        $res = $stmt->execute(['status' => $status, 'id' => $bookingId]);

        echo json_encode(['success' => $res]);
    }
}
