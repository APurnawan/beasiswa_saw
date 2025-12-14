<?php
require_once __DIR__ . '/../config/koneksi.php';

class MahasiswaModel {

    private $db;

    public function __construct() {
        $this->db = (new Database())->connect();
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM mahasiswa ORDER BY nim ASC");
    }

    public function insert($nim, $nama, $alamat, $telp) {
        return $this->db->query("
            INSERT INTO mahasiswa (nim, nama_mahasiswa, alamat, telp)
            VALUES ('$nim', '$nama', '$alamat', '$telp')
        ");
    }

    public function delete($nim){
        return $this->db->query("DELETE FROM mahasiswa WHERE nim='$nim'");
    }

    public function getByNim($nim){
        return $this->db->query("SELECT * FROM mahasiswa WHERE nim='$nim'");
    }

    public function update($nim, $nama, $alamat, $telp){
        return $this->db->query("
            UPDATE mahasiswa 
            SET nama_mahasiswa='$nama', alamat='$alamat', telp='$telp'
            WHERE nim='$nim'
        ");
    }
}
?>
