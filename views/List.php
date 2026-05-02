<h2>Daftar Mahasiswa</h2>
<a href="views/Tambah.php">Tambah Data</a><br><br>
<link rel="stylesheet" href="assets/style.css">
<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>NIM</th>
        <th>Nama</th>
        <th>Jurusan</th>
        <th>Umur</th>
        <th>Asal Kota</th>
        <th>Aksi</th>
    </tr>
    <?php while($row = $data->fetch_assoc()) { ?>
    <tr>
        <td><?= $row['nim']; ?></td>
        <td><?= $row['nama']; ?></td>
        <td><?= $row['jurusan']; ?></td>
        <td><?= $row['umur']; ?></td>
        <td><?= $row['asal_kota']; ?></td>
        <td>
            <a href="views/edit.php?nim=<?= $row['nim']; ?>">Edit</a> | 
            <a href="index.php?hapus=<?= $row['nim']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>