<?php
require_once __DIR__ . "/../models/PendaftaranModel.php";
require_once __DIR__ . "/../models/RankingModel.php";
require_once __DIR__ . '/../models/KriteriaModel.php';

class SawController {

    public function process() {

        $pendaftaran = new PendaftaranModel();
        $ranking     = new RankingModel();

        $data = $pendaftaran->getAll();

        // Jika belum ada data -> hentikan
        if($data->num_rows == 0){
            echo "<script>alert('Belum ada data pendaftaran untuk diproses!'); window.location='../index.php?page=pendaftaran';</script>";
            exit;
        }

        // Ambil nilai normalisasi
        $minPendapatan = $pendaftaran->getMinPendapatan();
        $maxIPK        = $pendaftaran->getMaxIPK();
        $maxSaudara    = $pendaftaran->getMaxSaudara();

        // Bobot SAW
        $kriteriaModel = new KriteriaModel();
        $kriteria = $kriteriaModel->getAll()->fetch_all(MYSQLI_ASSOC);

        $w1 = $kriteria[0]['bobot']; // Pendapatan (cost)
        $w2 = $kriteria[1]['bobot']; // IPK
        $w3 = $kriteria[2]['bobot']; // Saudara

        // Reset tabel ranking untuk perhitungan ulang
        $ranking->resetRanking();

        while($row = $data->fetch_assoc()){

            // Normalisasi
            $n1 = $minPendapatan / $row['pendapatan_ortu']; // Cost
            $n2 = $row['ipk'] / $maxIPK;                    // Benefit
            $n3 = $row['jml_saudara'] / $maxSaudara;        // Benefit

            // Hitung nilai preferensi
            $preferensi = ($n1 * $w1) + ($n2 * $w2) + ($n3 * $w3);

            // Simpan ranking
            $ranking->insertRanking($row['iddaftar'], $n1, $n2, $n3, $preferensi);
        }

        echo "<script>
                alert('Proses SAW selesai!');
                window.location='../index.php?page=ranking';
              </script>";
    }
}

// jalankan otomatis jika dipanggil dengan ?process=true
if(isset($_GET['process'])){
    $controller = new SawController();
    $controller->process();
}
?>
