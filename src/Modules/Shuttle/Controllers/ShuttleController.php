<?php

namespace App\Modules\Shuttle\Controllers;

use App\Core\Controller;
use App\Modules\Shuttle\Models\Route;
use App\Modules\Shuttle\Models\Schedule;

class ShuttleController extends Controller {
    
    public function index() {
        $routeModel = new Route();
        $origins = $routeModel->getOrigins();
        
        // Pass data to view
        // Note: Assuming View looks in Modules/Shuttle/Views if current module is Shuttle
        $this->view('index', [
            'title' => 'Book Shuttle - HAITOUR',
            'origins' => $origins
        ]);
    }

    public function search() {
        $origin = $_GET['origin'] ?? '';
        $destination = $_GET['destination'] ?? '';
        $date = $_GET['date'] ?? date('Y-m-d');

        $scheduleModel = new Schedule();
        $schedules = $scheduleModel->search($origin, $destination, $date);

        $this->view('search_results', [
            'title' => 'Search Results - HAITOUR',
            'schedules' => $schedules,
            'searchParams' => [
                'origin' => $origin,
                'destination' => $destination,
                'date' => $date
            ]
        ]);
    }
    
    public function book($id) {
        $scheduleModel = new Schedule();
        $schedule = $scheduleModel->getWithDetails($id);
        
        if (!$schedule) {
            // Handle error (redirect or show 404)
            header('Location: /');
            exit;
        }

        $occupiedSeats = $scheduleModel->getOccupiedSeats($id);

        $this->view('seat_selection', [
            'title' => 'Pilih Kursi - HAITOUR',
            'schedule' => $schedule,
            'occupiedSeats' => $occupiedSeats
        ]);
    }
    
    public function processBooking() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input || empty($input['seats']) || empty($input['passenger'])) {
            echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
            exit;
        }
        
        // Helper to get price (should verify from DB, but for speed trusting ID fetch in model)
        $scheduleModel = new Schedule();
        $schedule = $scheduleModel->getWithDetails($input['schedule_id']);
        
        if (!$schedule) {
             echo json_encode(['success' => false, 'message' => 'Jadwal tidak ditemukan']);
             exit;
        }

        $data = [
            'schedule_id' => $input['schedule_id'],
            'seats' => $input['seats'],
            'passenger' => $input['passenger'],
            'pickup_type' => $input['pickup_type'] ?? 'pool',
            'pickup_latitude' => $input['pickup_latitude'] ?? null,
            'pickup_longitude' => $input['pickup_longitude'] ?? null,
            'pickup_address' => $input['pickup_address'] ?? null,
            'price_per_seat' => $schedule['base_price'],
            'total_price' => $schedule['base_price'] * count($input['seats'])
        ];

        $bookingModel = new \App\Modules\Shuttle\Models\Booking();
        $result = $bookingModel->createWithSeats($data);
        
        header('Content-Type: application/json');
        echo json_encode($result);
        exit;
    }

    public function payment($id) {
        $bookingModel = new \App\Modules\Shuttle\Models\Booking();
        $booking = $bookingModel->getDetails($id);
        
        if (!$booking) {
            echo "Booking not found";
            return;
        }

        $this->view('payment', [
            'title' => 'Pembayaran - ' . $booking['booking_code'],
            'booking' => $booking
        ]);
    }

    public function ticket($id) {
        $bookingModel = new \App\Modules\Shuttle\Models\Booking();
        $booking = $bookingModel->getDetails($id);
        
        if (!$booking) {
            echo "Ticket not found";
            return;
        }

        // Ideally check if status is paid, but showing anyway for demo
        $this->view('ticket', [
            'title' => 'E-Ticket - ' . $booking['booking_code'],
            'booking' => $booking
        ]);
    }

    public function getDestinations() {
        // API Endpoint for AJAX
        $origin = $_GET['origin'] ?? null;
        $routeModel = new Route();
        $destinations = $routeModel->getDestinations($origin);
        
        header('Content-Type: application/json');
        echo json_encode($destinations);
        exit;
    }
}
