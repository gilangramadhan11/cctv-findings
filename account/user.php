<?php 
require_once '../functions/db.php';
session_start(); 

    $id = $_SESSION['id'];

    $query = "SELECT admin.*, departemen.*, pic_serve.* FROM admin LEFT JOIN departemen ON admin.id_departemen = departemen.id_departemen LEFT JOIN pic_serve ON admin.id_pic_serve = pic_serve.id_pic_serve WHERE id_admin='$id'";
    $result = mysqli_query($koneksi,$query);
    $row = mysqli_fetch_assoc($result);

    if ($_SESSION["level"]=="User") {
      header("Location: ../404error.html");
      exit;
    }elseif ($_SESSION["level"]=="") {
      header("Location: ../404error.html");
      exit;
    }
?>
<!DOCTYPE html>
<html
  lang="en"
  class="light-style"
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

    <title>Data User</title>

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

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="../style.css" />
    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="../assets/vendor/js/helpers.js"></script>

    <script src="../assets/js/config.js"></script>
  </head>

  <body class="text-popp">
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
            <div class="container-xxl flex-grow-1 container-p-y">
              <!-- Hoverable Table rows -->
              <div class="card">
                <div class="card-header fw-semibold display-6">Data User
                  <div class="col-lg-12 mt-3">
                    <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-4 col-4">
                      <button
                      type="button"
                      class="btn btn-danger"
                      data-bs-toggle="modal"
                      data-bs-target="#tambahuser"
                      >
                      <i class="bx bx-user-plus me-1"></i>
                    </button>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-8 col-8">
                      <form action="" method="GET">
                        <div class="input-group input-group-merge">
                          
                          <span class="input-group-text" id="basic-addon-search31">
                            <i class="bx bx-search"></i></span>
                            
                          <input
                            type="search"
                            class="form-control"
                            placeholder="Search..."
                            aria-label="Search..."
                            aria-describedby="basic-addon-search31"
                            name="cari"
                          />
                          <button class="btn btn-danger" type="submit" id="button-addon1"><i class="bx bx-search"></i></button>
                        </div>
                      </form>
                    </div>
                  </div>
                  </div>
                </div>
                <div class="table-responsive text-nowrap">
                  <table class="table table-hover">
                    <thead class="fw-semibold">
                      <tr class="text-center bg-danger">
                        <th class="text-white">No</th>
                        <th class="text-white">Foto Profile</th>
                        <th class="text-white">Nama</th>
                        <th class="text-white">Email</th>
                        <th class="text-white">Username</th>
                        <th class="text-white">Level</th>
                        <th class="text-white">Departemen</th>
                        <th class="text-white">PIC Serve</th>
                        <th class="text-white">Actions</th>
                      </tr>
                    </thead>
                    <?php 
                        $query = "SELECT admin.*, departemen.*, pic_serve.* FROM admin LEFT JOIN departemen ON admin.id_departemen = departemen.id_departemen LEFT JOIN pic_serve ON admin.id_pic_serve = pic_serve.id_pic_serve";
                        $result = mysqli_query($koneksi,$query);
                      ?>
                        <?php if (mysqli_num_rows($result)==0) : ?>
                            <td colspan="11">Data Kosong</td>
                        <?php else : ?>
                            <?php
                              $nomor=1;
                              while ($row = mysqli_fetch_assoc($result)):
                            ?>
                    <tbody class="table-border-bottom-0">
                      <tr class="text-center">
                        <td><?=$nomor; ?></td>
                        <td><img class="rounded" src="../assets/img/avatars/<?= $row['avatar']; ?>" style="height: 75px; width: 75px"></td>
                        <td><?= $row['nama']; ?></td>
                        <td><?= $row['email']; ?></td>
                        <td><?= $row['username']; ?></td>
                        <td><?= $row['level']; ?></td>
                        <td><?= $row['departemen']; ?></td>
                        <td><?= $row['pic_serve']; ?></td>
                        <td>
                            <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                              <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a href="" class="dropdown-item"data-bs-toggle="modal" data-bs-target="#edit-user" onclick="dataidadmin('<?= $row['id_admin'];?>')"><i class="bx bx-edit-alt me-1"></i>Edit</a>

                                <a onclick="return confirm ('Apa anda yakin ?')" href="hapusdata.php?id_admin=<?= $row['id_admin'];?>" class="dropdown-item"><i class="bx bx-trash me-1"></i>Delete</a>
                            </div>
                          </div>
                        </td>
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
          <?php include '../includes/footer.php' ?>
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
                        <div class="modal fade" id="tambahuser" tabindex="-1" aria-hidden="true">
                          <div class="modal-dialog" role="document">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel1">Tambah user</h5>
                                <button
                                  type="button"
                                  class="btn-close"
                                  data-bs-dismiss="modal"
                                  aria-label="Close"
                                ></button>
                              </div>
                              <form action="../pages/insertdata.php" method="POST" enctype="multipart/form-data">
                              <div class="modal-body">
                                <div class="row">
                                  <div class="col mb-3">
                                    <label for="nameBasic" class="form-label">Nama</label>
                                    <input type="text" class="form-control" placeholder="Nama Lengkap" name="nama" />
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="text" class="form-control" placeholder="example@gmail.com" name="email" />
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" class="form-control" placeholder="Username" name="username" />
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="form-password-toggle">
                                    <label for="password" class="form-label">Password</label>
                                    <label for="exampleInputPassword1" class="form-label fw-bold text-white">Password</label>
                                    <div class="input-group mb-3">
                                      <span class="input-group-text" id="basic-addon1"><i class='bx bxs-lock'></i></span>
                                      <input type="password" class="form-control" id="exampleInputPassword1" name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password">
                                      <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                    </div>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col mb-3">
                                    <label class="form-label">Level</label>
                                    <select class="form-select" name="level">
                                      <option value="">
                                        ~~ Pilih Level ~~
                                      </option>
                                        <option value='Super'>Super Admin</option>
                                        <option value='Admin'>Admin</option>
                                        <option value='User'>User</option>
                                        <option value='Visitor'>Visitor</option>
                                    </select>
                                  </div>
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
                                  <label for="nameBasic" class="form-label">PIC Serve</label>
                                  <select class="form-select" name="id_pic_serve">
                                    <option value="">
                                          ~~ Pilih PIC Serve ~~
                                       </option>
                                       <?php 
                                          $querypic_serve="SELECT * FROM pic_serve";
                                          $hasil = mysqli_query($koneksi,$querypic_serve);
                                          while ($row=mysqli_fetch_assoc($hasil)):
                                        ?>
                                        <option value='<?=$row['id_pic_serve'];?>'><?=$row['pic_serve']; ?>
                                        </option>
                                     <?php endwhile; ?>
                                  </select>
                                </div>
                                <div class="row">
                                  <div class="col mb-3">
                                    <label class="form-label">Avatar</label>
                                    <input type="file" class="form-control" name="gambar">
                                  </div>
                                </div>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                                  Tutup
                                </button>
                                <button type="submit" name="tambah-user" class="btn btn-primary">Tambah Data</button>
                              </div>
                              </form>
                            </div>
                          </div>
                        </div>

                    <!-- edit -->
                        <div class="modal fade" id="edit-user" tabindex="-1" aria-hidden="true">
                          <div class="modal-dialog" role="document">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel1">Edit Data</h5>
                                <button
                                  type="button"
                                  class="btn-close"
                                  data-bs-dismiss="modal"
                                  aria-label="Close"
                                ></button>
                              </div>
                                <div class="text-start">
                                    <div id="data_id_admin"></div>
                                </div>
                            </div>
                          </div>
                        </div>


    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="../assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../assets/vendor/libs/popper/popper.js"></script>
    <script src="../assets/vendor/js/bootstrap.js"></script>
    <script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="../assets/vendor/js/menu.js"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="../js/jquery-3.4.1.min.js"></script>
       <script type="text/javascript">
          function dataidadmin(a){
           $.ajax({
             type: 'POST',
             url: 'edit.php',
             data: {id_admin:a},
             success: function (response){
               $('#data_id_admin').html(response);
             }
           });
          }
       </script>
    <!-- Main JS -->
    <script src="../assets/js/main.js"></script>

    <!-- Page JS -->
    <?php 
        include '../includes/script.php';
     ?>
    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
  </body>
</html>
