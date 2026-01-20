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

$title = 'Ubah Barang';
include 'layout/header2.php';

$id_barang = (int)$_GET['id_barang'];
$barang = select("SELECT * FROM barang WHERE id_barang = $id_barang")[0];

if (isset($_POST['ubah'])) {
    if (update_barang($_POST) > 0) {
        echo "<script>
            alert('Data Barang Berhasil Diubah');
            document.location.href = 'index2.php';
        </script>";
    } else {
        echo "<script>
            alert('Data Barang Gagal Diubah');
            document.location.href = 'index2.php';
        </script>";
    }
}
?>

<div class="container mt-5">
    <h1>Edit Data Barang</h1>
    <form action="" method="post">

        <input type="hidden" name="id_barang" value="<?= $id_barang; ?>">

        <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" name="nama" class="form-control" value="<?= $barang['nama']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jumlah</label>
            <input type="number" name="jumlah" class="form-control" value="<?= $barang['jumlah']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Harga Barang</label>
            <input type="number" name="harga" class="form-control" value="<?= $barang['harga']; ?>" required>
        </div>

        <button type="submit" name="ubah" class="btn btn-primary float-end">
            Edit
        </button>
    </form>
</div>

<?php include 'layout/footer2.php'; ?>
