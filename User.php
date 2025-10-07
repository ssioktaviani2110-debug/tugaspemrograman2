<?php

abstract class User { // Gunakan abstract jika Anda tidak ingin User dibuat objek langsung
    protected $nama;
    protected $departemen;

    public function __construct($nama, $departemen) {
        $this->nama = $nama;
        $this->departemen = $departemen;
    }

    public function getInfoUser() {
        // Metode dasar untuk menampilkan informasi
        return "Nama: " . $this->nama . ", Departemen: " . $this->departemen;
    }
}

?>