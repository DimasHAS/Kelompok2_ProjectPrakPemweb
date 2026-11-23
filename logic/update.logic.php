<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_musang    = (int) $_POST['id_musang'];

    // Ambil data musang untuk cek kepemilikan
    $res = mysqli_query($koneksi, "SELECT id_user FROM musang WHERE id_musang = $id_musang");
    if (!$res || mysqli_num_rows($res) === 0) {
        header("Location: ../index.php");
        exit;
    }
    $row = mysqli_fetch_assoc($res);
    $pemilik = (int) $row['id_user'];
    $is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    $is_pemilik = isset($_SESSION['id_user']) && (int)$_SESSION['id_user'] === $pemilik;

    if (!$is_admin && !$is_pemilik) {
        header("Location: ../detail.php?id=$id_musang&status=akses_ditolak");
        exit;
    }

    $nama_musang  = mysqli_real_escape_string($koneksi, $_POST['nama_musang']);
    $jenis_musang = mysqli_real_escape_string($koneksi, $_POST['jenis_musang']);
    $harga        = (int) $_POST['harga'];
    $status       = mysqli_real_escape_string($koneksi, $_POST['status']);
    $gambar_url   = mysqli_real_escape_string($koneksi, $_POST['gambar_url']);

    $sql = "UPDATE musang SET 
                nama_musang  = '$nama_musang', 
                jenis_musang = '$jenis_musang', 
                harga        = '$harga', 
                status       = '$status', 
                gambar_url   = '$gambar_url' 
            WHERE id_musang = $id_musang";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: ../detail.php?id=$id_musang");
        exit;
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($koneksi);
    }
}
mysqli_close($koneksi);
