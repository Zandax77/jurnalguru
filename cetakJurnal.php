<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cetak laporan jurnal guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
</head>
<body onload="window.print()">
    <div class="container">
    <center>

<table>
    <tr>
        <td><img src="aset/jatim.jpg" width="70" height="100"></td>
        <td align="center">
            <h5>PEMERINTAH PROVINSI JAWA TIMUR</h5>
            <h3>DINAS PENDIDIKAN</h3>
            <h1><b>SMKN 6 JEMBER</b></B></h2>
            Jl. PB. SUDIRMAN NO. 114 TANGGUL KABUPATEN JEMBER
        </td>
    </tr>
</table>    
<hr>    
<h1><b>LAPORAN</b></h1> 
<h3>Jurnal Mengajar</h3>
<?php
date_default_timezone_set('Asia/Jakarta');
include "koneksi.php";
$kode = $_SESSION['kdGuru'];
//
if($_REQUEST['dari']!="" and $_REQUEST['akhir']!=""){
        //echo "Tanggal : ".date('d/m/Y',strtotime($_REQUEST['dari']))." hingga ".date('d/m/Y',strtotime($_REQUEST['akhir']));
        $awal = date('d/m/Y',strtotime($_REQUEST['dari']));
        $akhir = date('d/m/Y',strtotime($_REQUEST['akhir']));
        echo "<h5>Tanggal : ".$awal." hingga ".$akhir."</h5>";
        $data = mysqli_query($db,"select jurnal.tgl, jurnal.masuk, jurnal.keluar, jurnal.kelas, guru.nama, jurnal.kegiatan 
            from jurnal inner join guru on guru.kode = jurnal.kdGuru 
            where jurnal.kdGuru = '$kode' and tgl between '$awal' and '$akhir'");
}else{
    $tgl = date('d/m/Y');
    
    echo "<h5>Tanggal : ".$tgl."<h5>";
    
    $data = mysqli_query($db,"select jurnal.tgl, jurnal.masuk, jurnal.keluar, jurnal.kelas, guru.nama, jurnal.kegiatan 
        from jurnal inner join guru on guru.kode = jurnal.kdGuru 
        where jurnal.kdGuru = '$kode' and tgl = '$tgl'");
} ?>

    <table class="table table-bordered">
        <tr>
            <th width="50px">No</th>
            <th width="200px">Hari, Tanggal</th>
            <th width="150px">Jam mulai</th>
            <th width="150px">Jam berakhir</th>
            <th width="500px">Kelas</th>
            <th width="500px">Kegiatan</th>
        </tr>
        <?php
        
        $no = 1;
        while($isi=mysqli_fetch_array($data)){
        ?>
        <tr>
            <td><?php echo $no++;?></td>
            <td>
            	<?php 
           			$baru = str_replace('/','-',$isi[0]);
                    	$tgl = date('d-m-Y',strtotime($baru));
                		$day = date('D', strtotime($tgl));
						$dayList = array(
    						'Sun' => 'Minggu',
    						'Mon' => 'Senin',
    						'Tue' => 'Selasa',
    						'Wed' => 'Rabu',
    						'Thu' => 'Kamis',
    						'Fri' => 'Jumat',
    						'Sat' => 'Sabtu'
							);
								echo $dayList[$day];
                				echo ", ";
                				echo $isi[0];
        	
        		?>
            </td>
            <td><?php echo $isi[1];?></td>
            <td><?php echo $isi[2];?></td>
            <td><?php echo $isi[3];?></td>
            <td><?php echo $isi['kegiatan'];?></td>
        </tr>
        <?php } ?>
    </table>
    Tanggul, 
    <?php
        echo $akhir;
    ?>
    <p>
        Guru Mapel,
    </p>
    <p>

    </p>
    <p>
    <?php
        include "aset/phpqrcode/qrlib.php";

        $simpan = "temp/";
        if(!file_exists($simpan)){
            mkdir($simpan);
        }
        $guru = $_SESSION['guru'];
        $kode = $_SESSION['kdGuru'];

        QRcode::png($guru,$simpan.$guru."png");
        echo "<p>";
        echo '<img src="'.$simpan.$guru.'png">';
        echo '<p>';
        echo $guru;?>
    </p>
</center>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>
       