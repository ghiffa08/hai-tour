<?php

namespace App\Modules\Admin\Controllers;

use App\Core\Controller;

class WilayahController extends Controller {
    private $baseUrl = 'https://wilayah.id/api';

    private function proxy($endpoint) {
        header('Content-Type: application/json');
        
        $url = $this->baseUrl . $endpoint;
        
        // Handle SSL verification issues on local Windows dev environments
        $arrContextOptions = [
            "ssl" => [
                "verify_peer" => false,
                "verify_peer_name" => false,
            ],
            "http" => [
                "timeout" => 5, // 5 seconds timeout
                "ignore_errors" => true // Capture 404/500 from upstream
            ]
        ];

        /*
            We use file_get_contents for simplicity. 
            If specific headers or advanced methods are needed, cURL would be better.
        */
        $response = @file_get_contents($url, false, stream_context_create($arrContextOptions));

        if ($response === FALSE) {
            http_response_code(502); // Bad Gateway
            echo json_encode([
                'error' => 'Failed to fetch data from Wilayah API',
                'url' => $url,
                'php_error' => error_get_last()
            ]);
        } else {
            // Check headers for upstream status
            if (isset($http_response_header) && strpos($http_response_header[0], '200') === false) {
                 http_response_code(404); // Forward error or default to 404
            }
            echo $response;
        }
        exit; // Stop execution to return only JSON
    }

    public function test() {
        echo json_encode(['status' => 'ok', 'message' => 'WilayahController is reachable']);
        exit;
    }

    public function provinces() {
        $this->proxy('/provinces.json');
    }

    public function regencies($code = null) {
        $code = $code ?: ($_GET['code'] ?? null);
        if (!$code) { http_response_code(400); echo json_encode(['error' => 'Code required']); exit; }
        $this->proxy("/regencies/{$code}.json");
    }

    public function districts($code = null) {
        $code = $code ?: ($_GET['code'] ?? null);
        if (!$code) { http_response_code(400); echo json_encode(['error' => 'Code required']); exit; }
        $this->proxy("/districts/{$code}.json");
    }
    
    public function villages($code = null) {
        $code = $code ?: ($_GET['code'] ?? null);
        if (!$code) { http_response_code(400); echo json_encode(['error' => 'Code required']); exit; }
        $this->proxy("/villages/{$code}.json");
    }
}
