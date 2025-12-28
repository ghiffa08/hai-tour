<?php

namespace App\Core;

class Controller {
    public function view($view, $data = []) {
        // Assume view is 'index' or 'module/viewname'
        // But in HMVC, we probably want to look inside the module's Views folder.
        // How do we know which module we are in? 
        // We can pass the module name or deduce it.
        // For simplicity, let's look for explicitly passed views or relative.
        
        // Let's rely on the View class to handle paths.
        // We need to pass the current controller's module context if we want relative views.
        
        $childClass = get_class($this); // e.g. App\Modules\Home\Controllers\HomeController
        $parts = explode('\\', $childClass);
        // App, Modules, ModuleName, Controllers, ControllerName
        $moduleName = $parts[2] ?? 'Home';
        
        // Calculate Base URL for assets
        $scriptName = $_SERVER['SCRIPT_NAME'];
        $dir = dirname($scriptName);
        
        // Normalize slashes
        $dir = str_replace('\\', '/', $dir);
        
        // Handle root cases (/, \, or .)
        if ($dir === '/' || $dir === '.' || $dir === '\\') {
            $baseUrl = '';
        } else {
            $baseUrl = rtrim($dir, '/');
        }
        
        $data['baseUrl'] = $baseUrl;

        View::render($moduleName, $view, $data);
    }

    /**
     * Get middlewares for the controller.
     * Override this in child controllers to add middleware.
     * @return array
     */
    public function getMiddleware() {
        return [];
    }
}
