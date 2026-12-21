<?php
require_once 'functions/db.php';
session_start();

$id = $_SESSION['id'];
$query = "SELECT admin.*, departemen.* FROM admin LEFT JOIN departemen ON admin.id_departemen = departemen.id_departemen WHERE id_admin='$id'";
$result = mysqli_query($koneksi, $query);
$row = mysqli_fetch_assoc($result);

if ($_SESSION["level"] == "") {
  header("Location: login.php");
  exit;
} elseif ($_SESSION["level"] == "User") {
  header("Location: 404error.html");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="assets/" data-template="vertical-menu-template-free">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <title>Dashboard | Halaman Utama</title>

  <meta name="description" content="" />

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="assets/img/icons/brands/nabati.ico" />

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />

  <!-- Icons. Uncomment required icon fonts -->
  <link rel="stylesheet" href="assets/vendor/fonts/boxicons.css" />

  <!-- Core CSS -->
  <link rel="stylesheet" href="assets/vendor/css/core.css" class="template-customizer-core-css" />
  <link rel="stylesheet" href="assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
  <link rel="stylesheet" href="assets/css/demo.css" />
  <link rel="stylesheet" type="text/css" href="style.css">

  <!-- Vendors CSS -->
  <link rel="stylesheet" href="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

  <link rel="stylesheet" href="assets/vendor/libs/apex-charts/apex-charts.css" />

  <script src="assets/vendor/js/helpers.js"></script>
  <script src="assets/js/config.js"></script>
  <script src="js/chartjs/Chart.bundle.js"></script>
  <script src="js/chartjs/Chart.bundle.min.js"></script>
  <script src="js/chartjs/Chart.js"></script>
  <script src="js/chartjs/Chart.min.js"></script>
  <style>
    canvas {
      -moz-user-select: none;
      -webkit-user-select: none;
      -ms-user-select: none;
    }
  </style>
</head>

<body>
  <!-- Layout wrapper -->
  <div class="layout-wrapper layout-content-navbar text-popp">
    <div class="layout-container">
      <!-- Menu sidebar -->
      <?php
      include 'includes/sidebar.php';
      ?>
      <!-- / Menu -->

      <!-- Layout container -->
      <div class="layout-page">
        <!-- Menu Navbar -->
        <?php
        include 'includes/navbar.php';
        ?>
        <!-- / Navbar -->

        <!-- Content wrapper -->
        <div class="content-wrapper">
          <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row">
              <div class="col-lg-12">
                <div class="row">
                  <div class="col-lg-2 col-md-12 col-6 mb-4">
                    <div class="card text-start">
                      <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                          <div class="avatar flex-shrink-0">
                            <img src="assets/img/icons/unicons/Cc-primary.png" alt="chart success" class="rounded" />
                          </div>
                          <div class="dropdown">
                            <button class="btn p-0" type="button" id="cardOpt3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                              <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt3">
                              <a class="dropdown-item" href="#">View More</a>
                            </div>
                          </div>
                        </div>
                        <?php
                        $queryadmin = "SELECT * FROM admin";
                        $resultadmin = mysqli_query($koneksi, $queryadmin);
                        $jumlahadmin = mysqli_num_rows($resultadmin);
                        ?>
                        <span class="fw-semibold d-block my-3">User</span>
                        <h3 class="card-title mb-2 text-primary"><?= $jumlahadmin; ?></h3>
                        <span>Akun</span>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-2 col-md-12 col-6 mb-4">
                    <div class="card">
                      <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                          <div class="avatar flex-shrink-0">
                            <img src="assets/img/icons/unicons/cc-primary.png" alt="Credit Card" class="rounded" />
                          </div>
                          <div class="dropdown">
                            <button class="btn p-0" type="button" id="cardOpt6" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                              <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt6">
                              <a class="dropdown-item" href="">View More</a>
                            </div>
                          </div>
                        </div>
                        <?php
                        $query = "SELECT * FROM pelayanan";
                        $result = mysqli_query($koneksi, $query);
                        $jumlah = mysqli_num_rows($result);
                        ?>
                        <span class="fw-semibold d-block my-3">Pelayanan</span>
                        <h3 class="card-title text-primary mb-2"><?= $jumlah; ?></h3>
                        <apan>Data</apan>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-8 mb-4 order-0">
                    <div class="card">
                      <div class="d-flex align-items-end row">
                        <div class="col-sm-7">
                          <div class="card-body text-end">
                            <h5 class="card-title text-success text-end">Selamat Datang <span class="fw-bold"><?= $row['nama']; ?></span></h5>
                            <p class="mb-4 text-end">
                              Periksa datamu hari ini di menu sidebar, Cek dan update!.
                            </p>

                            <a href="app/hc_dashboard/pelayanan/view.php" class="btn btn-sm btn-outline-success">Cek Pelayanan</a>
                          </div>
                        </div>
                        <div class="col-sm-5 text-center text-sm-left">
                          <div class="card-body pb-0 px-0 px-md-4">
                            <img src="assets/img/illustrations/man-with-laptop-light.png" height="140" alt="View Badge User" data-app-dark-img="illustrations/man-with-laptop-dark.png" data-app-light-img="illustrations/man-with-laptop-light.png" />
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <?php
              $bln = date("m");
              $query = "SELECT pelayanan.id_pic_serve, pic_serve.pic_serve,
                            COUNT(pic_serve.id_pic_serve) AS total
                            FROM pelayanan 
                            LEFT JOIN pic_serve ON pelayanan.id_pic_serve = pic_serve.id_pic_serve
                            WHERE MONTH(pelayanan.tanggal) = '$bln'  
                            AND pelayanan.status='Close' 
                            GROUP BY id_pic_serve
                            ORDER BY total 
                            DESC";
              $result = mysqli_query($koneksi, $query);
              $row = mysqli_fetch_assoc($result);

              $querypic = "SELECT * FROM pic_serve";
              $resultpic = mysqli_query($koneksi, $querypic);
              $rowpic = mysqli_fetch_assoc($resultpic);
              ?>
              <div class="col-lg-12">
                <div class="row">
                  <!-- Total Revenue -->
                  <div class="col-lg-6 order-0 mb-4">
                    <div class="card">
                      <h5 class="card-header m-0 me-2 pb-3 text-center">Grafik Chart Doughnut</h5>
                      <div class="card-body">
                        <canvas id="myChart"></canvas>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-6 mb-4">
                    <div class="card">
                      <div class="card-body">
                      </div>
                    </div>
                  </div>
                  <!--/ Total Revenue -->
                </div>
              </div>
            </div>
            <?php include 'includes/footer.php' ?>
            <div class="content-backdrop fade"></div>
            <!-- Content wrapper -->
          </div>
          <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
      </div>
      <!-- / Layout wrapper -->

      <!-- Core JS -->
      <!-- build:js assets/vendor/js/core.js -->
      <script src="assets/vendor/libs/jquery/jquery.js"></script>
      <script src="assets/vendor/libs/popper/popper.js"></script>
      <script src="assets/vendor/js/bootstrap.js"></script>
      <script src="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

      <script src="assets/vendor/js/menu.js"></script>
      <!-- endbuild -->

      <!-- Vendors JS -->
      <script src="assets/vendor/libs/apex-charts/apexcharts.js"></script>

      <!-- Main JS -->
      <script src="assets/js/main.js"></script>

      <!-- Page JS -->
      <script src="assets/js/dashboards-analytics.js"></script>

      <!-- Place this tag in your head or just before your close body tag. -->
      <script async defer src="https://buttons.github.io/buttons.js"></script>

      <?php
      include 'includes/sweetalert2.php';
      ?>

      <script>
        var ctx = document.getElementById("myChart");
        var myChart = new Chart(ctx, {
          type: 'doughnut',
          data: {
            labels: [<?php $result->data_seek(0);
                      while ($b = mysqli_fetch_assoc($result)) {
                        echo '"' . $b['pic_serve'] . '",';
                      } ?>],
            datasets: [{
              label: 'Data Pelayanan',
              data: [<?php $result->data_seek(0);
                      while ($t = mysqli_fetch_assoc($result)) {
                        echo '"' . $t['total'] . '",';
                      } ?>],
              backgroundColor: [
                'rgba(255, 99, 132, 0.2)',
                'rgba(54, 162, 235, 0.2)',
                'rgba(255, 206, 86, 0.2)',
                'rgba(75, 192, 192, 0.2)',
                'rgba(153, 102, 255, 0.2)',
                'rgba(255, 159, 64, 0.2)',
                'rgba(255, 9, 13, 0.2)',
                'rgba(54, 12, 23, 0.2)',
                'rgba(25, 26, 86, 0.2)',
                'rgba(7, 12, 192, 0.2)',
                'rgba(15, 10, 25, 0.2)',
                'rgba(255, 159, 64, 0.2)'
              ],
              borderColor: [
                'rgba(255,99,132,1)',
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(153, 102, 255, 1)',
                'rgba(255, 159, 64, 1)',
                'rgba(255, 9, 13, 1)',
                'rgba(54, 12, 23, 1)',
                'rgba(25, 26, 86, 0.2)',
                'rgba(7, 12, 192, 0.2)',
                'rgba(15, 102, 255, 0.2)',
                'rgba(255, 159, 64, 0.2)'
              ],
              borderWidth: 1
            }]
          },
          options: {
            scales: {
              yAxes: [{
                ticks: {
                  beginAtZero: true
                }
              }]
            }
          }
        });
      </script>
</body>

</html>