<?php 
include '../../config/koneksi.php';
include '../../includes/header.php'; 

if ($_SESSION['role'] !== 'admin') {
    header("Location: " . BASE_URL . "modules/portofolio/index.php");
    exit;
}
?>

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
            $query = "
    SELECT portofolio.*, users.nama_lengkap, jenis_portofolio.nama_jenis 
    FROM portofolio 
    JOIN users ON portofolio.user_id = users.id 
    JOIN jenis_portofolio ON portofolio.jenis_id = jenis_portofolio.id
    WHERE 1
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
                <td><a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm
                ('Apakah Anda yakin ingin menghapus portofolio ini?')">Hapus</a></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include '../../includes/footer.php'; ?>