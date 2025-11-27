<!DOCTYPE html>
<html>
<head><title><?= $title; ?></title></head>
<body>
    <h2>Detail Mahasiswa</h2>
    <p><strong>NIM:</strong> <?= $mhs['nim']; ?></p>
    <p><strong>Nama:</strong> <?= $mhs['nama']; ?></p>
    <p><strong>Jurusan:</strong> <?= $mhs['jurusan']; ?></p>
    <a href="/mahasiswa">Kembali</a>
</body>
</html>