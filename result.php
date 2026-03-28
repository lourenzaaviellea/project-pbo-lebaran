<?php
require_once 'classes/Mahasiswa.php';

if (!isset($_POST['submit'])) {
    header('Location: index.php');
    exit;
}

$mahasiswa = new Mahasiswa($_POST['nama'], $_POST['nim'], $_POST['jurusan'], $_POST['nilai']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Data</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h2>Hasil Data</h2>
    <p>Nama: <?= htmlspecialchars($mahasiswa->nama) ?></p>
    <p>NIM: <?= htmlspecialchars($mahasiswa->nim) ?></p>
    <p>Jurusan: <?= htmlspecialchars($mahasiswa->jurusan) ?></p>
    <p>Nilai: <?= htmlspecialchars($mahasiswa->nilai) ?></p>
    <p>Grade: <?= $mahasiswa->grade() ?></p>
    <a href="index.php" class="button">Kembali</a>
</div>
</body>
</html>
