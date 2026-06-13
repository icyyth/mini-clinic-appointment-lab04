<?php
namespace App\Controllers;

class DashboardController {
    public function index() {
        require_login();
        view('dashboard', ['success' => flash_get('success')]);
    }
}