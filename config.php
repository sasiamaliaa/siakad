<?php
$db=new mysqli("localhost","root","","siakaddb"); //server,username,password,database
if($db){
    //echo "Koneksi Berhasil";
}else{
    echo "Koneksi Gagal";
}
?>