<?php

namespace App\Modules\Shuttle\Controllers;

use App\Core\Controller;
use App\Modules\Shuttle\Models\Booking;
use App\Modules\Auth\Middleware\AuthMiddleware; // Assuming strict auth for history

class HistoryController extends Controller {

    public function getMiddleware() {
        return [AuthMiddleware::class];
    }

    public function index() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'];
        $userEmail = $_SESSION['user_email'];

        // Modify Booking model to filter by email if user_id is null (guest checkout)
        // ideally we should link them, but for now we query by email or ID
        
        $model = new Booking();
        // We need a specific method to get by User
        // For now, let's use getAll and filter in PHP or add a specific query method
        // Adding specific query method is better.
        
        $db = $model->getDb();
        $stmt = $db->prepare("SELECT b.*, s.departure_time, r.origin, r.destination, 
                                     d.phone as driver_phone, d.name as driver_name
                             FROM bookings b
                             JOIN schedules s ON b.schedule_id = s.id
                             JOIN routes r ON s.route_id = r.id
                             LEFT JOIN users d ON s.driver_id = d.id
                             WHERE b.customer_email = ? 
                             ORDER BY s.departure_time DESC"); // Use departure time for sort
        $stmt->execute([$userEmail]);
        $bookings = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $this->view('history/index', [
            'title' => 'Riwayat Perjalanan Saya - HAITOUR',
            'bookings' => $bookings
        ]);
    }
}
