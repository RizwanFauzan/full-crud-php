<?php
session_start();

// proteksi login
if (!isset($_SESSION['login'])) {
    echo "<script>
        alert('Silahkan login terlebih dahulu');
        document.location.href = 'login.php';
    </script>";
    exit;
}

$title = 'Daftar Akun';

include 'config/database.php';
include 'config/controller.php';
include 'layout/header.php';

// ambil data
$data_akun = select("SELECT * FROM akun");

// akun login
$id_akun = $_SESSION['id_akun'];
$data_bylogin = select("SELECT * FROM akun WHERE id_akun = $id_akun");
?>

<!-- ================= CONTENT WRAPPER ================= -->
<div class="content-wrapper">

    <!-- ===== CONTENT HEADER ===== -->
    <section class="content-header">
        <div class="container-fluid">
            <h1>Data Akun</h1>
        </div>
    </section>

    <!-- ===== MAIN CONTENT ===== -->
    <section class="content">
        <div class="container-fluid">

            <?php if ($_SESSION['level'] == 1) : ?>
                <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#modalTambah">
                    Tambah Akun
                </button>
            <?php endif; ?>

            <div class="card">
                <div class="card-body">

                    <table id="example" class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Password</th>
                                <th>Level</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                        <?php $no = 1; ?>

                        <?php if ($_SESSION['level'] == 1) : ?>
                            <?php foreach ($data_akun as $akun) : ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= $akun['nama']; ?></td>
                                    <td><?= $akun['username']; ?></td>
                                    <td><?= $akun['email']; ?></td>
                                    <td>********</td>
                                    <td><?= $akun['level']; ?></td>
                                    <td class="text-center">
                                        <button class="btn btn-success btn-sm"
                                            data-toggle="modal"
                                            data-target="#modalUbah<?= $akun['id_akun']; ?>">
                                            Ubah
                                        </button>

                                        <button class="btn btn-danger btn-sm"
                                            data-toggle="modal"
                                            data-target="#modalHapus<?= $akun['id_akun']; ?>">
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <?php foreach ($data_bylogin as $akun) : ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= $akun['nama']; ?></td>
                                    <td><?= $akun['username']; ?></td>
                                    <td><?= $akun['email']; ?></td>
                                    <td>********</td>
                                    <td><?= $akun['level']; ?></td>
                                    <td class="text-center">
                                        <button class="btn btn-success btn-sm"
                                            data-toggle="modal"
                                            data-target="#modalUbah<?= $akun['id_akun']; ?>">
                                            Ubah
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>

                </div>
            </div>

        </div>
    </section>

</div>
<!-- ================= END CONTENT WRAPPER ================= -->


<!-- ================= MODAL TAMBAH ================= -->
<div class="modal fade" id="modalTambah">
    <div class="modal-dialog">
        <div class="modal-content">

            <form method="post">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Tambah Akun</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <div class="modal-body">
                    <input type="text" name="nama" class="form-control mb-2" placeholder="Nama" required>
                    <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
                    <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
                    <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

                    <select name="level" class="form-control" required>
                        <option value="">-- Pilih Level --</option>
                        <option value="1">Admin</option>
                        <option value="2">Operator Barang</option>
                        <option value="3">Operator Mahasiswa</option>
                    </select>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Kembali</button>
                    <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
                </div>
            </form>

        </div>
    </div>
</div>


<!-- ================= MODAL UBAH & HAPUS ================= -->
<?php foreach ($data_akun as $akun) : ?>

<!-- MODAL UBAH -->
<div class="modal fade" id="modalUbah<?= $akun['id_akun']; ?>">
    <div class="modal-dialog">
        <div class="modal-content">

            <form method="post">
                <input type="hidden" name="id_akun" value="<?= $akun['id_akun']; ?>">

                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Ubah Akun</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <div class="modal-body">
                    <input type="text" name="nama" class="form-control mb-2" value="<?= $akun['nama']; ?>" required>
                    <input type="text" name="username" class="form-control mb-2" value="<?= $akun['username']; ?>" required>
                    <input type="email" name="email" class="form-control mb-2" value="<?= $akun['email']; ?>" required>
                    <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

                    <select name="level" class="form-control">
                        <option value="1" <?= $akun['level']==1?'selected':''; ?>>Admin</option>
                        <option value="2" <?= $akun['level']==2?'selected':''; ?>>Operator Barang</option>
                        <option value="3" <?= $akun['level']==3?'selected':''; ?>>Operator Mahasiswa</option>
                    </select>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" name="Ubah" class="btn btn-success">Simpan</button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- MODAL HAPUS -->
<div class="modal fade" id="modalHapus<?= $akun['id_akun']; ?>">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">

            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Hapus Akun</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body text-center">
                Yakin hapus <b><?= $akun['nama']; ?></b>?
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                <a href="hapus-akun.php?id_akun=<?= $akun['id_akun']; ?>" class="btn btn-danger btn-sm">
                    Hapus
                </a>
            </div>

        </div>
    </div>
</div>

<?php endforeach; ?>


<?php include 'layout/footer.php'; ?>
