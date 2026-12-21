<?php 
require_once '../../../functions/db.php';
session_start(); 

    $id = $_SESSION['id'];

    $query = "SELECT * FROM admin WHERE id_admin='$id'";
    $result = mysqli_query($koneksi,$query);
    $row = mysqli_fetch_assoc($result);

    if ($_SESSION["level"]=="") {
      header("Location: ../404error.html");
      exit;
    }

    $id_temuan = $_GET['id_temuan'];
    $level = $_SESSION['level'];

    $query = "SELECT temuan.*, pic.*, departemen.*, pelanggaran.*, pic_feedback.* FROM temuan LEFT JOIN pic ON temuan.id_pic = pic.id_pic LEFT JOIN departemen ON temuan.id_departemen = departemen.id_departemen LEFT JOIN pelanggaran ON temuan.id_pelanggaran = pelanggaran.id_pelanggaran LEFT JOIN pic_feedback ON temuan.id_pic_feedback = pic_feedback.id_pic_feedback WHERE id_temuan='$id_temuan'";
    $result = mysqli_query($koneksi,$query);
    $rowtemuan = mysqli_fetch_assoc($result);

    $id_pic = $rowtemuan['id_pic'];
    $id_departemen = $rowtemuan['id_departemen'];
    $id_pelanggaran = $rowtemuan['id_pelanggaran'];
    $id_pic_feedback = $rowtemuan['id_pic_feedback'];
    
    $queryadmin = "SELECT * FROM admin WHERE level ='level'";
    $resultadmin = mysqli_query($koneksi,$queryadmin);
    $rowadmin = mysqli_fetch_assoc($resultadmin); 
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

    <title>Feedback Temuan CCTV</title>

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
                    <h4 class="fw-bold ps-4 pt-5 text-center">Form Feedback Temuan CCTV</h4>
                    <div class="card-body">
                      <form action="../../../controllers/con_edit_data.php" method="POST" enctype="multipart/form-data">
                        <div class="row ">
                          <input type="hidden" name="id_temuan" class="form-control" value="<?= $rowtemuan['id_temuan']; ?>">
                          <input type="hidden" name="gambarlama" value="<?= $rowtemuan['gambar']; ?>">
                          <input type="hidden" name="detail_gambarlama" value="<?= $rowtemuan['detail_gambar']; ?>">
                          <input type="hidden" name="gambarlama_penyelesaian" value="<?= $rowtemuan['gambar_penyelesaian']; ?>">
                          <input type="hidden" name="video_lama" value="<?= $rowtemuan['video']; ?>">
                            <div class="col-md">
                              <label class="form-label">Gambar Temuan CCTV</label>
                              <div class="row align-items-center g-3 mb-3">
                                <div class="col-auto">
                                  <img id="preview1" class="rounded" src="../../../assets/img_temuan/<?= $rowtemuan['gambar']; ?>" width="150">
                                </div>
                                <div class="col">
                                  <label class="form-label">Update Gambar (Optional)</label>
                                  <input type="file" class="form-control mb-2 w-50" name="gambar" accept="image/*" id="fileInput1">
                                  
                                </div>
                              </div>
                                <label class="form-label">Detail Gambar Temuan CCTV</label>
                                <div class="row align-items-center g-3 mb-3">
                                <!-- Kolom Gambar Preview -->
                                <div class="col-auto">
                                  <img id="preview2" class="rounded" src="../../../assets/img_temuan/<?= $rowtemuan['detail_gambar']; ?>" width="150">
                                </div>
                                <div class="col">
                                  <label class="form-label">Update Detail Gambar (Optional)</label>
                                  <input type="file" class="form-control mb-2 w-50" name="detail_gambar" accept="image/*" id="fileInput2">
                                  
                                </div>
                              </div>

                              <label class="form-label">Detail Video Temuan CCTV</label>
                                <div class="row align-items-center g-3 mb-3">
                                <!-- Kolom Video Preview -->
                                <div class="col-auto">
                                  <video id="videoPreview" controls>
                                    <source id="videoSource" src="../../../assets/videos/<?= $rowtemuan['video']; ?>">
                                    Browser Anda tidak mendukung video.
                                  </video>
                                </div>
                                <div class="col">
                                  <label class="form-label">Update Video (Optional)</label>
                                  <input type="file" class="form-control mb-2 w-50" name="video" id="videoInput" accept="video/*">
                                </div>

                                <!-- <div class="col-auto">
                                  <?php if ($rowtemuan['video'] == null) { ?>
                                    <p class="text-danger">Video not found</p>

                                  <?php } elseif ($rowtemuan['video']) { ?>
                                    <button type="button" class="btn btn-lg" data-bs-toggle="modal" data-bs-target="#video" onclick="dataidvideo('<?= $rowtemuan['id_temuan']; ?>')">
                                      <i class="bx bx-play-circle text-success"></i>
                                      <p class="text-success m-0">Play Video</p>
                                    </button>
                                  <?php } ?>

                                </div>
                                <div class="col">
                                  <label class="form-label">Update Video (Optional)</label>
                                  <input type="file" class="form-control mb-2 w-50" name="video" accept="video/*">
                                  
                                </div> -->
                              </div>` 
                            </div>
                          </div>
                          <hr class="m-0 mb-3 mt-3" style="height: 1px; background-color: black; border: none;"/>
                          <div class="row col-md">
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
                                    while ($rowpic = mysqli_fetch_assoc($hasil)) :
                                    ?>
                                      <option value="<?= $rowpic['id_pic']; ?>" <?= ($rowpic['id_pic'] == $id_pic) ? 'selected' : ''; ?>><?= $rowpic['pic']; ?>
                                      </option>
                                    <?php endwhile; ?>
                                  </select>
                                </div>
                              </div>
                              <div class="col-md">
                                <div class="mb-3 me-3">
                                  <label for="html5-date-input" class="form-label">Tanggal</label>
                                  <input class="form-control" type="date" value="<?= $rowtemuan['tanggal']; ?>" name="tanggal" id="html5-date-input" />
                                </div>
                              </div>
                              <div class="col-md">
                                <div class="mb-3 me-3">
                                  <label for="html5-time-input" class="form-label">Waktu</label>
                                  <input class="form-control" type="time" name="waktu" value="<?= date("H:i", strtotime($rowtemuan['waktu'])); ?>" id="html5-date-input" />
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
                              while ($rowdepartemen = mysqli_fetch_assoc($hasil)) :
                              ?>
                                <option value="<?= $rowdepartemen['id_departemen']; ?>" <?= ($rowdepartemen['id_departemen'] == $id_departemen) ? 'selected' : ''; ?>><?= $rowdepartemen['departemen']; ?>
                                </option>
                              <?php endwhile; ?>
                            </select>
                            </div>
                            </div>
                            <div class="col-md">
                              <div class="mb-3">
                                <label for="nameBasic" class="form-label">Lokasi</label>
                                <input type="text" id="nameBasic" class="form-control" placeholder="Lokasi" value="<?= $rowtemuan['lokasi']; ?>" name="lokasi" />
                              </div>  
                            </div>
                          </div>
                            <div class="mb-3">
                              <label for="nameBasic" class="form-label">Deskripsi</label>
                              <textarea class="form-control" rows="3" cols="40" name="deskripsi"><?php echo htmlspecialchars($rowtemuan['deskripsi']); ?></textarea>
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
                                      while ($rowpelanggaran = mysqli_fetch_assoc($hasil)) :
                                      ?>
                                        <option value="<?= $rowpelanggaran['id_pelanggaran']; ?>" <?= ($rowpelanggaran['id_pelanggaran'] == $id_pelanggaran) ? 'selected' : ''; ?>><?= $rowpelanggaran['pelanggaran']; ?>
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
                                        ~~ Pilih Status ~~
                                      </option>
                                      <option class="form-control" value="Man" <?= ($rowtemuan['5m'] == 'Man') ? 'selected' : ''; ?>>Man</option>
                                      <option class="form-control" value="Machines" <?= ($rowtemuan['5m'] == 'Machines') ? 'selected' : ''; ?>>Machines
                                      </option><option class="form-control" value="Money" <?= ($rowtemuan['5m'] == 'Money') ? 'selected' : ''; ?>>Money
                                      </option><option class="form-control" value="Method" <?= ($rowtemuan['5m'] == 'Method') ? 'selected' : ''; ?>>Method
                                      </option><option class="form-control" value="Materials" <?= ($rowtemuan['5m'] == 'Materials') ? 'selected' : ''; ?>>Materials
                                      </option>
                                    </select>   
                                </div>
                              </div>
                              <div class="col-md">
                                <div class="mb-3">
                                  <label for="nameBasic" class="form-label">Klasifikasi</label>
                                    <select class="form-select" name="klasifikasi">
                                      <option value="">
                                        ~~ Pilih Status ~~
                                      </option>
                                      <option class="form-control" value="Notes" <?= ($rowtemuan['klasifikasi'] == 'Notes') ? 'selected' : ''; ?>>Notes</option>
                                      <option class="form-control" value="Minor" <?= ($rowtemuan['klasifikasi'] == 'Minor') ? 'selected' : ''; ?>>Minor
                                      </option><option class="form-control" value="Major" <?= ($rowtemuan['klasifikasi'] == 'Major') ? 'selected' : ''; ?>>Major
                                      </option><option class="form-control" value="Critical" <?= ($rowtemuan['klasifikasi'] == 'Critical') ? 'selected' : ''; ?>>Critical
                                      </option>
                                    </select>
                                </div>
                              </div>
                            </div>
                            <hr class="m-0 mb-3 mt-3" style="height: 1px; background-color: black; border: none;"/>
                            <div class="row ">
                              
                            </div>
                            <div class="mb-3">
                              <label for="nameBasic" class="form-label">Nama Atasan</label>
                              <input type="text" id="nameBasic" class="form-control" placeholder="Nama Atasan" value="<?= $rowtemuan['atasan']; ?>" name="atasan" />
                            </div>

                            <div class="row gy-3"> 
                              <div class="col-md">
                                <div class="mb-6">
                                  <label for="nameBasic" class="form-label">PICA</label>
                                  <textarea name="pica" rows="3" class="form-control" placeholder="Isi PICA"><?= htmlspecialchars($rowtemuan['pica']); ?></textarea><br>
                                </div>
                              </div>
                              <div class="col-md">
                                <div class="mb-6">
                                  <label for="nameBasic" class="form-label">PIPA</label>
                                  <textarea name="pipa" rows="3" class="form-control" placeholder="Isi PIPA"><?= htmlspecialchars($rowtemuan['pipa']); ?></textarea><br>
                                </div>
                              </div>
                            </div>

                            <div class="row align-items-center g-3 mb-3">
                              <div class="col">
                                <img id="preview3" class="rounded mb-1" src="../../../assets/img_temuan/<?= $rowtemuan['gambar_penyelesaian']; ?>" width="150">
                                <label class="form-label">Gambar Penyelesaian Feedback</label>
                                <input type="file" class="form-control mb-2" name="gambar_penyelesaian" accept="image/*" id="fileInput3">
                              </div>
                              <div class="col-md">
                                <div class="mb-3">
                                  <label for="html5-date-input" class="form-label">Tanggal Pengisian Feedback</label>
                                  <input class="form-control" type="date" value="<?= $rowtemuan['due_date']; ?>" name="due_date" id="html5-date-input" />
                                </div>
                              </div>
                            </div>

                            <div class="row gy-3"> 
                              <div class="col-md">
                                <div class="mb-3">
                                  <label for="nameBasic" class="form-label">NIK</label>
                                  <input type="text" id="nameBasic" class="form-control" placeholder="Nomor Induk Karyawan" name="no_nik" value="<?= $rowtemuan['no_nik']; ?>" />
                                </div>
                              </div>
                              <div class="col-md">
                                <div class="mb-3">
                                  <label for="nameBasic" class="form-label">Karyawan</label>
                                  <input type="text" id="nameBasic" class="form-control" value="<?= $rowtemuan['nama_karyawan']; ?>" placeholder="Nama Karyawan" name="nama_karyawan" />
                                </div>
                              </div>
                            </div>

                            <div class="row gy-3"> 
                              <div class="col-md">
                                <div class="mb-3">
                                  <label for="nameBasic" class="form-label">Status</label>
                                    <select class="form-select " name="status">
                                      <option value="">
                                        ~~ Pilih Status ~~
                                      </option>
                                      <option class="form-control text-danger" value="Open" <?= ($rowtemuan['status'] == 'Open') ? 'selected' : ''; ?>>Open</option>
                                      <option class="form-control text-success" value="Close" <?= ($rowtemuan['status'] == 'Close') ? 'selected' : ''; ?>>Close
                                      </option>
                                    </select>
                                </div>
                              </div>
                              <div class="col-md">
                                <div class="mb-3">
                                  <label for="nameBasic" class="form-label">PIC Feedback</label>
                                    <select class="form-select" name="id_pic_feedback">
                                      <option value="">
                                        ~~ Pilih PIC Feedback ~~
                                      </option>
                                      <?php
                                      $querypic_feedback = "SELECT * FROM pic_feedback";
                                      $hasil = mysqli_query($koneksi, $querypic_feedback);
                                      while ($rowpic_feedback = mysqli_fetch_assoc($hasil)) :
                                      ?>
                                        <option value="<?= $rowpic_feedback['id_pic_feedback']; ?>" <?= ($rowpic_feedback['id_pic_feedback'] == $id_pic_feedback) ? 'selected' : ''; ?>><?= $rowpic_feedback['pic_feedback']; ?>
                                        </option>
                                      <?php endwhile; ?>
                                    </select>
                                </div>
                              </div>
                              <div class="col-md">
                                <div class="mb-3">
                                  <label for="nameBasic" class="form-label">Keterangan Feedback</label>
                                  <input type="text" id="nameBasic" class="form-control" placeholder="Keterangan" value="<?= $rowtemuan['keterangan_feedback']; ?>" name="keterangan_feedback" />
                                </div>
                              </div>
                            </div>
                            <hr class="m-0 mb-3 mt-4" style="height: 1px; background-color: black; border: none;"/>

                        <div class="modal-footer">
                          <button type="reset" class="btn btn-danger" id="resetBtn">Reset Semua</button>
                          <button type="submit" name="edit-temuan" class="btn btn-primary">Update Data</button>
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

    <!-- video -->
    <div class="modal fade" id="video" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel1">Video</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="text-start">
            <div id="data_id_video"></div>
          </div>
        </div>
      </div>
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
    <script>
      const videoInput = document.getElementById('videoInput');
      const videoPreview = document.getElementById('videoPreview');
      const videoSource = document.getElementById('videoSource');

      // Ambil default src dari elemen (dari server)
      const defaultSrc = videoSource.src;

      videoInput.addEventListener('change', function () {
        const file = this.files[0];
        if (file && file.type.startsWith('video/')) {
          const videoURL = URL.createObjectURL(file);
          videoSource.src = videoURL;
          videoPreview.load(); // refresh preview
        }
      });

      document.getElementById('resetBtn').addEventListener('click', function () {
        videoInput.value = '';
        videoSource.src = defaultSrc; // Kembalikan ke video dari DB
        videoPreview.load();
      });
    </script>
    <script>
    const preview1 = document.getElementById('preview1');
    const preview2 = document.getElementById('preview2');
    const preview3 = document.getElementById('preview3');
    const fileInput1 = document.getElementById('fileInput1');
    const fileInput2 = document.getElementById('fileInput2');
    const fileInput3 = document.getElementById('fileInput3');

    // Ambil nilai default dari atribut src
    const defaultSrc1 = preview1.src;
    const defaultSrc2 = preview2.src;
    const defaultSrc3 = preview3.src;

    fileInput1.addEventListener('change', () => {
      preview1.src = fileInput1.files[0] ? URL.createObjectURL(fileInput1.files[0]) : defaultSrc1;
    });

    fileInput2.addEventListener('change', () => {
      preview2.src = fileInput2.files[0] ? URL.createObjectURL(fileInput2.files[0]) : defaultSrc2;
    });

    fileInput3.addEventListener('change', () => {
      preview3.src = fileInput3.files[0] ? URL.createObjectURL(fileInput3.files[0]) : defaultSrc3;
    });

    document.getElementById('resetBtn').addEventListener('click', () => {
      fileInput1.value = '';
      fileInput2.value = '';
      fileInput3.value = '';
      preview1.src = defaultSrc1;
      preview2.src = defaultSrc2;
      preview3.src = defaultSrc3;
    });
  </script>
  <script type="text/javascript">
    function dataidvideo(a) {
      $.ajax({
        type: 'POST',
        url: 'video.php',
        data: {
          id_temuan: a
        },
        success: function(response) {
          $('#data_id_video').html(response);
        }
      });
    }
  </script>
  <!-- Main JS -->
  <script src="../../../assets/js/main.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
  <script>
    $(document).ready(function() {
      $('.materialboxed').materialbox();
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
