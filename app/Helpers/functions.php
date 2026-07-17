<?php

/**
 * Load environment variables from .env file
 */
function loadEnv($path) {
    if (!file_exists($path)) {
        return;
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // Ignore comments
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        
        $parts = explode('=', $line, 2);
        if (count($parts) === 2) {
            $name = trim($parts[0]);
            $value = trim($parts[1]);
            
            // Remove surrounding quotes if any
            $value = trim($value, '"\'');
            
            if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
                putenv("{$name}={$value}");
                $_ENV[$name] = $value;
                $_SERVER[$name] = $value;
            }
        }
    }
}

/**
 * Escape HTML input to prevent XSS
 */
function esc($str) {
    if ($str === null) return '';
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

/**
 * Format date to Indonesian Format
 * e.g., 2026-07-16 -> 16 Juli 2026
 */
function formatDate($dateStr) {
    if (empty($dateStr)) return '-';
    $timestamp = strtotime($dateStr);
    if (!$timestamp) return esc($dateStr);

    $months = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    $day = date('d', $timestamp);
    $monthNum = (int)date('m', $timestamp);
    $year = date('Y', $timestamp);

    return $day . ' ' . $months[$monthNum] . ' ' . $year;
}

/**
 * Format datetime to Indonesian format with time
 */
function formatDateTime($dateTimeStr) {
    if (empty($dateTimeStr)) return '-';
    $timestamp = strtotime($dateTimeStr);
    if (!$timestamp) return esc($dateTimeStr);

    $datePart = formatDate(date('Y-m-d', $timestamp));
    $timePart = date('H:i', $timestamp);

    return $datePart . ' ' . $timePart;
}

/**
 * Active navigation link check
 */
function isActiveNav($pattern) {
    $uri = $_SERVER['REQUEST_URI'];
    // Remove query string
    $uri = explode('?', $uri)[0];
    
    // Normalize path
    $uri = '/' . trim($uri, '/');
    $pattern = '/' . trim($pattern, '/');

    if ($pattern === '/') {
        return $uri === '/' ? 'active' : '';
    }

    return strpos($uri, $pattern) === 0 ? 'active' : '';
}

/**
 * Get old input value from session
 */
function old($key, $default = '') {
    if (isset($_SESSION['old'][$key])) {
        $val = $_SESSION['old'][$key];
        unset($_SESSION['old'][$key]); // Consume it
        return esc($val);
    }
    return esc($default);
}
