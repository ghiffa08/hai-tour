<?php

namespace App\Modules\Shuttle\Controllers;

use App\Core\Controller;
use App\Modules\Shuttle\Models\Booking;
use App\Modules\Shuttle\Models\ChatMessage;
use App\Modules\Auth\Middleware\AuthMiddleware;

class ChatController extends Controller {

    public function getMiddleware() {
        return [AuthMiddleware::class];
    }

    private function validateAccess($bookingId) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'];
        $roleId = $_SESSION['role_id'];

        $bookingModel = new Booking();
        $booking = $bookingModel->getDetails($bookingId);

        if (!$booking) return null;

        // Allow if user is the customer OR the assigned driver OR an admin
        // For simplicity: Customer ID matches OR Driver ID matches
        // We need to fetch driver_id from schedule for this booking
        
        // Extended validation:
        // Customer check
        if ($booking['user_id'] == $userId || $booking['customer_email'] === $_SESSION['user_email']) return $booking;
        
        // Driver check (Need to fetch schedule's driver_id)
        // Optimization: Booking details usually includes schedule info. 
        // Our BookingModel::getDetails joins schedule, let's assume it returns driver_id.
        if (isset($booking['driver_id']) && $booking['driver_id'] == $userId) return $booking;

        // Admin override (Role 1)
        if ($roleId == 1) return $booking;

        return null;
    }

    public function room($id) {
        $booking = $this->validateAccess($id);
        if (!$booking) {
            header('Location: /shuttle/history');
            exit;
        }

        $this->view('chat/room', [
            'title' => 'Chat Supir - HAITOUR',
            'booking' => $booking
        ]);
    }

    public function fetch($id) {
        $booking = $this->validateAccess($id);
        if (!$booking) {
            http_response_code(403);
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }

        $chatModel = new ChatMessage();
        $messages = $chatModel->getByBookingId($id);

        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'messages' => $messages, 'current_user_id' => $_SESSION['user_id']]);
        exit;
    }

    public function send($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }

        $booking = $this->validateAccess($id);
        if (!$booking) {
            http_response_code(403);
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $message = trim($input['message'] ?? '');

        if (empty($message)) {
            echo json_encode(['success' => false, 'error' => 'Empty message']);
            exit;
        }

        $chatModel = new ChatMessage();
        $chatModel->create([
            'booking_id' => $id,
            'sender_id' => $_SESSION['user_id'],
            'message' => $message
        ]);

        echo json_encode(['success' => true]);
        exit;
    }
    public function inbox() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'] ?? null;
        $userEmail = $_SESSION['user_email'] ?? null;

        if (!$userId && !$userEmail) {
            header('Location: /auth/login');
            exit;
        }

        $bookingModel = new Booking();
        $db = $bookingModel->getDb();

        // Fetch bookings that have messages
        // Join with chat_messages to get last message
        // Filter by customer (user_id OR email)
        // Group by booking_id
        $sql = "SELECT b.id as booking_id, b.booking_code, b.schedule_id, 
                       v.plate_number, v.type as vehicle_type,
                       d.name as driver_name,
                       MAX(m.created_at) as last_message_time,
                       (SELECT message FROM chat_messages WHERE booking_id = b.id ORDER BY created_at DESC LIMIT 1) as last_message,
                       (SELECT COUNT(*) FROM chat_messages WHERE booking_id = b.id AND is_read = 0 AND sender_id != :user_id) as unread_count
                FROM bookings b
                JOIN schedules s ON b.schedule_id = s.id
                JOIN vehicles v ON s.vehicle_id = v.id
                LEFT JOIN users d ON s.driver_id = d.id
                JOIN chat_messages m ON b.id = m.booking_id
                WHERE (b.user_id = :user_id OR b.customer_email = :user_email)
                GROUP BY b.id
                ORDER BY last_message_time DESC";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            'user_id' => $userId ?? 0,
            'user_email' => $userEmail ?? ''
        ]);
        $chats = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $this->view('chat/inbox', [
            'title' => 'Inbox - HAITOUR',
            'chats' => $chats
        ]);
    }
}
