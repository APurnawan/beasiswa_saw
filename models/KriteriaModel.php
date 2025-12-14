<?php
require_once __DIR__ . '/../config/koneksi.php';

class KriteriaModel {

    private $db;

    public function __construct() {
        $this->db = (new Database())->connect();
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM kriteria ORDER BY idkriteria ASC");
    }

    public function updateBobot($id, $bobot) {
        return $this->db->query(
            "UPDATE kriteria SET bobot='$bobot' WHERE idkriteria='$id'"
        );
    }
}