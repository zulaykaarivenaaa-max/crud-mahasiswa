<?php
include_once "../controllers/MahasiswaController.php";
$controller = new MahasiswaController();

$nim = $_GET['nim'];
$data = $controller->model->getByNim($nim);
$row = $data->fetch_assoc();

if(isset($_POST['update'])) {
    $controller->model->update($nim, $_POST['nama'], $_POST['jurusan'], $_POST['umur'], $_POST['asal_kota']);
    header("Location: ../index.php");
}
?>
<h2>Edit Mahasiswa</h2>
<link rel="stylesheet" href="../assets/style.css">
<form method="POST">
    NIM: <input type="text" value="<?= $row['nim']; ?>" disabled><br><br>
    Nama: <input type="text" name="nama" value="<?= $row['nama']; ?>"><br><br>
    Jurusan: <input type="text" name="jurusan" value="<?= $row['jurusan']; ?>"><br><br>
    Umur: <input type="number" name="umur" value="<?= $row['umur']; ?>"><br><br>
    Asal Kota: <input type="text" name="asal_kota" value="<?= $row['asal_kota']; ?>"><br><br>
    <button type="submit" name="update">Update</button>
</form>