<?php 
require_once '../../../functions/db.php';
session_start(); 

    $id = $_SESSION['id'];

    $query = "SELECT admin.*, departemen.* FROM admin LEFT JOIN departemen ON admin.id_departemen = departemen.id_departemen WHERE id_admin='$id'";
    $result = mysqli_query($koneksi,$query);
    $row = mysqli_fetch_assoc($result);
    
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
//Pagination
$jumlahDataPerhalaman =25;
$hasilJumlahData = mysqli_query($koneksi, "SELECT * FROM kamera");
$jumlahData = mysqli_num_rows($hasilJumlahData);
$jumlahHalaman = ceil($jumlahData / $jumlahDataPerhalaman);
$halamanAktif = (isset($_GET['Page'])) ? $_GET["Page"] : 1;
$awalData = ($jumlahDataPerhalaman * $halamanAktif ) - $jumlahDataPerhalaman;
$query = ("SELECT * FROM kamera LIMIT $awalData, $jumlahDataPerhalaman");
$exe = mysqli_query($koneksi, $query);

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

    <title>Data kamera</title>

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
    <style type="text/css">
      .tbl-fixed{
        overflow-x: scroll;
        overflow-y: scroll;
        height: fit-content;
        max-height: 70vh;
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
              <div class="card">
                <div class="card-header fw-semibold display-6">
                  <div class="col-lg-12">
                    <div class="row">
                      <div class="col-lg-6 col-md-6 col-sm-6">
                        <p class="fw-semibold display-6">Data List Kamera</p>
                      </div>
                      <!-- <div class="col-lg-6 col-md-6 col-sm-6 text-end">
                        <?php if(isset($_GET['cari'])): ?>
                        <?php else: ?>
                          <a href="../../../laporan/cetakkamera.php" target="_blank" class="btn btn-success mb-1"><i class="bx bx-printer"></i> <span class="d-none d-sm-inline">&nbsp;Print</span></a>
                        <?php endif; ?>
                    </div> -->
                    </div>
                  </div>
                  <div class="col-lg-12 mt-3">
                    <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-4 col-4">
                      <button
                      type="button"
                      class="btn btn-danger"
                      data-bs-toggle="modal"
                      data-bs-target="#tambahkamera"
                      >
                      <i class="bx bx-plus"></i><span class="d-none d-sm-inline">&nbsp;Add</span>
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
                <div class="table-responsive tbl-fixed text-nowrap" id="storage">
                  <table class="table table-sm table-hover">
                    <thead class="fw-semibold bg-danger" style="position: sticky; top:0">
                      <tr>
                        <th class="text-white">No</th>
                        <th class="text-white">Server</th>
                        <th class="text-white">Kamera</th>
                        <th class="text-white">Resolusi Kamera</th>
                        <th class="text-white">Merk Kamera</th>
                        <th class="text-white">Night Vision</th>
                        <th class="text-white">Monitor</th>
                        <th class="text-white">No. Kamera</th>
                        <th class="text-white">Area</th>
                        <th class="text-white">Sub Area</th>
                        <th class="text-white">Ip Number</th>
                        <th class="text-white">Action</th>
                      </tr>
                    </thead>
                        <?php 
                          if(isset($_GET['cari'])) {
                            $cari = $_GET['cari'];
                            $querycari = ("SELECT * FROM kamera WHERE kamera LIKE '%%$cari%%' ");
                          }else{
                            $querycari = ("SELECT * FROM kamera LIMIT $awalData, $jumlahDataPerhalaman");
                          }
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
                              $nomor=$awalData +1;
                              while ($row = mysqli_fetch_assoc($execari)):
                            ?>
                    <tbody class="table-border-bottom-0">
                      <tr id="tr_<?= $row['id_kamera']; ?>">
                        <td><?=$nomor; ?></td>
                        <td><?= $row['id_dvr']; ?></td>
                        <td><?= $row['kamera']; ?></td>
                        <td><?= $row['resolusi']; ?></td>
                        <td><?= $row['merk']; ?></td>
                        <td><?= $row['nightvision']; ?></td>
                        <td><?= $row['monitor']; ?></td>
                        <td><?= $row['no']; ?></td>
                        <td><?= $row['area']; ?></td>
                        <td><?= $row['sub_area']; ?></td>
                        <td><?= $row['ip']; ?></td>
                        <td>
                            <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                              <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a href="" class="dropdown-item btn btn-outline-warning"data-bs-toggle="modal" data-bs-target="#edit-kamera" onclick="dataidkamera('<?= $row['id_kamera'];?>')"><i class="bx bx-edit-alt me-1"></i>Edit</a>

                                <button type="button" class="dropdown-item deletekamera btn btn-outline-danger" value="<?= $row['id_kamera']; ?>"><i class="bx bx-trash me-1"></i>Delete</button>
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
                        <?php if(isset($_GET['cari'])) : ?>
                          <?php else : ?>
                          <nav aria-label="Page navigation">
                          <ul class="pagination justify-content-end me-4 mt-3">
                            <li class="page-item prev">
                              <?php if($halamanAktif > 1 ) : ?>
                              <a class="page-link" href="?Page=<?=$halamanAktif - 1; ?>"
                                ><i class="tf-icon bx bx-chevron-left"></i
                              ></a>
                              <?php endif; ?>
                            </li>
                            
                            <?php for ($i=1; $i <= $jumlahHalaman; $i++) : ?>
                                <?php if($i == $halamanAktif) : ?>
                                <li class="page-item active">
                                  <a class="page-link" href="?Page=<?=$i; ?>"><?=$i; ?></a>
                                </li>
                                <?php else: ?>
                                <li class="page-item">
                                  <a class="page-link" href="?Page=<?=$i; ?>"><?=$i; ?></a>
                                </li>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <li class="page-item next">
                              <?php if($halamanAktif < $jumlahHalaman ) : ?>
                              <a class="page-link" href="?Page=<?=$halamanAktif + 1; ?>"
                                ><i class="tf-icon bx bx-chevron-right"></i
                              ></a>
                              <?php endif; ?>
                            </li>
                          </ul>
                        </nav>
                        <?php endif; ?>
                        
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
    <div class="modal fade" id="tambahkamera" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel1">Tambah List Kamera</h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <form action="../../../pages/insertdata.php" method="POST">
          <div class="modal-body">
          <div class="row">
            <div class="col mb-3">
                <select class="form-select" name="id_dvr">
                  <option value="">~~ Pilih DVR ~~</option>
                    <?php 
                      $querydvr="SELECT * FROM dvr";
                      $hasil = mysqli_query($koneksi,$querydvr);
                      while ($row=mysqli_fetch_assoc($hasil)):
                    ?>
                    <option value='<?=$row['id_dvr'];?>'><?=$row['dvr']; ?>
                    </option>
                  <?php endwhile; ?>
                </select>
              </div>
            </div>
            <div class="row">
              <div class="col mb-3">
                <label class="form-label">Nama Kamera</label>
                <input type="text" class="form-control" placeholder="" name="kamera" />
              </div>
            </div>
            <div class="row">
              <div class="col mb-3">
                <label class="form-label">Resolusi Kamera</label>
                <input type="text" class="form-control" placeholder="" name="resolusi" />
              </div>
            </div>
            <div class="row">
              <div class="col mb-3">
                <label class="form-label">Merk Kamera</label>
                <input type="text" class="form-control" placeholder="" name="merk" />
              </div>
            </div>
            <div class="row">
              <div class="col mb-3">
                <label class="form-label">Night Vision</label>
                <input type="text" class="form-control" placeholder="" name="nightvision" />
              </div>
            </div>
            <div class="row">
              <div class="col mb-3">
                <label class="form-label">Monitor</label>
                <input type="text" class="form-control" placeholder="" name="monitor" />
              </div>
            </div>
            <div class="row">
              <div class="col mb-3">
                <label class="form-label">No. Kamera</label>
                <input type="text" class="form-control" placeholder="" name="no" />
              </div>
            </div>
            <div class="row">
              <div class="col mb-3">
                <label class="form-label">Area</label>
                <input type="text" class="form-control" placeholder="" name="area" />
              </div>
            </div>
            <div class="row">
              <div class="col mb-3">
                <label class="form-label">Sub Area</label>
                <input type="text" class="form-control" placeholder="" name="sub" />
              </div>
            </div>
            <div class="row">
              <div class="col mb-3">
                <label class="form-label">Ip Number</label>
                <input type="text" class="form-control" placeholder="" name="ip" />
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
              Close
            </button>
            <button type="submit" name="tambah-kamera" class="btn btn-primary">Tambah</button>
          </div>
          </form>
        </div>
      </div>
    </div>

<!-- edit -->
    <div class="modal fade" id="edit-kamera" tabindex="-1" aria-hidden="true">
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
                <div id="data_id_kamera"></div>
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
          function dataidkamera(a){
           $.ajax({
             type: 'POST',
             url: 'edit.php',
             data: {id_kamera:a},
             success: function (response){
               $('#data_id_kamera').html(response);
             }
           });
          }
       </script>
       <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
       <script type="text/javascript">
        $('.deletekamera').click(function(e){
          e.preventDefault();
          var id_kamera = $(this).val();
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
                'deletekamera': true,
                'id_kamera':id_kamera,
               },
               success: function (response){

               }
             });
          Swal.fire(
            'Deleted!',
            'Your file has been deleted.',
            'success'
          )
          $('#tr_'+id_kamera).hide(2000);
        }
      })
        });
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
