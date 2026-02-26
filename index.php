<?php
require 'connection.php';
$stmt = $pdo->query("SELECT * FROM mahasiswa ORDER BY id DESC");
$mahasiswa = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

    <div class="header">
        <h2>Daftar Mahasiswa</h2>
        <a href="tambah.php" class="btn btn-primary">
            + Tambah Data Baru
        </a>
    </div>

    <input type="text" id="searchInput"
           placeholder="Cari mahasiswa..."
           style="margin-bottom:20px; padding:10px; width:100%;
           border-radius:10px; border:1px solid #ddd;">

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        <?php $no = 1; ?>
        <?php foreach ($mahasiswa as $row): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['npm']); ?></td>
                <td><?= htmlspecialchars($row['nama']); ?></td>
                <td>
                    <span class="badge badge-if">
                        <?= htmlspecialchars($row['jurusan']); ?>
                    </span>
                </td>
                <td>
                    <a href="edit.php?id=<?= $row['id']; ?>"
                       class="btn btn-edit">Edit</a>

                    <a href="hapus.php?id=<?= $row['id']; ?>"
                       class="btn btn-delete"
                       onclick="return confirm('Yakin ingin menghapus data ini?')">
                       Hapus
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

</div>

<script src="js/script.js"></script>
</body>
</html>