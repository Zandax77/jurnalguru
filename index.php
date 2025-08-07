<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Status Kelas</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="aset/NiceAdmin/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="aset/NiceAdmin/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="aset/NiceAdmin/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="aset/NiceAdmin/assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="aset/NiceAdmin/assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="aset/NiceAdmin/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="aset/NiceAdmin/assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="aset/NiceAdmin/assets/css/style.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: NiceAdmin - v2.5.0
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

<div class="container"><?php date_default_timezone_set('Asia/Jakarta');?>
<center>
<h2>Status Kelas KBM</h2>

<h5>
    Tanggal : 
    <?php
        $tgl = date('d/m/Y'); 
        echo $tgl; 
    ?>
    <br>
    Jam : <?php echo date('H:i:s');?>
</h5>
    </center>
    <hr>
<table class="table table-striped table-bordered datatable" style="width:100%">
    <thead>
    <tr>
        <th>No</th>
        <th>Kelas</th>
        <th>Status</th>
        <th>Guru</th>
    	<th>Masuk</th>
        <th>Kegiatan</th>
    </tr>
    </thead>
    <tbody>
    <?php

    include "koneksi.php";
    $data = mysqli_query($db,"select * from kelas");
    $no  = 1;
    while($isi=mysqli_fetch_array($data)){

    ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td>
            <?php echo $isi[1]; ?>
        </td>
        <td>
            <?php 
                $dataStatus = mysqli_query($db,"select jurnal.kelas, guru.nama, jurnal.masuk from jurnal inner join guru on guru.kode = jurnal.kdGuru where tgl='$tgl' and jurnal.masuk<>'' and jurnal.keluar='' and jurnal.kelas = '$isi[1]'");
                $dataGuru = mysqli_fetch_array($dataStatus);
                if(mysqli_num_rows($dataStatus)>0){
                $status = "Aktif";
                }else{
                    $status = "Tidak aktif";
                }
                echo $status;  
            ?>
        </td>
        <td>
            <?php   
               if(mysqli_num_rows($dataStatus)>0){
                    echo $dataGuru[1];
                }else{
                    echo "Kosong";
                }
            ?>
        </td>
        <td>
            <?php
            	if(mysqli_num_rows($dataStatus)>0){
                    echo $dataGuru['masuk'];
                }else{
                    echo "Kosong";
                }
            ?>
        </td>
        <td>
            <?php
                if(mysqli_num_rows($dataStatus)>0){
                    $giat = mysqli_fetch_array(mysqli_query($db,"select jurnal.kegiatan from jurnal inner join guru on guru.kode = jurnal.kdGuru where tgl='$tgl' and masuk<>'' and keluar='' and kelas = '$isi[1]'"));
                    echo $giat[0];
                }else{
                    echo "Kosong";
                }
            ?>
        </td>
    </tr>
    <?php } ?>
    </tbody>
</table>

  </div>

  <!-- Vendor JS Files -->
  <script src="aset/NiceAdmin/assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="aset/NiceAdmin/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="aset/NiceAdmin/assets/vendor/chart.js/chart.umd.js"></script>
  <script src="aset/NiceAdmin/assets/vendor/echarts/echarts.min.js"></script>
  <script src="aset/NiceAdmin/assets/vendor/quill/quill.min.js"></script>
  <script src="aset/NiceAdmin/assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="aset/NiceAdmin/assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="aset/NiceAdmin/assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="aset/NiceAdmin/assets/js/main.js"></script>

</body>

</html>