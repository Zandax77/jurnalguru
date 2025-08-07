<?php
session_start();
include "koneksi.php";
$kode = $_REQUEST['kode'];
$data = mysqli_query($db,"select * from guru where kode = '$kode'");

if(mysqli_num_rows($data)>0){
    $guru = mysqli_fetch_array($data);
    $_SESSION['guru'] = $guru[1];
    $_SESSION['kdGuru'] = $kode;
    header('location:rekapJurnal.php');
}else{
    header('location:login.php');
}