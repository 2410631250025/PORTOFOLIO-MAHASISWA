<?php 
include '../../config/koneksi.php';
include '../../includes/header.php';

if ($_SESSION['role'] !== 'admin') { 
    echo "<div class='card-ui-white'><h3>Akses Ditolak!</h3></div>";
    include '../../includes/footer.php'; exit; 
}

if (isset($_POST['tambah'])) {
    $nama_jenis = mysqli_real_escape_string($conn, $_POST['nama_jenis']);
    mysqli_query($conn, "INSERT INTO jenis_portofolio (nama_jenis) VALUES ('$nama_jenis')");
}

// Edit jenis
if (isset($_POST['edit_jenis'])) {
    $id_edit   = (int)$_POST['id_edit'];
    $nama_edit = mysqli_real_escape_string($conn, $_POST['nama_edit']);
    mysqli_query($conn, "UPDATE jenis_portofolio SET nama_jenis='$nama_edit' WHERE id=$id_edit");
    header("Location: index.php"); exit;
}
?>
<div class="grid-container" style="grid-template-columns: 1fr 2fr;">
    <div class="card-ui-white">
        <h3>Tambah Jenis</h3>
        <form action="" method="POST">
            <input type="text" name="nama_jenis" class="form-control" placeholder="Contoh: Website" required>
            <button type="submit" name="tambah" class="btn-block">Simpan</button>
        </form>
    </div>
    <div class="card-ui-white">
        <h3>Daftar Jenis Portofolio</h3>
        <table>
            <thead><tr><th>No</th><th>Jenis Portofolio</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php 
                $no=1; $res = mysqli_query($conn, "SELECT * FROM jenis_portofolio");
                while($row = mysqli_fetch_assoc($res)) {
                    echo "<tr>
                        <td>$no</td>
                        <td>
                            <span id='view-j{$row['id']}'><b>{$row['nama_jenis']}</b></span>
                            <form id='form-j{$row['id']}' action='' method='POST' style='display:none;'>
                                <input type='hidden' name='id_edit' value='{$row['id']}'>
                                <input type='text' name='nama_edit' value='" . htmlspecialchars($row['nama_jenis']) . "' style='padding:4px 8px; border:1px solid #ccc; border-radius:4px; font-size:13px;'>
                                <button type='submit' name='edit_jenis' style='padding:4px 10px; background:#5a6f42; color:#fff; border:none; border-radius:4px; cursor:pointer; font-size:12px; margin-left:4px;'>Simpan</button>
                            </form>
                        </td>
                        <td style='white-space:nowrap;'>
                            <button onclick=\"toggleEditJenis({$row['id']})\" class='btn-block' style='display:inline-block; width:auto; font-size:12px; padding:5px 10px;'>Edit</button>
                            <a href='hapus.php?id={$row['id']}' class='btn-block' style='display:inline-block; width:auto; text-decoration:none; font-size:12px; padding:5px 10px; background:#dc2626; margin-left:4px;' onclick=\"return confirm('Hapus jenis ini?')\">Hapus</a>
                        </td>
                    </tr>";
                    $no++;
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
<script>
function toggleEditJenis(id) {
    const v = document.getElementById('view-j' + id);
    const f = document.getElementById('form-j' + id);
    v.style.display = v.style.display === 'none' ? 'inline' : 'none';
    f.style.display = f.style.display === 'none' ? 'block' : 'none';
}
</script>
<?php include '../../includes/footer.php'; ?>