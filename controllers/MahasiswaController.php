<?php
require_once __DIR__ . '/../models/MahasiswaModel.php';

class MahasiswaController {

    public function store() {
        if(isset($_POST['save'])){
            $model = new MahasiswaModel();
            $model->insert($_POST['nim'], $_POST['nama'], $_POST['alamat'], $_POST['telp']);
            echo "<script>alert('Data berhasil disimpan'); window.location='../index.php?page=dashboard';</script>";
        }
    }

    public function delete() {
        if(isset($_GET['delete'])){
            $nim = $_GET['delete'];
            $model = new MahasiswaModel();
            $model->delete($nim);
            echo "<script>alert('Data berhasil dihapus'); window.location='../index.php?page=dashboard';</script>";
        }
    }

    public function update(){
        if(isset($_POST['update'])){
            $model = new MahasiswaModel();
            $model->update($_POST['nim'], $_POST['nama'], $_POST['alamat'], $_POST['telp']);
            echo "<script>alert('Data berhasil diupdate'); window.location='../index.php?page=dashboard';</script>";
        }
    }
}

// AUTO EXECUTION
$controller = new MahasiswaController();

if(isset($_POST['save']))   $controller->store();
if(isset($_POST['update'])) $controller->update();
if(isset($_GET['delete']))  $controller->delete();
