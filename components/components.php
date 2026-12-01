<?php
function head($title)
{
?>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($title) ?></title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
    crossorigin="anonymous">

  <link rel="stylesheet" href="css/style.css">
<?php
}
?>

<?php
function footer()
{ ?>
  <!-- JS Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<?php }
?>

<?php
function alert($type, $massage)
{ ?>
  <div class="px-2 pt-2">
    <div class="alert alert-<?= $type ?> m-0 shadow-sm" role="alert">
      <?= $massage ?>
    </div>
  </div>
<?php } ?>

<?php
function listAlert($status)
{
  switch ($status) {
    case "berhasil":
      alert("success", "Register Berhasil! Silahkan login");
      break;
    case "gagal_password":
      alert("danger", "Error: Konfirmasi Password tidak sama");
      break;
    case "duplikat":
      alert("danger", "Error: Username sudah terdaftar");
      break;
    case "username_tidak_ditemukan":
      alert("danger", "Error: Akun user tidak ditemukan");
      break;
    case "password_salah":
      alert("danger", "Error: Password salah");
      break;
    case "gagal":
      alert("danger", "Error: Terjadi Kesalahan");
      break;
    case "akses_ditolak":
      alert("danger", "Error: Anda tidak memiliki izin untuk melakukan aksi ini");
      break;
    case "sudah_terjual":
      alert("warning", "Musang ini sudah terjual dan tidak dapat ditambahkan ke keranjang");
      break;
    case "sudah_ada":
      alert("info", "Musang ini sudah ada di keranjang Anda");
      break;
    case "keranjang_ditambah":
      alert("success", "Musang berhasil ditambahkan ke keranjang!");
      break;
    case "keranjang_dihapus":
      alert("success", "Item berhasil dihapus dari keranjang");
      break;
    case "checkout_berhasil":
      alert("success", "Pembayaran berhasil! Pesanan Anda telah dikonfirmasi.");
      break;
    case "keranjang_kosong":
      alert("warning", "Keranjang Anda kosong. Tambahkan musang terlebih dahulu.");
      break;
    default:
      break;
  }
}
?>

<?php
// $data  = row musang (harus sudah include id_user kolom)
// $jumlah_keranjang tidak dipakai di sini, dihitung di navbar
function cardMenu($data)
{
  $bolehEdit = bolehEdit((int)$data['id_user']);
?>
  <div class="card h-100 shadow-sm" style="width: 300px;">
    <img src="<?= htmlspecialchars($data['gambar_url']) ?>" class="card-img-top object-fit-cover" style="height: 200px;" alt="<?= htmlspecialchars($data['nama_musang']) ?>">
    <div class="card-body d-flex flex-column">
      <h5 class="card-title"><?= htmlspecialchars($data['nama_musang']) ?></h5>
      <p class="card-text m-0 text-muted"><?= htmlspecialchars($data['jenis_musang']) ?></p>
      <p class="card-text m-0">
        Rp <?= number_format($data['harga'], 0, ',', '.') ?> -
        <span class="fw-bold <?= ($data['status'] == 'Tersedia') ? 'text-success' : 'text-danger' ?>">
          <?= htmlspecialchars($data['status']) ?>
        </span>
      </p>
      <p class="card-text text-muted small mb-3">Penjual: <?= htmlspecialchars($data['username'] ?? '-') ?></p>

      <div class="mt-auto">
        <?php if ($bolehEdit) : ?>
          <div class="d-flex gap-2 mb-2">
            <a href="update.php?id=<?= $data['id_musang'] ?>" class="btn btn-warning btn-sm w-100">Edit</a>
            <a href="logic/delete.logic.php?id=<?= $data['id_musang'] ?>" class="btn btn-danger btn-sm w-100" onclick="return confirm('Yakin ingin menghapus data <?= htmlspecialchars($data['nama_musang'], ENT_QUOTES) ?>?')">Hapus</a>
          </div>
        <?php endif; ?>
        <a href="detail.php?id=<?= $data['id_musang'] ?>" class="btn btn-primary w-100">Detail</a>
      </div>
    </div>
  </div>
<?php
}

function navbar()
{
  // Hitung jumlah item di keranjang user yang sedang login
  $jumlah_keranjang = 0;
  if (isset($_SESSION['id_user'])) {
    global $koneksi;
    if ($koneksi) {
      $uid = (int)$_SESSION['id_user'];
      $res = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM keranjang WHERE id_user = $uid");
      if ($res) {
        $row = mysqli_fetch_assoc($res);
        $jumlah_keranjang = (int)$row['jml'];
      }
    }
  }
?>
  <nav class="navbar navbar-expand-lg navbar-civet shadow-sm sticky-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">🐾 CivetStore</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link" href="index.php">Semua Jualan</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="jualanku.php">Jualan Saya</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="pesanan.php">Pesanan Saya</a>
          </li>
        </ul>
        <div class="d-flex align-items-center gap-3">
          <span class="navbar-user small">
            <?= htmlspecialchars($_SESSION['username'] ?? '') ?>
            <?php if (isAdmin()) : ?>
              <span class="badge bg-danger ms-1">Admin</span>
            <?php else : ?>
              <span class="badge bg-secondary ms-1">User</span>
            <?php endif; ?>
          </span>
          <a href="keranjang.php" class="btn btn-outline-light position-relative">
            🛒 Keranjang
            <?php if ($jumlah_keranjang > 0) : ?>
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                <?= $jumlah_keranjang ?>
              </span>
            <?php endif; ?>
          </a>
          <form action="logic/auth.logic.php" method="post" class="d-flex">
            <button class="btn btn-danger" type="submit" name="logout">Logout</button>
          </form>
        </div>
      </div>
    </div>
  </nav>
<?php
}
?>
