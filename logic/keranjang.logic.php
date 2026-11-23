<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: ../login.php");
    exit;
}

$id_user = (int) $_SESSION['id_user'];

// TAMBAH KE KERANJANG
if (isset($_POST['tambah_keranjang'])) {
    $id_musang = (int) $_POST['id_musang'];

    // Cek musang masih tersedia
    $cek = mysqli_query($koneksi, "SELECT status, id_user FROM musang WHERE id_musang = $id_musang");
    if (!$cek || mysqli_num_rows($cek) === 0) {
        header("Location: ../detail.php?id=$id_musang&status=gagal");
        exit;
    }
    $musang = mysqli_fetch_assoc($cek);

    if ($musang['status'] !== 'Tersedia') {
        header("Location: ../detail.php?id=$id_musang&status=sudah_terjual");
        exit;
    }

    // Cek apakah sudah ada di keranjang
    $cek_duplikat = mysqli_query($koneksi, "SELECT id_keranjang FROM keranjang WHERE id_user = $id_user AND id_musang = $id_musang");
    if ($cek_duplikat && mysqli_num_rows($cek_duplikat) > 0) {
        header("Location: ../detail.php?id=$id_musang&status=sudah_ada");
        exit;
    }

    $sql = "INSERT INTO keranjang (id_user, id_musang) VALUES ($id_user, $id_musang)";
    if (mysqli_query($koneksi, $sql)) {
        header("Location: ../detail.php?id=$id_musang&status=keranjang_ditambah");
    } else {
        header("Location: ../detail.php?id=$id_musang&status=gagal");
    }
    exit;
}

// HAPUS DARI KERANJANG
if (isset($_POST['hapus_keranjang'])) {
    $id_keranjang = (int) $_POST['id_keranjang'];

    $sql = "DELETE FROM keranjang WHERE id_keranjang = $id_keranjang AND id_user = $id_user";
    if (mysqli_query($koneksi, $sql)) {
        header("Location: ../keranjang.php?status=keranjang_dihapus");
    } else {
        header("Location: ../keranjang.php?status=gagal");
    }
    exit;
}

header("Location: ../keranjang.php");
exit;
