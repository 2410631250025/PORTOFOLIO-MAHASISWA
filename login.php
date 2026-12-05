<?php
include 'config/koneksi.php';

$error = '';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if ($result && mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Verifikasi kesesuaian hash Bcrypt atau toleransi MD5 bawaan lama Anda
        if (password_verify($password, $row['password']) || md5($password) === $row['password']) {
            $_SESSION['user_id']      = $row['id'];
            $_SESSION['username']     = $row['username'];
            $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
            $_SESSION['role']         = $row['role'];
            $_SESSION['foto']         = $row['foto'];
            
            header("Location: index.php");
            exit;
        }
    }
    $error = "Username atau Password salah!";
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Login</title>
<style>
    body { background:#e9ebd9; display:flex; justify-content:center; align-items:center; height:100vh; font-family:sans-serif; }
    .box { background:white; padding:30px; border-radius:12px; width:360px; box-shadow:0 5px 15px rgba(0,0,0,0.05); }
    h2 { color:#4b553d; margin-bottom:20px; }
    input, button { width:100%; padding:10px; margin:8px 0; border:1px solid #ddd; border-radius:6px; box-sizing:border-box; }
    button { background:#7d8c6b; color:white; font-weight:bold; cursor:pointer; border:none; }
</style>
</head>
<body>
<div class="box">
    <h2>Login Aplikasi Nafique Portova</h2>
    <?php if(isset($_GET['pesan'])) echo "<p style='color:green;'>Registrasi sukses! Silakan login.</p>"; ?>
    <?php if($error): ?><p style="color:red;"><?= $error; ?></p><?php endif; ?>
    <form action="" method="POST">
        <label>Username</label><input type="text" name="username" required>
        <label>Password</label><input type="password" name="password" required>
        <button type="submit" name="login">Login</button>
    </form>
    <p style="margin-top:15px; font-size:14px;">Belum punya akun? <a href="register.php" style="color:#4b553d;">Daftar disini</a></p>
</div>
</body>
</html>