<?php

require 'connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nim = $_POST['npm'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];

    $sql = "INSERT INTO mahasiswa (npm, nama, jurusan) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);

    if ($stmt->execute([$nim, $nama, $jurusan])) {
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

    <div class="header">
        <h2>Tambah Mahasiswa</h2>
    </div>

    <form method="POST">

        <label>NIM</label>
        <input type="text" name="npm" required>

        <label>Nama</label>
        <input type="text" name="nama" required>

        <label>Jurusan</label>
        <input type="text" name="jurusan" required>

        <button type="submit" class="btn btn-submit">
            Simpan Data
        </button>

        <a href="index.php"
           class="btn btn-delete"
           style="margin-top:10px; display:inline-block;">
           Batal
        </a>

    </form>

</div>

</body>
</html>