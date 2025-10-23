<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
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
            background: linear-gradient(45deg, #ff9a9e, #fecfef);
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
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group input {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e1e8ed;
            border-radius: 15px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .submit-btn {
            width: 100%;
            background: linear-gradient(45deg, #ff6b6b, #feca57);
            color: white;
            border: none;
            padding: 15px;
            border-radius: 15px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4);
        }
        
        .message {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: bold;
        }
        
        .success {
            background: linear-gradient(45deg, #56ab2f, #a8e6cf);
            color: white;
        }
        
        .error {
            background: linear-gradient(45deg, #ff6b6b, #ff8e8e);
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✏️ Edit User</h1>
            <p>Ubah data user yang ada</p>
        </div>
        
        <div class="content">
            <?php
            include 'db.php';

            // Initialize $user variable
            $user = null;

            if (isset($_GET['id'])) {
                $id = $_GET['id'];
                $sql = "SELECT * FROM user WHERE id=$id";
                $result = $koneksi->query($sql);
                $user = $result->fetch_assoc();
            }

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $nama = $_POST['nama'];
                $email = $_POST['email'];
                $telepon = $_POST['telepon'];
                $id = $_POST['id'];
                
                $sql = "UPDATE user SET nama='$nama', email='$email', telepon='$telepon' WHERE id=$id";
                
                if ($koneksi->query($sql) === TRUE) {
                    echo '<div class="message success">✅ Berhasil update data user!</div>';
                } else {
                    echo '<div class="message error">❌ Error: ' . $koneksi->error . '</div>';
                }
            }

            // Check if user data exists
            if (!$user) {
                echo '<div class="message error">❌ ID user tidak ditemukan atau tidak valid!</div>';
                echo '<div style="text-align: center; margin-top: 20px;">';
                echo '<a href="read.php" class="nav-link">📋 Kembali ke Daftar User</a>';
                echo '</div>';
            }
            ?>

            <?php if ($user): ?>
            <a href='read.php' class="nav-link">📋 Daftar User</a>
            
            <form method="POST">
                <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                <div class="form-group">
                    <input type="text" name="nama" value="<?php echo $user['nama']; ?>" placeholder="👤 Nama Lengkap" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" value="<?php echo $user['email']; ?>" placeholder="📧 Email" required>
                </div>
                <div class="form-group">
                    <input type="text" name="telepon" value="<?php echo $user['telepon']; ?>" placeholder="📱 Nomor Telepon" required>
                </div>
                <button type="submit" class="submit-btn">💾 Update User</button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>