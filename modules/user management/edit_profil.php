<?php
include '../../config/koneksi.php';
include '../../includes/header.php';

$user_id = $_SESSION['user_id'];
$msg = ''; $msg_type = '';

$query    = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
$user = mysqli_fetch_assoc($query);

if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $extra = '';

    // Ganti password jika diisi
    if (!empty($_POST['password_baru'])) {
        if (password_verify($_POST['password_lama'], $user['password'])) {
            $hash  = password_hash($_POST['password_baru'], PASSWORD_BCRYPT);
            $extra .= ", password='$hash'";
        } else {
            $msg = "Password lama tidak cocok!"; $msg_type = 'danger';
        }
    }

    // Ganti foto jika ada
    if (empty($msg) && !empty($_FILES['foto']['name'])) {
        $eks = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        if (in_array($eks, ['jpg','jpeg','png','gif','webp'])) {
            $foto_baru = time() . "_" . $_SESSION['username'] . "." . $eks;
            move_uploaded_file($_FILES['foto']['tmp_name'], "assets/img/" . $foto_baru);
            $extra .= ", foto='$foto_baru'";
            $_SESSION['foto'] = $foto_baru;
        }
    }

    if (empty($msg)) {
        mysqli_query($conn, "UPDATE users SET nama_lengkap='$nama' $extra WHERE id=$user_id");
        $_SESSION['nama_lengkap'] = $nama;
        $msg = "Profil berhasil diperbarui!"; $msg_type = 'success';
        $query = mysqli_query($conn, "SELECT * FROM users WHERE id=$user_id");
        $user = mysqli_fetch_assoc($query);
    }
}
?>
<div style="max-width:520px; margin:0 auto;">
    <h2 style="font-size:20px; font-weight:700; color:var(--primary); margin-bottom:20px;">✏️ Edit Profil</h2>

    <?php if ($msg): ?>
    <div style="padding:12px 16px; border-radius:8px; margin-bottom:16px; font-size:13px;
         background:<?= $msg_type==='success'?'#d1fae5':'#fee2e2' ?>;
         color:<?= $msg_type==='success'?'#065f46':'#991b1b' ?>;
         border:1px solid <?= $msg_type==='success'?'#6ee7b7':'#fca5a5' ?>;">
        <?= htmlspecialchars($msg) ?>
    </div>
    <?php endif; ?>

    <div class="card-ui-white">
        <div style="text-align:center; margin-bottom:20px;">
            <img src="<?= BASE_URL ?>assets/img/<?= htmlspecialchars($user['foto']) ?>"
                 style="width:80px; height:80px; border-radius:50%; object-fit:cover; border:3px solid var(--secondary);">
        </div>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required>
            </div>
            <div class="form-group">
                <label>Username <span style="font-weight:400; color:#9ca3af;">(tidak bisa diubah)</span></label>
                <input type="text" value="<?= htmlspecialchars($user['username']) ?>" disabled style="background:#f3f4f6; cursor:not-allowed;">
            </div>
            <div class="form-group">
                <label>Ganti Foto Profil <span style="font-weight:400; color:#9ca3af;">(opsional)</span></label>
                <input type="file" name="foto" accept="image/*">
            </div>
            <hr style="border:none; border-top:1px solid #e5e7eb; margin:18px 0;">
            <p style="font-size:13px; font-weight:700; color:var(--primary); margin-bottom:12px;">Ganti Password <span style="font-weight:400; color:#9ca3af;">(kosongkan jika tidak ingin ganti)</span></p>
            <div class="form-group">
                <label>Password Lama</label>
                <input type="password" name="password_lama">
            </div>
            <div class="form-group">
                <label>Password Baru</label>
                <input type="password" name="password_baru">
            </div>
            <div style="display:flex; gap:10px; margin-top:8px;">
                <button type="submit" name="simpan" class="btn">Simpan Perubahan</button>
                <a href="index.php" class="btn" style="background:#9ca3af;">Batal</a>
            </div>
        </form>
    </div>
</div>
<?php include '../../includes/footer.php'; ?>