<?php

namespace App\Modules\Shuttle\Models;

use App\Core\Model;
use PDO;
use Exception;

class Booking extends Model {
    protected $table = 'bookings';

    public function createWithSeats($data) {
        try {
            $this->db->beginTransaction();

            // 1. Check Seat Availability (Double Check)
            // Ideally should lock rows, but simple check for now
            $scheduleId = $data['schedule_id'];
            $seatsToCheck = $data['seats']; // Array of numbers
            
            $placeholders = implode(',', array_fill(0, count($seatsToCheck), '?'));
            $sqlCheck = "SELECT bs.seat_number FROM booking_seats bs 
                         JOIN bookings b ON bs.booking_id = b.id 
                         WHERE b.schedule_id = ? 
                         AND bs.seat_number IN ($placeholders)
                         AND b.status != 'cancelled'";
            
            $checkParams = array_merge([$scheduleId], $seatsToCheck);
            $stmtCheck = $this->db->prepare($sqlCheck);
            $stmtCheck->execute($checkParams);
            
            if ($stmtCheck->rowCount() > 0) {
                $taken = $stmtCheck->fetchAll(PDO::FETCH_COLUMN);
                $this->db->rollBack();
                return ['success' => false, 'message' => 'Kursi berikut sudah terisi: ' . implode(', ', $taken)];
            }

            // 2. Create Booking
            $bookingCode = 'HTR-' . strtoupper(uniqid()); // Rebranded prefix
            $stmtBooking = $this->db->prepare("INSERT INTO bookings 
                (booking_code, schedule_id, customer_name, customer_email, customer_phone, total_price, status, payment_status, 
                pickup_type, pickup_latitude, pickup_longitude, pickup_address, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, 'pending', 'unpaid', ?, ?, ?, ?, NOW())");
            
            $stmtBooking->execute([
                $bookingCode,
                $scheduleId,
                $data['passenger']['name'],
                $data['passenger']['email'],
                $data['passenger']['phone'],
                $data['total_price'],
                $data['pickup_type'] ?? 'pool',
                $data['pickup_latitude'] ?? null,
                $data['pickup_longitude'] ?? null,
                $data['pickup_address'] ?? null
            ]);
            
            $bookingId = $this->db->lastInsertId();

            // 3. Create Booking Seats
            $stmtSeat = $this->db->prepare("INSERT INTO booking_seats (booking_id, seat_number, price) VALUES (?, ?, ?)");
            $seatPrice = $data['price_per_seat'];

            foreach ($seatsToCheck as $seatNum) {
                $stmtSeat->execute([$bookingId, $seatNum, $seatPrice]);
            }

            $this->db->commit();
            return ['success' => true, 'booking_id' => $bookingId, 'booking_code' => $bookingCode];

        } catch (Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => 'Database Error: ' . $e->getMessage()];
        }
    }

    public function getDetails($id) {
        $sql = "SELECT b.*, s.departure_time, s.driver_id, 
                       r.origin, r.destination,
                       d.name as driver_name, d.phone as driver_phone, 
                       v.plate_number, v.type as vehicle_type,
                       COALESCE(b.user_id, u.id) as resolved_user_id
                FROM bookings b
                JOIN schedules s ON b.schedule_id = s.id
                JOIN routes r ON s.route_id = r.id
                JOIN vehicles v ON s.vehicle_id = v.id
                LEFT JOIN users d ON s.driver_id = d.id
                LEFT JOIN users u ON b.customer_email = u.email
                WHERE b.id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result) {
            // Re-structure to match View expectations (nested schedule)
            $booking = [
                'id' => $result['id'],
                'user_id' => $result['resolved_user_id'], // Use resolved ID
                'booking_code' => $result['booking_code'],
                'customer_name' => $result['customer_name'],
                'customer_phone' => $result['customer_phone'],
                'customer_email' => $result['customer_email'],
                'status' => $result['status'],
                'driver_id' => $result['driver_id'], // Critical for permissions
                'schedule' => [
                    'origin' => $result['origin'],
                    'destination' => $result['destination'],
                    'departure_time' => $result['departure_time'],
                    'vehicle_type' => $result['vehicle_type'],
                    'plate_number' => $result['plate_number'],
                    'driver_name' => $result['driver_name'],
                    'driver_phone' => $result['driver_phone']
                ]
            ];

            // Get seats
            $stmtSeats = $this->db->prepare("SELECT seat_number FROM booking_seats WHERE booking_id = ?");
            $stmtSeats->execute([$id]);
            $booking['seats'] = $stmtSeats->fetchAll(PDO::FETCH_COLUMN);
            
            return $booking;
        }
        
        return false;
    }

    public function getAll($filters = []) {
        $sql = "SELECT b.*, s.departure_time, r.origin, r.destination 
                FROM bookings b
                JOIN schedules s ON b.schedule_id = s.id
                JOIN routes r ON s.route_id = r.id
                WHERE 1=1 ";
        
        $params = [];

        if (!empty($filters['status'])) {
            $sql .= " AND b.status = ? ";
            $params[] = $filters['status'];
        }

        $sql .= " ORDER BY b.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus($id, $status, $paymentStatus = null) {
        $sql = "UPDATE bookings SET status = ?";
        $params = [$status];

        if ($paymentStatus) {
            $sql .= ", payment_status = ?";
            $params[] = $paymentStatus;
        }

        $sql .= " WHERE id = ?";
        $params[] = $id;

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
}
