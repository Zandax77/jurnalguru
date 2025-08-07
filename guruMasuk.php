<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <?php
        include "koneksi.php";
        date_default_timezone_set('Asia/Jakarta');
        $tgl = date('d/m/Y');
        $data = mysqli_query($db,"select jurnal.masuk, guru.nama, jurnal.kelas from jurnal inner join guru on jurnal.kdGuru = guru.kode where jurnal.tgl = '$tgl'");
    ?>
    <div class="container">
        <h3>Data Guru di Kelas</h3>
        <h5>Tanggal : <?php echo $tgl; ?></h5>
        <table class="table table-bordered">
            <tr>
                <th>No</th>
                <th>Masuk</th>
                <th>Nama Guru</th>
                <th>Kelas</th>
            </tr>
            <?php
                $no = 1;
                while($isi=mysqli_fetch_array($data)){


            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $isi[0]; ?></td>
                <td><?php echo $isi[1]; ?></td>
                <td><?php echo $isi[2]; ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
