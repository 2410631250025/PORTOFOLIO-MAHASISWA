<?php
// Mengambil koneksi
include realpath(__DIR__ . '/../config/koneksi.php');
if (!isset($_SESSION['username'])) {
    header("Location: " . BASE_URL . "login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nafique Portova</title>
    <link rel="stylesheet" href="<?= BASE_URL; ?>assets/css/style.css">
</head>
<body>
<div class="sidebar">
    <div class="brand">
        <span>🗃️</span> NAFIQUE PORTOVA
    </div>
    
    <div class="profile-box">
        <img src="<?= BASE_URL; ?>assets/img/<?= $_SESSION['foto']; ?>" alt="Profil">
        <h4><?= $_SESSION['nama_lengkap']; ?></h4>
        <span><?= $_SESSION['role']; ?></span>
        <a href="<?= BASE_URL; ?>modules/user management/edit_profil.php?id=<?= $_SESSION['user_id']; ?>" class="btn btn-sm btn-primary">Edit Profil</a>
    </div> 
    <div class="nav-menu">
        <?php if ($_SESSION['role'] === 'admin') : ?>
            <a href="<?= BASE_URL; ?>modules/portofolio/daftar_portofolio.php" class="nav-item">Daftar Semua Portofolio</a>
            <a href="<?= BASE_URL; ?>modules/jenis portofolio/index.php" class="nav-item">Kelola Jenis</a>
            <a href="<?= BASE_URL; ?>index.php" class="nav-item">Kelola Pengguna</a>
        <?php else: ?>
            <a href="<?= BASE_URL; ?>modules/user management/index.php" class="nav-item">Dashboard</a>
            <a href="<?= BASE_URL; ?>modules/portofolio/index.php" class="nav-item">Daftar Portofolio</a>
        <?php endif; ?>    
        <a href="<?= BASE_URL; ?>logout.php" class="nav-item btn-logout">Logout</a>
    </div>
</div>
<div class="main-wrapper">
    <div class="topbar">
        <h2>Halo <?= explode(' ', $_SESSION['nama_lengkap'])[0]; ?> 🤗</h2>
        <div class="search-bar">
            <form action="<?= BASE_URL; ?>modules/portofolio/index.php" method="GET">
                <input type="text" name="cari" placeholder="Cari portofolio...">
            </form>
        </div>
    </div>
    <div class="content-body">