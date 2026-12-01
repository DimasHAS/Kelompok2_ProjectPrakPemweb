<?php
session_start();
require "components/components.php"; // Sesuaikan path folder tempat kamu menyimpan components.php

// Jika sudah login, langsung arahkan ke index.php
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: index.php");
    exit;
}

// Tangkap parameter status dari URL untuk alert
$status = $_GET['status'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <?= head("Register Page - CivetStore");  ?>
</head>

<body>
  <main class="login-page">
    <div class="login-panel">
      <div class="login-content">
        <h1 class="login-brand">🐾 CivetStore</h1>
        <section class="login-card shadow-lg p-4 rounded">
          <h2 class="text-center">Register</h2>

          <?php
          // ALERT STATUS TAMPIL
          listAlert($status);
          ?>

          <div class="card-body">
            <form action="logic/auth.logic.php" method="post">
              <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
              </div>
              <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
              </div>
              <div class="mb-3">
                <label for="konfirmasi_password" class="form-label">Konfirmasi password</label>
                <input type="password" class="form-control" id="konfirmasi_password" name="konfirmasi_password" required>
              </div>
              <button type="submit" class="btn btn-login w-100" name="register" value="register">Register</button>
            </form>
            <a href="login.php"><button type="button" class="btn btn-register w-100 mt-3">Sudah punya akun? Login</button></a>
          </div>
        </section>
      </div>
    </div>
    <aside class="login-visual">
      <img src="images/registerpage.png" alt="Ilustrasi musang di keranjang belanja">
    </aside>
  </main>

  <?php footer(); ?>
</body>

</html>