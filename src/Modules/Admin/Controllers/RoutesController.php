<?php

namespace App\Modules\Admin\Controllers;

use App\Core\Controller;
use App\Modules\Shuttle\Models\Route;
use App\Modules\Admin\Models\ShuttlePoint;

class RoutesController extends Controller {

    public function index() {
        $model = new Route();
        // Route model might not have getAll(), let's check or add it.
        // Assuming Route model needs update or I use direct DB here for admin listing.
        // Let's instantiate Route model and check. If getAll doesnt exist, I'll add it.
        // For now, I'll implement a getAll in the controller or assume it exists. 
        // Actually, best practice is to add getAll to Route model.
        // But for speed, I might just do a query here or extend the model.
        // Let's rely on adding getAll to Route model in next step if checking fails.
        // Wait, I will use raw query here if needed or add method.
        // Let's check Route model content first? No, I'll just add getAll to Route model now.
        
        $routes = $model->getAll(); 

        $this->view('route/index', [
            'title' => 'Manajemen Rute',
            'routes' => $routes
        ]);
    }

    public function create() {
        $pointModel = new ShuttlePoint();
        $points = $pointModel->getAll();

        $this->view('route/create', [
            'title' => 'Tambah Rute Baru',
            'points' => $points
        ]);
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $origin = $_POST['origin'];
            $destination = $_POST['destination'];
            $base_price = $_POST['base_price'];
            $estimated_duration = $_POST['estimated_duration'];
            $distance_km = $_POST['distance_km'];

            $model = new Route();
            // Route model needs create method
            $data = [
                'origin' => $origin,
                'destination' => $destination,
                'base_price' => $base_price, // Ensure numeric
                'estimated_duration' => $estimated_duration,
                'distance_km' => $distance_km
            ];
            
            if ($model->create($data)) {
                 header('Location: /admin/routes');
                 exit;
            } else {
                echo "Failed to create route";
            }
        }
    }

    public function delete($id) {
        $model = new Route();
        $model->delete($id);
        header('Location: /admin/routes');
        exit;
    }
}
