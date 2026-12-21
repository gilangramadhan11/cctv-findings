<?php 
require_once '../../../functions/db.php';
session_start(); 

    $id = $_SESSION['id'];

    $query = "SELECT admin.*, departemen.* FROM admin LEFT JOIN departemen ON admin.id_departemen = departemen.id_departemen WHERE id_admin='$id'";
    $result = mysqli_query($koneksi,$query);
    $row = mysqli_fetch_assoc($result);

    $querypic_serve = "SELECT * FROM pic_serve";
    $resultpic_serve = mysqli_query($koneksi,$querypic_serve);
    $rowpic_serve = mysqli_fetch_assoc($resultpic_serve);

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

    <title>Data Kategori</title>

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
                <div class="card-header fw-semibold display-6">Data PIC Serve
                  <div class="col-lg-12 mt-3">
                    <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-4 col-4">
                      <button
                      type="button"
                      class="btn btn-danger"
                      data-bs-toggle="modal"
                      data-bs-target="#tambahpic_serve"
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
                <div class="table-responsive text-nowrap">
                  <table class="table table-hover">
                    <thead class="fw-semibold bg-danger">
                      <tr>
                        <th class="fw-bold text-white">No</th>
                        <th class="fw-bold text-white">Nama PIC</th>
                        <th class="fw-bold text-white">Gambar</th>
                        <th class="fw-bold text-white">Actions</th>
                      </tr>
                    </thead>
                    <?php 
                        $query = "SELECT * FROM pic_serve";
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
                      <tr id="tr_<?= $row['id_pic_serve']; ?>">
                        <td><?=$nomor; ?></td>
                        <td><?= $row['pic_serve']; ?></td>
                        <td><img class="rounded" src="../../../assets/img_temuan/<?= $row['gambar']; ?>" style="height: 75px; width: 75px"></td>
                        <td>
                          <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                              <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a href="" class="dropdown-item btn btn-outline-warning "data-bs-toggle="modal" data-bs-target="#edit-pic_serve" onclick="dataidpic_serve('<?= $row['id_pic_serve'];?>')"><i class="bx bx-edit-alt me-1"></i>Edit</a>
                                <button type="button" class="dropdown-item deletepic_serve btn btn-outline-danger" value="<?= $row['id_pic_serve']; ?>"><i class="bx bx-trash me-1"></i>Delete</button>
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
    <div class="modal fade" id="tambahpic_serve" tabindex="-1" aria-hidden="true">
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
                <label class="form-label">NIK</label>
                <input type="number" class="form-control" name="nik">
              </div>
            </div>
            <div class="row">
              <div class="col mb-3">
                <label for="nameBasic" class="form-label">Nama PIC Serve</label>
                <input type="text" class="form-control" name="pic_serve">
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
              Close
            </button>
            <button type="submit" name="tambah-pic_serve" class="btn btn-primary">Save changes</button>
          </div>
          </form>
        </div>
      </div>
    </div>

<!-- edit -->
    <div class="modal fade" id="edit-pic_serve" tabindex="-1" aria-hidden="true">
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
                <div id="data_id_pic_serve"></div>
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
          function dataidpic_serve(a){
           $.ajax({
             type: 'POST',
             url: 'edit.php',
             data: {id_pic_serve:a},
             success: function (response){
               $('#data_id_pic_serve').html(response);
             }
           });
          }
       </script>
       <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
       <script type="text/javascript">
       	$('.deletepic_serve').click(function(e){
       		e.preventDefault();
       		var id_pic_serve = $(this).val();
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
	             	'deletepic_serve': true,
	             	'id_pic_serve':id_pic_serve,
	             },
	             success: function (response){

	             }
	           });
			    Swal.fire(
			      'Deleted!',
			      'Your file has been deleted.',
			      'success'
			    )
			    $('#tr_'+id_pic_serve).hide(2000);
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
