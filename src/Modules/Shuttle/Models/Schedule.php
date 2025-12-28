<?php

namespace App\Modules\Shuttle\Models;

use App\Core\Model;
use PDO;

class Schedule extends Model {
    protected $table = 'schedules';

    public function search($origin, $destination, $date) {
        $sql = "SELECT s.*, r.origin, r.destination, r.estimated_duration, v.type as vehicle_type, v.capacity 
                FROM schedules s
                JOIN routes r ON s.route_id = r.id
                JOIN vehicles v ON s.vehicle_id = v.id
                WHERE r.origin = :origin 
                AND r.destination = :destination 
                AND DATE(s.departure_time) = :date
                AND s.status = 'scheduled'
                ORDER BY s.departure_time ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'origin' => $origin,
            'destination' => $destination,
            'date' => $date
        ]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getWithDetails($id) {
        $sql = "SELECT s.*, r.origin, r.destination, r.base_price, v.type as vehicle_type, v.capacity, v.seat_layout 
                FROM schedules s
                JOIN routes r ON s.route_id = r.id
                JOIN vehicles v ON s.vehicle_id = v.id
                WHERE s.id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getOccupiedSeats($scheduleId) {
        $sql = "SELECT bs.seat_number 
                FROM booking_seats bs 
                JOIN bookings b ON bs.booking_id = b.id 
                WHERE b.schedule_id = :schedule_id 
                AND b.status IN ('confirmed', 'pending')"; // Exclude cancelled. Pending holds seat? Yes.
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['schedule_id' => $scheduleId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
