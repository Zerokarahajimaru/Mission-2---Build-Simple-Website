<!DOCTYPE html>
<html>
<head><title><?= $title; ?></title></head>
<body>
    <h2>Tambah Data</h2>
    <form action="/mahasiswa/store" method="post">
        <label>NIM:</label><br>
        <input type="text" name="nim" required><br>
        <label>Nama:</label><br>
        <input type="text" name="nama" required><br>
        <label>Jurusan:</label><br>
        <input type="text" name="jurusan" required><br><br>
        <button type="submit">Simpan</button>
    </form>
</body>
</html>