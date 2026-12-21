<?php 
require_once '../../../functions/db.php';
session_start(); 

    $id = $_SESSION['id'];

     $query = "SELECT * FROM admin WHERE id_admin='$id'";
    $result = mysqli_query($koneksi,$query);
    $row = mysqli_fetch_assoc($result);

    $level = $_SESSION['level'];
    
    $queryadmin = "SELECT * FROM admin WHERE level ='level'";
    $resultadmin = mysqli_query($koneksi,$queryadmin);
    $rowadmin = mysqli_fetch_assoc($resultadmin); 

    if ($_SESSION["level"]=="User") {
      header("Location: ../../../404error.html");
      exit;
    }elseif ($_SESSION["level"]=="") {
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

    <title>Tambah Data Temuan</title>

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
    <style>
      #preview {
        width: 100px;
        height: 100px;
        object-fit: cover;
      }
    </style>
    <style>
    #videoPreview {
      width: 320px;
      height: 180px;
      object-fit: cover;
      background-color: #000;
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
              <div class="row">
                  <div class="col-xl-12">
                  <div class="card">
                    <h4 class="fw-bold ps-4 pt-5 text-center">Form Tambah Data Temuan CCTV</h4>
                    <div class="card-body">
                        <form action="../../../pages/insertdata.php" method="POST" enctype="multipart/form-data">
                          <div class="row ">
                            <div class="col-md">
                              <label class="form-label">Gambar Temuan CCTV</label>
                              <div class="row align-items-center g-3 mb-3">
                                <div class="col-auto">
                                  <img id="preview1" class="rounded" src="https://via.placeholder.com/100" width="150">
                                </div>
                                <div class="col">
                                  <label class="form-label">Upload Gambar</label>
                                  <input type="file" class="form-control mb-2 w-50" name="gambar" accept="image/*" id="fileInput1">
                                </div>
                              </div>

                              <label class="form-label">Detail Gambar Temuan CCTV</label>
                              <div class="row align-items-center g-3 mb-3">
                                <div class="col-auto">
                                  <img id="preview2" class="rounded" src="https://via.placeholder.com/100" width="150">
                                </div>
                                <div class="col">
                                  <label class="form-label">Upload Gambar</label>
                                  <input type="file" class="form-control mb-2 w-50" name="detail_gambar" accept="image/*" id="fileInput2">
                                </div>
                              </div>

                              <label class="form-label">Video Temuan CCTV</label>
                              <div class="row align-items-center g-3 mb-3">
                                <div class="col-auto">
                                  <video id="videoPreview" controls>
                                    <source id="videoSource" src="">
                                    Browser Anda tidak mendukung video.
                                  </video>
                                </div>
                                <div class="col">
                                  <label class="form-label">Upload Video</label>
                                  <input type="file" class="form-control mb-2 w-50" name="video" accept="video/*" id="videoInput">
                                </div>
                              </div>

                            </div>

                          </div>
                          <hr class="m-0 mb-3 mt-3" style="height: 1px; background-color: black; border: none;" />
                            <div class="row gy-3">
                              <div class="col-md">
                                <div class="mb-3 me-3">
                                  <label for="nameBasic" class="form-label">PIC</label>
                                  <select class="form-select" name="id_pic">
                                    <option value="">
                                      ~~ Pilih PIC ~~
                                    </option>
                                    <?php
                                    $querypic = "SELECT * FROM pic";
                                    $hasil = mysqli_query($koneksi, $querypic);
                                    while ($row = mysqli_fetch_assoc($hasil)) :
                                    ?>
                                      <option value='<?= $row['id_pic']; ?>'><?= $row['pic']; ?>
                                      </option>
                                    <?php endwhile; ?>
                                  </select>
                                </div>
                              </div>
                              <div class="col-md">
                                <div class="mb-3 me-3">
                                  <label for="html5-date-input" class="form-label">Tanggal</label>
                                  <input class="form-control" type="date" value="<?= date("Y-m-d"); ?>" name="tanggal" id="html5-date-input" />
                                </div>
                              </div>
                              <div class="col-md">
                                <div class="mb-3 me-3">
                                  <label for="html5-time-input" class="form-label">Waktu</label>
                                  <input class="form-control" type="time" name="waktu" value="" id="html5-time-input" />
                                </div>
                              </div>
                            </div>
                          <div class="row gy-3">
                            <div class="col-md">
                              <div class="mb-3 me-3">
                              <label for="nameBasic" class="form-label">Departemen</label>
                              <select class="form-select" name="id_departemen">
                                <option value="">
                                  ~~ Pilih Departemen ~~
                                </option>
                                <?php
                                $querydepartemen = "SELECT * FROM departemen";
                                $hasil = mysqli_query($koneksi, $querydepartemen);
                                while ($row = mysqli_fetch_assoc($hasil)) :
                                ?>
                                  <option value='<?= $row['id_departemen']; ?>'><?= $row['departemen']; ?>
                                  </option>
                                <?php endwhile; ?>
                              </select>
                            </div>
                            </div>
                            <div class="col-md">
                              <div class="mb-3">
                                <label for="nameBasic" class="form-label">Lokasi</label>
                                <input type="text" id="nameBasic" class="form-control" placeholder="Lokasi" name="lokasi" />
                              </div>  
                            </div>
                          </div>
                            <div class="mb-3">
                              <label for="nameBasic" class="form-label">Deskripsi</label>
                              <textarea class="form-control" rows="3" name="deskripsi"></textarea>
                            </div>
                            <div class="row gy-3"> 
                              <div class="col-md">
                                <div class="mb-3">
                                  <label for="nameBasic" class="form-label">Kategori Pelanggaran</label>
                                    <select class="form-select" name="id_pelanggaran">
                                      <option value="">
                                        ~~ Pilih Kategori ~~
                                      </option>
                                      <?php
                                      $querypelanggaran = "SELECT * FROM pelanggaran";
                                      $hasil = mysqli_query($koneksi, $querypelanggaran);
                                      while ($row = mysqli_fetch_assoc($hasil)) :
                                      ?>
                                        <option value='<?= $row['id_pelanggaran']; ?>'><?= $row['pelanggaran']; ?>
                                        </option>
                                      <?php endwhile; ?>
                                    </select>
                                </div>
                              </div>
                              <div class="col-md">
                                <div class="mb-3">
                                  <label for="nameBasic" class="form-label">Kategori 5M</label>
                                    <select class="form-select" name="m">
                                      <option value="">
                                        ~~ Pilih Kategori 5M ~~
                                      </option>
                                        <option class="form-control" value='Man'>Man</option>
                                        <option class="form-control" value='Machines'>Machines</option>
                                        <option class="form-control" value='Money'>Money</option>
                                        <option class="form-control" value='Method'>Method</option>
                                        <option class="form-control" value='Materials'>Materials</option>
                                    </select>    
                                </div>
                              </div>
                              <div class="col-md">
                                <div class="mb-3">
                                  <label for="nameBasic" class="form-label">Klasifikasi</label>
                                    <select class="form-select" name="klasifikasi">
                                      <option value="">
                                        ~~ Pilih Klasifikasi ~~
                                      </option>
                                        <option class="form-control" value='Notes'>Notes</option>
                                        <option class="form-control" value='Minor'>Minor</option>
                                        <option class="form-control" value='Major'>Major</option>
                                        <option class="form-control" value='Critical'>Critical</option>
                                    </select>
                                </div>
                              </div>
                            </div>

                            <div class="mb-3">
                              <label for="nameBasic" class="form-label">Nama Atasan</label>
                              <input type="text" id="nameBasic" class="form-control" placeholder="Nama Atasan" name="atasan" />
                            </div>

                            <hr class="m-0 mb-3 mt-4" style="height: 1px; background-color: black; border: none;" />

                          <div class="modal-footer">
                            <button type="reset" value="reset" class="btn btn-danger" data-bs-dismiss="modal" id="resetBtn">
                              Reset Semua
                            </button>
                            <button type="submit" name="tambah-temuan" class="btn btn-primary">Tambah Data</button>
                          </div>
                        </form>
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
    <script>
    const preview1 = document.getElementById('preview1');
    const preview2 = document.getElementById('preview2');
    const fileInput1 = document.getElementById('fileInput1');
    const fileInput2 = document.getElementById('fileInput2');
    const defaultSrc = "https://via.placeholder.com/100";

    fileInput1.addEventListener('change', () => {
      preview1.src = fileInput1.files[0] ? URL.createObjectURL(fileInput1.files[0]) : defaultSrc;
    });

    fileInput2.addEventListener('change', () => {
      preview2.src = fileInput2.files[0] ? URL.createObjectURL(fileInput2.files[0]) : defaultSrc;
    });

    document.getElementById('resetBtn').addEventListener('click', () => {
      fileInput1.value = '';
      fileInput2.value = '';
      preview1.src = defaultSrc;
      preview2.src = defaultSrc;
    });
  </script>
  <script>
    const videoInput = document.getElementById('videoInput');
    const videoPreview = document.getElementById('videoPreview');
    const videoSource = document.getElementById('videoSource');

    videoInput.addEventListener('change', function () {
      const file = this.files[0];
      if (file && file.type.startsWith('video/')) {
        const videoURL = URL.createObjectURL(file);
        videoSource.src = videoURL;
        videoPreview.load();  // penting untuk refresh <video>
      }
    });

    document.getElementById('resetBtn').addEventListener('click', function () {
      videoInput.value = '';
      videoSource.src = '';
      videoPreview.load(); // hapus preview
    });
  </script>

    <!-- Page JS -->
    <?php 
        include '../../../includes/script.php';
     ?>
    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
  </body>
</html>
