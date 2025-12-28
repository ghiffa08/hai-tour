<?php

namespace App\Core;

class Router {
    protected $module = 'Shuttle';
    protected $controller = 'Home';
    protected $action = 'index';
    protected $params = [];

    public function dispatch() {
        $url = $this->parseUrl();

        if (file_exists('../src/Modules/' . ucfirst($url[0] ?? '') . '/Controllers')) {
            $this->module = ucfirst($url[0]);
            unset($url[0]);
        }

        // Controller Detection Logic
        $controllerName = $this->module; // Default: e.g. AuthController for Auth module
        $actionName = 'index';
        
        // The provided routes below are for a different routing mechanism (e.g., a router that uses an 'add' method)
        // and do not fit the current convention-based dispatching logic of this Router class.
        // Inserting them directly would cause syntax errors and functional issues.
        // If the intention is to switch to an explicit route definition system,
        // the entire Router class would need to be refactored.
        // For now, these lines are commented out to maintain syntactical correctness.
        /*
        $router->add('GET', '/admin/booking/show/{id}', 'Admin\Controllers\BookingController', 'show');
        $router->add('GET', '/admin/booking/verify/{id}', 'Admin\Controllers\BookingController', 'verify');
        $router->add('GET', '/admin/booking/cancel/{id}', 'Admin\Controllers\BookingController', 'cancel');

        // Shuttle Points
        $router->add('GET', '/admin/points', 'Admin\Controllers\PointController', 'index');
        $router->add('GET', '/admin/points/create', 'Admin\Controllers\PointController', 'create');
        $router->add('POST', '/admin/points/store', 'Admin\Controllers\PointController', 'store');
        $router->add('GET', '/admin/points/delete/{id}', 'Admin\Controllers\PointController', 'delete');
        */
        
        // Check if next segment is a controller or an action
        if (isset($url[1])) {
            $potentialController = ucfirst($url[1]);
            $potentialClass = "App\\Modules\\{$this->module}\\Controllers\\{$potentialController}Controller";
            
            if (class_exists($potentialClass)) {
                // It is a controller (e.g. /module/SpecificController/...)
                $this->controller = $potentialController . 'Controller';
                unset($url[1]);
                
                // Next segment is action
                if (isset($url[2])) {
                    $actionName = $url[2];
                    unset($url[2]);
                }
            } else {
                // Not a controller, maybe it's an action of the default controller?
                // Check default: ModuleController (e.g. AuthController)
                $defaultControllerClass = "App\\Modules\\{$this->module}\\Controllers\\{$this->module}Controller";
                if (class_exists($defaultControllerClass)) {
                    $this->controller = $this->module . 'Controller';
                    // Check if method exists
                    if (method_exists($defaultControllerClass, $url[1])) {
                        $actionName = $url[1];
                        unset($url[1]);
                    }
                }
            }
        } else {
             // No next segment, use default controller
             $this->controller = $this->module . 'Controller';
        }

        $this->action = $actionName;
        
        // Prepare Params
        $this->params = $url ? array_values($url) : [];
        
        // Instantiate
        $controllerClass = "App\\Modules\\{$this->module}\\Controllers\\{$this->controller}";
        
        if (!class_exists($controllerClass)) {
            // Fallback for Home module if we are at root but Home module structure is different?
            // Just 404
            echo "404 - Controller $controllerClass not found";
            return;
        }

        $controllerInstance = new $controllerClass();

        // Middleware support
        $middlewares = $controllerInstance->getMiddleware();
        
        $request = $_SERVER['REQUEST_URI'] ?? '/';

        (new Pipeline())
            ->send($request)
            ->through($middlewares)
            ->then(function ($request) use ($controllerInstance) {
                if (method_exists($controllerInstance, $this->action)) {
                     call_user_func_array([$controllerInstance, $this->action], $this->params);
                } else {
                    echo "404 - Action {$this->action} not found";
                }
            });
    }

    public function parseUrl() {
        if (isset($_GET['url'])) {
           return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }
        
        $uri = trim($_SERVER['REQUEST_URI'] ?? '', '/');
        if (strpos($uri, '?') !== false) {
            $uri = substr($uri, 0, strpos($uri, '?'));
        }
        return explode('/', $uri);
    }
}
