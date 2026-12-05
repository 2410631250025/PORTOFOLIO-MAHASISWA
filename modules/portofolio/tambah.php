<?php 
include '../../config/koneksi.php';
include '../../includes/header.php'; 
if (!isset($_SESSION['username'])) { header("Location: " . BASE_URL . "login.php"); exit; }
if ($_SESSION['role'] === 'admin') { header("Location: " . BASE_URL . "modules/portofolio/daftar_portofolio.php"); exit; }

if (isset($_POST['simpan'])) {
    $user_id = $_SESSION['user_id'];
    $jenis_id = $_POST['jenis_id'];
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    $nama_file = $_FILES['bukti_file']['name'];
    $tmp_file = $_FILES['bukti_file']['tmp_name'];
    $ext_file = pathinfo($nama_file, PATHINFO_EXTENSION);
    $file_baru = "bukti_" . time() . "_" . uniqid() . "." . $ext_file;

    if(move_uploaded_file($tmp_file, "../../assets/img/" . $file_baru)){
        $query = "INSERT INTO portofolio (user_id, jenis_id, judul, deskripsi, bukti_file) VALUES ($user_id, $jenis_id, '$judul', '$deskripsi', '$file_baru')";
        if(mysqli_query($conn, $query)) {
            echo "<script>alert('Arsip portofolio berhasil disimpan!'); window.location='index.php';</script>";
        }
    } else {
        echo "<script>alert('Gagal memproses pengunggahan lampiran.');</script>";
    }
}
?>
<h2>Tambah Dokumentasi Portofolio Baru</h2>
<p style="color:#666; font-size:14px; margin-bottom:20px;">Isi formulir secara lengkap beserta bukti fisik pendukung karya.</p>

<form action="" method="POST" enctype="multipart/form-data">
    <div class="form-group">
        <label>Jenis Klasifikasi Portofolio (Pilihan Dinamis Database)</label>
        <select name="jenis_id" required>
            <option value="">-- Pilih Salah Satu Kategori Kategori --</option>
            <?php 
            $jenis_query = mysqli_query($conn, "SELECT * FROM jenis_portofolio");
            while($j = mysqli_fetch_assoc($jenis_query)): ?>
                <option value="<?= $j['id']; ?>"><?= htmlspecialchars($j['nama_jenis']); ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="form-group">
        <label>Judul Karya / Nama Proyek Tugas Akhir</label>
        <input type="text" name="judul" placeholder="Masukkan judul utama..." required>
    </div>
    <div class="form-group">
        <label>Deskripsi Komprehensif (Jelaskan Kontribusi Anda)</label>
        <textarea name="deskripsi" rows="5" placeholder="Tuliskan latar belakang, teknologi, atau peran kerja Anda..." required></textarea>
    </div>
    <div class="form-group">
        <label>Unggah Berkas Bukti (Gambar / Dokumen Sertifikat)</label>
        <input type="file" name="bukti_file" required>
    </div>
    <div style="margin-top: 25px;">
        <button type="submit" name="simpan" class="btn">Simpan Dokumentasi</button>
        <a href="index.php" class="btn" style="background:#7f8c8d;">Batal</a>
    </div>
</form>
<?php include '../../includes/footer.php'; ?>