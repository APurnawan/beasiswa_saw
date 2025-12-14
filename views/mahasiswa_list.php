<?php include "templates/header.php"; ?>

<?php
require_once __DIR__ . '/../models/MahasiswaModel.php';
$data = (new MahasiswaModel())->getAll();
?>

<h4 class="mb-3">Data Mahasiswa</h4>

<div class="card shadow">
<div class="card-body">

<a href="index.php?page=mahasiswa_add" class="btn btn-success btn-lg mb-3">
    + Tambah Mahasiswa
</a>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Telepon</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $data->fetch_assoc()): ?>
        <tr>
            <td><?= $row['nim']; ?></td>
            <td><?= $row['nama_mahasiswa']; ?></td>
            <td><?= $row['alamat']; ?></td>
            <td><?= $row['telp']; ?></td>
            <td>
                <a href="index.php?page=edit_mhs&nim=<?= $row['nim']; ?>"
                   class="btn btn-warning btn-sm">Edit</a>

                <a href="controllers/MahasiswaController.php?delete=<?= $row['nim']; ?>"
                   onclick="return confirm('Yakin ingin menghapus data ini?')"
                   class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

</div>
</div>

<?php include "templates/footer.php"; ?>
