<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Bimbel - Level 1</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; margin: 0; padding: 40px; }
        .container { max-width: 900px; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin: auto; }
        h2 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        .btn-tambah { display: inline-block; background: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-bottom: 20px; transition: 0.3s; }
        .btn-tambah:hover { background: #2980b9; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f8f9fa; color: #333; }
        tr:hover { background-color: #f1f1f1; }
        .btn-hapus { color: #e74c3c; text-decoration: none; font-weight: bold; }
        .btn-hapus:hover { color: #c0392b; }
    </style>
</head>
<body>
    <div class="container">
        <h2>🚀 Daftar Siswa Bimbel Success</h2>
        <a href="tambah.php" class="btn-tambah">+ Tambah Siswa Baru</a>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>Paket Belajar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = mysqli_query($conn, "SELECT * FROM siswa");
                while($d = mysqli_fetch_array($sql)){
                    echo "<tr>
                        <td>".$d['id']."</td>
                        <td><b>".$d['nama']."</b></td>
                        <td>".$d['email']."</td>
                        <td><span style='background:#e1f5fe; padding:4px 8px; border-radius:4px;'>".$d['paket_belajar']."</span></td>
                        <td><a href='hapus.php?id=".$d['id']."' class='btn-hapus' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a></td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
