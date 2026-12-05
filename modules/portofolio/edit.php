<?php 
include '../../config/koneksi.php';
include '../../includes/header.php'; 
if (!isset($_SESSION['username'])) { header("Location: " . BASE_URL . "login.php"); exit; }

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Keamanan: Tarik data lama, pastikan hanya pemilik atau admin yang bisa mengakses form ini
$sql_cek = ($_SESSION['role'] == 'admin') ? "SELECT * FROM portofolio WHERE id = $id" : "SELECT * FROM portofolio WHERE id = $id AND user_id = $user_id";
$cek = mysqli_query($conn, $sql_cek);
if(mysqli_num_rows($cek) == 0) { echo "<div class='container'>Akses ilegal. Data tidak ditemukan atau bukan milik Anda!</div>"; exit; }

$data = mysqli_fetch_assoc($cek);

if (isset($_POST['ubah'])) {
    $jenis_id = $_POST['jenis_id'];
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
    if(!empty($_FILES['bukti_file']['name'])) {
        $nama_file = $_FILES['bukti_file']['name'];
        $tmp_file = $_FILES['bukti_file']['tmp_name'];
        $ext_file = pathinfo($nama_file, PATHINFO_EXTENSION);
        $file_baru = "bukti_" . time() . "_" . uniqid() . "." . $ext_file;
        move_uploaded_file($tmp_file, "../../assets/img/" . $file_baru);
        
        $query_update = "UPDATE portofolio SET jenis_id = $jenis_id, judul = '$judul', deskripsi = '$deskripsi', bukti_file = '$file_baru' WHERE id = $id";
    } else {
        $query_update = "UPDATE portofolio SET jenis_id = $jenis_id, judul = '$judul', deskripsi = '$deskripsi' WHERE id = $id";
    }
    
    if(mysqli_query($conn, $query_update)) {
        echo "<script>alert('Portofolio berhasil dimodifikasi!'); window.location='index.php';</script>";
    }
}
?>
<h2>Edit Dokumentasi Portofolio</h2>
<p style="color:#666; font-size:14px; margin-bottom:20px;">Lakukan pembaruan terhadap berkas dokumentasi Anda.</p>

<form action="" method="POST" enctype="multipart/form-data">
    <div class="form-group">
        <label>Kategori Jenis Portofolio</label>
        <select name="jenis_id" required>
            <?php 
            $jenis_query = mysqli_query($conn, "SELECT * FROM jenis_portofolio");
            while($j = mysqli_fetch_assoc($jenis_query)): ?>
                <option value="<?= $j['id']; ?>" <?= ($j['id'] == $data['jenis_id']) ? 'selected' : ''; ?>><?= htmlspecialchars($j['nama_jenis']); ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="form-group">
        <label>Judul Portofolio / Nama Proyek</label>
        <input type="text" name="judul" value="<?= htmlspecialchars($data['judul']); ?>" required>
    </div>
    <div class="form-group">
        <label>Deskripsi Singkat Karya</label>
        <textarea name="deskripsi" rows="5" required><?= htmlspecialchars($data['deskripsi']); ?></textarea>
    </div>
    <div class="form-group">
        <label>Ganti File Lampiran Berkas</label>
        <input type="file" name="bukti_file">
        <small style="color: #777; font-size: 11px; display:block; margin-top:5px;">File saat ini: <a href="../../assets/img/<?= $data['bukti_file']; ?>" target="_blank"><?= $data['bukti_file']; ?></a> (Biarkan kosong jika tidak ingin mengganti file).</small>
    </div>
    <div style="margin-top: 25px;">
        <button type="submit" name="ubah" class="btn btn-accent">Simpan Perubahan</button>
        <a href="index.php" class="btn" style="background:#7f8c8d;">Kembali</a>
    </div>
</form>
<?php include '../../includes/footer.php'; ?>