<?php

namespace App\Core;

class Controller {
    /**
     * Render a view file inside the main layout
     */
    protected function render($view, $data = []) {
        // Extract data to make variables available in the view template
        extract($data);
        
        $viewPath = __DIR__ . '/../../resources/views/' . $view . '.php';
        if (!file_exists($viewPath)) {
            die("View '{$view}' tidak ditemukan di: {$viewPath}");
        }

        // Capture view output
        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        // Load the global layout
        $layoutPath = __DIR__ . '/../../resources/views/layouts/main.php';
        if (file_exists($layoutPath)) {
            require $layoutPath;
        } else {
            echo $content;
        }
    }

    /**
     * Render a view file directly (no layout), e.g. for login page
     */
    protected function renderDirect($view, $data = []) {
        extract($data);
        $viewPath = __DIR__ . '/../../resources/views/' . $view . '.php';
        if (!file_exists($viewPath)) {
            die("View '{$view}' tidak ditemukan di: {$viewPath}");
        }
        require $viewPath;
    }

    /**
     * Send JSON response
     */
    protected function json($data, $statusCode = 200) {
        header('Content-Type: application/json');
        http_response_code($statusCode);
        echo json_encode($data);
        exit;
    }

    /**
     * Redirect helper
     */
    protected function redirect($path) {
        \App\Config\App::redirect($path);
    }
}
