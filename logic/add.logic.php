<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_user      = (int) $_SESSION['id_user'];
    $nama_musang  = mysqli_real_escape_string($koneksi, $_POST['nama_musang']);
    $jenis_musang = mysqli_real_escape_string($koneksi, $_POST['jenis_musang']);
    $harga        = (int) $_POST['harga'];
    $gambar_url   = mysqli_real_escape_string($koneksi, $_POST['gambar_url']);
    $status       = "Tersedia";

    $sql = "INSERT INTO musang (id_user, nama_musang, jenis_musang, harga, status, gambar_url) 
            VALUES ('$id_user', '$nama_musang', '$jenis_musang', '$harga', '$status', '$gambar_url')";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: ../jualanku.php");
        exit;
    } else {
        echo "Gagal menambahkan data: " . mysqli_error($koneksi);
    }
}
mysqli_close($koneksi);
