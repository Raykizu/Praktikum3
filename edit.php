<?php

require 'connection.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $npm = $_POST['npm'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];

    $sql = "UPDATE mahasiswa SET npm = ?, nama = ?, jurusan = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);

    if ($stmt->execute([$npm, $nama, $jurusan, $id])) {
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

    <div class="header">
        <h2>Edit Mahasiswa</h2>
    </div>

    <form method="POST">

        <label>NIM</label>
        <input type="text" name="npm"
               value="<?= htmlspecialchars($data['npm']); ?>" required>

        <label>Nama</label>
        <input type="text" name="nama"
               value="<?= htmlspecialchars($data['nama']); ?>" required>

        <label>Jurusan</label>
        <input type="text" name="jurusan"
               value="<?= htmlspecialchars($data['jurusan']); ?>" required>

        <button type="submit" class="btn btn-submit">
            Update Data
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