<?php 
  require_once 'functions/db.php';
  session_start(); 
 ?>
<!DOCTYPE html>
<html
  lang="en"
  class="light-style customizer-hide"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="assets/"
  data-template="vertical-menu-template-free"
>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />

    <title>Register</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/img/icons/brands/nabati.ico" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="assets/vendor/fonts/boxicons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="assets/css/demo.css" />
    <link rel="stylesheet" type="text/css" href="style.css">

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <!-- Page CSS -->
    <!-- Page -->
    <link rel="stylesheet" href="assets/vendor/css/pages/page-auth.css" />
    <!-- Helpers -->
    <script src="assets/vendor/js/helpers.js"></script>
    <script src="assets/js/config.js"></script>
  </head>

  <body>
    <div class="container-xxl">
      <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner">
          <!-- Register Card -->
          <div class="card text-popp">
            <div class="card-body">
              <!-- Logo -->
              <div class="app-brand justify-content-center">
                <img src="assets/img/icons/brands/nabati.png" width="175">
              </div>
              <!-- /Logo -->
              <h4 class="mb-2">Buat akun baru</h4>

              <form class="mb-3" action="pages/insertdata.php" method="POST">
                <div class="mb-3">
                  <label for="username" class="form-label">Nama</label>
                  <label for="exampleInputnama" class="form-label fw-bold text-white">Nama</label>
                  <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1"><i class='bx bxs-user'></i></span>
                    <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="nama" placeholder="Nama Lengkap">
                  </div>
                </div>
                <div class="mb-3">
                  <label for="username" class="form-label">Username</label>
                  <label for="exampleInputUsername" class="form-label fw-bold text-white">Username</label>
                  <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1"><i class='bx bxs-user'></i></span>
                    <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="username" placeholder="Username">
                  </div>
                </div>

                <div class="mb-3">
                  <label for="email" class="form-label">Email</label>
                  <label for="exampleInputemail" class="form-label fw-bold text-white">Email</label>
                  <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1"><i class='bx bxs-envelope' ></i></span>
                    <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="email" placeholder="Email">
                  </div>
                </div>

                <div class="mb-3 form-password-toggle">
                  <label for="password" class="form-label">Password</label>
                  <label for="exampleInputPassword1" class="form-label fw-bold text-white">Password</label>
                  <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1"><i class='bx bxs-lock'></i></span>
                    <input type="password" class="form-control" id="exampleInputPassword1" name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password">
                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                  </div>
                </div>

                <div class="mb-3">
                  <label class="form-label">Level</label>
                    <select class="form-select" name="level">
                      <option value="">
                        ~~ Pilih Level ~~
                      </option>
                        <option value='Admin'>Admin</option>
                        <option value='User'>User</option>
                        <option value='Visitor'>Visitor</option>
                    </select>
                </div>

                <div class="mb-3">
                  <label for="nameBasic" class="form-label">Departemen</label>
                  <select class="form-select" name="id_departemen">
                    <option value="">
                          ~~ Pilih Departemen ~~
                       </option>
                       <?php 
                          $querydepartemen="SELECT * FROM departemen";
                          $hasil = mysqli_query($koneksi,$querydepartemen);
                          while ($row=mysqli_fetch_assoc($hasil)):
                        ?>
                        <option value='<?=$row['id_departemen'];?>'><?=$row['departemen']; ?>
                        </option>
                     <?php endwhile; ?>
                  </select>
                </div>

                <div class="mb-3">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="terms-conditions" name="terms" />
                    <label class="form-check-label" for="terms-conditions">
                      I agree to
                      <a href="javascript:void(0);" class="text-danger">privacy policy & terms</a>
                    </label>
                  </div>
                </div>
                <button type="submit" name="submit" class="btn btn-danger d-grid w-100">Daftar Akun</button>
              </form>

              <p class="text-center">
                <span>Sudah punya akun ?</span>
                <a href="login.php">
                  <span class="fw-semibold text-danger">Log In</span>
                </a>
              </p>
            </div>
          </div>
          <!-- Register Card -->
        </div>
      </div>
    </div>

    <!-- / Content -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="assets/vendor/libs/jquery/jquery.js"></script>
    <script src="assets/vendor/libs/popper/popper.js"></script>
    <script src="assets/vendor/js/bootstrap.js"></script>
    <script src="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="assets/vendor/js/menu.js"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->

    <!-- Main JS -->
    <script src="assets/js/main.js"></script>
    <script src="js/jquery-3.4.1.min.js"></script>
    <!-- Page JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

      <?php if(isset($_SESSION['status'])) : ?>
        <script>
          swal({
                title: "<?php echo $_SESSION['status']; ?>",
                icon: "<?php echo $_SESSION['status_code']; ?>",
                button: "OK",
              });
        </script>
       <?php  unset($_SESSION['status']); ?>
       
     <?php endif; ?>
    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
  </body>
</html>
