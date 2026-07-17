<?php

namespace App\Config;

class App {
    public static function getBaseUrl() {
        $url = getenv('APP_URL') ?: 'http://localhost:8000';
        return rtrim($url, '/');
    }

    public static function redirect($path) {
        $baseUrl = self::getBaseUrl();
        header("Location: " . $baseUrl . '/' . ltrim($path, '/'));
        exit;
    }
}
