<?php include "templates/header.php"; ?>
<div class="container mt-4">
    <div class="card col-6 mx-auto">
        <div class="card-header bg-primary text-white">Tambah Mahasiswa</div>
        <div class="card-body">

        <form method="POST" action="controllers/MahasiswaController.php">
            <div class="mb-2">
                <label>NIM</label>
                <input type="text" name="nim" class="form-control">
            </div>

            <div class="mb-2">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control">
            </div>

            <div class="mb-2">
                <label>Alamat</label>
                <input type="text" name="alamat" class="form-control">
            </div>

            <div class="mb-2">
                <label>Telepon</label>
                <input type="text" name="telp" class="form-control">
            </div>

            <button class="btn btn-success w-100" name="save">Simpan</button>
        </form>

        </div>
    </div>
</div>
<?php include "templates/footer.php"; ?>
