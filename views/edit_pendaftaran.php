<?php include "templates/header.php"; ?>

<?php
require_once __DIR__ . '/../models/PendaftaranModel.php';
require_once __DIR__ . '/../models/MahasiswaModel.php';

$model = new PendaftaranModel();
$data  = $model->getById($_GET['id'])->fetch_assoc();

// Ambil daftar mahasiswa untuk dropdown
$mhsModel = new MahasiswaModel();
$mahasiswa = $mhsModel->getAll();
?>

<div class="container mt-4">
    <div class="card col-6 mx-auto shadow">
        <div class="card-header bg-warning fw-bold">
            Edit Penilaian Beasiswa
        </div>
        <div class="card-body">

        <form method="POST" action="controllers/PendaftaranController.php">
            <input type="hidden" name="id" value="<?= $data['iddaftar']; ?>">

            <div class="mb-2">
                <label>Tanggal Daftar</label>
                <input type="date" name="tgl" value="<?= $data['tgldaftar']; ?>" class="form-control" required>
            </div>

            <div class="mb-2">
                <label>Tahun</label>
                <input type="text" name="tahun" value="<?= $data['tahun']; ?>" class="form-control" required>
            </div>

            <div class="mb-2">
                <label>Mahasiswa</label>
                <select class="form-select" name="nim" required>
                    <?php while($m = $mahasiswa->fetch_assoc()): ?>
                        <option value="<?= $m['nim']; ?>" 
                            <?= ($m['nim'] == $data['nim']) ? 'selected' : ''; ?>>
                            <?= $m['nama_mahasiswa']; ?> (<?= $m['nim']; ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-2">
                <label>Pendapatan Orang Tua</label>
                <input type="number" name="pendapatan" value="<?= $data['pendapatan_ortu']; ?>" class="form-control" required>
            </div>

            <div class="mb-2">
                <label>IPK</label>
                <input type="text" name="ipk" value="<?= $data['ipk']; ?>" class="form-control" required>
            </div>

            <div class="mb-2">
                <label>Jumlah Saudara</label>
                <input type="number" name="saudara" value="<?= $data['jml_saudara']; ?>" class="form-control" required>
            </div>

            <button class="btn btn-primary w-100 mt-3" name="update">
                Update Penilaian
            </button>
        </form>

        </div>
    </div>
</div>

<?php include "templates/footer.php"; ?>
