<?php

$p=$_GET['p'];
switch($p){
    case 'dosen':
        require_once "dosen.php";
        break;
    case 'hapus-mhs':
        require_once "hapus-mahasiswa.php";
        break;
    case 'edit-mhs':
        require_once "edit-mahasiswa.php";
        break;
    case 'detail-mhs':
        require_once "detail-mahasiswa.php";
        break;
    case 'mahasiswa':
        require_once "mahasiswa.php";
        break;
    case 'gantipwd':
        require_once "gantipassword.php";
        break;
    case 'add-mhs':
        require_once "tambah-mahasiswa.php";
        break;
    case 'latihan':
        require_once "latihan.php";
    default:
        require_once "dashboard.php";
        break;
    }