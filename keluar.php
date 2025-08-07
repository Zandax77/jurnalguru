<?php
include "koneksi.php";
date_default_timezone_set('Asia/Jakarta');
$tgl = date('d/m/Y');
$jam = date('H:i:s');
$guru = $_REQUEST['kode'];
$kelas = $_REQUEST['kelas'];


$data = mysqli_query($db,"select * from jurnal where kdGuru='$guru' and kelas='$kelas' and tgl = '$tgl'");

$x = mysqli_num_rows($data);

if($x>0){
    $sql = mysqli_query($db,"update jurnal set keluar = '$jam' where kdGuru='$guru' and kelas='$kelas' and tgl = '$tgl'");
    if($sql){
        echo "Terima kasih.. tetap semangat..!";
    }else{
        echo "Proses gagal";
    }
}else{
    echo "Data tidak sesuai";
}



