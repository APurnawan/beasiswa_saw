<?php include "templates/header.php"; ?>

<?php 
require_once __DIR__ . '/../models/RankingModel.php';

$model = new RankingModel();
$data = $model->getRanking();
?>

<div class="container mt-4">
<div class="card shadow">
    <div class="card-header bg-primary text-white fw-bold"> Hasil Ranking Beasiswa</div>
    <div class="card-body">

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Ranking</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Nilai Preferensi</th>
        </tr>
    </thead>
    <tbody>

<?php
$rank = 1;
while($row = $data->fetch_assoc()){
    echo "<tr>
        <td>$rank</td>
        <td>{$row['nama_mahasiswa']}</td>
        <td>{$row['nim']}</td>
        <td>".number_format($row['preferensi'], 3)."</td>
    </tr>";
    $rank++;
}
?>

    </tbody>
</table>

<?php if($rank == 1): ?>
<p class="text-danger text-center mt-3">⚠ Belum ada data yang dihitung SAW!</p>
<?php endif; ?>

</div>
</div>
</div>

<?php include "templates/footer.php"; ?>
