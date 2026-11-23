<?php
require "components/session_protect.php";
require "config/koneksi.php";
require "components/components.php";

$id_user    = (int) $_SESSION['id_user'];
$status_msg = $_GET['status'] ?? '';

$sql = "SELECT p.id_pesanan, p.nama_musang_saat_beli, p.harga_saat_beli, p.created_at, p.id_musang,
               m.gambar_url, m.jenis_musang, m.status AS status_musang
        FROM pesanan p
        LEFT JOIN musang m ON p.id_musang = m.id_musang
        WHERE p.id_user = $id_user
        ORDER BY p.created_at DESC";
$result = mysqli_query($koneksi, $sql);

$pesanan = [];
$total   = 0;
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $pesanan[] = $row;
        $total += (int) $row['harga_saat_beli'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <?= head("Pesanan Saya - CivetStore"); ?>
</head>

<body>
  <?php navbar(); ?>

  <main class="container my-5">
    <h2 class="mb-3">📦 Pesanan Saya</h2>

    <?php listAlert($status_msg); ?>

    <?php if (empty($pesanan)) : ?>
      <div class="alert alert-info mt-3">
        Anda belum memiliki pesanan. <a href="index.php">Lihat semua jualan</a>.
      </div>
    <?php else : ?>
      <div class="table-responsive mt-3">
        <table class="table table-bordered align-middle">
          <thead class="table-light">
            <tr>
              <th>#</th>
              <th>Foto</th>
              <th>Nama Musang</th>
              <th>Jenis</th>
              <th>Harga Beli</th>
              <th>Tanggal Beli</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($pesanan as $i => $p) : ?>
              <tr>
                <td><?= $i + 1 ?></td>
                <td>
                  <?php if ($p['gambar_url']) : ?>
                    <img src="<?= htmlspecialchars($p['gambar_url']) ?>" style="width:70px;height:55px;object-fit:cover;" class="rounded" alt="">
                  <?php else : ?>
                    <span class="text-muted small">Dihapus</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?php if ($p['id_musang'] && $p['status_musang']) : ?>
                    <a href="detail.php?id=<?= $p['id_musang'] ?>"><?= htmlspecialchars($p['nama_musang_saat_beli']) ?></a>
                  <?php else : ?>
                    <?= htmlspecialchars($p['nama_musang_saat_beli']) ?>
                    <span class="badge bg-secondary ms-1">Dihapus</span>
                  <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($p['jenis_musang'] ?? '-') ?></td>
                <td>Rp <?= number_format($p['harga_saat_beli'], 0, ',', '.') ?></td>
                <td><?= date('d M Y H:i', strtotime($p['created_at'])) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr class="table-light fw-bold">
              <td colspan="4" class="text-end">Total Pengeluaran:</td>
              <td colspan="2">Rp <?= number_format($total, 0, ',', '.') ?></td>
            </tr>
          </tfoot>
        </table>
      </div>
    <?php endif; ?>
  </main>

  <?php footer(); ?>
</body>

</html>
