<?php
// Script untuk membuat database dan tabel
// Jalankan script ini sekali untuk setup awal

// Konfigurasi koneksi ke MySQL (tanpa database)
$servername = "localhost";
$username = "root";
$password = "";

try {
    // Koneksi ke MySQL server (tanpa database)
    $koneksi = new mysqli($servername, $username, $password);
    
    // Cek koneksi
    if ($koneksi->connect_error) {
        die("Koneksi gagal: " . $koneksi->connect_error);
    }
    
    echo "Berhasil terhubung ke MySQL server.<br>";
    
    // Membuat database
    $sql = "CREATE DATABASE IF NOT EXISTS db_user";
    if ($koneksi->query($sql) === TRUE) {
        echo "Database 'db_user' berhasil dibuat atau sudah ada.<br>";
    } else {
        echo "Error membuat database: " . $koneksi->error . "<br>";
    }
    
    // Pilih database
    $koneksi->select_db("db_user");
    
    // Membuat tabel user
    $sql = "CREATE TABLE IF NOT EXISTS user (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        telepon VARCHAR(20) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    if ($koneksi->query($sql) === TRUE) {
        echo "Tabel 'user' berhasil dibuat atau sudah ada.<br>";
    } else {
        echo "Error membuat tabel: " . $koneksi->error . "<br>";
    }
    
    // Menambahkan beberapa data contoh
    $sql = "INSERT IGNORE INTO user (nama, email, telepon) VALUES 
        ('John Doe', 'john@example.com', '081234567890'),
        ('Jane Smith', 'jane@example.com', '081234567891'),
        ('Bob Johnson', 'bob@example.com', '081234567892')";
    
    if ($koneksi->query($sql) === TRUE) {
        echo "Data contoh berhasil ditambahkan.<br>";
    } else {
        echo "Error menambahkan data: " . $koneksi->error . "<br>";
    }
    
    echo "<br><strong>Setup database selesai!</strong><br>";
    echo "<a href='read.php'>Klik di sini untuk melihat data</a>";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
} finally {
    // Tutup koneksi
    if (isset($koneksi)) {
        $koneksi->close();
    }
}
?>
