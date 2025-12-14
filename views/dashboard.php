<?php include "templates/header.php"; ?>

<?php
require_once __DIR__ . '/../models/MahasiswaModel.php';
require_once __DIR__ . '/../models/PendaftaranModel.php';

$mhsModel = new MahasiswaModel();
$pendModel = new PendaftaranModel();

$listMahasiswa   = $mhsModel->getAll();
$listPendaftaran = $pendModel->getAll();
?>

<div class="container mt-4">

    <!-- === TABEL MAHASISWA === -->
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white fw-bold">👨‍🎓 Data Mahasiswa</div>
        <div class="card-body">
            
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $listMahasiswa->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['nim']; ?></td>
                        <td><?= $row['nama_mahasiswa']; ?></td>
                        <td><?= $row['alamat']; ?></td>
                        <td><?= $row['telp']; ?></td>
                        <td>
                            <a href="index.php?page=edit_mhs&nim=<?= $row['nim']; ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="controllers/MahasiswaController.php?delete=<?= $row['nim']; ?>" 
                               onclick="return confirm('Yakin ingin menghapus mahasiswa ini?')" 
                               class="btn btn-sm btn-danger">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

        </div>
    </div>


    <!-- === TABEL PENDAFTARAN === -->
    <div class="card shadow">
        <div class="card-header bg-warning text-dark fw-bold">📑 Data Kriteria Penilaian Beasiswa</div>
        <div class="card-body">
            
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Nama</th>
                        <th>NIM</th>
                        <th>Pendapatan Orang Tua</th>
                        <th>IPK</th>
                        <th>Jumlah Saudara</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $listPendaftaran->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['nama_mahasiswa']; ?></td>
                        <td><?= $row['nim']; ?></td>
                        <td>Rp <?= number_format($row['pendapatan_ortu']); ?></td>
                        <td><?= $row['ipk']; ?></td>
                        <td><?= $row['jml_saudara']; ?></td>
                        <td>
                            <a href="index.php?page=edit_pendaftaran&id=<?= $row['iddaftar']; ?>" 
                               class="btn btn-sm btn-warning">Edit</a>

                            <a href="controllers/PendaftaranController.php?delete=<?= $row['iddaftar']; ?>" 
                               onclick="return confirm('Yakin ingin menghapus data ini?')" 
                               class="btn btn-sm btn-danger">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

        </div>
    </div>
</div>

<?php include "templates/footer.php"; ?>
