<?php

namespace App\Modules\Admin\Controllers;

use App\Core\Controller;
use App\Modules\Shuttle\Models\Booking;

class BookingController extends Controller {

    public function index() {
        $model = new Booking();
        $bookings = $model->getAll();

        $this->view('booking/index', [
            'title' => 'Riwayat Transaksi',
            'bookings' => $bookings
        ]);
    }

    public function show($id) {
        $model = new Booking();
        $booking = $model->getDetails($id);

        if (!$booking) {
            die("Booking not found");
        }

        $this->view('booking/show', [
            'title' => 'Detail Transaksi #' . $booking['booking_code'],
            'booking' => $booking
        ]);
    }

    public function verify($id) {
        $model = new Booking();
        // Assume verify means Confirming and marking as Paid
        $model->updateStatus($id, 'confirmed', 'paid');
        header('Location: /admin/booking/show/' . $id);
        exit;
    }

    public function cancel($id) {
        $model = new Booking();
        $model->updateStatus($id, 'cancelled', 'refunded'); // Simplified logic
        header('Location: /admin/booking/show/' . $id);
        exit;
    }
}
