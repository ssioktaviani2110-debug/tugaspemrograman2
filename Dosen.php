<?php
require_once 'User.php';
require_once 'Login.php';

class Dosen extends User implements Login {
    public function getRole() {
        return "Dosen";
    }
    
    // Implementasi login
    public function login($username, $password) {
        if ($password === "1234") { // Sesuai permintaan tugas
            return "Login berhasil";
        } else {
            return "Login gagal";
        }
    }
}
?>