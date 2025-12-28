<?php

namespace App\Core;

interface Middleware {
    /**
     * Handle the incoming request.
     * 
     * @param mixed $request
     * @param callable $next
     * @return mixed
     */
    public function handle($request, callable $next);
}
