<?php

namespace App\Middlewares;

use App\Core\Session;
use App\Config\App;

class AuthMiddleware {
    /**
     * Check if user is logged in and is an admin.
     * Redirects to login with a flash message if unauthorized.
     */
    public static function check() {
        Session::start();
        $userId = Session::get('user_id');
        $role = Session::get('role');

        if (!$userId) {
            Session::flash('error', 'Silakan login terlebih dahulu untuk mengakses sistem.');
            App::redirect('/login');
        }

        if ($role !== 'admin') {
            // Log out user since they are unauthorized for the entire system
            Session::destroy();
            Session::flash('error', 'Akun tidak memiliki akses ke sistem ini.');
            App::redirect('/login');
        }
    }
}
