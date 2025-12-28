<?php

// Front Controller

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\App;
use App\Core\Env;

try {
    Env::load(__DIR__ . '/../.env');
} catch (\Exception $e) {
    // Handle missing .env or defaults
}

$app = new App();
$app->run();
