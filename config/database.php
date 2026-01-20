<?php
$db = mysqli_connect('localhost', 'root', '', 'crud-wan');

if (mysqli_connect_errno()) {
    die('Gagal koneksi ke database: ' . mysqli_connect_error());
}
