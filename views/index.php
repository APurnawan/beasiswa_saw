<?php include __DIR__ . "/templates/header.php"; ?>

<?php
require_once __DIR__ . '/../models/MahasiswaModel.php';
require_once __DIR__ . '/../models/PendaftaranModel.php';
require_once __DIR__ . '/../models/KriteriaModel.php';

$totalMahasiswa = (new MahasiswaModel())->getAll()->num_rows;
$totalPendaftar = (new PendaftaranModel())->getAll()->num_rows;
$totalKriteria  = (new KriteriaModel())->getAll()->num_rows;
?>

<h3 class="mb-3 text-primary">
    Sistem Pendukung Keputusan Beasiswa
</h3>
<p class="text-muted">
    Metode Simple Additive Weighting (SAW)
</p>

<!-- RINGKASAN DATA -->
<div class="row g-4 mt-3">

    <div class="col-md-3">
        <div class="card bg-primary text-white shadow">
            <div class="card-body text-center">
                <h2><?= $totalMahasiswa ?></h2>
                <p class="mb-0">Mahasiswa</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success text-white shadow">
            <div class="card-body text-center">
                <h2><?= $totalPendaftar ?></h2>
                <p class="mb-0">Pendaftar Beasiswa</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning text-dark shadow">
            <div class="card-body text-center">
                <h2><?= $totalKriteria ?></h2>
                <p class="mb-0">Kriteria</p>
            </div>
        </div>
    </div>

</div>

<!-- INFORMASI METODE -->
<div class="card mt-4 shadow">
    <div class="card-body">
        <h5 class="mb-2">Informasi Metode</h5>
        <p class="mb-0">
            Sistem ini menggunakan metode <strong>Simple Additive Weighting (SAW)</strong>
            untuk menentukan peringkat calon penerima beasiswa berdasarkan kriteria
            dan bobot yang telah ditentukan.
        </p>
    </div>
</div>

<?php include __DIR__ . "/templates/footer.php"; ?>
