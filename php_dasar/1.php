<!DOCTYPE html>
<html>
<head>
    <title>Belajar PHP Dasar</title>
    <style>
        table, th, td { border: 1px solid black; border-collapse: collapse; padding: 8px; }
    </style>
</head>
<body>

    <h2>Daftar Nilai Mahasiswa</h2>

    <?php
    // --- 1a. Instruksi Berurutan (Variabel & Data) ---
    // Kita siapkan data dummy (biasanya dari input/db, ini simulasi array)
    $mahasiswa = [
        ["nama" => "Andi", "nilai" => 85],
        ["nama" => "Budi", "nilai" => 60],
        ["nama" => "Citra", "nilai" => 45],
        ["nama" => "Dewi", "nilai" => 90]
    ];

    // --- 1c. Instruksi Pengulangan & 2b. Tabel dengan Looping ---
    echo "<table>";
    echo "<tr><th>Nama</th><th>Nilai</th><th>Status (1b. Selection)</th></tr>";

    foreach ($mahasiswa as $mhs) {
        $nama = $mhs['nama'];
        $nilai = $mhs['nilai'];
        
        // --- 1b. Instruksi Pemilihan (Logic If/Else) ---
        $status = "";
        if ($nilai >= 75) {
            $status = "<span style='color:green'>Lulus</span>";
        } elseif ($nilai >= 60) {
            $status = "<span style='color:orange'>Remedial</span>";
        } else {
            $status = "<span style='color:red'>Tidak Lulus</span>";
        }

        // Menampilkan baris tabel
        echo "<tr>";
        echo "<td>" . $nama . "</td>";
        echo "<td>" . $nilai . "</td>";
        echo "<td>" . $status . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    ?>

</body>
</html>