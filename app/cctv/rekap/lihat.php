<?php 
require_once '../../../functions/db.php';
session_start(); 

    $id = $_SESSION['id'];

    $query = "SELECT admin.*, departemen.* FROM admin LEFT JOIN departemen ON admin.id_departemen = departemen.id_departemen WHERE id_admin='$id'";
    $result = mysqli_query($koneksi,$query);
    $row = mysqli_fetch_assoc($result);

    if ($_SESSION["level"]=="") {
      header("Location: ../../../404error.html");
      exit;
    }elseif($_SESSION["level"]=="User"){
      header("Location: ../../../404error.html");
      exit;
    }

?>
<!DOCTYPE html>
<html
  lang="en"
  class="light-style"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="../../../assets/"
  data-template="vertical-menu-template-free"
>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />

    <title>Laporan Temuan</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../../../assets/img/icons/brands/nabati.ico" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="../../../assets/vendor/fonts/boxicons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="../../../assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="../../../assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="../../../assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="../../../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="../../../style.css" />
    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="../../../assets/vendor/js/helpers.js"></script>

    <script src="../../../assets/js/config.js"></script>

    <script src="../../../js/chartjs/Chart.bundle.js"></script>
    <style>
    canvas {
        -moz-user-select: none;
        -webkit-user-select: none;
        -ms-user-select: none;
    }
    </style>
  </head>

  <body class="text-popp">
<!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->
          <?php 
            include '../../../includes/sidebar1.php';
           ?>
        <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->
          <?php 
            include '../../../includes/navbar1.php';
           ?>
          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->
            <div class="container-xxl flex-grow-1 container-p-y">
              <!-- Hoverable Table rows -->
              <div class="card mb-4">
                <h5 class="card-header">Laporan Temuan CCTV</h5>
                  <div class="card-body">
                    <form action="" method="GET">
                      <div class="mb-3 row">
                        <label class="col-md-2 col-form-label">Dari</label>
                        <div class="col-md-10">
                          <input class="form-control" type="date" value="" name="from" />
                        </div>
                      </div>
                      <div class="mb-3 row">
                        <label class="col-md-2 col-form-label">Sampai</label>
                        <div class="col-md-10">
                          <input class="form-control" type="date" value="" name="to" />
                        </div>
                      </div>
                      <div class="row mt-4">
                        <div class="text-end col-lg-12">
                          <button class="btn btn-danger" type="submit">Tampil Laporan</button>
                        </div>
                      </div>
                    </form>
                  </div>
              </div>
              <?php if(isset($_GET['from']) && (isset($_GET['to']))) :?>
              <div class="col-12 col-lg-12">
                <div class="card mb-4">
                  <div class="card-body">
                    <p class="text-danger fw-bold mt-3">*Periode <?= date("d", strtotime($_GET['from'])); ?> s.d <?= date("d-M-Y", strtotime($_GET['to'])); ?></p>
                      <div class="col-lg-12">
                        <div class="row">
                          <div class="table-responsive">
                            <table class="table table-bordered table-sm text-nowrap">
                              <tr>
                                <th class="bg-danger text-white text-center">No.</th>
                                <th class="bg-danger text-white text-center">Departemen</th>
                                <th class="bg-danger text-white text-center">GMP</th>
                                <th class="bg-danger text-white text-center">Kesalahan Teknis</th>
                                <th class="bg-danger text-white text-center">Pelanggaran PP</th>
                                <th class="bg-danger text-white text-center">Safety</th>
                                <th class="bg-danger text-white text-center">Total</th>
                              </tr>
                              <?php 
                                  if(isset($_GET['from']) && (isset($_GET['to']))){ 
                                  $from = $_GET['from'];
                                  $to = $_GET['to'];
                                  $query = ("SELECT temuan.id_departemen, departemen.departemen, temuan.id_pelanggaran,
                                            COUNT(departemen.id_departemen) AS total,
                                            COUNT(case id_pelanggaran when '3' then 1 else null end) AS totalGMP,
                                            COUNT(case id_pelanggaran when '2' then 1 else null end) AS totalPP,
                                            COUNT(case id_pelanggaran when '5' then 1 else null end) AS totalTeknis,
                                            COUNT(case id_pelanggaran when '6' then 1 else null end) AS totalSafety
                                            FROM temuan LEFT JOIN departemen ON temuan.id_departemen = departemen.id_departemen 
                                            WHERE tanggal BETWEEN '$from' AND '$to'
                                            GROUP BY id_departemen ORDER BY total DESC");
                                  $exe = mysqli_query($koneksi,$query);
                                  }                               
                                ?>
                              <?php
                                $nomor='1';
                                while ($row = mysqli_fetch_assoc($exe)):
                              ?>
                              <tr>
                                <td class="text-center""><?= $nomor; ?></td>
                                <td class="text-start""><?= $row['departemen']; ?></td>
                                <td class="text-center""><?= $row['totalGMP']; ?></td>
                                <td class="text-center""><?= $row['totalTeknis']; ?></td>
                                <td class="text-center""><?= $row['totalPP']; ?></td>
                                <td class="text-center""><?= $row['totalSafety']; ?></td>
                                <td class="text-center""><?= $row['total']; ?></td>
                              </tr>
                              <?php $nomor++; endwhile; ?>
                            </table>
                          </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>  
              <?php endif; ?>
              <?php if (isset($_GET['from']) && (isset($_GET['to']))) : ?>
              <div class="col-12 col-lg-12 order-2 order-md-3 order-lg-2 mb-4">
                <div class="card">
                  <div class="row row-bordered g-0">
                    <div class="col-md-6">
                      <h5 class="card-header m-0 me-2 pb-3 text-center">Grafik Chart Bar</h5>
                      <div class="container mt-3">
                        <canvas id="myChart" width="100" height="100"></canvas>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <h5 class="card-header m-0 me-2 pb-3 text-center">Grafik Chart Doughnut</h5>
                      <div class="container mt-3">
                        <canvas id="myChartpie" width="100" height="100"></canvas>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            <?php endif; ?>
              <!--/ Hoverable Table rows -->
            </div>
            <!-- / Content -->
          </div>
          <?php include '../../../includes/footer.php' ?>
            <div class="content-backdrop fade"></div>
          <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
      </div>

      <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->
<!-- Modal -->
    <div class="modal fade" id="tambahdepartemen" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel1">Tambah Data Departemen</h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <form action="../../../pages/insertdata.php" method="POST">
          <div class="modal-body">
            <div class="row">
              <div class="col mb-3">
                <label for="nameBasic" class="form-label">Nama Departemen</label>
                <input type="text" id="nameBasic" class="form-control" placeholder="Nama departemen" name="departemen" />
              </div>
            </div>
            <div class="row">
              <div class="col mb-3">
                <label for="nameBasic" class="form-label">Email</label>
                <input type="text" id="nameBasic" class="form-control" placeholder="email" name="email" />
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
              Close
            </button>
            <button type="submit" name="tambah-departemen" class="btn btn-primary">Tambah</button>
          </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="../../../assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../../../assets/vendor/libs/popper/popper.js"></script>
    <script src="../../../assets/vendor/js/bootstrap.js"></script>
    <script src="../../../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="../../../assets/vendor/js/menu.js"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="../../../js/jquery-3.4.1.min.js"></script>
    <script src="../../../js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Main JS -->
    <script src="../../../assets/js/main.js"></script>

    <!-- Page JS -->
    <?php 
        include '../../../includes/script.php';
     ?>
    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>

    <!-- CHART -->
    <script> 
      var dataChart = {
        labels: [<?php $exe->data_seek(0); while ($b = mysqli_fetch_assoc($exe)) { echo '"' . $b['departemen'] . '",';}?>], 
          datasets: [{ 
            label: 'Total Temuan CCTV', 
            data: [<?php $exe->data_seek(0); while ($t = mysqli_fetch_assoc($exe)) { echo '"' . $t['total'] . '",';}?>], 
            backgroundColor: [ 
            'rgba(15, 99, 132, 0.7)', 
            'rgba(54, 162, 235, 0.7)', 
            'rgba(255, 26, 86, 0.7)', 
            'rgba(75, 192, 192, 0.7)', 
            'rgba(153, 102, 255, 0.7)', 
            'rgba(25, 159, 64, 0.7)', 
            'rgba(123, 126, 86, 0.7)',
            'rgba(25, 20, 186, 0.7)',
            'rgba(133, 2, 112, 0.7)',
            'rgba(56, 222, 3, 0.7)', 
            'rgba(75, 192, 192, 0.7)', 
            'rgba(13, 102, 255, 0.7)', 
            'rgba(54, 162, 35, 0.7)', 
            'rgba(255, 99, 132, 0.7)', 
            'rgba(265, 19, 164, 0.7)' ],  
            borderWidth: 1 
          },{
            hidden: true,
            label: 'GMP',
            data: [<?php $exe->data_seek(0); while ($t = mysqli_fetch_assoc($exe)) { echo '"' . $t['totalGMP'] . '",';}?>],
            backgroundColor: [ 
            'rgba(255, 177, 0, 0.3)', 
            'rgba(255, 177, 0, 0.3)', 
            'rgba(255, 177, 0, 0.3)', 
            'rgba(255, 177, 0, 0.3)',
            'rgba(255, 177, 0, 0.3)',
            'rgba(255, 177, 0, 0.3)',
            'rgba(255, 177, 0, 0.3)',
            'rgba(255, 177, 0, 0.3)',
            'rgba(255, 177, 0, 0.3)',
            'rgba(255, 177, 0, 0.3)',
            'rgba(255, 177, 0, 0.3)',
            'rgba(255, 177, 0, 0.3)',
            'rgba(255, 177, 0, 0.3)',
            'rgba(255, 177, 0, 0.3)', 
            'rgba(255, 177, 0, 0.3)' ]
        },{
            hidden: true,
            label: 'Pelanggaran PP',
            data: [<?php $exe->data_seek(0); while ($t = mysqli_fetch_assoc($exe)) { echo '"' . $t['totalPP'] . '",';}?>],
            backgroundColor: [ 
            'rgba(0,0,255, 0.3)', 
            'rgba(0,0,255, 0.3)', 
            'rgba(0,0,255, 0.3)', 
            'rgba(0,0,255, 0.3)',
            'rgba(0,0,255, 0.3)', 
            'rgba(0,0,255, 0.3)', 
            'rgba(0,0,255, 0.3)', 
            'rgba(0,0,255, 0.3)',
            'rgba(0,0,255, 0.3)', 
            'rgba(0,0,255, 0.3)', 
            'rgba(0,0,255, 0.3)', 
            'rgba(0,0,255, 0.3)',
            'rgba(0,0,255, 0.3)', 
            'rgba(0,0,255, 0.3)', 
            'rgba(0,0,255, 0.3)', 
            'rgba(0,0,255, 0.3)', 
            'rgba(0,0,255, 0.3)' ]                                
          },{
            hidden: true,
            label: 'Kesalahan Teknis',
            data: [<?php $exe->data_seek(0); while ($t = mysqli_fetch_assoc($exe)) { echo '"' . $t['totalTeknis'] . '",';}?>],
            backgroundColor: [ 
            'rgba(0,255,0, 0.3)', 
            'rgba(0,255,0, 0.3)', 
            'rgba(0,255,0, 0.3)', 
            'rgba(0,255,0, 0.3)',
            'rgba(0,255,0, 0.3)', 
            'rgba(0,255,0, 0.3)', 
            'rgba(0,255,0, 0.3)', 
            'rgba(0,255,0, 0.3)', 
            'rgba(0,255,0, 0.3)', 
            'rgba(0,255,0, 0.3)', 
            'rgba(0,255,0, 0.3)', 
            'rgba(0,255,0, 0.3)', 
            'rgba(0,255,0, 0.3)', 
            'rgba(0,255,0, 0.3)', 
            'rgba(0,255,0, 0.3)' ]                                
          },{
            hidden: true,
            label: 'Safety',
            data: [<?php $exe->data_seek(0); while ($t = mysqli_fetch_assoc($exe)) { echo '"' . $t['totalSafety'] . '",';}?>],
            backgroundColor: [ 
            'rgba(255,0,0, 0.3)', 
            'rgba(255,0,0, 0.3)', 
            'rgba(255,0,0, 0.3)', 
            'rgba(255,0,0, 0.3)', 
            'rgba(255,0,0, 0.3)', 
            'rgba(255,0,0, 0.3)', 
            'rgba(255,0,0, 0.3)', 
            'rgba(255,0,0, 0.3)', 
            'rgba(255,0,0, 0.3)', 
            'rgba(255,0,0, 0.3)', 
            'rgba(255,0,0, 0.3)', 
            'rgba(255,0,0, 0.3)', 
            'rgba(255,0,0, 0.3)', 
            'rgba(255,0,0, 0.3)', 
            'rgba(255,0,0, 0.3)' ]                                  
          }]
      };
      var ctx = document.getElementById("myChart").getContext("2d"); 
      var myChart = new Chart(ctx, { 
        type: 'bar', 
        data: dataChart,
        options: { 
          scales: { 
            yAxes: [{ 
              ticks: { 
                beginAtZero: true } 
              }] 
            } 
          } 
        }); 
      var ctx = document.getElementById("myChartpie").getContext("2d"); 
      var myChartpie = new Chart(ctx, { 
        type: 'doughnut', 
        data: dataChart,
        options: { 
          scales: { 
            yAxes: [{ 
              ticks: { 
                beginAtZero: true } 
              }] 
            } 
          } 
        }); 
    </script>
    
  </body>
</html>
