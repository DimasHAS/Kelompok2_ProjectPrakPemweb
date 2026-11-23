<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: ../login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id_musang = (int) $_GET['id'];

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
        header("Location: ../index.php?status=akses_ditolak");
        exit;
    }

    $sql = "DELETE FROM musang WHERE id_musang = $id_musang";
    if (mysqli_query($koneksi, $sql)) {
        header("Location: ../jualanku.php");
        exit;
    } else {
        echo "Gagal menghapus data: " . mysqli_error($koneksi);
    }
}
mysqli_close($koneksi);
