
<?php
// Konfigurasi koneksi ke database
 $servername = "localhost"; // Nama server, biasanya localhost
 $username = "root";        // Username database MySQL, default XAMPP adalah 'root'
 $password = "";            // Password database MySQL, default XAMPP kosong
 $dbname = "db_user";      // Nama database yang telah Anda buat

// Membuat koneksi
 $koneksi = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($koneksi->connect_error) {
    // Jika koneksi gagal, hentikan script dan tampilkan pesan error
    die("Koneksi gagal: " . $koneksi->connect_error);
}
?>