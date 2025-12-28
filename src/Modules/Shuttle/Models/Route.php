<?php

namespace App\Modules\Shuttle\Models;

use App\Core\Model;
use PDO;

class Route extends Model {
    protected $table = 'routes';

    public function getAllActive() {
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY origin ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOrigins() {
        $stmt = $this->db->query("SELECT DISTINCT origin FROM {$this->table} ORDER BY origin ASC");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    public function getDestinations($origin = null) {
        if ($origin) {
            $stmt = $this->db->prepare("SELECT DISTINCT destination FROM {$this->table} WHERE origin = :origin ORDER BY destination ASC");
            $stmt->execute(['origin' => $origin]);
        } else {
            $stmt = $this->db->query("SELECT DISTINCT destination FROM {$this->table} ORDER BY destination ASC");
        }
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    public function getAll() {
        return $this->getAllActive();
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (origin, destination, base_price, estimated_duration, distance_km) VALUES (:origin, :destination, :base_price, :estimated_duration, :distance_km)");
        return $stmt->execute([
            'origin' => $data['origin'],
            'destination' => $data['destination'],
            'base_price' => $data['base_price'],
            'estimated_duration' => $data['estimated_duration'],
            'distance_km' => $data['distance_km']
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
