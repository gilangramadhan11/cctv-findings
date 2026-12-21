<?php 
require_once '../../../functions/db.php';
session_start(); 

    $id = $_SESSION['id'];

    if ($_SESSION["level"]=="User") {
      header("Location: ../../../404error.html");
      exit;
    }elseif ($_SESSION["level"]=="") {
      header("Location: ../../../404error.html");
      exit;
    }elseif($_SESSION["level"]=="Visitor"){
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

    <title>Tambah Data Form Checklist</title>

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
              <div class="card">
                <div class="card-header fw-semibold display-6">
                  <div class="col-lg-12">
                    <div class="row">
                      <div class="col-lg-12 col-md-12 col-sm-12">
                        <p class="fw-semibold display-4 text-center">Tambah Data Form Checklist</p>
                      </div>
                    </div>
                    <div class="row">
                      <p class="display-5">Data PIC</p>
                      <div class="col-lg-4 col-md-4 col-sm-4">
                        <div class="col mb-3">
                          <label for="nameBasic" class="form-label">PIC</label>
                          <select class="form-select" name="id_pic">
                            <option value="">
                                  ~~ Pilih PIC ~~
                              </option>
                              <?php 
                                  $querypic="SELECT * FROM pic";
                                  $hasil = mysqli_query($koneksi,$querypic);
                                  while ($row=mysqli_fetch_assoc($hasil)):
                                ?>
                                <option value='<?=$row['id_pic'];?>'><?=$row['pic']; ?>
                                </option>
                            <?php endwhile; ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-4 col-md-4 col-sm-4">
                        <div class="mb-3">
                          <label for="html5-date-input" class="col-form-label">Tanggal</label>
                          <input class="form-control" type="date" value="<?= date("Y-m-d"); ?>" name="tanggal" id="html5-date-input" />
                        </div>
                      </div>
                      <div class="col-lg-4 col-md-4 col-sm-4">
                        <div class="mb-3">
                          <label for="html5-date-input" class="col-form-label">Shift PIC</label>
                          <select class="form-select" name="shift_pic">
                            <option value="">
                                  ~~ Pilih Shift ~~
                              </option>
                                <option value='Pagi'>Pagi</option>
                                <option value='Siang'>Siang</option>
                                <option value='Malam'>Malam</option>
                          </select>
                        </div>
                      </div>
                    </div>
                    <p class="display-5 mt-4">Data Form Checklist</p>
                    <div class="row">
                      <div class="">
                        <label class="display-6">DVR: </label>
                        <label class="display-6">Lorong Loker: </label>
                        <div class="form-check form-check-inline">
                          <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1" />
                        </div>
                        <div class="form-check form-check-inline">
                          <input class="form-check-input" type="checkbox" id="inlineCheckbox2" value="option2" />
                        </div>
                      </div>
                    </div>
                  </div>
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
