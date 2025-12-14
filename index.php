<?php

$page = $_GET['page'] ?? 'dashboard';

switch ($page) {

    case 'dashboard':
        include "views/index.php"; 
        break;

    case 'kriteria':
        include "views/kriteria.php";
        break;

    case 'mahasiswa':
        include "views/mahasiswa_add.php";
        break;

    case 'pendaftaran':
        include "views/pendaftaran_add.php";
        break;

    case 'ranking':
        include "views/hasil_ranking.php";
        break;

    case 'edit_mhs':
        include "views/edit_mahasiswa.php";
        break;

    case 'edit_pendaftaran':
        include "views/edit_pendaftaran.php";
        break;

    case 'mahasiswa_list':
        include "views/mahasiswa_list.php";
        break;

    case 'mahasiswa_add':
        include "views/mahasiswa_add.php";
        break;

    default:
        include "views/index.php";
        break;
}
