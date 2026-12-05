<?php
include 'config/koneksi.php';
$msg = '';

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $nama     = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Enkripsi Aman

    // Alur penanganan berkas foto profil
    $foto_name = $_FILES['foto']['name'];
    $foto_tmp  = $_FILES['foto']['tmp_name'];
    
    if (!empty($foto_name)) {
        $ekstensi = pathinfo($foto_name, PATHINFO_EXTENSION);
        $foto_baru = time() . "_" . $username . "." . $ekstensi;
        move_uploaded_file($foto_tmp, "assets/img/" . $foto_baru);
    } else {
        $foto_baru = "default.png";
    }

    // Cek duplikasi username
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        $msg = "Username sudah terdaftar!";
    } else {
        $query = "INSERT INTO users (username, password, nama_lengkap, foto, role) VALUES ('$username', '$password', '$nama', '$foto_baru', 'user')";
        if (mysqli_query($conn, $query)) {
            header("Location: login.php?pesan=terdaftar");
            exit;
        } else {
            $msg = "Gagal mendaftar!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><title>Daftar Akun Baru</title>
    <style>
        body { background:#e9ebd9; display:flex; justify-content:center; align-items:center; height:100vh; font-family:sans-serif; }
        .box { background:white; padding:30px; border-radius:12px; width:380px; box-shadow:0 5px 15px rgba(0,0,0,0.05); }
        h2 { color:#4b553d; margin-bottom:20px; }
        input, button { width:100%; padding:10px; margin:8px 0; border:1px solid #ddd; border-radius:6px; box-sizing:border-box; }
        button { background:#4b553d; color:white; font-weight:bold; cursor:pointer; border:none; }
    </style>
</head>
<body>
<div class="box">
    <h2>Daftar Akun Baru</h2>
    <?php if($msg): ?><p style="color:red;"><?= $msg; ?></p><?php endif; ?>
    <form action="" method="POST" enctype="multipart/form-data">
        <label>Nama Lengkap</label><input type="text" name="nama_lengkap" required>
        <label>Username</label><input type="text" name="username" required>
        <label>Password</label><input type="password" name="password" required>
        <label>Foto Profil</label><input type="file" name="foto" accept="image/*">
        <button type="submit" name="register">Daftar</button>
    </form>
    <p style="margin-top:15px; font-size:14px;">Sudah punya akun? <a href="login.php" style="color:#7d8c6b;">Login disini</a></p>
</div>
</body>
</html>