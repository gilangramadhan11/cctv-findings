<?php 
require_once '../functions/db.php';
session_start(); 

    $id = $_SESSION['id'];

    $query = "SELECT admin.*, departemen.* FROM admin LEFT JOIN departemen ON admin.id_departemen = departemen.id_departemen WHERE id_admin='$id'";
    $result = mysqli_query($koneksi,$query);
    $row = mysqli_fetch_assoc($result);

    if (!isset($_SESSION["id"])) {
      header("Location: login.php");
      exit;
    }
?>
<!DOCTYPE html>
<html
  lang="en"
  class="light-style layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="../assets/"
  data-template="vertical-menu-template-free"
>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />

    <title>Change Password</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../assets/img/icons/brands/nabati.ico" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="../assets/vendor/fonts/boxicons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="../assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="../assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="../assets/css/demo.css" />
    <link rel="stylesheet" href="../style.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <!-- Page CSS -->
    <link rel="stylesheet" href="../dist/filepond.css">
    <link href="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.css" rel="stylesheet">

    <!-- Helpers -->
    <script src="../assets/vendor/js/helpers.js"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="../assets/js/config.js"></script>
  </head>

  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->
          <?php 
            include '../includes/sidebar2.php';
           ?>
        <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->
          <?php 
            include '../includes/navbar2.php';
           ?>
          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y text-popp">
              <div class="row">
                <div class="col-md-12">
                  <ul class="nav nav-pills flex-column flex-md-row mb-4">
                    <li class="nav-item">
                      <a class="nav-link" href="profile.php"><i class="bx bx-user me-1"></i> Account</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link active" href="changepassword.php"><i class="bx bxs-key me-1"></i> Change Password</a>
                    </li>
                  </ul>
                  <div class="card mb-4">
                    <h5 class="card-header">Change Password</h5>
                    <!-- Account -->
                    <div class="card-body">
                      <form id="formAccountSettings" method="POST" action="../controllers/change-p.php">
                        <div class="row">
                          <div class="col-md-12">
                            <input
                              class="form-control"
                              type="hidden"
                              id="id"
                              name="id"
                              value="<?=$row['id_admin']; ?>"
                            />
                            <input
                              class="form-control"
                              type="hidden"
                              id="id"
                              name="level"
                              value="<?=$row['level']; ?>"
                            />
                            <input
                              class="form-control"
                              type="hidden"
                              id="gambarlama"
                              name="gambarlama"
                              value="<?=$row['avatar']; ?>"
                            />
                            <input
                              class="form-control"
                              type="hidden"
                              id="nama"
                              name="nama"
                              value="<?=$row['nama']; ?>"
                            />
                          </div>
                          <div class="mb-3 col-md-12">
                            <input
                              class="form-control"
                              type="hidden"
                              id="username"
                              name="username"
                              value="<?=$row['username']; ?>"
                            />
                          </div>
                          <div class="mb-1 form-password-toggle">
                            <label for="password" class="form-label">Password Lama</label>
                            <label for="oldpassword" class="form-label fw-bold text-white">Password Lama</label>
                            <div class="input-group mb-1">
                              <span class="input-group-text" id="basic-addon1"><i class='bx bxs-lock'></i></span>
                              <input type="password" class="form-control" id="oldpassword" name="oldpassword" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password">
                              <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                            </div>
                          </div>
                          <div class="mb-1 form-password-toggle">
                            <label for="password" class="form-label">Password Baru</label>
                            <label for="newpassword" class="form-label fw-bold text-white">Password Baru</label>
                            <div class="input-group mb-1">
                              <span class="input-group-text" id="basic-addon1"><i class='bx bxs-lock'></i></span>
                              <input type="password" class="form-control" id="newpassword" name="newpassword" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password">
                              <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                            </div>
                          </div>
                          <div class="mb-1 form-password-toggle">
                            <label for="password" class="form-label">Konfirmasi Password Baru</label>
                            <label for="confirmnewpassword" class="form-label fw-bold text-white">Konfirmasi Password Baru</label>
                            <div class="input-group mb-1">
                              <span class="input-group-text" id="basic-addon1"><i class='bx bxs-lock'></i></span>
                              <input type="password" class="form-control" id="confirmnewpassword" name="confirmnewpassword" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password">
                              <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                            </div>
                          </div>
                        </div>
                        <div class="mt-4">
                          <button type="reset" value="reset" class="btn btn-outline-secondary">Cancel</button>
                          <button type="submit" name="edit-password" class="btn btn-primary me-2">Save changes</button>
                        </div>
                      </form>
                    </div>
                    <!-- /Account -->
                  </div>
                </div>
              </div>
            </div>
            <!-- / Content -->
            <?php include '../includes/footer.php' ?>
            <div class="content-backdrop fade"></div>
          </div>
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
    <script src="../assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../assets/vendor/libs/popper/popper.js"></script>
    <script src="../assets/vendor/js/bootstrap.js"></script>
    <script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="../assets/vendor/js/menu.js"></script>
    <!-- endbuild -->
    <!-- Main JS -->
    <script src="../assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="../assets/js/pages-account-settings-account.js"></script>
    <script src="../dist/filepond.js"></script>

    <!-- Vendors JS -->

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <?php 
        include '../includes/script.php';
     ?>
  </body>
</html>
