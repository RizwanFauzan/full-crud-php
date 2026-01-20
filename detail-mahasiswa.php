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

$title = 'Detail Mahasiswa';
include 'layout/header2.php';

// validasi parameter
if (!isset($_GET['id_mahasiswa'])) {
    echo "<script>
        alert('ID Mahasiswa tidak ditemukan');
        document.location.href = 'mahasiswa.php';
    </script>";
    exit;
}

$id_mahasiswa = (int)$_GET['id_mahasiswa'];

// ambil 1 data mahasiswa sesuai id
$data = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa");

// cek data ada atau tidak
if (empty($data)) {
    echo "<script>
        alert('Data Mahasiswa tidak ditemukan');
        document.location.href = 'mahasiswa.php';
    </script>";
    exit;
}

$mahasiswa = $data[0];
?>


<div class="container mt-5">
         <h1>Data <?= $mahasiswa['nama']; ?></h1>
        <hr>
        <table class="table table-bordered table-striped w-50">
            <tr>
                <td>Nama</td>
                <td>:<?=  $mahasiswa['nama']; ?></td>
            </tr>
            <tr>
                <td>Prodi</td>
                <td>:<?=  $mahasiswa['prodi']; ?></td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>:<?=  $mahasiswa['jk']; ?></td>
            </tr>
            <tr>
                <td>Telepon</td>
                <td>:<?=  $mahasiswa['telepon']; ?></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>:<?=  $mahasiswa['alamat']; ?></td>
            </tr>
            <tr>
                <td>Email</td>
                <td>:<?=  $mahasiswa['email']; ?></td>
            </tr>
            <tr>
                <td width="50%">Foto</td>
                <td>
                    <a href="assets/img/<?= $mahasiswa['foto']; ?>">
                        <img src="assets/img/<?= $mahasiswa['foto']; ?>" alt="foto" style="max-width: 150px; max-height: 150px; height: auto;">
                    </a>
                </td>
            </tr>
        </table>

        <a href="mahasiswa.php" class="btn btn-secondary btn-sm" style="float: right;">Kembali</a>
        </div>

<?php include 'layout/footer2.php';?>