<?php 
include '../../config/koneksi.php';
include '../../includes/header.php'; 

$user_id = $_SESSION['user_id'];
$role    = $_SESSION['role'];

$user = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users"));
$p = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM portofolio"));

// Portofolio milik user sendiri
$p_saya = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM portofolio WHERE user_id = $user_id"));

// Data chart per jenis
$jenis_labels = [];
$jenis_vals   = [];

if ($role === 'admin') {
    $qc = mysqli_query($conn, "
        SELECT jp.nama_jenis, COUNT(p.id) as total
        FROM jenis_portofolio jp
        LEFT JOIN portofolio p ON p.jenis_id = jp.id
        GROUP BY jp.id, jp.nama_jenis
    ");
} else {
    $qc = mysqli_query($conn, "
        SELECT jp.nama_jenis, COUNT(p.id) as total
        FROM jenis_portofolio jp
        LEFT JOIN portofolio p 
        ON p.jenis_id = jp.id 
        AND p.user_id = $user_id
        GROUP BY jp.id, jp.nama_jenis
    ");
}

while ($rc = mysqli_fetch_assoc($qc)) {
    $jenis_labels[] = $rc['nama_jenis'];
    $jenis_vals[]   = $rc['total'];
}
?>

<div class="grid-container">
    <div class="grid-sub">
        <!-- PENJELASAN SISTEM -->
        <div class="card-large" style="grid-column: span 2; min-height:190px; padding:24px;">
            <h3 style="margin-bottom:14px; font-size:20px; font-weight:700; color:#34422b;">Sistem Terintegrasi Portofolio Mahasiswa</h3>
            <p style="font-size:13px; line-height:1.9; opacity:0.9; color:#4d5742;">
                Sistem ini hadir untuk mengintegrasikan pencapaian
                kompetensi portofolio mahasiswa seperti Website,
                Desain, Fotografi, dan Bisnis dalam satu platform
                terpusat.
                Setiap proses input data dikontrol melalui mekanisme
                otorisasi guna memastikan data yang masuk valid,
                aman, dan dapat dipertanggungjawabkan.
                Dashboard menyediakan pengelolaan portofolio yang
                lebih terstruktur sehingga pengguna dapat memantau
                perkembangan karya dan pencapaian secara efisien.
                Dengan sistem yang terintegrasi, mahasiswa dapat
                menyimpan seluruh hasil karya dalam satu tempat
                untuk memudahkan dokumentasi, pencarian data,
                serta pengembangan kompetensi secara berkelanjutan.
            </p>
        </div>

        <!-- INFO AKUN -->
        <div class="card-ui" style="margin-left:10px;">
            <h3 style="font-size:16px;font-weight:700;">Info Akun</h3>
            <p style="margin-top:12px; font-size:13px; opacity:0.9;">Anda login sebagai:</p>
            <p style="font-size:18px; font-weight:800; margin-top:5px; text-transform:uppercase; color:#e4e6cd;"><?= $_SESSION['role']; ?></p>
        </div>

        <!-- STATISTIK -->
        <div class="card-ui" style="margin-left:10px;">
            <h3 style="font-size:16px; font-weight:700;">Statistik Data</h3>
            <?php if ($role === 'admin'): ?>
                <p style="margin-top:12px; font-size:13px; opacity:0.9;">Total Pengguna:<b><?= $user; ?> Orang</b></p>
                <p style="font-size:13px;opacity:0.9; margin-top:4px;">Total Portofolio:<b><?= $p; ?> Berkas</b></p>
            <?php else: ?>
                <p style="margin-top:12px; font-size:13px; opacity:0.9;">Portofolio Saya: <b><?= $p_saya; ?> Berkas</b></p>
            <?php endif; ?>
        </div>

        <!-- PORTOFOLIO PER JENIS -->
        <div class="card-ui-white" style="grid-column: span 2; padding:20px;">
            <h3 style="font-size:15px; font-weight:700; margin-bottom:18px; color:var(--primary);">
                <?= $role === 'admin'? 'Distribusi Semua Portofolio per Jenis': 'Portofolio Saya per Jenis' ?>
            </h3>
            <?php if ($role === 'admin'): ?>
                <div style="position:relative; height:220px;"><canvas id="chartJenis"></canvas></div>
            <?php else: ?>
                <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap:14px;">
            <?php foreach ($jenis_labels as $i => $jenis): ?>
                    <div style="background:#f7f7f2; border:1px solid #e2e5d3;border-radius:14px;padding:16px;min-height:120px;display:flex;flex-direction:column;justify-content:space-between;">
                    <div style="font-size:13px;font-weight:600;color:#68745b;"><?= $jenis ?></div>
                    <div style="font-size:34px;font-weight:800;color:#5a6f42;margin:8px 0;"><?= $jenis_vals[$i] ?></div>
                    <div style="font-size:11px;color:#999;">Total Portofolio</div>
                </div>
            <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- PANDUAN -->
    <div class="card-tall" style="min-height:760px;">
        <h3 style="font-size:18px;font-weight:700;margin-bottom:15px;">Panduan Pengguna</h3>
        <p style="font-size:13px;line-height:1.9;opacity:0.95;">
            Selamat datang di Nafique Portova, platform portofolio mahasiswa yang terintegrasi dan dirancang untuk memudahkan pengelolaan karya lintas divisi.<br><br>
            🔍 Gunakan fitur pencarian di pojok kanan atas untuk menemukan ringkasan maupun lampiran karya secara cepat dan efisien.<br><br>
            📂 Setiap portofolio yang diunggah akan tersimpan secara terstruktur berdasarkan kategori divisi seperti Website, Desain, Fotografi, dan Bisnis.<br><br>
            <?php if ($role === 'admin'): ?>
            🛜 Untuk <b>Admin</b>, tersedia akses penuh untuk mengelola pengguna, mengatur jenis portofolio, serta memantau seluruh aktivitas dan data yang masuk ke dalam sistem.<br><br>
            <?php endif; ?>
            📊 Dashboard menyediakan ringkasan data visual agar memudahkan pemantauan perkembangan portofolio.<br><br>
            💡 Pastikan setiap data yang diinput sudah sesuai agar sistem dapat menampilkan informasi dengan tepat dan kredibel.<br><br>
            Klik <b>✏️ Edit Profil</b> di sidebar untuk memperbarui foto dan data akun Anda.
        </p>
    </div>
</div>

<script>

<?php if ($role === 'admin'): ?>
const ctx = document.getElementById('chartJenis');
if (ctx) {
    new Chart(ctx, {
        type: 'bar',
        data: 
        {
            labels: <?= json_encode($jenis_labels) ?>,
            datasets: 
            [{
                label: 'Jumlah',
                data: <?= json_encode($jenis_vals) ?>,
                backgroundColor: ['#5a6f42','#8fa06b','#c0612b','#b5a56e','#3d4f2e'],
                borderRadius: 6,
                borderSkipped: false,
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    },
                    grid: {
                        color: '#e9ebd9'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
}

<?php endif; ?>
</script>
<?php include '../../includes/footer.php'; ?>