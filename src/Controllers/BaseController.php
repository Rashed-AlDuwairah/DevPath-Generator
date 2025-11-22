<?php

namespace App\Controllers;

class BaseController
{
    protected function render(string $view, array $data = [])
    {
        extract($data);
        
        // Start output buffering
        ob_start();
        
        $viewFile = PROJECT_ROOT . "/src/Views/$view.php";
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            echo "View not found: $view";
        }
        
        $content = ob_get_clean();
        
        // Render layout with content
        require PROJECT_ROOT . '/src/Views/layout.php';
    }

    protected function redirect(string $url)
    {
        header("Location: $url");
        exit;
    }
}
