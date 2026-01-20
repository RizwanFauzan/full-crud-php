<?php
if (!function_exists('select')) {
    function select($query)
    {
        global $db;

        $result = mysqli_query($db, $query);
        $rows = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }

        return $rows;
    }
}



 // fungsi menambahkan data barang
if (!function_exists('create_barang')) {
    function create_barang($post)
    {
        global $db;

        $nama      = strip_tags ($post['nama']);
        $jumlah    = strip_tags ($post['jumlah']);
        $harga     = strip_tags($post['harga']);
        $barcode   = rand(100000, 999999);     

        // query tambah data
        $query = "INSERT INTO barang VALUES (null, '$nama', '$jumlah', '$harga', '$barcode', CURRENT_TIMESTAMP())";
        mysqli_query($db, $query);

        return mysqli_affected_rows($db);
    }
}

// fungsi mengubah data barang 
if (!function_exists('update_barang')) {
    function update_barang($post)
    {
        global $db;

        $id_barang = strip_tags ($post['id_barang']);
        $nama      = strip_tags ($post['nama']);
        $jumlah    = strip_tags ($post['jumlah']);
        $harga     = strip_tags($post['harga']);

        $query = "UPDATE barang SET 
                    nama = '$nama',
                    jumlah = '$jumlah',
                    harga = '$harga'
                  WHERE id_barang = $id_barang";

        mysqli_query($db, $query);

        return mysqli_affected_rows($db);
    }
}


//fungsi menghapus data barang
if (!function_exists('delete_barang')) {
    function delete_barang($id_barang)
    {
        global $db;
        //query menghapus data barang
        $query = "DELETE FROM barang WHERE id_barang = $id_barang";
        mysqli_query($db,$query);
        return mysqli_affected_rows($db);
    }
}

// fungsi menambahkan data mahasiswa
if (!function_exists('create_mahasiswa')) {
    function create_mahasiswa($post)
    {
        global $db;

        $nama     = strip_tags($post['nama']);
        $prodi    = strip_tags($post['prodi']);
        $jk       = strip_tags($post['jk']);
        $telepon  = strip_tags($post['telepon']);
        $alamat   = ($post['alamat']);
        $email    = strip_tags($post['email']);
        $foto     = upload_file();

        if (!$foto) return false;

       $query = "INSERT INTO mahasiswa 
              (nama, prodi, jk, telepon, alamat, email, foto)
              VALUES 
              ('$nama', '$prodi', '$jk', '$telepon', '$alamat', '$email', '$foto')";


        mysqli_query($db, $query);

        return mysqli_affected_rows($db);
    }
}


// fungsi mengubah data mahasiswa
if (!function_exists('update_mahasiswa')) {
    function update_mahasiswa($post)
    {
        global $db;

        $id_mahasiswa = $post['id_mahasiswa'];
        $nama         = strip_tags($post['nama']);
        $prodi        = strip_tags($post['prodi']);
        $jk           = strip_tags($post['jk']);
        $telepon      = strip_tags($post['telepon']);
        $alamat       = strip_tags($post['alamat']);
        $email        = strip_tags($post['email']);
        $fotoLama     = $post['foto_lama'];

        //check upload foto baru atau tidak
        if ($_FILES['foto']['error'] === 4) {
            $foto = $fotoLama;
        } else {
            $foto = upload_file();
            unlink("assets/img/" . $fotoLama);
        }

        // query ubah data
        $query = "UPDATE mahasiswa SET
                    nama='$nama',
                    prodi='$prodi',
                    jk='$jk',
                    telepon='$telepon',
                    alamat='$alamat',
                    email='$email',
                    foto='$foto'
                    WHERE id_mahasiswa=$id_mahasiswa";

        mysqli_query($db, $query);
        return mysqli_affected_rows($db);
    }
}

//fungsi mengupload file 
if (!function_exists('upload_file')) {
    function upload_file()
    {
        $namaFile    = $_FILES['foto']['name'];
        $ukuranFile  = $_FILES['foto']['size'];
        $error       = $_FILES['foto']['error'];
        $tmpName     = $_FILES['foto']['tmp_name'];

        // check file yang diupload
        $extensifileValid = ['jpg', 'jpeg', 'png'];
        $extensifile      = explode('.', $namaFile);
        $extensifile      = strtolower(end($extensifile));

        // check format/extensi file
        if (!in_array($extensifile, $extensifileValid)) {
            // pesan gagal
            echo "<script>
                    alert('Format File Tidak Valid');
                    document.location.href = 'tambah-mahasiswa.php';
                  </script>";
            die();
        }

        // check ukuran file 2 MB
        if ($ukuranFile > 2048000) {
            // pesan gagal
            echo "<script>
                    alert('Format File Tidak Valid');
                    document.location.href = 'tambah-mahasiswa.php';
                  </script>";
            die();
        }

        // check format/extensi file
        if (!in_array($extensifile, $extensifileValid)) {
            // pesan gagal
            echo "<script>
                    alert('Format File Tidak Valid');
                    document.location.href = 'tambah-mahasiswa.php';
                  </script>";
            die();
        }

        // check ukuran file 2 MB
        if ($ukuranFile > 2048000) {
            // pesan gagal
            echo "<script>
                    alert('Format File Tidak Valid');
                    document.location.href = 'tambah-mahasiswa.php';
                  </script>";
            die();
        }

        // generate nama file baru
        $namaFileBaru = uniqid();
        $namaFileBaru .= '.';
        $namaFileBaru .= $extensifile;

        // pindahkan ke folder local
        move_uploaded_file($tmpName, 'assets/img/' . $namaFileBaru);
        return $namaFileBaru;
    }
}

//fungsi menghapus data mahasiswa
if (!function_exists('delete_mahasiswa')) {
    function delete_mahasiswa($id_mahasiswa)
    {
        global $db;

        //ambil foto seusai data yang dipilih
        $foto = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa")[0];
        unlink("assets/img/". $foto['foto']);
        //query menghapus data mahasiswa
        $query = "DELETE FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa";
        mysqli_query($db,$query);
        return mysqli_affected_rows($db);
    }
}

// fungsi tambah akun
if (!function_exists('create_akun')) {
    function create_akun($post)
    {
        global $db;

        $nama     = strip_tags($post['nama']);
        $username = strip_tags($post['username']);
        $email    = strip_tags($post['email']);
        $password = strip_tags($post['password']);
        $level    = strip_tags($post['level']);

        //enkripsi password
        $password = password_hash($password, PASSWORD_DEFAULT);

        // query tambah data
        $query = "INSERT INTO akun VALUES(null, '$nama', '$username', '$email', '$password', '$level')";

        mysqli_query($db, $query);

        return mysqli_affected_rows($db);
    }
}

// fungsi ubah akun
if (!function_exists('update_akun')) {
    function update_akun($post)
    {
        global $db;

        $id_akun  = strip_tags($post['id_akun']);
        $nama     = strip_tags($post['nama']);
        $username = strip_tags($post['username']);
        $email    = strip_tags($post['email']);
        $password = strip_tags($post['password']);
        $level    = strip_tags($post['level']);

        //enkripsi password
        $password = password_hash($password, PASSWORD_DEFAULT);

        // query ubah data
        $query = "UPDATE akun SET nama = '$nama', username = '$username', email = '$email', password = '$password', level = '$level' WHERE id_akun = $id_akun";

        mysqli_query($db, $query);

        return mysqli_affected_rows($db);
    }
}

//fungsi menghapus data akun
if (!function_exists('delete_akun')) {
    function delete_akun($id_akun)
    {
        global $db;
        
        //query menghapus data akun
        $query = "DELETE FROM akun WHERE id_akun = $id_akun";
        mysqli_query($db, $query);
        return mysqli_affected_rows($db);
    }
}
 ?>