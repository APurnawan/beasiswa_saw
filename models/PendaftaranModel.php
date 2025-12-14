<?php
require_once __DIR__ . '/../config/koneksi.php';

class PendaftaranModel {

    private $db;

    public function __construct() {
        $this->db = (new Database())->connect();
    }

    // Ambil semua data pendaftaran + mahasiswa
    public function getAll() {
        return $this->db->query("
            SELECT p.*, m.nama_mahasiswa
            FROM pendaftaran p
            JOIN mahasiswa m ON m.nim = p.nim
            ORDER BY p.iddaftar DESC
        ");
    }

    // Ambil berdasarkan ID (untuk Edit)
    public function getById($id){
        return $this->db->query("SELECT * FROM pendaftaran WHERE iddaftar = $id");
    }

    // UPDATE data pendaftaran
    public function update($id, $tgl, $tahun, $nim, $pendapatan, $ipk, $saudara){
        return $this->db->query("
            UPDATE pendaftaran SET 
                tgldaftar='$tgl',
                tahun='$tahun',
                nim='$nim',
                pendapatan_ortu='$pendapatan',
                ipk='$ipk',
                jml_saudara='$saudara'
            WHERE iddaftar='$id'
        ");
    }

    // DELETE pendaftaran
    public function delete($id){
        return $this->db->query("DELETE FROM pendaftaran WHERE iddaftar = '$id'");
    }

    // Ambil min/max untuk perhitungan SAW
    public function getMinPendapatan() {
        return $this->db->query("SELECT MIN(pendapatan_ortu) as minval FROM pendaftaran")->fetch_assoc()['minval'];
    }

    public function getMaxIPK() {
        return $this->db->query("SELECT MAX(ipk) as maxval FROM pendaftaran")->fetch_assoc()['maxval'];
    }

    public function getMaxSaudara() {
        return $this->db->query("SELECT MAX(jml_saudara) as maxval FROM pendaftaran")->fetch_assoc()['maxval'];
    }

    // Insert data pendaftaran
    public function insert($tgl, $tahun, $nim, $pendapatan, $ipk, $saudara) {
        return $this->db->query("
            INSERT INTO pendaftaran (tgldaftar, tahun, nim, pendapatan_ortu, ipk, jml_saudara)
            VALUES ('$tgl', '$tahun', '$nim', '$pendapatan', '$ipk', '$saudara')
        ");
    }
}
?>
