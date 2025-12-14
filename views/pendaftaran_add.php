<?php include "templates/header.php"; ?>

<div class="container mt-4">
<div class="card col-lg-6 mx-auto shadow">
    <div class="card-header bg-warning text-dark fw-bold">
        Input Penilaian Calon Penerima Beasiswa
    </div>
    <div class="card-body">

<form method="POST" action="/beasiswa_saw/controllers/PendaftaranController.php">

    <div class="mb-2">
        <label class="form-label">Tanggal Daftar</label>
        <input type="date" name="tgl" class="form-control" required>
    </div>

    <div class="mb-2">
        <label class="form-label">Tahun</label>
        <input type="text" name="tahun" class="form-control" value="<?php echo date('Y'); ?>" required>
    </div>

    <div class="mb-2">
        <label class="form-label">Pilih Mahasiswa</label>
        <select class="form-select" name="nim" required>
            <option value="">-- Pilih Mahasiswa --</option>
            <?php
            require_once __DIR__ . '/../models/MahasiswaModel.php';
            $model = new MahasiswaModel();
            $data = $model->getAll();
            while($m = $data->fetch_assoc()){
                echo "<option value='{$m['nim']}'>{$m['nama_mahasiswa']} ({$m['nim']})</option>";
            }
            ?>
        </select>
    </div>

    <div class="mb-2">
        <label class="form-label">Pendapatan Orang Tua (Rp)</label>
        <input type="number" name="pendapatan" class="form-control" required>
    </div>

    <div class="mb-2">
        <label class="form-label">IPK</label>
        <input type="text" name="ipk" class="form-control" required>
    </div>

    <div class="mb-2">
        <label class="form-label">Jumlah Saudara</label>
        <input type="number" name="saudara" class="form-control" required>
    </div>

    <button class="btn btn-primary w-100 mt-3" name="save">
        Simpan Penilaian
    </button>

</form>

    </div>
</div>
</div>

<?php include "templates/footer.php"; ?>
