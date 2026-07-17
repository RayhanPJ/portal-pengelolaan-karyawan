<?php

namespace App\Core;

class Session {
    /**
     * Start the session safely if it's not already active
     */
    public static function start() {
        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.cookie_httponly', 1);
            ini_set('session.use_only_cookies', 1);
            session_start();
        }
    }

    /**
     * Set session variable
     */
    public static function set($key, $value) {
        self::start();
        $_SESSION[$key] = $value;
    }

    /**
     * Get session variable
     */
    public static function get($key, $default = null) {
        self::start();
        return isset($_SESSION[$key]) ? $_SESSION[$key] : $default;
    }

    /**
     * Check if session variable exists
     */
    public static function has($key) {
        self::start();
        return isset($_SESSION[$key]);
    }

    /**
     * Remove session variable
     */
    public static function remove($key) {
        self::start();
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }

    /**
     * Destroy current session
     */
    public static function destroy() {
        self::start();
        session_destroy();
        $_SESSION = [];
    }

    /**
     * Set or retrieve a flash message.
     * Flash messages are automatically deleted after they are read.
     */
    public static function flash($key, $message = null) {
        self::start();
        if ($message !== null) {
            $_SESSION['flash'][$key] = $message;
        } else {
            if (isset($_SESSION['flash'][$key])) {
                $message = $_SESSION['flash'][$key];
                unset($_SESSION['flash'][$key]);
                return $message;
            }
            return null;
        }
    }

    /**
     * Save old form input values in session
     */
    public static function setOld($data) {
        self::start();
        $_SESSION['old'] = $data;
    }

    /**
     * Clear old form input values from session
     */
    public static function clearOld() {
        self::start();
        if (isset($_SESSION['old'])) {
            unset($_SESSION['old']);
        }
    }
}
