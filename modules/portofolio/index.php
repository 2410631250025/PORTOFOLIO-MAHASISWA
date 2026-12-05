<?php 
include '../../config/koneksi.php';
include '../../includes/header.php'; 

if ($_SESSION['role'] === 'admin') {
    header("Location: " . BASE_URL . "modules/portofolio/daftar_portofolio.php");
    exit;
}

if (isset($_POST['simpan'])) {

    $user_id  = $_SESSION['user_id'];
    $jenis_id = $_POST['jenis_id'];

    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    // upload file
    $nama_file = $_FILES['bukti_file']['name'];
    $tmp_file  = $_FILES['bukti_file']['tmp_name'];

    $ext_file = pathinfo($nama_file, PATHINFO_EXTENSION);

    $file_baru = "bukti_" . time() . "_" . uniqid() . "." . $ext_file;

    $tujuan = "../../assets/img/" . $file_baru;

    // proses upload
    if(move_uploaded_file($tmp_file, $tujuan)) {

        $query = "
            INSERT INTO portofolio
            (user_id, jenis_id, judul, deskripsi, bukti_file)
            VALUES
            ('$user_id', '$jenis_id', '$judul', '$deskripsi', '$file_baru')
        ";

        if(mysqli_query($conn, $query)) {

            echo "<script>
                    alert('Portofolio berhasil ditambahkan');
                    window.location='index.php';
                  </script>";

        } else {

            die("Query error: " . mysqli_error($conn));

        }

    } else {

        die("Upload file gagal");

    }
}
?>

<div class="card-ui-white" style="margin-bottom:25px;">
    <h3>Form Entri Portofolio Baru</h3>
    <a href="tambah.php" class="btn btn-sm btn-primary">Tambah Portofolio</a>
    <form action="" method="POST" enctype="multipart/form-data" style="margin-top:15px;">
        <div class="grid-sub">
            <div>
                <label>Judul Karya / Proyek</label>
                <input type="text" name="judul" class="form-control" required>
            </div>
            <div>
                <label>Kategori Jenis</label>
                <select name="jenis_id" class="form-control" required>
                    <?php 
                    $j = mysqli_query($conn, "SELECT * FROM jenis_portofolio");
                    while($rj = mysqli_fetch_assoc($j)) echo "<option value='{$rj['id']}'>{$rj['nama_jenis']}</option>";
                    ?>
                </select>
            </div>
        </div>
        <label>Deskripsi Detail Karya</label>
        <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
        <label>Upload Bukti Portofolio</label>
        <input type="file" name="bukti_file" class="form-control" required>
        <button type="submit" name="simpan" class="btn-block">Tambahkan Portofolio</button>
    </form>
</div>

<div class="card-ui-white">
    <h3>Arsip Koleksi Portofolio Digital</h3>
    <table>
        <thead>
            <tr><th>Pemilik</th><th>Jenis</th><th>Judul Karya</th><th>Deskripsi</th><th>Lampiran</th><th>Edit</th><th>Hapus</th></tr>
        </thead>
        <tbody>
            <?php 
            $where = "";

if (isset($_GET['cari'])) {

    $kunci = mysqli_real_escape_string($conn, $_GET['cari']);

    $where = "
        AND (
            portofolio.judul LIKE '%$kunci%'
            OR portofolio.deskripsi LIKE '%$kunci%'
        )
    ";
}
            $user_id = $_SESSION['user_id'];
            
            $query = "
                SELECT portofolio.*, users.nama_lengkap, jenis_portofolio.nama_jenis 
                FROM portofolio 
                JOIN users ON portofolio.user_id = users.id 
                JOIN jenis_portofolio ON portofolio.jenis_id = jenis_portofolio.id
                WHERE portofolio.user_id = '$user_id'
                $where
                ORDER BY portofolio.id DESC
            ";
                  
            $result = mysqli_query($conn, $query);
            if (!$result) {
                die("Query error: " . mysqli_error($conn));
            }
            while($row = mysqli_fetch_assoc($result)) :
            ?>
            <tr>
                <td><b><?= $row['nama_lengkap']; ?></b></td>
                <td><span class="badge badge-user"><?= $row['nama_jenis']; ?></span></td>
                <td><?= $row['judul']; ?></td>
                <td><?= substr($row['deskripsi'], 0, 80); ?>...</td>
                <td><a href="<?= BASE_URL; ?>assets/img/<?= $row['bukti_file']; ?>" target="_blank" style="color:#7d8c6b; font-weight:bold;">Lihat Berkas</a></td>
                <td><a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a></td>
                <td><a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus portofolio ini?')">Hapus</a></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include '../../includes/footer.php'; ?>