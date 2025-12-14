<?php include "templates/header.php"; ?>

<?php
require_once __DIR__ . '/../models/KriteriaModel.php';
$model = new KriteriaModel();
$data  = $model->getAll();
?>

<div class="container mt-4">
<div class="card col-md-6 mx-auto shadow">

    <div class="card-header bg-info text-white fw-bold">
        ⚙️ Manajemen Bobot Kriteria SAW
    </div>

    <div class="card-body">

<form method="POST" action="controllers/KriteriaController.php">

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama Kriteria</th>
            <th>Sifat</th>
            <th>Bobot</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $no = 1;
        while($row = $data->fetch_assoc()):
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nama_kriteria']; ?></td>
            <td>
                <span class="badge <?= $row['sifat']=='cost'?'bg-danger':'bg-success'; ?>">
                    <?= strtoupper($row['sifat']); ?>
                </span>
            </td>
            <td>
                <input type="number"
                       step="0.01"
                       min="0"
                       max="1"
                       class="form-control"
                       name="bobot[<?= $row['idkriteria']; ?>]"
                       value="<?= $row['bobot']; ?>"
                       required>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<button class="btn btn-primary w-100 mt-3" name="update">
    💾 Simpan Perubahan Bobot
</button>

</form>

<p class="text-muted text-center mt-3">
    Total bobot harus bernilai <strong>1.00</strong>
</p>

    </div>
</div>
</div>

<?php include "templates/footer.php"; ?>
