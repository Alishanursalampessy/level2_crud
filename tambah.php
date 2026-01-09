<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Siswa</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; display: flex; justify-content: center; padding-top: 50px; }
        .form-card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 400px; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #2ecc71; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        button:hover { background: #27ae60; }
        .back-link { display: block; text-align: center; margin-top: 15px; color: #7f8c8d; text-decoration: none; }
    </style>
</head>
<body>
    <div class="form-card">
        <h3>📝 Form Pendaftaran</h3>
        <form method="POST">
            <input type="text" name="nama" placeholder="Nama Lengkap" required>
            <input type="email" name="email" placeholder="Alamat Email" required>
            <select name="paket">
                <option value="Reguler">Paket Reguler</option>
                <option value="Intensif">Paket Intensif</option>
                <option value="Privat">Paket Privat</option>
            </select>
            <button type="submit" name="simpan">Simpan Data</button>
        </form>
        <a href="index.php" class="back-link">← Kembali ke Daftar</a>
    </div>
</body>
</html>
<?php
if(isset($_POST['simpan'])){
    mysqli_query($conn, "INSERT INTO siswa (nama, email, paket_belajar) VALUES ('$_POST[nama]', '$_POST[email]', '$_POST[paket]')");
    header("location:index.php");
}
?>
