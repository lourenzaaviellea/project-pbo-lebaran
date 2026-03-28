<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Input Data Mahasiswa</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h2>Form Input Data Mahasiswa</h2>
    <form method="post" action="result.php">
        <label>Nama:</label>
        <input type="text" name="nama" required><br>

        <label>NIM:</label>
        <input type="text" name="nim" required><br>

        <label>Jurusan:</label>
        <input type="text" name="jurusan" required><br>

        <label>Nilai:</label>
        <input type="number" name="nilai" min="0" max="100" required><br>

        <input type="submit" name="submit" value="Submit">
    </form>
</div>
</body>
</html>
