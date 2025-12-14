<?php include "templates/header.php"; ?>

<?php
require_once __DIR__ . '/../models/MahasiswaModel.php';

$model = new MahasiswaModel();
$data = $model->getByNim($_GET['nim'])->fetch_assoc();
?>

<div class="container mt-4">
    <div class="card col-6 mx-auto shadow">
        <div class="card-header bg-warning text-dark fw-bold">Edit Mahasiswa</div>
        <div class="card-body">

        <form method="POST" action="controllers/MahasiswaController.php">

            <input type="hidden" name="old_nim" value="<?= $data['nim']; ?>">

            <div class="mb-2">
                <label>NIM</label>
                <input type="text" name="nim" class="form-control" value="<?= $data['nim']; ?>" required>
            </div>

            <div class="mb-2">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" value="<?= $data['nama_mahasiswa']; ?>" required>
            </div>

            <div class="mb-2">
                <label>Alamat</label>
                <input type="text" name="alamat" class="form-control" value="<?= $data['alamat']; ?>" required>
            </div>

            <div class="mb-2">
                <label>Telepon</label>
                <input type="text" name="telp" class="form-control" value="<?= $data['telp']; ?>" required>
            </div>

            <button class="btn btn-primary w-100 mt-3" name="update">Update Data</button>
        </form>

        </div>
    </div>
</div>

<?php include "templates/footer.php"; ?>
