<?php
require "components/session_protect.php";
require "config/koneksi.php";
require "components/components.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id_musang  = (int) $_GET['id'];
$status_msg = $_GET['status'] ?? '';
$sql = "SELECT m.*, u.username FROM musang m JOIN users u ON m.id_user = u.id_user WHERE m.id_musang = $id_musang";
$result = mysqli_query($koneksi, $sql);

if (mysqli_num_rows($result) === 0) {
    header("Location: index.php");
    exit;
}

$data = mysqli_fetch_assoc($result);

// Apakah musang ini sudah ada di keranjang user?
$id_user_session = (int) $_SESSION['id_user'];
$cek_keranjang = mysqli_query($koneksi, "SELECT id_keranjang FROM keranjang WHERE id_user = $id_user_session AND id_musang = $id_musang");
$sudah_di_keranjang = $cek_keranjang && mysqli_num_rows($cek_keranjang) > 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <?= head("Detail Musang - " . $data['nama_musang']); ?>
</head>

<body>
  <?php navbar(); ?>

  <main class="container my-5">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none" style="color: #4B774B;">Semua Jualan</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($data['nama_musang']) ?></li>
      </ol>
    </nav>

    <?php listAlert($status_msg); ?>

    <h1 class="mb-4 mt-2">Detail Data Musang</h1>

    <div class="card p-4 shadow-lg">
      <div class="d-flex flex-wrap gap-5 align-items-center">
        <img src="<?= htmlspecialchars($data['gambar_url']) ?>" alt="<?= htmlspecialchars($data['nama_musang']) ?>" class="rounded detail-image object-fit-cover w-50 h-auto">

        <div>
          <h2 class="display-6 mb-3" style="color: #4B774B;"><?= htmlspecialchars($data['nama_musang']) ?></h2>

          <div class="mb-3">
            <p class="fs-5 m-0"><span class="fw-bold">Jenis Musang:</span> <?= htmlspecialchars($data['jenis_musang']) ?></p>
            <p class="fs-5 m-0"><span class="fw-bold">Harga:</span> Rp <?= number_format($data['harga'], 0, ',', '.') ?></p>
            <p class="fs-5 m-0"><span class="fw-bold">Status:</span>
              <span class="fw-bold <?= ($data['status'] == 'Tersedia') ? 'text-success' : 'text-danger' ?>">
                <?= htmlspecialchars($data['status']) ?>
              </span>
            </p>
            <p class="fs-6 m-0 text-muted"><span class="fw-bold">Penjual:</span> <?= htmlspecialchars($data['username']) ?></p>
          </div>

          <!-- Tombol Keranjang: hanya tampil jika tersedia dan bukan milik sendiri -->
          <?php if ($data['status'] === 'Tersedia' && !isPemilik((int)$data['id_user'])) : ?>
            <form action="logic/keranjang.logic.php" method="post" class="mt-4">
              <input type="hidden" name="id_musang" value="<?= $data['id_musang'] ?>">
              <?php if ($sudah_di_keranjang) : ?>
                <button type="button" class="btn btn-outline-success btn-lg shadow" disabled>✅ Sudah di Keranjang</button>
              <?php else : ?>
                <button type="submit" name="tambah_keranjang" class="btn btn-success btn-lg shadow">🛒 Tambah ke Keranjang</button>
              <?php endif; ?>
            </form>
          <?php elseif ($data['status'] !== 'Tersedia') : ?>
            <div class="mt-4">
              <button type="button" class="btn btn-secondary btn-lg shadow" disabled>Sudah Terjual</button>
            </div>
          <?php endif; ?>

          <!-- Tombol Edit/Hapus: hanya untuk pemilik atau admin -->
          <?php if (bolehEdit((int)$data['id_user'])) : ?>
            <div class="mt-4 d-flex gap-2">
              <a href="update.php?id=<?= $data['id_musang'] ?>" class="btn btn-warning btn-sm">Edit Data</a>
              <a href="logic/delete.logic.php?id=<?= $data['id_musang'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data <?= htmlspecialchars($data['nama_musang'], ENT_QUOTES) ?>?')">Hapus Data</a>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </main>
  <?php footer(); ?>
</body>

</html>
