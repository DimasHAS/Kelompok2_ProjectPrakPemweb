<?php
require "components/session_protect.php";
require "config/koneksi.php";
require "components/components.php";

$id_user    = (int) $_SESSION['id_user'];
$search     = trim($_GET['search'] ?? '');
$status_msg = $_GET['status'] ?? '';

if ($search !== '') {
  $searchTerm = '%' . $search . '%';
  $stmt = mysqli_prepare($koneksi, "SELECT m.*, u.username FROM musang m JOIN users u ON m.id_user = u.id_user WHERE m.id_user = ? AND (m.nama_musang LIKE ? OR m.jenis_musang LIKE ?)");
  if (!$stmt) {
    die("Pencarian gagal: " . mysqli_error($koneksi));
  }
  mysqli_stmt_bind_param($stmt, "iss", $id_user, $searchTerm, $searchTerm);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
} else {
  $result = mysqli_query($koneksi, "SELECT m.*, u.username FROM musang m JOIN users u ON m.id_user = u.id_user WHERE m.id_user = $id_user ORDER BY m.id_musang DESC");
  if (!$result) {
    die("Gagal mengambil data: " . mysqli_error($koneksi));
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <?= head("Jualan Saya - CivetStore"); ?>
</head>

<body>
  <?php navbar(); ?>

  <main class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2>Jualan Saya</h2>
      <a href="tambah.php" class="btn btn-primary shadow-sm">+ Jual Musang</a>
    </div>

    <?php listAlert($status_msg); ?>

    <form method="get" action="jualanku.php" class="row g-2 mb-4 mt-2" role="search">
      <div class="col">
        <input type="search" class="form-control" name="search" placeholder="Cari nama atau jenis musang..." value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-outline-primary">Cari</button>
        <?php if ($search !== '') : ?>
          <a href="jualanku.php" class="btn btn-outline-secondary">Reset</a>
        <?php endif; ?>
      </div>
    </form>

    <section class="d-flex flex-wrap gap-4 mt-4 justify-content-start">
      <?php if (mysqli_num_rows($result) > 0) : ?>
        <?php while ($data = mysqli_fetch_assoc($result)) : ?>
          <?php cardMenu($data); ?>
        <?php endwhile; ?>
      <?php else : ?>
        <div class="alert alert-info w-100" role="alert">
          <?php if ($search !== '') : ?>
            Tidak ada musang yang cocok dengan pencarian "<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>".
          <?php else : ?>
            Anda belum memiliki musang yang dijual. <a href="tambah.php">Tambah sekarang</a>.
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </section>
    <?php if ($search !== '') mysqli_stmt_close($stmt); ?>
  </main>

  <?php footer(); ?>
</body>

</html>
