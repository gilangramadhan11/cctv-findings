<?php
session_start();
//menghubungkan dengan database
require_once 'functions/db.php';
?>
<!DOCTYPE html>
<html
  lang="en"
  class="light-style layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="assets/"
  data-template="vertical-menu-template-free"
>
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Landing Page</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/img/icons/brands/nabati.ico" />
        <!-- Font Awesome icons (free version)-->
        <script src="https://use.fontawesome.com/releases/v5.15.3/js/all.js" crossorigin="anonymous"></script>
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
        <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700" rel="stylesheet" type="text/css" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link rel="stylesheet" href="assets/vendor/css/core.css" class="template-customizer-core-css" />
        <link rel="stylesheet" href="assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
        <link rel="stylesheet" href="assets/css/demo.css" />
        <link rel="stylesheet" href="assets/css/demo.css" />
        <script src="js/script.js" defer></script>
        <link rel="stylesheet" href="style.css">
        <style type="text/css">
            .carousel-item{
                height: 100vh;
                min-height: 300px;
                background: no-repeat center center scroll;
                -webkit-background-size: cover;
                background-size: cover; 
            }

            .carousel-caption{
                bottom: 220px;
            }
        </style>
    </head>
    <body id="page-top text-popp">
        <!-- Navigation-->
        <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
            <div class="container">
                <a class="navbar-brand" href="#page-top"><img src="assets/img/icons/brands/nabati.png" style="height: 40px;"/></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                    Menu
                    <i class="fas fa-bars ms-1"></i>
                </button>
            </div>
        </nav>
        <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
            <ol class="carousel-indicators">
              <li data-bs-target="#carouselExample" data-bs-slide-to="0" class="active"></li>
              <li data-bs-target="#carouselExample" data-bs-slide-to="1"></li>
            </ol>
            <div class="carousel-inner">
              <div id="carouselExample1" class="carousel-item active" data-bs-interval="30000">
                <!-- <img class="d-block w-100 h-100" src="assets/img/backgrounds/bgcica-1.jpg" alt="" /> -->
                <video class="d-block h-100" style="width: 100vw; height: 100vh; object-fit: cover; position:fixed; top:0; left:0;" src="assets/video/aespaxnabati1.mp4" muted autoplay loop></video>
                <div class="carousel-caption d-none d-md-block">
                    <button class="btn btn-danger text-uppercase btn-xl mb-4" data-bs-toggle="modal"
                          data-bs-target="#exLargeModal">Registrasi</button>
                </div>
              </div>
              <div id="carouselExample2" class="carousel-item" data-bs-interval="45000">
                <!-- <img class="d-block w-100 h-100" src="assets/img/backgrounds/bgcica-1.jpg" alt="Second slide" /> -->
                <video class="d-block h-100" style="width: 100%;" src="assets/video/aespaxnabati.mp4" muted autoplay loop></video>
                <div class="carousel-caption d-none d-md-block">
                  <button class="btn btn-danger text-uppercase btn-xl mb-4" data-bs-toggle="modal"
                          data-bs-target="#exLargeModal">Registrasi</button>
                </div>
              </div>
            </div>
            <a class="carousel-control-prev" href="#carouselExample" role="button" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </a>
            <a class="carousel-control-next" href="#carouselExample" role="button" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </a>
          </div>
          <div class="modal fade" id="exLargeModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-xl" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <button
                    type="button"
                    class="btn-close bg-danger"
                    data-bs-dismiss="modal"
                    aria-label="Close"
                  ></button>
                </div>
                <div class="modal-body" style="height: 80vh;">
                  <div class="container">
                    <div class="multisteps-form">
                        <div class="row">
                          <div class="col-12 col-lg-12 me-auto ms-auto mb-4">
                            <div class="multisteps-form__progress">
                              <button class="multisteps-form__progress-btn js-active" type="button">NIK</button>
                              <button class="multisteps-form__progress-btn" type="button">Pilih PIC</button>
                              <button class="multisteps-form__progress-btn" type="button">Keperluan</button>
                            </div>
                          </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12 m-auto">
                            <form class="multisteps-form__form" method="POST" action="pages/insertdata.php">
                          <div class="multisteps-form__panel shadow p-4 rounded bg-dark js-active" data-animation="slideHorz">
                            <h3 class="multisteps-form__title text-center text-white">NIK</h3>
                            <div class="multisteps-form__content">
                              <div class="form-row mt-4">
                                <div class="col-12 col-lg-6 me-auto ms-auto text-center">
                                  <input class="form-control bg-secondary text-white" type="number" autocomplete="off" id="live_search" name="nik" />
                                </div>
                              </div>
                              <div class="mt-3" id="searchresult">
                                  
                              </div>
                              <div class="button-row d-flex mt-4">
                                <button class="btn btn-success ms-auto js-btn-next" type="button" title="Next">Selanjutnya</button>
                              </div>
                            </div>
                          </div>

                          <div class="multisteps-form__panel shadow p-4 rounded bg-dark" data-animation="slideHorz">
                            <h3 class="multisteps-form__title text-center text-white">Pilih PIC</h3>
                            <div class="multisteps-form__content">
                              <div class="col-12 col-lg-12">
                                <div class="radio-buttons col-lg-12">
                                    <?php
                                        $query = "SELECT * FROM pic_serve";
                                        $result = mysqli_query($koneksi,$query);
                                        while ($row = mysqli_fetch_assoc($result)):
                                    ?>
                                    <label class="custom-radio ms-4">
                                        <input type="radio" name="id_pic_serve" value="<?= $row['id_pic_serve']?>">
                                        <div class="radio-btn">
                                            <div class="content">
                                                <div class="profile-img">
                                                    <img src="assets/img_temuan/<?= $row['gambar']; ?>">
                                                </div>
                                                <h2 class="mt-2"><?= $row['pic_serve'];?></h2>
                                                <span class="check-icon">
                                                    <span class="icon"></span>
                                                </span>
                                            </div>
                                        </div>
                                    </label>
                                    <?php 
                                        endwhile;
                                    ?>
                                </div>
                                        
                                 
                              </div>
                              <div class="button-row d-flex mt-4">
                                <button class="btn btn-danger js-btn-prev" type="button" title="Prev">Kembali</button>
                                <button class="btn btn-success ms-auto js-btn-next" type="button" title="Next">Selanjutnya</button>
                              </div>
                            </div>
                          </div>

                          <div class="multisteps-form__panel shadow p-4 rounded bg-dark" data-animation="slideHorz">
                            <h3 class="multisteps-form__title text-center text-white">Keperluan</h3>
                            <div class="multisteps-form__content">
                              <div class="form-row mt-4">
                                <div class="input-group mb-4">
                                    
                                </div>
                              </div>
                              <div id="resultkeperluan"></div>
                              <div class="button-row d-flex mt-4">
                                <button class="btn btn-danger js-btn-prev" type="button" title="Prev">Kembali</button>
                                <button type="submit" name="tambah-pelayanan-lp" class="btn btn-success ms-auto">Daftar</button>
                              </div>
                            </div>
                          </div>
                          </div>
                        </form>
                        </div>
                    </div>
                </div>
              </div>
            </div>
          </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <script src="function.js"></script>
        <script src="js/jquery-3.4.1.min.js"></script>
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <!-- * *                               SB Forms JS                               * *-->
        <!-- * * Activate your form at https://startbootstrap.com/solution/contact-forms * *-->
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>
        <script type="text/javascript">
            $(document).ready(function(){
                $("#live_search").keyup(function(){
                    var input = $(this).val();
                    //alert(input);
                    if(input != ""){
                        $.ajax({
                            url:"pages/livesearch.php",
                            method:"POST",
                            data:{input:input},

                            success:function(data){
                                $("#searchresult").html(data);
                                $("#searchresult").css("display","block");
                            }
                        });
                    }else{
                        $("#searchresult").css("display","none");
                    }
                });
            });
        </script>
       <script type="text/javascript">
           $('input[name="id_pic_serve"]').on("click", function(){
            var nama = $('input[name="id_pic_serve"]:checked').val();
            $.ajax({
                url:"pages/getkeperluan.php",
                method:"POST",
                data:{id_pic_serve:nama},
                success:function(data){
                    $("#resultkeperluan").html(data);
                }
            });
           });
       </script>
       <script>
        $('.carousel').carousel({
          interval: 4500*10
        });
       </script>
        <?php 
            include 'includes/script.php';
        ?>
        <?php 
            include 'includes/sweetalert2.php';
        ?>
    </body>
</html>