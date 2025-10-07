<?php
// Sertakan (Require) semua kelas yang diperlukan
require_once 'Staff.php';
require_once 'Mahasiswa.php';
require_once 'Dosen.php';

// Buat array berisi beberapa objek (Mahasiswa, Dosen, Staff)
$user1 = new Mahasiswa("Andi Mahasiswa", "Teknik Informatika");
$user2 = new Dosen("Budi Dosen", "Sistem Informasi");
$user3 = new Staff("Cindy Staff", "Keuangan");

$objekArray = [$user1, $user2, $user3]; // Array berisi objek

echo "<h1>Latihan Polymorphism dan Interface</h1>";

// Loop array dan panggil tampilkanInfoUser untuk masing-masing
foreach ($objekArray as $objek) {
    echo "<h2>Role: " . $objek->getRole() . "</h2>";
    
    // Panggil getInfoUser() - Polymorphism
    echo "Info User: " . $objek->getInfoUser() . "<br>";

    // Panggil login('username', '1234') - Polymorphism & Interface
    // Kita panggil login dengan password yang berhasil (1234)
    echo "Status Login (Pass: 1234): " . $objek->login("username", "1234") . "<br>";
    
    // Panggil login dengan password yang gagal (password_salah)
    echo "Status Login (Pass: salah): " . $objek->login("username", "password_salah") . "<br>";

    // Khusus Staff, panggil getDepartemen
    if ($objek instanceof Staff) {
         echo "Departemen (Staff): " . $objek->getDepartemen() . "<br>";
    }
    echo "<hr>";
}

?>