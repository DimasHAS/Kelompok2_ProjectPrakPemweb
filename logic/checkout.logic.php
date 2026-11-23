<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: ../login.php");
    exit;
}

$id_user = (int) $_SESSION['id_user'];

if (!isset($_POST['checkout'])) {
    header("Location: ../keranjang.php");
    exit;
}

// Ambil semua item keranjang user yang masih tersedia
$sql = "SELECT k.id_keranjang, m.id_musang, m.nama_musang, m.harga, m.status 
        FROM keranjang k 
        JOIN musang m ON k.id_musang = m.id_musang 
        WHERE k.id_user = $id_user";
$result = mysqli_query($koneksi, $sql);

if (!$result || mysqli_num_rows($result) === 0) {
    header("Location: ../keranjang.php?status=keranjang_kosong");
    exit;
}

$items = [];
while ($row = mysqli_fetch_assoc($result)) {
    $items[] = $row;
}

// Hanya proses item yang masih tersedia
$ada_yang_diproses = false;
foreach ($items as $item) {
    if ($item['status'] !== 'Tersedia') {
        continue;
    }

    $id_musang          = (int) $item['id_musang'];
    $harga_saat_beli    = (int) $item['harga'];
    $nama_saat_beli     = mysqli_real_escape_string($koneksi, $item['nama_musang']);

    // Catat pesanan
    $ins = "INSERT INTO pesanan (id_user, id_musang, harga_saat_beli, nama_musang_saat_beli) 
            VALUES ($id_user, $id_musang, $harga_saat_beli, '$nama_saat_beli')";
    if (!mysqli_query($koneksi, $ins)) {
        continue;
    }

    // Tandai musang sebagai Terjual
    mysqli_query($koneksi, "UPDATE musang SET status = 'Terjual' WHERE id_musang = $id_musang");

    // Hapus dari keranjang semua user (musang sudah terjual)
    mysqli_query($koneksi, "DELETE FROM keranjang WHERE id_musang = $id_musang");

    $ada_yang_diproses = true;
}

if ($ada_yang_diproses) {
    header("Location: ../pesanan.php?status=checkout_berhasil");
} else {
    header("Location: ../keranjang.php?status=sudah_terjual");
}
exit;
