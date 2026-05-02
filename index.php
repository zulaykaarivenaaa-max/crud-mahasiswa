<?php
// File: index.php
include_once "controllers/MahasiswaController.php";
$controller = new MahasiswaController();

// Proses Hapus
if(isset($_GET['hapus'])) {
    $controller->model->delete($_GET['hapus']);
    header("Location: index.php");
    exit;
}

// WAJIB: Ambil data dulu sebelum panggil view list
$data = $controller->model->getAll(); 

include_once "views/List.php";
?>