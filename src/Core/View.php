<?php

namespace App\Core;

class View {
    public static function render($module, $view, $data = []) {
        $viewFile = "../src/Modules/$module/Views/$view.php";

        if (file_exists($viewFile)) {
            extract($data);
            require_once $viewFile;
        } else {
            echo "View file '$viewFile' not found.";
        }
    }
}
