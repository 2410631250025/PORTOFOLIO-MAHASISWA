<?php 
include 'config/koneksi.php';
include 'includes/header.php'; 

if ($_SESSION['role'] !== 'admin') {
    header("Location: " . BASE_URL . "modules/user management/index.php"); exit;
}

if (isset($_GET['ubah_role']) && isset($_GET['id'])) {
    $id_user = (int)$_GET['id'];
    $role_baru = $_GET['ubah_role'] == 'admin' ? 'user' : 'admin';
    mysqli_query($conn, "UPDATE users SET role='$role_baru' WHERE id=$id_user");
    header("Location: index.php"); exit;
}
?>
<div class="card-ui-white">
    <h3>Kelola Pengguna Aplikasi (Admin Only)</h3>
    <table>
        <thead>
            <tr><th>Foto</th><th>Nama Lengkap</th><th>Username</th><th>Role Aturan</th><th>Aksi Otoritas</th></tr>
        </thead>
        <tbody>
            <?php 
            $res = mysqli_query($conn, "SELECT * FROM users");
            while($row = mysqli_fetch_assoc($res)) :
            ?>
            <tr>
                <td><img src="<?= BASE_URL; ?>assets/img/<?= $row['foto']; ?>" width="40" height="40" style="border-radius:50%; object-fit:cover;"></td>
                <td><?= $row['nama_lengkap']; ?></td>
                <td><code><?= $row['username']; ?></code></td>
                <td><span class="badge badge-<?= $row['role']; ?>"><?= $row['role']; ?></span></td>
                <td>
                    <a href="index.php?id=<?= $row['id']; ?>&ubah_role=<?= $row['role']; ?>" class="btn-block" style="text-decoration:none; font-size:12px; padding:6px 12px;">Ubah Role</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>