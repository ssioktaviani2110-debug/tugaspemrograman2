<?php
// Pastikan file lain sudah di-require
require_once 'User.php';
require_once 'Login.php';

class Staff extends User implements Login {
    public function getRole() {
        return "Staff";
    }

    public function getDepartemen() {
        return $this->departemen; // Mengembalikan properti $departemen
    }

    // Implementasi metode login
    public function login($username, $password) {
        // Logika sederhana: jika password sama dengan "1234"
        if ($password === "1234") {
            return "Login berhasil";
        } else {
            return "Login gagal";
        }
    }
}
?>