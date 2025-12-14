<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi SAW Beasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/normalize.css">
    <link rel="stylesheet" href="assets/css/skeleton.css">
    <style>
        body {
            min-height: 100vh;
        }
        .sidebar {
            width: 240px;
            min-height: 100vh;
        }
    </style>
</head>

<body>
<div class="d-flex">

    <!-- SIDEBAR -->
<!-- SIDEBAR -->
<div class="bg-dark text-white sidebar p-3">
    <h5 class="text-center mb-4">SPK Beasiswa</h5>

    <ul class="nav nav-pills flex-column gap-2">

        <!-- DASHBOARD -->
        <li class="nav-item">
            <a href="index.php?page=dashboard" class="nav-link text-white">
                Dashboard
            </a>
        </li>

        <!-- KRITERIA -->
        <li class="nav-item">
            <a href="index.php?page=kriteria" class="nav-link text-white">
                Pengaturan Kriteria
            </a>
        </li>

        <!-- DATA MAHASISWA -->
        <li class="nav-item">
            <span class="text-white fw-bold small mt-3 d-block">
                Data Mahasiswa
            </span>
        </li>
        <li class="nav-item ms-3">
            <a href="index.php?page=mahasiswa_list" class="nav-link text-white">
                Lihat Data Mahasiswa
            </a>
        </li>

        <!-- PENILAIAN -->
        <li class="nav-item mt-3">
            <a href="index.php?page=pendaftaran" class="nav-link text-white">
                Input Penilaian
            </a>
        </li>

        <!-- PROSES SAW -->
        <li class="nav-item">
            <a href="controllers/SawController.php?process=true" class="nav-link text-white">
                Proses SAW
            </a>
        </li>

        <!-- HASIL RANKING -->
        <li class="nav-item">
            <a href="index.php?page=ranking" class="nav-link text-white">
                Hasil Ranking
            </a>
        </li>

    </ul>
</div>

    <!-- KONTEN -->
    <div class="flex-grow-1 p-4 bg-light">
