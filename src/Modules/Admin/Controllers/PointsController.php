<?php

namespace App\Modules\Admin\Controllers;

use App\Core\Controller;
use App\Modules\Admin\Models\ShuttlePoint;

class PointsController extends Controller {

    public function index() {
        $model = new ShuttlePoint();
        $points = $model->getAll();

        $this->view('point/index', [
            'title' => 'Manajemen Lokasi Shuttle',
            'points' => $points
        ]);
    }

    public function create() {
        $this->view('point/create', [
            'title' => 'Tambah Lokasi Baru'
        ]);
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $model = new ShuttlePoint();
            $data = [
                'name' => $_POST['name'],
                'province_code' => $_POST['province_code'],
                'city_code' => $_POST['city_code'],
                'district_code' => $_POST['district_code'],
                'full_address' => $_POST['full_address'],
                'latitude' => $_POST['latitude'],
                'longitude' => $_POST['longitude']
            ];
            
            if ($model->create($data)) {
                 header('Location: /admin/points');
                 exit;
            } else {
                echo "Failed to create point";
            }
        }
    }

    public function delete($id) {
        $model = new ShuttlePoint();
        $model->delete($id);
        header('Location: /admin/points');
        exit;
    }
}
