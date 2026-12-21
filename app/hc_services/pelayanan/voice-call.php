<?php 
require_once '../../../functions/db.php';
session_start(); 

    $page = $_SERVER['PHP_SELF'];
    $sec = "5";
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
    <meta http-equiv="refresh" content="<?php echo $sec?>;URL='<?php echo $page?>'">

    <title>Voice Call</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../../../assets/img/icons/brands/nabati.ico" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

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
  </head>

  <body class="text-popp">
<!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->
          
        <!-- Layout container -->
        <div class="layout-page">
          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->
            <div class="container-xxl flex-grow-1 container-p-y">
              <!-- Hoverable Table rows -->
              <div class="card">
                <div class="card-header fw-semibold display-6">Data Pemanggilan Karyawan
                </div>
                <div class="table-responsive text-nowrap">
                  <table class="table table-hover table-sm">
                    <thead class="fw-semibold bg-danger">
                      <tr>
                        <th class="fw-bold text-center text-white">No</th>
                        <th class="fw-bold text-center text-white">NIK</th>
                        <th class="fw-bold text-center text-white">Nama</th>
                        <th class="fw-bold text-center text-white">Panggil</th>
                        <th class="fw-bold text-center text-white">Status</th>
                      </tr>
                    </thead>
                    <?php 
                        $querycari = ("SELECT * FROM panggil WHERE status=1 ORDER BY id_panggil ASC");
                        $execari = mysqli_query($koneksi,$querycari);
                        $jumlahDataCari = mysqli_num_rows($execari);
                    ?>
                    <?php if ($jumlahDataCari==0) : ?>
                        <td colspan="11">Data Kosong</td>
                    <?php else : ?>
                      <?php if(isset($_GET['cari'])) : ?>
                        <h5 class="ms-3 my-3">Hasil Pencarian: (<span class="fw-semibold text-danger"><?=$jumlahDataCari; ?></span>) Data</h5>
                      <?php else: ?>
                      <?php endif; ?>
                        <?php
                          $nomor=1;
                          while ($row = mysqli_fetch_assoc($execari)):
                      ?>
                    <tbody class="table-border-bottom-0">
                      <tr id="tr_<?= $row['id_panggil']; ?>">
                        <td class="text-center"><?=$nomor; ?></td>
                        <td class="text-center"><?=$row['nik']; ?></td>
                        <td class="text-center"><?=$row['nama']; ?></td>
                        <td class="text-center">
                            <div id="player" style="display: none;"></div>
                            <button class="btn btn-outline-info" type="submit" id="submitButton" name="submit" onclick="speech('<?= $row['id_panggil']; ?>')">
                            <span class="btn-inner--icon"><i class="bx bx-volume-full"></i></span>
                            </button>
                        </td>
                        <td class="text-center"><?=$row['status'];?></td>
                      </tr>
                    </tbody>
                    <?php
                        $nomor++;  
                        endwhile;
                        endif;
                    ?>
                  </table>
                </div>
              </div>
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
    <script >
      window.onload = function(){ 
        document.getElementById('submitButton').click();
      }
      
      function speech(a){
        document.getElementById('submitButton').click();
        $.ajax({
          url: 'youraction.php',
          type: 'get',
          data:{id_panggil:a},
          success:function(response){
            $('#player').html(response);
          }
        });
        setTimeout(function(){
            location.reload();
        }, 5000);
      }
    </script>
    <!-- Main JS -->
    <script src="../../../assets/js/main.js"></script>
    <!-- Page JS -->
    <?php 
        include '../../../includes/script.php';
     ?>
    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
  </body>
</html>
