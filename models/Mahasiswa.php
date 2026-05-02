<?php
class Mahasiswa {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        return $this->conn->query("SELECT * FROM data_diri");
    }

    public function getByNim($nim) {
        return $this->conn->query("SELECT * FROM data_diri WHERE nim='$nim'");
    }

    public function create($nim, $nama, $jurusan, $umur, $asal_kota) {
        return $this->conn->query("INSERT INTO data_diri (nim, nama, jurusan, umur, asal_kota) 
                                   VALUES ('$nim', '$nama', '$jurusan', '$umur', '$asal_kota')");
    }

    public function update($nim, $nama, $jurusan, $umur, $asal_kota) {
        return $this->conn->query("UPDATE data_diri SET nama='$nama', jurusan='$jurusan', 
                                   umur='$umur', asal_kota='$asal_kota' WHERE nim='$nim'");
    }

    public function delete($nim) {
        return $this->conn->query("DELETE FROM data_diri WHERE nim='$nim'");
    }
}
?>