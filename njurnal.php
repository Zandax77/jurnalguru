<?php
date_default_timezone_set('Asia/Jakarta');
include "koneksi.php";
//date_default_timezone_set('Asia/Jakarta');
$kode = $_POST['kode'];
$kelas = $_POST['kelas'];
$materi = $_POST['giat'];
$tgl = date('d/m/Y');
$masuk = date('H:i:s');

	$cekLogin = mysqli_query($db, "select * from jurnal where kdGuru='$kode' and tgl = '$tgl' and kelas='$kelas' and masuk<>'' and keluar=''");
	if(mysqli_num_rows($cekLogin)>0){
    	echo "Anda sudah tercatat masuk!";
    }
	
	$dataLupaLogout = mysqli_query($db,"select * from jurnal where tgl = '$tgl' and kelas='$kelas' and masuk<>'' and keluar=''");
    if(mysqli_num_rows($dataLupaLogout)>0){
            mysqli_query($db, "update jurnal set keluar = '$masuk' where tgl = '$tgl' and kelas='$kelas'");
      }
	
	$data = mysqli_query($db,"select * from guru where kode = '$kode'");
    $x = mysqli_num_rows($data);
	if($x>0){
        $guru = mysqli_fetch_array($data);

        $sql = mysqli_query($db, "insert into jurnal values('$tgl','$masuk','','$kode','$kelas','$materi','')");
        echo "Selamat bertugas ".$guru[1];
        
    }else{
        echo "gagal disimpan";    
    }






