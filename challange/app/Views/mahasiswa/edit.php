<!DOCTYPE html>
<html>
<head><title><?= $title; ?></title></head>
<body>
    <h2>Edit Data</h2>
    <form action="/mahasiswa/update/<?= $mhs['id']; ?>" method="post">
        <label>NIM:</label><br>
        <input type="text" name="nim" value="<?= $mhs['nim']; ?>" required><br>
        <label>Nama:</label><br>
        <input type="text" name="nama" value="<?= $mhs['nama']; ?>" required><br>
        <label>Jurusan:</label><br>
        <input type="text" name="jurusan" value="<?= $mhs['jurusan']; ?>" required><br><br>
        <button type="submit">Update</button>
    </form>
</body>
</html>