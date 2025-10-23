
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar User</title>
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
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(45deg, #48cae4, #023e8a);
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
        
        .add-btn {
            display: inline-block;
            background: linear-gradient(45deg, #56ab2f, #a8e6cf);
            color: white;
            text-decoration: none;
            padding: 15px 25px;
            border-radius: 25px;
            margin-bottom: 30px;
            font-weight: bold;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(86, 171, 47, 0.3);
        }
        
        .add-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(86, 171, 47, 0.4);
        }
        
        .table-container {
            overflow-x: auto;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        
        th {
            background: linear-gradient(45deg, #ff6b6b, #feca57);
            color: white;
            padding: 20px 15px;
            text-align: left;
            font-weight: bold;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #e1e8ed;
            transition: all 0.3s ease;
        }
        
        tr:hover {
            background: linear-gradient(45deg, #f8f9fa, #e9ecef);
            transform: scale(1.01);
        }
        
        tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        tr:nth-child(even):hover {
            background: linear-gradient(45deg, #f8f9fa, #e9ecef);
        }
        
        .action-btn {
            display: inline-block;
            padding: 8px 15px;
            margin: 2px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            font-size: 14px;
        }
        
        .edit-btn {
            background: linear-gradient(45deg, #ff9a9e, #fecfef);
            color: white;
            box-shadow: 0 2px 10px rgba(255, 154, 158, 0.3);
        }
        
        .edit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(255, 154, 158, 0.4);
        }
        
        .delete-btn {
            background: linear-gradient(45deg, #ff6b6b, #ff8e8e);
            color: white;
            box-shadow: 0 2px 10px rgba(255, 107, 107, 0.3);
        }
        
        .delete-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.4);
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #6c757d;
            font-size: 18px;
            background: linear-gradient(45deg, #f8f9fa, #e9ecef);
            border-radius: 15px;
        }
        
        .stats {
            display: flex;
            justify-content: space-around;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        
        .stat-card {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            min-width: 150px;
            margin: 10px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        .stat-number {
            font-size: 2em;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 14px;
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📋 Daftar User</h1>
            <p>Kelola data pengguna sistem</p>
        </div>
        
        <div class="content">
            <?php
            include 'db.php';
            
            // Query untuk mengambil semua data dari tabel user
            $sql = "SELECT id, nama, email, telepon FROM user";
            $result = $koneksi->query($sql);
            
            // Hitung jumlah user
            $count_sql = "SELECT COUNT(*) as total FROM user";
            $count_result = $koneksi->query($count_sql);
            $count_row = $count_result->fetch_assoc();
            $total_users = $count_row['total'];
            ?>
            
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_users; ?></div>
                    <div class="stat-label">Total Users</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_users; ?></div>
                    <div class="stat-label">Active Users</div>
                </div>
            </div>
            
            <a href="create.php" class="add-btn">➕ Tambah User Baru</a>
            
            <div class="table-container">
    <table>
        <thead>
            <tr>
                            <th>🆔 ID</th>
                            <th>👤 Nama</th>
                            <th>📧 Email</th>
                            <th>📱 Telepon</th>
                            <th>⚙️ Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                // Jika ada data, tampilkan setiap baris
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                                echo "<td><strong>" . $row["id"] . "</strong></td>";
                                echo "<td>" . htmlspecialchars($row["nama"]) . "</td>";
                                echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
                                echo "<td>" . htmlspecialchars($row["telepon"]) . "</td>";
                    echo "<td>
                                        <a href='update.php?id=" . $row["id"] . "' class='action-btn edit-btn'>✏️ Edit</a>
                                        <a href='delete.php?id=" . $row["id"] . "' class='action-btn delete-btn' onclick='return confirm(\"Apakah Anda yakin ingin menghapus data ini?\");'>🗑️ Hapus</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                // Jika tidak ada data
                            echo "<tr><td colspan='5' class='no-data'>📭 Belum ada data user. <a href='create.php' style='color: #667eea;'>Tambah user pertama</a></td></tr>";
            }
            ?>
        </tbody>
    </table>
            </div>
        </div>
    </div>

<?php
// Tutup koneksi
 $koneksi->close();
?>
</body>
</html>