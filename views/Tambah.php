<?php
// Memanggil controller (keluar satu folder dulu dengan ../)
include_once "../controllers/MahasiswaController.php";
$controller = new MahasiswaController();

// Cek apakah tombol simpan diklik
if(isset($_POST['simpan'])) {
    
    // Kirim data ke fungsi create di model
    $controller->model->create(
        $_POST['nim'], 
        $_POST['nama'], 
        $_POST['jurusan'], 
        $_POST['umur'], 
        $_POST['asal_kota']
    );

    // Kembali ke index.php yang ada di folder root
    header("Location: ../index.php");
    exit; // Fiks: Menjamin script berhenti setelah redirect
}
?>

<h2>Tambah Mahasiswa</h2>
<link rel="stylesheet" href="../assets/style.css">

<form method="POST" action="">
    <label>NIM :</label><br>
    <input type="text" name="nim" required><br><br>

    <label>Nama :</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Jurusan :</label><br>
    <input type="text" name="jurusan" required><br><br>

    <label>Umur :</label><br>
    <input type="number" name="umur" required><br><br>

    <label>Asal Kota :</label><br>
    <input type="text" name="asal_kota" required><br><br>

    <button type="submit" name="simpan">Simpan Data</button>
    <a href="../index.php">Kembali</a>
</form>