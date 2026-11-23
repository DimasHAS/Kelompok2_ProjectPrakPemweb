<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

// Helper: cek apakah user adalah admin
function isAdmin(): bool
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Helper: cek apakah user adalah pemilik suatu data (berdasarkan id_user)
function isPemilik(int $id_user_data): bool
{
    return isset($_SESSION['id_user']) && (int)$_SESSION['id_user'] === $id_user_data;
}

// Helper: cek apakah user boleh edit/hapus data
function bolehEdit(int $id_user_data): bool
{
    return isAdmin() || isPemilik($id_user_data);
}
