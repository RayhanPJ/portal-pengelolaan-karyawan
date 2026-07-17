<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\User;

class AuthController extends Controller {
    /**
     * Show login form
     */
    public function showLogin() {
        Session::start();
        // If already logged in as admin, redirect to dashboard
        if (Session::get('user_id') && Session::get('role') === 'admin') {
            $this->redirect('/');
        }
        $this->renderDirect('auth/login');
    }

    /**
     * Handle login POST request
     */
    public function login() {
        Session::start();
        $username = isset($_POST['username']) ? trim($_POST['username']) : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';

        // Save old input for UX
        Session::setOld(['username' => $username]);

        if (empty($username) || empty($password)) {
            Session::flash('error', 'Username dan password wajib diisi.');
            $this->redirect('/login');
        }

        $userModel = new User();
        $user = $userModel->findByUsername($username);

        // Verify credentials
        if (!$user || !password_verify($password, $user['password'])) {
            Session::flash('error', 'Username atau password salah.');
            $this->redirect('/login');
        }

        // Verify role
        if ($user['role'] !== 'admin') {
            Session::flash('error', 'Akun tidak memiliki akses ke sistem ini.');
            $this->redirect('/login');
        }

        // Set session
        Session::set('user_id', $user['id']);
        Session::set('username', $user['username']);
        Session::set('role', $user['role']);
        Session::set('nama', $user['nama']);

        Session::flash('success', 'Selamat datang kembali, ' . $user['nama'] . '!');
        Session::clearOld();
        $this->redirect('/');
    }

    /**
     * Handle logout request
     */
    public function logout() {
        Session::destroy();
        // Start a fresh session to hold the logout success flash message
        Session::start();
        Session::flash('success', 'Anda telah berhasil logout.');
        $this->redirect('/login');
    }
}
