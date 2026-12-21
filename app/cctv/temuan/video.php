<?php
 //edit temuan 
  session_start();
  $id_temuan = $_POST['id_temuan'];
  $level = $_SESSION['level'];

  require_once "../../../functions/db.php";

    $query = "SELECT temuan.*, pic.*, pelanggaran.*, departemen.* FROM temuan 
      LEFT JOIN pic on temuan.id_pic = pic.id_pic 
      LEFT JOIN pelanggaran on temuan.id_pelanggaran = pelanggaran.id_pelanggaran 
      LEFT JOIN departemen on temuan.id_departemen = departemen.id_departemen
      WHERE id_temuan='$id_temuan'";
    $result = mysqli_query($koneksi,$query);
    $rowtemuan = mysqli_fetch_assoc($result);

    $id_pic = $rowtemuan['id_pic'];
    $id_departemen = $rowtemuan['id_departemen'];
    $id_pelanggaran = $rowtemuan['id_pelanggaran'];

 ?>

  <video src="../../../assets/videos/<?= $rowtemuan['video']?>" controls autoplay muted loop class="mx-auto" style="outline: none; border: 10px solid #000; box-shadow:0 15px 35px rgba(0,0,0,0.25); display:flex; justify-content: center; align-items:center; width:75%; margin-bottom:5%;" >
  </video>