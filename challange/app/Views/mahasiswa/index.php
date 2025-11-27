<!DOCTYPE html>
<html>
<head>
    <title><?= $title; ?></title>
</head>
<body>
    <h1>Daftar Mahasiswa</h1>
    
    <form action="" method="get">
        <input type="text" name="keyword" placeholder="Cari nama/nim...">
        <button type="submit">Cari</button>
    </form>
    <br>
    <a href="/mahasiswa/create">+ Tambah Data</a>
    <br><br>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; ?>
            <?php foreach($mahasiswa as $m): ?>
            <tr>
                <td><?= $i++; ?></td>
                <td><?= $m['nim']; ?></td>
                <td><?= $m['nama']; ?></td>
                <td>
                    <a href="/mahasiswa/detail/<?= $m['id']; ?>">Detail</a> | 
                    <a href="/mahasiswa/edit/<?= $m['id']; ?>">Edit</a> |
                    <a href="/mahasiswa/delete/<?= $m['id']; ?>" onclick="return confirm('Yakin hapus?');">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>