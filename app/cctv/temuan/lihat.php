<?php
require_once '../../../functions/db.php';
session_start();

$id = $_SESSION['id'];
$level = $_SESSION['level'];
$id_departemen = $_SESSION['id_departemen'];

$query = "SELECT admin.*, departemen.* FROM admin LEFT JOIN departemen ON admin.id_departemen = departemen.id_departemen WHERE id_admin='$id'";
$result = mysqli_query($koneksi, $query);
$row = mysqli_fetch_assoc($result);

if ($_SESSION["level"] == "") {
  header("Location: ../../../404error.html");
  exit;
}

$jumlahDataPerhalaman = 10;
$hasilJumlahData = mysqli_query($koneksi, "SELECT temuan.*, pic.*, departemen.*, pelanggaran.*, pic_feedback.* FROM temuan  LEFT JOIN pic ON temuan.id_pic = pic.id_pic 
                                      LEFT JOIN departemen ON temuan.id_departemen = departemen.id_departemen LEFT JOIN pelanggaran ON temuan.id_pelanggaran = pelanggaran.id_pelanggaran LEFT JOIN pic_feedback ON temuan.id_pic_feedback = pic_feedback.id_pic_feedback WHERE temuan.tanggal >= date_format(current_date(), '%Y-%m-01') ORDER BY tanggal");
$jumlahData = mysqli_num_rows($hasilJumlahData);
$jumlahHalaman = ceil($jumlahData / $jumlahDataPerhalaman);
$halamanAktif = (isset($_GET['Page'])) ? $_GET["Page"] : 1;
$awalData = ($jumlahDataPerhalaman * $halamanAktif) - $jumlahDataPerhalaman;
$query = ("SELECT temuan.*, pic.*, departemen.*, pelanggaran.*, pic_feedback.* FROM temuan  LEFT JOIN pic ON temuan.id_pic = pic.id_pic 
                                      LEFT JOIN departemen ON temuan.id_departemen = departemen.id_departemen LEFT JOIN pelanggaran ON temuan.id_pelanggaran = pelanggaran.id_pelanggaran LEFT JOIN pic_feedback ON temuan.id_pic_feedback = pic_feedback.id_pic_feedback WHERE temuan.tanggal >= date_format(current_date(), '%Y-%m-01') ORDER BY tanggal LIMIT $awalData, $jumlahDataPerhalaman");
$exe = mysqli_query($koneksi, $query);

?>
<!DOCTYPE html>
<html lang="en" class="light-style" dir="ltr" data-theme="theme-default" data-assets-path="../../../assets/" data-template="vertical-menu-template-free">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <title>Temuan CCTV</title>

  <meta name="description" content="" />

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="../../../assets/img/icons/brands/nabati.ico" />

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />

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
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-table@1.22.2/dist/bootstrap-table.min.css" rel="stylesheet">

  <script src="https://cdn.jsdelivr.net/npm/tableexport.jquery.plugin@1.28.0/tableExport.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap-table@1.22.2/dist/bootstrap-table.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap-table@1.22.2/dist/bootstrap-table-locale-all.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap-table@1.22.2/dist/extensions/export/bootstrap-table-export.min.js"></script>

  <link rel="stylesheet" href="https://unpkg.com/bootstrap-table@1.22.2/dist/bootstrap-table.min.css">

  <style>
    .select,
    #locale {
      width: 100%;
    }

    .like {
      margin-right: 10px;
    }
  </style>
  <style type="text/css">
    .setWidth {
      width: 250px;
    }

    .concat div {
      overflow: hidden;
      -text-overflow: ellipsis;
      width: inherit;
    }

    .table {
      width: auto;
    }
  </style>
  <style type="text/css">
    .tbl-fixed {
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
                    <div class="col-lg-4 col-md-6 col-sm-6">
                      <p class="fw-semibold display-6">Data Temuan CCTV</p>
                    </div>

                    <div class="col-lg-8 col-md-6 col-sm-8 text-end">
                      <?php if ($_SESSION['level'] == "User" or $_SESSION['level'] == "Visitor") { ?>
                        <a href="" class="btn btn-outline-danger mb-1" data-bs-toggle="modal" data-bs-target="#filter-data-pic"><i class="bx bx-filter-alt"></i>
                          <span class="d-none d-sm-inline">&nbsp;Filter Data PIC</span></a>
                        
                        <a href="" class="btn btn-outline-danger mb-1" data-bs-toggle="modal" data-bs-target="#periode"><i class="bx bx-filter"></i>
                        <span class="d-none d-sm-inline">&nbsp;Filter Periode Bulan</span></a>
                        
                        <a href="" class="btn btn-outline-danger mb-1" data-bs-toggle="modal" data-bs-target="#filter-data-open"><i class="bx bx-filter-alt"></i>
                        <span class="d-none d-sm-inline">&nbsp;Filter Data Open</span></a>
                        
                        <a href="" class="btn btn-outline-danger mb-1" data-bs-toggle="modal" data-bs-target="#report"><i class="bx bx-calendar"></i>
                          <span class="d-none d-sm-inline">&nbsp;Report</span></a>
                      <?php } elseif ($_SESSION['level'] == "Admin" or $_SESSION['level'] == "Super") {
                      ?>
                        <a href="" class="btn btn-outline-danger mb-1" data-bs-toggle="modal" data-bs-target="#filter-data-pic"><i class="bx bx-filter-alt"></i>
                          <span class="d-none d-sm-inline">&nbsp;Filter Data PIC</span></a>

                        <a href="" class="btn btn-outline-danger mb-1" data-bs-toggle="modal" data-bs-target="#filter-data-open"><i class="bx bx-filter-alt"></i>
                          <span class="d-none d-sm-inline">&nbsp;Filter Data Open</span></a>
                        
                        <a href="" class="btn btn-outline-danger mb-1" data-bs-toggle="modal" data-bs-target="#periode"><i class="bx bx-filter"></i>
                          <span class="d-none d-sm-inline">&nbsp;Filter Periode Bulan</span></a>
                        
                        <a href="" class="btn btn-outline-danger mb-1" data-bs-toggle="modal" data-bs-target="#report"><i class="bx bx-calendar"></i>
                          <span class="d-none d-sm-inline">&nbsp;Report</span></a>
                      <?php } ?>
                      <?php if (isset($_GET['cari'])) :  ?>
                      <?php elseif (isset($_GET['from'])) : ?>
                        <a target="_blank" href="../../../pages/phpexcel.php?from=<?= $_GET['from']; ?>&to=<?= $_GET['to']; ?>" class="btn btn-success mb-1"><i class="bx bx-download"></i>
                          <span class="d-none d-sm-inline">&nbsp;Download</span></a>
                        <a href="lihat.php" class="mb-1 btn btn-primary"><i class="bx bx-refresh"></i>
                          <span class="d-none d-sm-inline">&nbsp;Refresh</span></a>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
                <div class="col-lg-12 mt-3">
                  <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-4">
                      <?php if ($_SESSION['level'] == "User") { ?>
                      <?php } elseif ($_SESSION['level'] == "Admin" or $_SESSION['level'] == "Super" or $_SESSION['level'] == "Visitor") { ?>
                          <a href="tambah.php" class="btn btn-danger"><i class="bx bx-cctv"></i><span class="d-none d-sm-inline">&nbsp;Add</span></a>
                        <!-- use modal -->
                        <!-- <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#tambahtemuan">
                          <i class="bx bx-cctv"></i><span class="d-none d-sm-inline">&nbsp;Add</span>
                        </button> -->
                      <?php } ?>
                    </div>

                    <?php if ($_SESSION['level'] == "User") {
                    } elseif ($_SESSION['level'] == "Admin" or $_SESSION['level'] == "Visitor" or $_SESSION['level'] == "Super") {
                    ?>
                      <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                        <form action="" method="GET">
                          <div class="input-group input-group-merge">

                            <span class="input-group-text" id="basic-addon-search31">
                              <i class="bx bx-search"></i></span>

                            <input type="search" class="form-control" placeholder="Search..." aria-label="Search..." aria-describedby="basic-addon-search31" name="cari" />
                            <button class="btn btn-danger" type="submit" id="button-addon1"><i class="bx bx-search"></i></button>
                          </div>
                        </form>
                      </div>
                    <?php } ?>
                  </div>
                </div>
              </div>
              <div class="table-responsive tbl-fixed" id="storage">
                <table class="table table-bordered table-sm ">
                  <thead class="fw-semibold bg-danger" style="position: sticky;top: 0">
                    <tr>
                      <th class="col-sm text-nowrap text-white text-center">No.</th>
                      <th class="col-sm text-nowrap text-white text-center">Tanggal</th>
                      <?php if ($level == 'Admin' or $level == "Visitor" or $level == 'Super') : ?>
                        <th class="col-sm text-nowrap text-white text-center">PIC</th>
                      <?php endif;
                      if ($level == 'User') : ?>
                      <?php endif; ?>
                      <?php if ($level == 'Admin' or $level == "Visitor" or $level == 'Super') : ?>
                        <th class="col-sm text-nowrap text-white text-center">Gambar</th>
                      <?php endif;
                      if ($level == 'User') : ?>
                      <?php endif; ?>
                      <?php if ($level == 'Admin' or $level == "Visitor" or $level == 'Super') : ?>
                        <th class="col-sm text-nowrap text-white text-center">Detail Gambar</th>
                      <?php endif;
                      if ($level == 'User') : ?>
                      <?php endif; ?>
                      <?php if ($level == 'Admin' or $level == "Visitor" or $level == 'Super') : ?>
                        <th class="col-sm text-nowrap text-white text-center">Video</th>
                      <?php endif;
                      if ($level == 'User') : ?>
                      <?php endif; ?>
                      <th class="col-sm text-nowrap text-white text-center">Kategori</th>
                      <th class="col-sm text-nowrap text-white text-center">Deskripsi</th>
                      <th class="col-sm text-nowrap text-white text-center">Kategori 5M</th>
                      <th class="col-sm text-nowrap text-white text-center">Klasifikasi</th>
                      <th class="col-sm text-nowrap text-white text-center">Lokasi</th>
                      <th class="col-sm text-nowrap text-white text-center">Waktu</th>
                      <th class="col-sm text-nowrap text-white text-center">Departemen</th>
                      <th class="col-sm text-nowrap text-white text-center">Atasan</th>
                      <th class="col-sm text-nowrap text-white text-center">PICA</th>
                      <th class="col-sm text-nowrap text-white text-center">PIPA</th>
                      <th class="col-sm text-nowrap text-white text-center">Gambar Penyelesaian</th>
                      <th class="col-sm text-nowrap text-white text-center">Due Date</th>
                      <th class="col-sm text-nowrap text-white text-center">Lama Penyelesaian</th>
                      <th class="col-sm text-nowrap text-white text-center">No. Nik</th>
                      <th class="col-sm text-nowrap text-white text-center">Nama Karyawan</th>
                      <th class="col-sm text-nowrap text-white text-center">Status</th>
                      <th class="col-sm text-nowrap text-white text-center">PIC Feedback</th>
                      <th class="col-sm text-nowrap text-white text-center">Keterangan Feedback</th>
                      <?php if ($level == "Admin" or $level == 'User' or $level == 'Super' or $level == 'Visitor') : ?>
                        <th class="col-sm text-nowrap text-white text-center">Actions</th>
                      <?php endif; ?>
                    </tr>
                  </thead>
                  <?php
                  if (isset($_GET['cari'])) {
                    $cari = $_GET['cari'];
                    $querycari = ("SELECT temuan.*, pic.*, departemen.*, pelanggaran.*, pic_feedback.* FROM temuan  LEFT JOIN pic ON temuan.id_pic = pic.id_pic 
                                      LEFT JOIN departemen ON temuan.id_departemen = departemen.id_departemen LEFT JOIN pelanggaran ON temuan.id_pelanggaran = pelanggaran.id_pelanggaran LEFT JOIN pic_feedback ON temuan.id_pic_feedback = pic_feedback.id_pic_feedback 
                                        WHERE pic LIKE '%%$cari%%' 
                                        OR pelanggaran LIKE '%%$cari%%' 
                                        OR deskripsi LIKE '%%$cari%%' 
                                        OR lokasi LIKE '%%$cari%%' 
                                        OR departemen LIKE '%%$cari%%' 
                                        OR atasan LIKE '%%$cari%%'
                                        OR pic_feedback LIKE '%%$cari%%' 
                                        OR status LIKE '%%$cari%%'  ");
                  } elseif (isset($_GET['filterBulan']) && isset($id_departemen) && ($level == 'User')) {
                    $filterBulan = $_GET['filterBulan'] . '-01';
                    $filterBulanEnd = $_GET['filterBulan'] . '-31';
                    $querycari = ("SELECT temuan.*, pic.*, departemen.*, pelanggaran.*, pic_feedback.* FROM temuan  LEFT JOIN pic ON temuan.id_pic = pic.id_pic 
                                      LEFT JOIN departemen ON temuan.id_departemen = departemen.id_departemen LEFT JOIN pelanggaran ON temuan.id_pelanggaran = pelanggaran.id_pelanggaran LEFT JOIN pic_feedback ON temuan.id_pic_feedback = pic_feedback.id_pic_feedback WHERE temuan.tanggal BETWEEN '$filterBulan' AND '$filterBulanEnd' AND temuan.id_departemen='$id_departemen' ORDER BY id_temuan DESC");
                  } elseif (isset($_GET['filterBulan']) && isset($id_departemen) && ($level == 'Visitor')) {
                    $filterBulan = $_GET['filterBulan'] . '-01';
                    $filterBulanEnd = $_GET['filterBulan'] . '-31';
                    $close = 'Close';

                    if ($_SESSION['id'] == '30' or $_SESSION['id'] == '31') {
                      $querycari = ("SELECT temuan.*, pic.*, departemen.*, pelanggaran.* FROM temuan  LEFT JOIN pic ON temuan.id_pic = pic.id_pic LEFT JOIN departemen ON temuan.id_departemen = departemen.id_departemen LEFT JOIN pelanggaran ON temuan.id_pelanggaran = pelanggaran.id_pelanggaran WHERE temuan.tanggal BETWEEN '$filterBulan' AND '$filterBulanEnd' ORDER BY id_temuan DESC");
                    } elseif ($level == 'Admin' or $level == 'Visitor') {
                      $querycari = ("SELECT temuan.*, pic.*, departemen.*, pelanggaran.* FROM temuan  LEFT JOIN pic ON temuan.id_pic = pic.id_pic LEFT JOIN departemen ON temuan.id_departemen = departemen.id_departemen LEFT JOIN pelanggaran ON temuan.id_pelanggaran = pelanggaran.id_pelanggaran WHERE temuan.tanggal BETWEEN '$filterBulan' AND '$filterBulanEnd' ORDER BY id_temuan DESC");
                    }
                    $exetotalopen = mysqli_query($koneksi, $querycari);
                    $jumlahDataCari = mysqli_num_rows($exetotalopen);
                  } elseif (isset($_GET['filterBulan']) && isset($id_departemen) && ($level == 'Admin' or $level == 'Super')) {
                    $filterBulan = $_GET['filterBulan'] . '-01';
                    $filterBulanEnd = $_GET['filterBulan'] . '-31';
                    $querycari = ("SELECT temuan.*, pic.*, departemen.*, pelanggaran.*, pic_feedback.* FROM temuan  LEFT JOIN pic ON temuan.id_pic = pic.id_pic 
                                      LEFT JOIN departemen ON temuan.id_departemen = departemen.id_departemen LEFT JOIN pelanggaran ON temuan.id_pelanggaran = pelanggaran.id_pelanggaran LEFT JOIN pic_feedback ON temuan.id_pic_feedback = pic_feedback.id_pic_feedback WHERE temuan.tanggal BETWEEN '$filterBulan' AND '$filterBulanEnd' ORDER BY id_temuan DESC");
                    $exetotalopen = mysqli_query($koneksi, $querycari);
                    $jumlahDataCari = mysqli_num_rows($exetotalopen);
                  } elseif (isset($_GET['nama-atasan']) && isset($id_departemen) && ($level == 'Admin' or $level == 'Super' or $level == 'Visitor')) {
                    $namaatasan = $_GET['nama-atasan'];
                    $status = $_GET['status'];
                    $querycari = ("SELECT temuan.*, pic.*, departemen.*, pelanggaran.*, pic_feedback.* FROM temuan  LEFT JOIN pic ON temuan.id_pic = pic.id_pic 
                                      LEFT JOIN departemen ON temuan.id_departemen = departemen.id_departemen LEFT JOIN pelanggaran ON temuan.id_pelanggaran = pelanggaran.id_pelanggaran LEFT JOIN pic_feedback ON temuan.id_pic_feedback = pic_feedback.id_pic_feedback WHERE atasan like '%%$namaatasan%%' AND status like '$status' ORDER BY id_temuan DESC");
                    $exetotalopen = mysqli_query($koneksi, $querycari);
                    $jumlahDataCari = mysqli_num_rows($exetotalopen);
                  } elseif (isset($_GET['id_pic']) && ($level == 'Admin' or $level == 'Super' or $level == 'Visitor')) {
                    $idpic = $_GET['id_pic'];
                    $querycari = ("SELECT temuan.*, pic.*, departemen.*, pelanggaran.*, pic_feedback.* FROM temuan  LEFT JOIN pic ON temuan.id_pic = pic.id_pic 
                                      LEFT JOIN departemen ON temuan.id_departemen = departemen.id_departemen LEFT JOIN pelanggaran ON temuan.id_pelanggaran = pelanggaran.id_pelanggaran LEFT JOIN pic_feedback ON temuan.id_pic_feedback = pic_feedback.id_pic_feedback WHERE temuan.id_pic = '$idpic' ORDER BY id_temuan DESC");
                    $exetotalopen = mysqli_query($koneksi, $querycari);
                    $jumlahDataCari = mysqli_num_rows($exetotalopen);
                  } elseif (isset($_GET['from']) && isset($_GET['to'])) {
                    $from = $_GET['from'];
                    $to = $_GET['to'];
                    $querycari = ("SELECT temuan.*, pic.*, departemen.*, pelanggaran.*, pic_feedback.* FROM temuan LEFT JOIN pic ON temuan.id_pic = pic.id_pic LEFT JOIN departemen ON temuan.id_departemen = departemen.id_departemen LEFT JOIN pelanggaran ON temuan.id_pelanggaran = pelanggaran.id_pelanggaran LEFT JOIN pic_feedback ON temuan.id_pic_feedback = pic_feedback.id_pic_feedback WHERE tanggal BETWEEN '$from' AND '$to' ORDER BY tanggal ASC");
                  } elseif ($level == 'Admin' or $level == 'Visitor' or $level == 'Super') {
                    $close = "Close";
                    if ($_SESSION['id'] == '30' or $_SESSION['id'] == '31') {
                      $querycari = ("SELECT temuan.*, pic.*, departemen.*, pelanggaran.*, pic_feedback.* FROM temuan  LEFT JOIN pic ON temuan.id_pic = pic.id_pic 
                                      LEFT JOIN departemen ON temuan.id_departemen = departemen.id_departemen LEFT JOIN pelanggaran ON temuan.id_pelanggaran = pelanggaran.id_pelanggaran LEFT JOIN pic_feedback ON temuan.id_pic_feedback = pic_feedback.id_pic_feedback WHERE temuan.tanggal >= date_format(current_date(), '%Y-%m-01') ORDER BY tanggal DESC");
                    } elseif ($level == 'Admin' or $level == 'Visitor' or $level == 'Super') {
                      $querycari = ("SELECT temuan.*, pic.*, departemen.*, pelanggaran.*, pic_feedback.* FROM temuan  LEFT JOIN pic ON temuan.id_pic = pic.id_pic 
                                      LEFT JOIN departemen ON temuan.id_departemen = departemen.id_departemen LEFT JOIN pelanggaran ON temuan.id_pelanggaran = pelanggaran.id_pelanggaran LEFT JOIN pic_feedback ON temuan.id_pic_feedback = pic_feedback.id_pic_feedback WHERE temuan.tanggal >= date_format(current_date(), '%Y-%m-01') ORDER BY tanggal DESC LIMIT $awalData, $jumlahDataPerhalaman");
                    }
                  } elseif (isset($id_departemen)) {
                    $querycari = ("SELECT temuan.*, pic.*, departemen.*, pelanggaran.*, pic_feedback.* FROM temuan LEFT JOIN pic ON temuan.id_pic = pic.id_pic LEFT JOIN departemen ON temuan.id_departemen = departemen.id_departemen LEFT JOIN pelanggaran ON temuan.id_pelanggaran = pelanggaran.id_pelanggaran LEFT JOIN pic_feedback ON temuan.id_pic_feedback = pic_feedback.id_pic_feedback WHERE temuan.id_departemen='$id_departemen' AND temuan.tanggal >= date_format(current_date(), '%Y-%m-01') ORDER BY tanggal DESC");
                  }
                  $execari = mysqli_query($koneksi, $querycari);
                  if (!$execari) {
                        die("Query error: " . mysqli_error($koneksi));
                    }
                    $jumlahDataCari = mysqli_num_rows($execari);
                  ?>
                  <?php if ($jumlahDataCari == 0) : ?>
                    <td colspan="17">Data Kosong Untuk Periode Bulan Sekarang</td>
                  <?php else : ?>
                    <?php if (isset($_GET['cari']) or isset($_GET['nama-atasan']) or isset($_GET['id_pic']) OR isset($_GET['filterBulan'])) : ?>
                      <h5 class="ms-3 my-3">Hasil Pencarian: (<span class="fw-semibold text-primary"><?= $jumlahDataCari; ?></span>) Data</h5>
                    <?php else : ?>
                    <?php endif; ?>
                    <?php
                    $nomor = 1;
                    while ($row = mysqli_fetch_assoc($execari)) :
                    ?>
                      <tbody class="table-border-bottom-0">
                        <tr id="tr_<?= $row['id_temuan']; ?>">
                          <td class="text-center"><?= $nomor; ?></td>
                          <td class="text-center text-nowrap"><?= date("d-M-Y", strtotime($row['tanggal'])); ?></td>
                          <?php if ($level == 'Admin' or $level == "Visitor" or $level == 'Super') : ?>
                            <td class="text-center"><?= $row['pic']; ?></td>
                          <?php endif;
                          if ($level == 'User') : ?>
                          <?php endif; ?>
                          <?php if ($level == 'Admin' or $level == "Visitor" or $level == 'Super') : ?>
                            <td class="text-center"><img class="materialboxed" src="../../../assets/img_temuan/<?= $row['gambar']; ?>" style="width: 150px"></td>
                          <?php endif;
                          if ($level == 'User') : ?>
                          <?php endif; ?>
                          <?php if ($level == 'Admin' or $level == "Visitor" or $level == 'Super') : ?>
                            <td class="text-center">
                              <?php if ($row['detail_gambar'] == null) { ?>
                              <?php } elseif ($row['detail_gambar']) { ?>
                                <img class="materialboxed" alt="detail_gambar" src="../../../assets/img_temuan/<?= $row['detail_gambar']; ?>" style="width: 150px">
                              <?php } ?>
                            <?php endif;
                          if ($level == 'User') : ?>
                            <?php endif; ?>
                            <?php if ($level == 'Admin' or $level == "Visitor" or $level == 'Super') : ?>
                            <td class="text-center" style="min-width: 250px;">
                              <?php if ($row['video'] == null) { ?>
                                <i class='text-danger bx bx-video-off'></i>
                                <p class="text-danger">Video not found</p>
                              <?php } elseif ($row['video']) { ?>
                                <button type="button" class="btn btn-lg" data-bs-toggle="modal" data-bs-target="#video" onclick="dataidvideo('<?= $row['id_temuan']; ?>')">
                                  <i class="bx bx-play-circle text-success"></i>
                                  <p class="text-success">Play Video</p>
                                <?php } ?>
                              <?php endif;
                            if ($level == 'User') : ?>
                              <?php endif; ?>
                            </td>
                            <td class="text-center text-nowrap"><?= $row['pelanggaran']; ?></td>
                            <td class="text-center" style="min-width: 250px;"><?= $row['deskripsi']; ?></td>
                            <td class="text-center text-nowrap"><?= $row['5m']; ?></td>
                            <td class="text-center text-nowrap"><?= $row['klasifikasi']; ?></td>
                            <td class="text-center text-nowrap"><?= $row['lokasi']; ?></td>
                            <td class="text-center">
                              <?php if ($row['waktu'] == '00:00:00') { ?>
                              <?php } elseif ($row['waktu']) { ?>
                                <?= date("H:i", strtotime($row['waktu'])); ?>
                              <?php } ?>
                            </td>
                            <td class="text-center text-nowrap"><?= $row['departemen']; ?></td>
                            <td class="text-center text-nowrap"><?= $row['atasan']; ?></td>
                            <td class="text-center" style="min-width: 300px;">
                              <div><?= $row['pica']; ?></div>
                            </td>
                            <td class="text-center" style="min-width: 300px;">
                              <div><?= $row['pipa']; ?></div>
                            </td>
                            <td class="text-center">
                              <?php if ($row['gambar_penyelesaian'] == null) { ?>
                              <?php } elseif ($row['gambar_penyelesaian']) { ?>
                                <img class="materialboxed" alt="gambar_penyelesaian" src="../../../assets/img_temuan/<?= $row['gambar_penyelesaian']; ?>" style="width: 150px">
                              <?php } ?>
                            </td>
                            <td class="text-center text-nowrap">
                              <?php if ($row['due_date'] == '0000-00-00') { ?>
                              <?php } elseif ($row['due_date']) { ?>
                                <?= date("d-M-Y", strtotime($row['due_date'])); ?>
                              <?php } ?>
                            </td>
                            <td class="text-center text-nowrap">
                              <?php
                              $tgl1 = new DateTime($row['tanggal']);
                              $tgl2 = new DateTime($row['due_date']);
                              $jarak = $tgl2->diff($tgl1);
                              if ($row['due_date'] == '0000-00-00') {
                                echo $jarak = '';
                              } elseif ($row['due_date']) {
                                echo $jarak->d . ' Hari';
                              }
                              ?>
                            </td>
                            <td class="text-center"><?= $row['no_nik']; ?></td>
                            <td class="text-center"><?= $row['nama_karyawan']; ?></td>
                            <?php if ($row['status'] == 'Open') { ?>
                              <td id="status<?= $id_temuan ?>" onclick="change_status(<?= $id_temuan ?>)" class="text-center"> <span class="badge rounded-pill bg-danger justify-content-center"><?= $row['status']; ?></span></td>
                            <?php } elseif ($row['status'] == 'Close') { ?>
                              <td id="status<?= $id_temuan ?>" onclick="change_status(<?= $id_temuan ?>)" class="text-center"> <span class="badge rounded-pill bg-success"><?= $row['status']; ?></span></td>
                            <?php } ?>
                            <td class="text-center setWidth concat">
                              <div><?= $row['pic_feedback']; ?></div>
                            </td><td class="text-center setWidth concat">
                              <div><?= $row['keterangan_feedback']; ?></div>
                            </td>
                            <?php if ($level == "Admin" or $level == 'User' or $level == 'Super' or $level == 'Visitor') : ?>
                              <td class="text-center">
                                <?php if ($level == "Admin" or $level == "Super" or $level == "Visitor") { ?>
                                  <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                      <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                      <a href="edittemuan.php?id_temuan=<?= $row['id_temuan']; ?>" class="dropdown-item text-warning"><i class="bx bx-edit-alt me-1 text-warning"></i>&nbsp;Penyelesaian Feedback</a>
                                      <!-- use modal -->
                                      <!-- <a href="" class="dropdown-item text-warning" data-bs-toggle="modal" data-bs-target="#edit-temuan" onclick="dataidtemuan('<?= $row['id_temuan']; ?>')"><i class="bx bx-edit-alt me-1 text-warning"></i>Penyelesaian Feedback</a> -->
                                      <button type="button" class="dropdown-item deletetemuan text-danger" value="<?= $row['id_temuan']; ?>"><i class="bx bx-trash me-1 text-danger"></i>Delete</button>
                                    </div>
                                  </div>
                                <?php } elseif ($level == "User") { ?>
                                  <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                      <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                      <a href="" class="dropdown-item text-warning" data-bs-toggle="modal" data-bs-target="#edit-temuan" onclick="dataidtemuan('<?= $row['id_temuan']; ?>')"><i class="bx bx-edit-alt me-1 text-warning"></i>Penyelesaian Feedback</a>
                                    </div>
                                  </div>
                                <?php } ?>
                              </td>
                            <?php endif; ?>
                        </tr>
                      </tbody>
                  <?php
                      $nomor++;
                    endwhile;
                  endif;
                  ?>
                </table>
              </div>
              <?php if (isset($_GET['cari'])) : ?>
              <?php else : ?>
                <nav aria-label="Page navigation">
                  <ul class="pagination justify-content-end me-4 mt-3">
                    <li class="page-item prev">
                      <?php if ($halamanAktif > 1) : ?>
                        <a class="page-link" href="?Page=<?= $halamanAktif - 1; ?>"><i class="tf-icon bx bx-chevron-left"></i></a>
                      <?php endif; ?>
                    </li>

                    <?php for ($i = 1; $i <= $jumlahHalaman; $i++) : ?>
                      <?php if ($i == $halamanAktif) : ?>
                        <li class="page-item active">
                          <a class="page-link" href="?Page=<?= $i; ?>"><?= $i; ?></a>
                        </li>
                      <?php else : ?>
                        <li class="page-item">
                          <a class="page-link" href="?Page=<?= $i; ?>"><?= $i; ?></a>
                        </li>
                      <?php endif; ?>
                    <?php endfor; ?>

                    <li class="page-item next">
                      <?php if ($halamanAktif < $jumlahHalaman) : ?>
                        <a class="page-link" href="?Page=<?= $halamanAktif + 1; ?>"><i class="tf-icon bx bx-chevron-right"></i></a>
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
  <div class="modal fade" id="tambahtemuan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel1">Tambah Data Temuan CCTV</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="../../../pages/insertdata.php" method="POST" enctype="multipart/form-data">
          <div class="modal-body">

            <div class="col mb-3 row">
              <label class="form-label">Gambar Temuan CCTV</label>
              <input type="file" class="form-control" name="gambar">
            </div>

            <div class="col mb-3 row">
              <label class="form-label">Detail Gambar Temuan CCTV</label>
              <input type="file" class="form-control" name="detail_gambar">
            </div>

            <div class="col mb-3 row">
              <label class="form-label">Detail Video Temuan CCTV</label>
              <input type="file" class="form-control" name="video">
            </div>

            <div class="mb-3 row">
              <label for="html5-date-input" class="col-md-2 col-form-label">Tanggal</label>
              <input class="form-control" type="date" value="<?= date("Y-m-d"); ?>" name="tanggal" id="html5-date-input" />
            </div>

            <div class="col mb-3 row">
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


            <div class="col mb-3 row">
              <label for="nameBasic" class="form-label">Kategori</label>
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

            <div class="col mb-3 row">
              <label for="nameBasic" class="form-label">Deskripsi</label>
              <input type="text" id="nameBasic" class="form-control" placeholder="Deskripsi" name="deskripsi" />
            </div>

            <div class="col mb-3 row">
              <label for="nameBasic" class="form-label">Kategori 5M</label>
              <select class="form-select" name="m">
                <option value="">
                  ~~ Pilih Kategori 5M~~
                </option>
                  <option class="form-control" value='Man'>Man</option>
                  <option class="form-control" value='Machines'>Machines</option>
                  <option class="form-control" value='Money'>Money</option>
                  <option class="form-control" value='Method'>Method</option>
                  <option class="form-control" value='Materials'>Materials</option>
              </select>
            </div>

            <div class="col mb-3 row">
              <label for="nameBasic" class="form-label">Klasifikasi</label>
              <select class="form-select" name="klasifikasi">
                <option value="">
                  ~~ Pilih Klasifikasi~~
                </option>
                  <option class="form-control" value='Notes'>Notes</option>
                  <option class="form-control" value='Minor'>Minor</option>
                  <option class="form-control" value='Major'>Major</option>
                  <option class="form-control" value='Critical'>Critical</option>
              </select>
            </div>

            <div class="col mb-3 row">
              <label for="nameBasic" class="form-label">Lokasi</label>
              <input type="text" id="nameBasic" class="form-control" placeholder="Lokasi" name="lokasi" />
            </div>

            <div class="mb-3 row">
              <label for="html5-time-input" class="col-md-2 col-form-label">Waktu</label>
              <input class="form-control" type="time" name="waktu" value="" id="html5-time-input" />
            </div>

            <div class="col mb-3 row">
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

            <div class="col mb-3 row">
              <label for="nameBasic" class="form-label">Nama Atasan</label>
              <input type="text" id="nameBasic" class="form-control" placeholder="Nama Atasan" name="atasan" />
            </div>

            <!-- <div class="col mb-3 row">
                <label for="nameBasic" class="form-label">PICA</label>
                <input type="text" id="nameBasic" class="form-control" placeholder="PICA" name="pica" />
              </div>

              <div class="col mb-3 row">
                <label for="nameBasic" class="form-label">PIPA</label>
                <input type="text" id="nameBasic" class="form-control" placeholder="PIPA" name="pipa" />
              </div>

              <div class="col mb-3 row">
                <label class="form-label">Gambar Penyelesaian</label>
                <input type="file" class="form-control" name="gambar_penyelesaian">
              </div>

            <div class="mb-3 row">
              <label for="html5-date-input" class="col-md-2 col-form-label">Due Date</label>
                <input class="form-control" type="date" name="due_date" id="html5-date-input" />
            </div>

              <div class="col mb-3 row">
                <label for="nameBasic" class="form-label">NIK</label>
                <input type="text" id="nameBasic" class="form-control" placeholder="Nomor Induk Karyawan" name="no_nik" />
              </div>
              <div class="col mb-3 row">
                <label for="nameBasic" class="form-label">Karyawan</label>
                <input type="text" id="nameBasic" class="form-control" placeholder="Nama Karyawan" name="nama_karyawan" />
              </div> -->

            <div class="row mb-3">
              <label class="form-label">Status</label>
              <select class="form-select" name="status">
                <option value="">
                  ~~ Pilih Status ~~
                </option>
                <option class="form-control" value='Open' selected>Open</option>
                <option class="form-control" value='Close'>Close</option>
              </select>
            </div>

            <div class="col mb-3 row">
              <label for="nameBasic" class="form-label">Keterangan Feedback</label>
              <input type="text" id="nameBasic" class="form-control" placeholder="Keterangan Feedback" name="keterangan_feedback" />
            </div>

          </div>
          <div class="modal-footer">
            <button type="reset" value="reset" class="btn btn-danger" data-bs-dismiss="modal">
              Close
            </button>
            <button type="submit" name="tambah-temuan" class="btn btn-primary">Tambah Data</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <!-- Modal Report -->
  <div class="modal fade" id="report" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel1">Report</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="" method="GET">
          <div class="modal-body">

            <div class="mb-3 row">
              <label for="html5-date-input" class="col-md-4 col-form-label">Periode</label>
              <input class="form-control" type="date" value="" name="from" />
            </div>

            <div class="mb-3 row">
              <label for="html5-date-input" class="col-md-4 col-form-label">Sampai</label>
              <input class="form-control" type="date" value="" name="to" />
            </div>

          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
              Close
            </button>
            <button type="submit" class="btn btn-primary">Tampil</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <!-- Modal Filter Data PIC -->
  <div class="modal fade" id="filter-data-pic" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel1">Filter Data PIC</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="" method="GET">
          <div class="modal-body">

            <div class="mb-3 row">
              <label for="nameBasic" class="form-label">PIC</label>
              <select class="form-select" name="id_pic">
                <option value="">
                  ~~ Pilih PIC/OPT CCTV ~~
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
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
              Close
            </button>
            <button type="submit" class="btn btn-primary">Tampilkan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Filter Data Open -->
  <div class="modal fade" id="filter-data-open" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel1">Filter Data Open</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="" method="GET">
          <div class="modal-body">

            <div class="mb-3 row">
              <label for="html5-date-input" class="col-md-4 col-form-label">Nama Atasan</label>
              <input class="form-control" type="text" value="" placeholder="Kosongkan bila tidak perlu" name="nama-atasan" />
            </div>

            <div class="row mb-3">
              <label class="form-label">Status</label>
              <select class="form-select" name="status">
                <option value="">
                  ~~ Pilih Status ~~
                </option>
                <option class="form-control" value='Open' selected>Open</option>
                <option class="form-control" value='Close'>Close</option>
              </select>
            </div>

          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
              Close
            </button>
            <button type="submit" class="btn btn-primary">Tampilkan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <!-- filter periode -->
  <div class="modal fade" id="periode" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel1">Periode</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form action="" method="GET">
            <div class="mb-3 row">
              <?php date_default_timezone_get();
              $month = date('Y-m'); ?>
              <input type="month" name="filterBulan" value="<?= $month; ?>" class="form-control">
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                Close
              </button>
              <button type="submit" class="btn btn-primary">Tampil</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  <!-- edit -->
  <div class="modal fade" id="edit-temuan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel1">Edit Data</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="text-start">
          <div id="data_id_temuan"></div>
        </div>
      </div>
    </div>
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
    function dataidtemuan(a) {
      $.ajax({
        type: 'POST',
        url: 'edit.php',
        data: {
          id_temuan: a
        },
        success: function(response) {
          $('#data_id_temuan').html(response);
        }
      });
    }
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
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script type="text/javascript">
    $('.deletetemuan').click(function(e) {
      e.preventDefault();
      var id_temuan = $(this).val();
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
              'deletetemuan': true,
              'id_temuan': id_temuan,
            },
            success: function(response) {

            }
          });
          Swal.fire(
            'Deleted!',
            'Your file has been deleted.',
            'success'
          )
          $('#tr_' + id_temuan).hide(2000);
        }
      })
    });
  </script>
  <script>
    let btnvideo = document.querySelector('.btnvideo');
    btnvideo.onclick = function() {
      btnvideo.classList.add('active')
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