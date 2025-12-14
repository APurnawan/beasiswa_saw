<?php
require_once __DIR__ . '/../models/KriteriaModel.php';

class KriteriaController {

    public function update() {
        if(isset($_POST['update'])){

            $total = array_sum($_POST['bobot']);

            // Validasi total bobot = 1
            if(abs($total - 1) > 0.01){
                echo "<script>
                        alert('Total bobot harus = 1.00');
                        history.back();
                      </script>";
                exit;
            }

            $model = new KriteriaModel();

            foreach($_POST['bobot'] as $id => $nilai){
                $model->updateBobot($id, $nilai);
            }

            echo "<script>
                    alert('Bobot kriteria berhasil diperbarui');
                    window.location='../index.php?page=kriteria';
                  </script>";
        }
    }
}

$controller = new KriteriaController();
$controller->update();
