<?php
require_once __DIR__ . '/../models/PendaftaranModel.php';

class PendaftaranController {

    // SIMPAN DATA BARU
    public function store() {
        if(isset($_POST['save'])){
            
            $model = new PendaftaranModel();
            $model->insert(
                $_POST['tgl'],
                $_POST['tahun'],
                $_POST['nim'],
                $_POST['pendapatan'],
                $_POST['ipk'],
                $_POST['saudara']
            );

            echo "<script>
                    alert('Data penilaian berhasil disimpan');
                    window.location='../index.php?page=dashboard';
                  </script>";
        }
    }

    // UPDATE DATA
    public function update(){
        if(isset($_POST['update'])){
            $model = new PendaftaranModel();
            $model->update(
                $_POST['id'], 
                $_POST['tgl'], 
                $_POST['tahun'], 
                $_POST['nim'], 
                $_POST['pendapatan'], 
                $_POST['ipk'], 
                $_POST['saudara']
            );

            echo "<script>
                    alert('Data berhasil diperbarui');
                    window.location='../index.php?page=dashboard';
                  </script>";
        }
    }

    // HAPUS DATA
    public function delete(){
        if(isset($_GET['delete'])){
            $model = new PendaftaranModel();
            $model->delete($_GET['delete']);

            echo "<script>
                    alert('Data berhasil dihapus');
                    window.location='../index.php?page=dashboard';
                  </script>";
        }
    }
}


// Jalankan otomatis
$controller = new PendaftaranController();

if(isset($_POST['save']))   $controller->store();
if(isset($_POST['update'])) $controller->update();
if(isset($_GET['delete']))  $controller->delete();
