<?php
require "components/session_protect.php";
require "config/koneksi.php";
require "components/components.php";

$id_user    = (int) $_SESSION['id_user'];
$status_msg = $_GET['status'] ?? '';

$sql = "SELECT k.id_keranjang, m.id_musang, m.nama_musang, m.jenis_musang, m.harga, m.status, m.gambar_url, u.username
        FROM keranjang k
        JOIN musang m ON k.id_musang = m.id_musang
        JOIN users u ON m.id_user = u.id_user
        WHERE k.id_user = $id_user
        ORDER BY k.created_at DESC";
$result = mysqli_query($koneksi, $sql);

$items      = [];
$total      = 0;
$ada_valid  = false;

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $items[] = $row;
        if ($row['status'] === 'Tersedia') {
            $total += (int) $row['harga'];
            $ada_valid = true;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <?= head("Keranjang - CivetStore"); ?>
</head>

<body>
  <?php navbar(); ?>

  <main class="container my-5">
    <h2 class="mb-3">🛒 Keranjang Saya</h2>

    <?php listAlert($status_msg); ?>

    <?php if (empty($items)) : ?>
      <div class="alert alert-info mt-3">
        Keranjang Anda kosong. <a href="index.php">Lihat semua jualan</a>.
      </div>
    <?php else : ?>
      <div class="table-responsive mt-3">
        <table class="table table-bordered align-middle">
          <thead class="table-light">
            <tr>
              <th>Foto</th>
              <th>Nama Musang</th>
              <th>Jenis</th>
              <th>Penjual</th>
              <th>Harga</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $item) : ?>
              <tr class="<?= $item['status'] !== 'Tersedia' ? 'table-secondary text-muted' : '' ?>">
                <td><img src="<?= htmlspecialchars($item['gambar_url']) ?>" alt="<?= htmlspecialchars($item['nama_musang']) ?>" style="width:70px;height:55px;object-fit:cover;" class="rounded"></td>
                <td>
                  <a href="detail.php?id=<?= $item['id_musang'] ?>"><?= htmlspecialchars($item['nama_musang']) ?></a>
                  <?php if ($item['status'] !== 'Tersedia') : ?>
                    <span class="badge bg-danger ms-1">Sudah Terjual</span>
                  <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($item['jenis_musang']) ?></td>
                <td><?= htmlspecialchars($item['username']) ?></td>
                <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                <td>
                  <span class="fw-bold <?= $item['status'] === 'Tersedia' ? 'text-success' : 'text-danger' ?>">
                    <?= htmlspecialchars($item['status']) ?>
                  </span>
                </td>
                <td>
                  <form action="logic/keranjang.logic.php" method="post">
                    <input type="hidden" name="id_keranjang" value="<?= $item['id_keranjang'] ?>">
                    <button type="submit" name="hapus_keranjang" class="btn btn-outline-danger btn-sm" onclick="return confirm('Hapus dari keranjang?')">🗑 Hapus</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div class="card mt-4 p-4 shadow-sm" style="max-width: 400px; margin-left: auto;">
        <h5>Ringkasan Pesanan</h5>
        <p class="mb-1 text-muted small">* Item yang sudah terjual tidak dihitung</p>
        <hr>
        <div class="d-flex justify-content-between fs-5 fw-bold">
          <span>Total</span>
          <span>Rp <?= number_format($total, 0, ',', '.') ?></span>
        </div>

        <?php if ($ada_valid) : ?>
          <form action="logic/checkout.logic.php" method="post" class="mt-3">
            <button type="submit" name="checkout" class="btn btn-success w-100 btn-lg shadow"
              onclick="return confirm('Konfirmasi pembelian semua musang yang tersedia di keranjang?')">
              💳 Bayar / Checkout
            </button>
          </form>
        <?php else : ?>
          <div class="alert alert-warning mt-3 mb-0">Tidak ada item tersedia untuk dibeli.</div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </main>

  <?php footer(); ?>
</body>

</html>
