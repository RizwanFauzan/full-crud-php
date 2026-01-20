<?php

session_start(); // memulai session
//membatasi halaman sebelum login
if (!isset($_SESSION['login'])) {
    echo "<script>
        alert('Silahkan login terlebih dahulu');
        document.location.href = 'login.php';
    </script>";
    exit;
}

include 'config/app.php';

// cek id dari URL
if (!isset($_GET['id_akun'])) {
    die('ID tidak ditemukan');
}

$id = (int) $_GET['id_akun'];

if (delete_akun($id) > 0) {
    echo "<script>
            alert('Data akun berhasil dihapus');
            document.location.href = 'crud-modal.php';
          </script>";
} else {
    echo "<script>
            alert('Data akun gagal dihapus');
            document.location.href = 'crud-modal.php';
          </script>";
}