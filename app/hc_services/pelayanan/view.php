<?php
require_once '../../../functions/db.php';
session_start();

$id = $_SESSION['id'];
$level = $_SESSION['level'];
$id_pic_serve = $_SESSION['id_pic_serve'];
$query = "SELECT admin.*, pic_serve.* FROM admin LEFT JOIN pic_serve ON admin.id_pic_serve = pic_serve.id_pic_serve WHERE id_admin='$id'";
$result = mysqli_query($koneksi, $query);
$row = mysqli_fetch_assoc($result);

$querypelayanan = "SELECT * FROM pelayanan";
$resultpelayanan = mysqli_query($koneksi, $querypelayanan);
$rowpelayanan = mysqli_fetch_assoc($resultpelayanan);

if ($_SESSION["level"] == "User") {
  header("Location: ../../../404error.html");
  exit;
} elseif ($_SESSION["level"] == "") {
  header("Location: ../../../404error.html");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en" class="light-style" dir="ltr" data-theme="theme-default" data-assets-path="../../../assets/" data-template="vertical-menu-template-free">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <title>Data Pelayanan</title>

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
              <div class="card-header fw-semibold display-6">Data Pelayanan
                <div class="col-lg-12 mt-3">
                  <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-4 col-4">
                      <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#tambahpelayanan">
                        <i class="bx bx-plus me-1"></i>&nbsp;Add
                      </button>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-8 col-8">
                      <form action="" method="GET">
                        <div class="input-group input-group-merge">

                          <span class="input-group-text" id="basic-addon-search31">
                            <i class="bx bx-search"></i></span>

                          <input type="search" class="form-control" placeholder="Search..." aria-label="Search..." aria-describedby="basic-addon-search31" name="cari" />
                          <button class="btn btn-danger" type="submit" id="button-addon1"><i class="bx bx-search"></i></button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
              <div class="table-responsive text-nowrap">
                <table class="table table-hover table-sm">
                  <thead class="fw-semibold bg-danger">
                    <tr>
                      <th class="fw-bold text-center text-white">No</th>
                      <th class="fw-bold text-center text-white">Tanggal</th>
                      <th class="fw-bold text-center text-white">NIK</th>
                      <th class="fw-bold text-center text-white">Nama</th>
                      <th class="fw-bold text-center text-white">Departemen</th>
                      <th class="fw-bold text-center text-white">Keperluan</th>
                      <th class="fw-bold text-center text-white">Jam Mulai</th>
                      <th class="fw-bold text-center text-white">Pic</th>
                      <th class="fw-bold text-center text-white">Status</th>
                      <th class="fw-bold text-center text-white">Action</th>
                    </tr>
                  </thead>
                  <?php
                  if (isset($_GET['cari'])) {
                    $cari = $_GET['cari'];
                    $querycari = ("SELECT pelayanan.*, keperluan.*, karyawan.*, pic_serve.id_pic_serve, pic_serve.pic_serve FROM pelayanan LEFT JOIN pic_serve ON pelayanan.id_pic_serve = pic_serve.id_pic_serve LEFT JOIN keperluan ON pelayanan.id_keperluan = keperluan.id_keperluan LEFT JOIN karyawan ON pelayanan.nik = karyawan.nik WHERE pelayanan LIKE '%%$cari%%' ");
                  } elseif (isset($id_pic_serve) && ($level == "Admin")) {
                    $querycari = ("SELECT pelayanan.*, keperluan.*, karyawan.*, pic_serve.id_pic_serve, pic_serve.pic_serve FROM pelayanan LEFT JOIN pic_serve ON pelayanan.id_pic_serve = pic_serve.id_pic_serve LEFT JOIN keperluan ON pelayanan.id_keperluan = keperluan.id_keperluan LEFT JOIN karyawan ON pelayanan.nik = karyawan.nik WHERE pelayanan.id_pic_serve='$id_pic_serve' AND pelayanan.status='Open' ORDER BY jam ASC");
                  } elseif ($level == 'Super' or $level == 'Visitor') {
                    $querycari = ("SELECT pelayanan.*, keperluan.*, karyawan.*, pic_serve.id_pic_serve, pic_serve.pic_serve FROM pelayanan LEFT JOIN pic_serve ON pelayanan.id_pic_serve = pic_serve.id_pic_serve LEFT JOIN keperluan ON pelayanan.id_keperluan = keperluan.id_keperluan LEFT JOIN karyawan ON pelayanan.nik = karyawan.nik WHERE pelayanan.tanggal >= date_format(current_date(), '%Y-%m-01') AND pelayanan.status='Open' ORDER BY jam ASC");
                  }
                  $execari = mysqli_query($koneksi, $querycari);
                  $jumlahDataCari = mysqli_num_rows($execari);
                  ?>
                  <?php if ($jumlahDataCari == 0) : ?>
                    <td colspan="11">Data Kosong</td>
                  <?php else : ?>
                    <?php if (isset($_GET['cari'])) : ?>
                      <h5 class="ms-3 my-3">Hasil Pencarian: (<span class="fw-semibold text-danger"><?= $jumlahDataCari; ?></span>) Data</h5>
                    <?php else : ?>
                    <?php endif; ?>
                    <?php
                    $nomor = 1;
                    while ($row = mysqli_fetch_assoc($execari)) :
                    ?>
                      <tbody class="table-border-bottom-0">
                        <tr id="tr_<?= $row['id_pelayanan']; ?>">
                          <td class="text-center"><?= $nomor; ?></td>
                          <td class="text-center"><?= date("d-M-Y", strtotime($row['tanggal'])); ?></td>
                          <td class="text-center"><?= $row['nik']; ?></td>
                          <td class="text-center"><?= $row['nama']; ?></td>
                          <td class="text-center"><?= $row['departemen']; ?></td>
                          <td class="text-center"><?= $row['keperluan']; ?></td>
                          <td class="text-center"><?= date("H:i", strtotime($row['jam'])); ?></td>
                          <td class="text-center"><?= $row['pic_serve']; ?></td>
                          <?php if ($row['status'] == 'Open') { ?>
                            <td class="text-center"> <span class="badge rounded-pill bg-danger justify-content-center"><?= $row['status']; ?></span></td>
                          <?php } elseif ($row['status'] == 'Close') { ?>
                            <td class="text-center"> <span class="badge rounded-pill bg-success"><?= $row['status']; ?></span></td>
                          <?php } ?>
                          <td class="text-center align-items-center justify-content-center align-content-center align-self-center">
                            <div id="player" style="display: none;"></div>
                            <button class="btn btn-outline-info" type="button" name="tospeech" onclick="tospeech('<?= $row['id_pelayanan']; ?>')">
                              <span class="btn-inner--icon"><i class="bx bx-volume-full"></i></span>
                            </button>
                            <button class="btn btn-outline-success ms-2 align-items-center justify-content-center align-content-center align-self-center" type="button" data-bs-toggle="modal" data-bs-target="#edit-pelayanan" onclick="dataidpelayanan('<?= $row['id_pelayanan']; ?>')">
                              <span class="btn-inner--icon"><i class="bx bx-edit-alt"></i></span>
                            </button>
                            <button class="btn deletepelayanan btn-outline-danger ms-2" type="button" value="<?= $row['id_pelayanan']; ?>">
                              <span class="btn-inner--icon"><i class="bx bx-trash"></i></span>
                            </button>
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
  <div class="modal fade" id="tambahpelayanan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel1">Tambah Pelayanan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="../../../pages/insertdata.php" method="POST">
          <div class="modal-body">
            <div class="row">
              <div class="col mb-3">
                <label class="form-label">NIK</label>
                <input type="text" class="form-control" placeholder="Masukan NIK" autocomplete="off" id="live_search" name="nik">
                <div id="searchresult"></div>
              </div>
            </div>
            <div class="row">
              <div class="col mb-3">
                <select class="form-select" name="id_pic_serve" aria-label="Default select example" style="pointer-events: none;">
                  <option value="">~~ Pilih PIC ~~</option>
                  <?php
                  $querypic = "SELECT * FROM pic_serve";
                  $hasil = mysqli_query($koneksi, $querypic);
                  while ($rowpic_serve = mysqli_fetch_assoc($hasil)) :
                  ?>
                    <option value="<?= $rowpic_serve['id_pic_serve']; ?>" <?= ($rowpic_serve['id_pic_serve'] == $id_pic_serve) ? 'selected' : ''; ?>><?= $rowpic_serve['pic_serve']; ?>
                    </option>
                  <?php endwhile; ?>
                </select>
              </div>
            </div>
            <div class="row">
              <div class="col mb-3">
                <select class="form-select" name="id_keperluan" aria-label="Default select example">
                  <option value="">~~ Pilih Keperluan ~~</option>
                  <?php
                  $querykeperluan = "SELECT * FROM keperluan WHERE id_pic_serve = '$id_pic_serve'";
                  $hasil = mysqli_query($koneksi, $querykeperluan);
                  while ($row = mysqli_fetch_assoc($hasil)) :
                  ?>
                    <option value='<?= $row['id_keperluan']; ?>'><?= $row['keperluan']; ?>
                    </option>
                  <?php endwhile; ?>
                </select>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
              Close
            </button>
            <button type="submit" name="tambah-pelayanan" class="btn btn-primary">Tambah Data</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- edit -->
  <div class="modal fade" id="edit-pelayanan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel1">Edit Data</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="text-start">
          <div id="data_id_pelayanan"></div>
        </div>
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
  <script type="text/javascript">
    function dataidpelayanan(a) {
      $.ajax({
        type: 'POST',
        url: 'edit.php',
        data: {
          id_pelayanan: a
        },
        success: function(response) {
          $('#data_id_pelayanan').html(response);
        }
      });
    }
  </script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script type="text/javascript">
    $('.deletepelayanan').click(function(e) {
      e.preventDefault();
      var id_pelayanan = $(this).val();
      Swal.fire({
        title: 'Apa kamu yakin?',
        text: "Kamu tidak akan bisa mengembalikan ini!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Hapus data!'
      }).then((result) => {
        if (result.isConfirmed) {
          $.ajax({
            type: 'GET',
            url: 'hapusdata.php',
            data: {
              'deletepelayanan': true,
              'id_pelayanan': id_pelayanan,
            },
            success: function(response) {

            }
          });
          Swal.fire(
            'Deleted!',
            'Your file has been deleted.',
            'success'
          )
          $('#tr_' + id_pelayanan).hide(2000);
        }
      })
    });
  </script>
  <script type="text/javascript">
    function tospeech(a) {
      $.ajax({
        url: 'insertpanggil.php',
        type: 'get',
        data: {
          id_pelayanan: a
        },
        success: function(response) {}
      });
      Swal.fire(
        'Success',
        'Karyawan akan segera dipanggil!',
        'success'
      )
    }
  </script>
  <script type="text/javascript">
    function speech(a) {
      $.ajax({
        url: 'getspeech.php',
        type: 'get',
        data: {
          id_pelayanan: a
        },
        success: function(response) {
          $('#player').html(response);
        }
      });
    }
  </script>
  <script>
    <?php if ($_SESSION['id_daftar_pic_serve'] == $_SESSION['id_pic_serve']) :
      $id_daftar_pic_serve = $_SESSION['id_daftar_pic_serve'];
      $querypic = "SELECT * FROM pic_serve WHERE id_pic_serve = '$id_daftar_pic_serve'";
      $hasil = mysqli_query($koneksi, $querypic);
      $rowpic = mysqli_fetch_assoc($hasil); ?>
      if ("Notification" in window) {
        if ("Notification.permission === 'granted')") {
          notify();
        } else {
          Notification.requestPermission().then((res) => {
            if (res === 'granted') {
              notify();
            } else if (res === 'denied') {
              console.log("Notification access denied");
            } else if (res === 'default') {
              console.log("Notification permission not given");
            }
          })
        }
      } else {
        console.error("Notification not Supported");
      }

      function notify() {
        var phpVar = ' <?= $rowpic["pic_serve"]; ?>';
        var notif = "Hello";
        const notification = new Notification(notif + phpVar, {
          body: 'Ada pelayanan baru nih',
          icon: '../../../assets/img/backgrounds/logo-nabati.png',
          vibrate: [200, 100, 400],
        });

        notification.addEventListener('click', () => {
          window.open('http://localhost/hc_dashboard/app/pelayanan/view.php');
        });

        setTimeout(() => {
          notification.close();
        }, 200000)
      }
  </script>
  <?php unset($_SESSION['id_daftar_pic_serve']); ?>
<?php endif; ?>
<!-- Main JS -->
<script src="../../../assets/js/main.js"></script>
<!-- Page JS -->
<?php
include '../../../includes/script.php';
?>
<!-- Place this tag in your head or just before your close body tag. -->
<script async defer src="https://buttons.github.io/buttons.js"></script>
<script type="text/javascript">
  $(document).ready(function() {
    $("#live_search").keyup(function() {
      var input = $(this).val();
      //alert(input);
      if (input != "") {
        $.ajax({
          url: "../../../pages/livesearch.php",
          method: "POST",
          data: {
            input: input
          },

          success: function(data) {
            $("#searchresult").html(data);
            $("#searchresult").css("display", "block");
          }
        });
      } else {
        $("#searchresult").css("display", "none");
      }
    });
  });
</script>
<script type="text/javascript">
  $('input[name="id_pic_serve"]').on("click", function() {
    var nama = $('input[name="id_pic_serve"]:checked').val();
    $.ajax({
      url: "../../../pages/getkeperluan.php",
      method: "POST",
      data: {
        id_pic_serve: nama
      },
      success: function(data) {
        $("#resultkeperluan").html(data);
      }
    });
  });
</script>
</body>

</html>