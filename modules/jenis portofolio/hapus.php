<?php
include '../../config/koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: " . BASE_URL . "modules/user management/index.php");
    exit;
}

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM jenis_portofolio WHERE id = $id");
header("Location: index.php");