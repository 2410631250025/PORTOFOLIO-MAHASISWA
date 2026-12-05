<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

// BASE URL project
if (!defined('BASE_URL')) {
    define('BASE_URL', 'http://localhost/belajar-php/PORTOFOLIO%20MAHASISWA/');
}

    $host = 'localhost';
    $usnm = 'root';
    $pswd = '';
    $dbnm = 'portofolio_mahasiswa';

    $conn = mysqli_connect($host, $usnm, $pswd, $dbnm);
    
    if ( ! $conn) {
        die("Koneksi Gagal: " . mysqli_connect_error());
    }
    // echo "Koneksi berhasil";

?>