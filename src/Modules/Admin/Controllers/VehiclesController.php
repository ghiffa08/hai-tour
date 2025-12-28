<?php

namespace App\Modules\Admin\Controllers;

use App\Core\Controller;
use App\Modules\Shuttle\Models\Vehicle;

class VehiclesController extends Controller {

    public function index() {
        $model = new Vehicle();
        $vehicles = $model->getAll();

        $this->view('vehicle/index', [
            'title' => 'Manajemen Kendaraan',
            'vehicles' => $vehicles
        ]);
    }

    public function create() {
        $this->view('vehicle/create', [
            'title' => 'Tambah Kendaraan'
        ]);
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $model = new Vehicle();
            $data = [
                'plate_number' => $_POST['plate_number'],
                'type' => $_POST['type'],
                'capacity' => $_POST['capacity'],
                'status' => $_POST['status'],
                'seat_layout' => $_POST['seat_layout'] ?? '[]'
            ];
            $model->create($data);
            header('Location: /admin/vehicles');
            exit;
        }
    }

    public function edit($id) {
        $model = new Vehicle();
        $vehicle = $model->find($id);
        
        if (!$vehicle) {
            die('Vehicle not found');
        }

        $this->view('vehicle/edit', [
            'title' => 'Edit Kendaraan',
            'vehicle' => $vehicle
        ]);
    }

    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $model = new Vehicle();
             $data = [
                'plate_number' => $_POST['plate_number'],
                'type' => $_POST['type'],
                'capacity' => $_POST['capacity'],
                'status' => $_POST['status'],
                'seat_layout' => $_POST['seat_layout'] ?? '[]'
            ];
            $model->update($id, $data);
            header('Location: /admin/vehicles');
            exit;
        }
    }

    public function delete($id) {
        $model = new Vehicle();
        $model->delete($id);
        header('Location: /admin/vehicles');
        exit;
    }
}
