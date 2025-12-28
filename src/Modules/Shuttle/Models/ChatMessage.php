<?php

namespace App\Modules\Shuttle\Models;

use App\Core\Model;

class ChatMessage extends Model {
    protected $table = 'chat_messages';

    public function getByBookingId($bookingId) {
        $sql = "SELECT m.*, u.name as sender_name, u.role_id 
                FROM {$this->table} m
                JOIN users u ON m.sender_id = u.id
                WHERE m.booking_id = :booking_id
                ORDER BY m.created_at ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['booking_id' => $bookingId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO {$this->table} (booking_id, sender_id, message) 
                VALUES (:booking_id, :sender_id, :message)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'booking_id' => $data['booking_id'],
            'sender_id' => $data['sender_id'],
            'message' => $data['message']
        ]);
    }
    
    public function markAsRead($bookingId, $userId) {
        // Mark messages as read where sender is NOT the current user
        $sql = "UPDATE {$this->table} SET is_read = 1 
                WHERE booking_id = :booking_id AND sender_id != :user_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['booking_id' => $bookingId, 'user_id' => $userId]);
    }
}
