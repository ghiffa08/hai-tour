<?php

namespace App\Modules\Home\Middleware;

use App\Core\Middleware;

class LogMiddleware implements Middleware {
    public function handle($request, callable $next) {
        // Pre-processing
        $logFile = __DIR__ . '/../../../../access.log';
        $entry = "[" . date('Y-m-d H:i:s') . "] Request: " . $request . PHP_EOL;
        file_put_contents($logFile, $entry, FILE_APPEND);

        // Next
        $response = $next($request);

        // Post-processing (if any)
        
        return $response;
    }
}
