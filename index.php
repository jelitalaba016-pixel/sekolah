<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Sekolah</title>
    <style>
        body { font-family: Arial; background-color: #FFF8E1; margin: 20px; }
        h2 { color: #FF6F00; }
        table { border-collapse: collapse; width: 100%; background: white; }
        th, td { border: 1px solid #FFCC80; padding: 8px; text-align: left; }
        th { background-color: #FF9800; color: white; }
        tr:hover { background-color: #FFE0B2; }
        .tambah { background-color: #FF6F00; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; }
        .tambah:hover { background-color: #EF6C00; }
    </style>
</head>
<body>

<h2>Data Sekolah</h2>
<a href="tambah_sekolah.php" class="tambah">+ Tambah Sekolah</a>
<br><br>

<table>
    <tr>
        <th>No</th>
        <th>Nama Sekolah</th>
        <th>Alamat</th>
        <th>Tingkat</th>
        <th>Jumlah Siswa</th>
        <th>Telepon</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    $query = mysqli_query($koneksi, "SELECT * FROM sekolah ORDER BY id_sekolah DESC");
    while ($data = mysqli_fetch_assoc($query)) {
        echo "<tr>
                <td>{$no}</td>
                <td>{$data['nama_sekolah']}</td>
                <td>{$data['alamat']}</td>
                <td>{$data['tingkat']}</td>
                <td>{$data['jumlah_siswa']}</td>
                <td>{$data['telepon']}</td>
                <td>
                    <a href='edit_sekolah.php?id={$data['id_sekolah']}'>Edit</a> |
                    <a href='hapus_sekolah.php?id={$data['id_sekolah']}' onclick='return confirm(\"Yakin ingin hapus?\")'>Hapus</a>
                </td>
              </tr>";
        $no++;
    }
    ?>
</table>

</body>
</html>
