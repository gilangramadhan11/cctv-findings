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

    <title>Akun Pengguna | My Profile</title>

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
                      <a class="nav-link active" href="javascript:void(0);"><i class="bx bx-user me-1"></i> Account</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="changepassword.php"><i class="bx bxs-key me-1"></i> Change Password</a>
                    </li>
                  </ul>
                  <div class="card mb-4">
                    <h5 class="card-header">Profile Details</h5>
                    <!-- Account -->
                    <div class="card-body">
                      <form id="formAccountSettings" method="POST" action="../controllers/con_edit_data.php" enctype="multipart/form-data">
                        <div class="row">
                          <div class="col-md-12">
                            <div class="d-flex align-items-start align-items-sm-center gap-4">
                              <img
                                src="../assets/img/avatars/<?=$row['avatar']; ?>"
                                alt="user-avatar"
                                class="d-block rounded"
                                id="uploadedAvatar"
                                style="width: 100px; height: 100px; border-radius: 50%;"
                              />
                              <div class="button-wrapper">
                                <label for="upload" class="btn btn-primary me-2 mb-4" tabindex="0">
                                  <span class="d-none d-sm-block">Upload new photo</span>
                                  <i class="bx bx-upload d-block d-sm-none"></i>
                                  <input
                                    type="file"
                                    name="gambar"
                                    id="upload"
                                    class="account-file-input"
                                    hidden
                                  />
                                </label>
                                <button type="reset" value="reset" class="btn btn-outline-secondary account-image-reset mb-4">
                                  <i class="bx bx-reset d-block d-sm-none"></i>
                                  <span class="d-none d-sm-block">Reset</span>
                                </button>

                                <p class="text-muted mb-0">Recommended to use image with ratio 1:1</p>
                              </div>
                            </div>
                          </div>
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
                              id="id"
                              name="id_departemen"
                              value="<?=$row['id_departemen']; ?>"
                            />
                          </div>
                          <div class="mb-3 col-md-12">
                            <input
                              class="form-control"
                              type="hidden"
                              id="gambarlama"
                              name="gambarlama"
                              value="<?=$row['avatar']; ?>"
                            />
                          </div>
                          <div class="mb-3 col-md-12">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input
                              class="form-control"
                              type="text"
                              id="nama"
                              name="nama"
                              value="<?=$row['nama']; ?>"
                              autofocus
                            />
                          </div>
                          <div class="mb-3 col-md-12">
                            <label for="username" class="form-label">Username</label>
                            <input
                              class="form-control"
                              type="text"
                              id="username"
                              name="username"
                              value="<?=$row['username']; ?>"
                              placeholder=""
                            />
                          </div>
                          <div class="mb-3 col-md-12">
                            <input
                              class="form-control"
                              type="hidden"
                              id="password"
                              name="password"
                              value="<?=$row['password']; ?>"
                              placeholder=""
                            />
                          </div>
                        </div>
                        <div class="mt-2">
                          <button type="submit" name="edit" class="btn btn-primary me-2">Save changes</button>
                          <button type="reset" value="reset" class="btn btn-outline-secondary">Cancel</button>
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
