<?php
require_once 'User.php';
require_once 'Login.php';

class Mahasiswa extends User implements Login {
    public function getRole() {
        return "Mahasiswa";
    }
    
    // Implementasi login
    public function login($username, $password) {
        // Modifikasi implementasi login
        if ($password === "1234") { // Sesuai permintaan tugas
            return "Login berhasil";
        } else {
            return "Login gagal";
        }
    }
}
?>