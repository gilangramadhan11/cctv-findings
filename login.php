<?php 
  session_start();
    require_once 'functions/db.php';
//login
    if(isset($_POST['login'])) {
    $username = $_POST["username"];
    $password = md5($_POST["password"]);
      //validasi
      if(!empty(trim($username)) && !empty(trim($password))){
        $query_read = "SELECT * FROM admin WHERE username ='$username'";
        $result_read = mysqli_query($koneksi, $query_read);
          //cek username
          if($user = mysqli_num_rows($result_read) >= 0) {
            //cek password
            $row = mysqli_fetch_assoc($result_read);
                //set session
                $_SESSION['admin_username'] = $row['username'];
                $_SESSION['id'] = $row['id_admin'];
                $_SESSION['level'] = $row['level'];
                $_SESSION['id_departemen'] = $row['id_departemen'];
                $_SESSION['id_pic_serve'] = $row['id_pic_serve'];
                $pass=md5($_POST['password']);
                /*if (password_verify($password, $row["password"])){*/
                if ($row['username']==$username && $row['password']==$password && $row['level']=="Super" OR $row['level']=="Visitor"){
                  $_SESSION['status_login'] = 'Logged in successfully';
                  $_SESSION['status_code'] = "success";
                header('Location: index.php');
                } elseif ($row['username']==$username && $row['password']==$password && $row['level']=="User"){
                  $_SESSION['status_login'] = 'Logged in successfully';
                  $_SESSION['status_code'] = "success";
                  header('Location: app/cctv/temuan/lihat.php');
                } elseif ($row['username']==$username && $row['password']==$password && $row['level']=="Admin"){
                  $_SESSION['status_login'] = 'Logged in successfully';
                  $_SESSION['status_code'] = "success";
                  header('Location: app/cctv/temuan/lihat.php');
                } else {
                  $_SESSION['status_login'] = "Username atau Password Salah";
                  $_SESSION['status_code'] = "warning";
                  header('Location: login.php');
                }
                } else {
                  $_SESSION['status_login'] = "Username belum ada";
                  $_SESSION['status_code'] = "warning";
                  header('Location: login.php');
                }
                } else {
                  $_SESSION['status_login'] = "Data tidak boleh kosong";
                  $_SESSION['status_code'] = "error";
                  header('Location: login.php');
                }
            }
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

    <title>Login</title>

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
    <!-- Content -->

    <div class="container-xxl">
      <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner">
          <!-- Register -->
          <div class="card text-popp">
            <div class="card-body">
              <!-- Logo -->
              <div class="app-brand justify-content-center">
                <img src="assets/img/icons/brands/nabati.png" width="175">
              </div>
              <!-- /Logo -->
              <h4 class="mb-2">Selamat datang !</h4>
              <form class="mb-3" action="" method="POST">
                <div class="mb-3">
                  <label for="username" class="form-label">Username</label>
                  <label for="exampleInputUsername" class="form-label fw-bold text-white">Username</label>
                  <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1"><i class='bx bxs-user'></i></span>
                    <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="username" placeholder="Username">
                  </div>
                </div>
                <div class="mb-3 form-password-toggle">
                  <label class="form-label">Password</label>
                  <label class="form-label fw-bold text-white">Password</label>
                  <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1"><i class='bx bxs-lock'></i></span>
                    <input type="password" name="password" class="form-control" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;">
                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                  </div>
                </div>
                <div class="mt-4">
                  <button type="submit" name="login" class="btn btn-danger d-grid w-100">Masuk</button>
                </div>
              </form>
            </div>
          </div>
          <!-- /Register -->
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

    <!-- Page JS -->

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="sweetalert2.all.min.js"></script>

    <script src="sweetalert2.min.js"></script>
    <link rel="stylesheet"  href="sweetalert2.min.css">
    <?php if(isset($_SESSION['status_login'])) : ?>
    <script>
      swal.fire({
            title: "<?php echo $_SESSION['status_login']; ?>",
            icon: "<?php echo $_SESSION['status_code']; ?>",
            button: "OK",
        });
    </script>
    <?php endif; ?>
    <?php if(isset($_SESSION['status_regis'])) : ?>
        <script>
          const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 2000,
        timerProgressBar: true,
        didOpen: (toast) => {
          toast.addEventListener('mouseenter', Swal.stopTimer)
          toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
      })

      Toast.fire({
        icon: '<?php echo $_SESSION['status_code_regis']; ?>',
        title: '<?php echo $_SESSION['status_regis']; ?>'
      })
        </script>
       <?php  unset($_SESSION['status_regis']); ?>
     <?php endif; ?>
  </body>
</html>
