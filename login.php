<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Login jurnal guru</title>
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
  <link href="assets/css/style.css" rel="stylesheet">

  <script>
	function siap(){
		document.getElementById('yourUsername').focus();	
	}
	</script>
</head>

<body onload="siap()">

<style>
    img{
        border-radius: 100px;
    }
</style>

  <main>
    <div class="container">

      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

              <div class="d-flex justify-content-center py-4">
                    <img src="gambar/interior-classroom_1308-26552.jpg" width="150" height="150" alt="">
              </div><!-- End Logo -->

              <div class="card mb-3">

                <div class="card-body">

                  <div class="pt-4 pb-2">
                    <h5 class="card-title text-center pb-0 fs-4">Login Jurnal Mengajar</h5>
                    <p class="text-center small">Masukkan kode Mengajar</p>
                  </div>

                  <form action="prosesLogin.php" class="row g-3 needs-validation" novalidate>

                    <div class="col-12">
                      <label for="yourUsername" class="form-label">Kode Mengajar</label>
                      <div class="input-group has-validation">
                        <span class="input-group-text" id="inputGroupPrepend">@</span>
                        <input type="text" name="kode" class="form-control" id="yourUsername" required>
                        <div class="invalid-feedback">Please enter your username.</div>
                      </div>
                    </div>
                    <div class="col-12">
                      <button class="btn btn-primary w-100" type="submit">Login</button>
                    </div>
                  </form>

                </div>
              </div>

            </div>
          </div>
        </div>

      </section>

    </div>
  </main><!-- End #main -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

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
  <script src="assets/js/main.js"></script>

</body>

</html>