<?php
include '../../config/koneksi.php';
if (!isset($_SESSION['username'])) {
    header("Location: " . BASE_URL . "login.php");
    exit;
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

if($_SESSION['role'] == 'admin') {
    mysqli_query($conn, "DELETE FROM portofolio WHERE id = $id");
} else {
    mysqli_query($conn, "DELETE FROM portofolio WHERE id = $id AND user_id = $user_id");
}
header("Location: index.php");
exit;
?>