<?php 
require_once '../../../functions/db.php';
session_start(); 

    $id = $_SESSION['id'];
    $level = $_SESSION['level'];
    $id_pic_serve = $_SESSION['id_pic_serve'];

    $query = "SELECT admin.*, pic_serve.* FROM admin LEFT JOIN pic_serve ON admin.id_pic_serve = pic_serve.id_pic_serve WHERE id_admin='$id'";
    $result = mysqli_query($koneksi,$query);
    $row = mysqli_fetch_assoc($result);

    $querykeperluan = "SELECT * FROM keperluan";
    $resultkeperluan = mysqli_query($koneksi,$querykeperluan);
    $rowkeperluan = mysqli_fetch_assoc($resultkeperluan);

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

    <title>Data Kategori Keperluan</title>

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

    <style type="text/css">
      .tbl-fixed{
        overflow-x: scroll;
        overflow-y: scroll;
        height: fit-content;
        max-height: 100vh;
        margin-top: 40px;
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
                <div class="card-header fw-semibold display-6">Data Kategori Keperluan
                  <div class="col-lg-12 mt-3">
                    <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-4 col-4">
                      <button
                      type="button"
                      class="btn btn-danger"
                      data-bs-toggle="modal"
                      data-bs-target="#tambahkeperluan"
                      >
                      <i class="bx bx-plus me-1"></i>&nbsp;Add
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
                <div class="tbl-fixed table-responsive text-nowrap">
                  <table class="table table-hover">
                    <thead class="fw-semibold">
                      <tr>
                        <th class="fw-bold text-white bg-danger">No</th>
                        <th class="fw-bold text-white bg-danger">Keperluan</th>
                        <th class="fw-bold text-white bg-danger">PIC</th>
                        <th class="fw-bold text-white bg-danger" style="z-index: 1">Actions</th>
                      </tr>
                    </thead>
                    <?php
                        if($level=="Super" OR $level=="Visitor"){ 
                        $query = "SELECT keperluan.*, pic_serve.* FROM keperluan LEFT JOIN pic_serve ON keperluan.id_pic_serve = pic_serve.id_pic_serve ORDER BY pic_serve ASC";
                        }elseif($level == "Admin" ){
                        $query = "SELECT keperluan.*, pic_serve.* FROM keperluan LEFT JOIN pic_serve ON keperluan.id_pic_serve = pic_serve.id_pic_serve WHERE pic_serve.id_pic_serve='$id_pic_serve'";
                        }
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
                      <tr id="tr_<?= $row['id_keperluan']; ?>">
                        <td><?=$nomor; ?></td>
                        <td><?= $row['keperluan']; ?></td>
                        <td><?= $row['pic_serve']; ?></td>
                        <td>
                          <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                              <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a href="" class="dropdown-item btn btn-outline-warning "data-bs-toggle="modal" data-bs-target="#edit-keperluan" onclick="dataidkeperluan('<?= $row['id_keperluan'];?>')"><i class="bx bx-edit-alt me-1"></i>Edit</a>
                                <button type="button" class="dropdown-item deletekeperluan btn btn-outline-danger" value="<?= $row['id_keperluan']; ?>"><i class="bx bx-trash me-1"></i>Delete</button>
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
    <div class="modal fade" id="tambahkeperluan" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel1">Tambah Kategori</h5>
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
                <label class="form-label">Kategori Keperluan</label>
                <input type="text" class="form-control" name="keperluan" placeholder="Kategori Keperluan Pelayanan">
              </div>
            </div>
            <div class="row">
              <div class="col mb-3">
                <label for="nameBasic" class="form-label">Nama PIC Serve</label>
                <select class="form-select" name="id_pic_serve" aria-label="Default select example" style="pointer-events: none;">
                <option value="">~~ Pilih PIC ~~</option>
                  <?php 
                      $querypic="SELECT * FROM pic_serve";
                      $hasil = mysqli_query($koneksi,$querypic);
                      while ($rowpic_serve=mysqli_fetch_assoc($hasil)):
                    ?>
                    <option value="<?= $rowpic_serve['id_pic_serve']; ?>"<?= ($rowpic_serve['id_pic_serve'] == $id_pic_serve) ? 'selected' : '' ;?> ><?= $rowpic_serve['pic_serve']; ?>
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
            <button type="submit" name="tambah-keperluan" class="btn btn-primary">Save changes</button>
          </div>
          </form>
        </div>
      </div>
    </div>

<!-- edit -->
    <div class="modal fade" id="edit-keperluan" tabindex="-1" aria-hidden="true">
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
                <div id="data_id_keperluan"></div>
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
       <script type="text/javascript">
          function dataidkeperluan(a){
           $.ajax({
             type: 'POST',
             url: 'edit.php',
             data: {id_keperluan:a},
             success: function (response){
               $('#data_id_keperluan').html(response);
             }
           });
          }
       </script>
       <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
       <script type="text/javascript">
       	$('.deletekeperluan').click(function(e){
       		e.preventDefault();
       		var id_keperluan = $(this).val();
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
	             	'deletekeperluan': true,
	             	'id_keperluan':id_keperluan,
	             },
	             success: function (response){

	             }
	           });
			    Swal.fire(
			      'Deleted!',
			      'Your file has been deleted.',
			      'success'
			    )
			    $('#tr_'+id_keperluan).hide(2000);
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
