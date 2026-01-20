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

$title = 'ubah Mahasiswa';

include 'layout/header2.php'; 

if (isset($_POST['ubah'])) {
    if (update_mahasiswa($_POST) > 0) {
        echo "<script>
            alert('Data Mahasiswa Berhasil Ditambahkan');
            document.location.href = 'mahasiswa.php';
        </script>";
    } else {
        echo "<script>
            alert('Data Mahasiswa Gagal Ditambahkan');
            document.location.href = 'mahasiswa.php';
        </script>";
    }
}

// ambil id mahasiswa dari url
$id_mahasiswa = (int)$_GET['id_mahasiswa'];

//query ambil data mahasiswa
$mahasiswa = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa") [0];
?>


<div class="container mt-5">
    <h1>ubah Data Mahasiswa</h1>
    <form action="" method="post" enctype="multipart/form-data"> 
        
    <input type="hidden" name="id_mahasiswa" value="<?= $mahasiswa['id_mahasiswa']; ?>">
    <input type="hidden" name="fotoLama" value="<?= $mahasiswa['foto']; ?>">

    <div class="mb-3">
            <label for="nama" class="form-label">Nama Mahasiswa</label>
            <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama..." required value=" <?= $mahasiswa['nama']; ?>">
        </div>

        <div class="mb-3 col-6">
            <label for="prodi" class="form-label">Prodi</label>
            <select name="prodi" id="prodi" class="form-control" required>
                <?php $prodi = $mahasiswa ['prodi']; ?>
                <option value="Teknik Informatika" <?=  $prodi == 'Teknik Informatika' ? 'selected' : null ?>>Teknik Informatika</option>
                <option value="Teknik Mesin" <?=  $prodi == 'Teknik Mesin' ? 'selected' : null ?>>Teknik Mesin</option>
                <option value="Teknik Listrik" <?=  $prodi == 'Teknik Listrik' ? 'selected' : null ?>>Teknik Listrik</option>
            </select>
        </div>

        <div class="mb-3 col-6">
            <label for="jk" class="form-label">Jenis Kelamin</label>
            <select name="jk" id="jk" class="form-control" required>
                <?php $jk = $mahasiswa['jk']; ?>
                <option value="Pria" <?=  $jk == 'Pria' ? 'selected' : null ?>>Pria</option>
                <option value="Wanita" <?=  $jk == 'Wanita' ? 'selected' : null ?>>Wanita</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="telepon" class="form-label">Telepon</label>
            <input type="text" class="form-control" id="telepon" name="telepon" placeholder="Telepon..." 
            required value="<?= $mahasiswa['telepon']; ?>">
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea class="form-control" name="alamat" placeholder="Alamat.."  id="alamat" required><?= $mahasiswa['alamat']; ?></textarea>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">email</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="email..." required
            value="<?= $mahasiswa['email']; ?>">
        </div>

        <div class="mb-3">
            <label for="foto" class="form-label">Foto</label>
            <input type="file" class="form-control" id="foto" name="foto" placeholder="Foto..." required>
            <p>
                <small>Gambar Sebelumnya</small>
            </p>
            <img src="assets/img/<?= $mahasiswa['foto']; ?>" alt="foto" style="max-width: 100px; max-height: 100px; height: auto;">
        </div>
    
        <input type="submit" name="tambah" class="btn btn-primary" style="float: right;" value="Simpan">
        <a href="index.php" class="btn btn-secondary btn-sm" style="float: right;">Kembali</a>

    </form>
</div>

<?php include 'layout/footer2.php'; ?>
