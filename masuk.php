<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
include "koneksi.php";
$tgl = date('d/m/Y');
$masuk = date('h:i:s');
$_SESSION['kode'] =  $_REQUEST['kode'];
$_SESSION['kelas'] = $_REQUEST['kelas'];
$data_guru  = mysqli_query($db,"select * from guru where kode = '$_SESSION[kode]'");
$data_kelas = mysqli_query($db,"select * from kelas where kelas = '$_SESSION[kelas]'");

$cari_guru = mysqli_num_rows($data_guru);
$cari_kelas = mysqli_num_rows($data_kelas);

if($cari_guru>0 and $cari_kelas>0){
    $guru = mysqli_fetch_array($data_guru);
    $kelas = mysqli_fetch_array($data_kelas);
    
    echo "Selamat datang ".$guru[1]." di kelas ".$kelas[1];
    $kode = $_SESSION['kode'];
    $kelas = $_SESSION['kelas'];
    mysqli_query($db, "insert into jurnal values('$tgl','$masuk','','$kode','$kelas','','')");
    
}else{
    echo "data tidak ditemukan";
}