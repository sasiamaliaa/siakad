<?php
$idx=$_GET['id'];
require_once "../config.php";

$sql="select * from mhs where id='$idx'";
$data=$db->query($sql);
?>


<main class="app-main">
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <!--begin::Col-->
        <div class="col-sm-6">

          <h3 class="mb-0">Detail Mahasiwa</h3>
        </div>
        
        <!--end::Col-->
        <!--begin::Col-->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Contact </a></li>
            <li class="breadcrumb-item active" aria-current="page">Theme Customize</li>
          </ol>
        </div>
        <!--end::Col-->
      </div>
      <div class="col-md-6">
          <table class="table table-bordered">
            <?php
            foreach ($data as $d) {
              if($d['gender']=="L"){
                $jk="Laki-laki";
                }
                else{
                  $jk="Perempuan";
                }
                switch($d['prodi']){
                  case 1:
                    $prodi="Informatika"; break;
                  case 2:
                    $prodi="Arsitektur"; break;
                  case 3:
                    $prodi="Ilmu Lingkungan"; break;

                  default:
                    $prodi="Tidak diketahui"; break;
                }
                
                echo"<tr><td>NIM</td><td>{$d['nim']}</td></tr>";
                echo"<tr><td>Nama</td><td>{$d['nama']}</td></tr>";
                echo"<tr><td>Jenis Kelamin</td><td>$jk</td></tr>";
                echo"<tr><td>Alamat</td><td>{$d['alamat']}</td></tr>";
                echo"<tr><td>Prodi</td><td>$prodi</td></tr>";
            }
            ?>
            </table>
            <a href="javasript:history.back(-1)" class="btn btn-primary">Kembali</a>

      <!--end::Row-->
    </div>
    <!--end::Container-->
  </div>
  <!--end::App Content Header-->
  <!--begin::App Content-->

  <!--end::App Content-->
</main>