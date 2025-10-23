<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus User</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 500px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(45deg, #ff6b6b, #ff8e8e);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .content {
            padding: 40px;
        }
        
        .nav-link {
            display: inline-block;
            background: linear-gradient(45deg, #48cae4, #023e8a);
            color: white;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 25px;
            margin-bottom: 30px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(72, 202, 228, 0.3);
        }
        
        .nav-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(72, 202, 228, 0.4);
        }
        
        .message {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: bold;
            text-align: center;
        }
        
        .success {
            background: linear-gradient(45deg, #56ab2f, #a8e6cf);
            color: white;
        }
        
        .error {
            background: linear-gradient(45deg, #ff6b6b, #ff8e8e);
            color: white;
        }
        
        .warning {
            background: linear-gradient(45deg, #ffa726, #ffcc02);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .warning h3 {
            margin-bottom: 10px;
            font-size: 1.5em;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🗑️ Hapus User</h1>
            <p>Konfirmasi penghapusan data</p>
        </div>
        
        <div class="content">
            <a href='read.php' class="nav-link">📋 Daftar User</a>
            
            <?php
            include 'db.php';

            if (isset($_GET['id'])) {
                $id = $_GET['id'];
                
                // Tampilkan konfirmasi sebelum menghapus
                echo '<div class="warning">';
                echo '<h3>⚠️ Konfirmasi Penghapusan</h3>';
                echo '<p>Apakah Anda yakin ingin menghapus user dengan ID: ' . $id . '?</p>';
                echo '<p><strong>Data yang dihapus tidak dapat dikembalikan!</strong></p>';
                echo '</div>';
                
                // Form konfirmasi
                echo '<form method="POST" style="text-align: center;">';
                echo '<input type="hidden" name="id" value="' . $id . '">';
                echo '<button type="submit" name="confirm" style="background: linear-gradient(45deg, #ff6b6b, #ff8e8e); color: white; border: none; padding: 15px 30px; border-radius: 15px; font-size: 16px; font-weight: bold; cursor: pointer; margin-right: 10px;">🗑️ Ya, Hapus</button>';
                echo '<a href="read.php" style="background: linear-gradient(45deg, #48cae4, #023e8a); color: white; text-decoration: none; padding: 15px 30px; border-radius: 15px; font-size: 16px; font-weight: bold;">❌ Batal</a>';
                echo '</form>';
                
                // Proses penghapusan jika dikonfirmasi
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm'])) {
                    $sql = "DELETE FROM user WHERE id=$id";
                    
                    if ($koneksi->query($sql) === TRUE) {
                        echo '<div class="message success">✅ Berhasil hapus data user!</div>';
                        echo '<script>setTimeout(function(){ window.location.href = "read.php"; }, 2000);</script>';
                    } else {
                        echo '<div class="message error">❌ Error: ' . $koneksi->error . '</div>';
                    }
                }
            } else {
                echo '<div class="message error">❌ ID tidak ditemukan!</div>';
            }
            ?>
        </div>
    </div>
</body>
</html>