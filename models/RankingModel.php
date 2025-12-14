<?php
require_once __DIR__ . '/../config/koneksi.php';

class RankingModel {

    private $db;

    public function __construct() {
        $this->db = (new Database())->connect();
    }

    // Hapus data ranking sebelum perhitungan ulang
    public function resetRanking() {
        return $this->db->query("TRUNCATE TABLE perangkingan");
    }

    // Simpan hasil perhitungan SAW
    public function insertRanking($iddaftar, $n1, $n2, $n3, $preferensi) {
        return $this->db->query("
            INSERT INTO perangkingan (iddaftar, n_pendapatan, n_ipk, n_saudara, preferensi)
            VALUES ('$iddaftar', '$n1', '$n2', '$n3', '$preferensi')
        ");
    }

    // Ambil hasil perangkingan urut DESC
    public function getRanking() {
        return $this->db->query("
            SELECT r.*, m.nama_mahasiswa, p.nim
            FROM perangkingan r
            JOIN pendaftaran p ON r.iddaftar = p.iddaftar
            JOIN mahasiswa m ON m.nim = p.nim
            ORDER BY preferensi DESC
        ");
    }
}
?>
