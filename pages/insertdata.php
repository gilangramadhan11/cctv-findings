<!-- registrasi -->
<?php
session_start();
$id_departemen = $_SESSION['id_departemen'];
//menghubungkan dengan database
require_once '../functions/db.php';

//required phpmailer

//memasukan data yang di input ke database
if (isset($_POST['submit'])) {
  $nama = $_POST['nama'];
  $avatar = '3.png';
  $username = $_POST['username'];
  $email = $_POST['email'];
  $password = $_POST['password'];
  $level = $_POST['level'];
  $id_departemen = $_POST['id_departemen'];
  /*$password = password_hash($password, PASSWORD_DEFAULT);*/
  $password = md5($password);

  if (!empty(trim($nama)) && !empty(trim($username)) && !empty(trim($password)) && !empty(trim($level)) && !empty(trim($id_departemen))) {
    $query_insert = "INSERT INTO admin(nama,email,username,password,level,avatar,id_departemen) VALUES ('$nama','$email','$username','$password','$level','$avatar','$id_departemen')";
    if (mysqli_query($koneksi, $query_insert)) {
      $_SESSION['status_login'] = 'Sign in successfully';
      $_SESSION['status_code'] = "success";
      header('Location: ../login.php');
    } else {
      $_SESSION['status'] = 'Data gagal disimpan';
      $_SESSION['status_code'] = "error";
      header('Location: ../register.php');
    }
  } else {
    $_SESSION['status'] = 'Data tidak boleh kosong';
    $_SESSION['status_code'] = "error";
    header('Location: ../register.php');
  }
}
//tambah pelanggaran
if (isset($_POST["tambah-pelanggaran"])) {
  $pelanggaran = $_POST['pelanggaran'];

  if (!empty(trim($pelanggaran))) {

    $query_insert = "INSERT INTO pelanggaran(pelanggaran) VALUES ('$pelanggaran')";
    if (mysqli_query($koneksi, $query_insert)) {
      $_SESSION['status'] = 'Data berhasil disimpan';
      $_SESSION['status_code'] = "success";
      header('Location: ../app/cctv/pelanggaran/lihat.php');
    } else {
      $_SESSION['status'] = 'Data gagal disimpan';
      $_SESSION['status_code'] = "error";
      header('Location: ../app/cctv/pelanggaran/lihat.php');
    }
  } else {
    $_SESSION['status'] = 'Data tidak boleh kosong';
    $_SESSION['status_code'] = "error";
    header('Location: ../app/cctv/pelanggaran/lihat.php');
  }
}

function uploaduser()
{
  $namafile = $_FILES['gambar']['name'];
  $ukuranfile = $_FILES['gambar']['size'];
  $error = $_FILES['gambar']['error'];
  $tmpname = $_FILES['gambar']['tmp_name'];

  //cek gambar diupload atau tidak
  if ($error === 4) {
    $_SESSION['status'] = 'Pilih Gambar Terlebih Dahulu';
    $_SESSION['status_code'] = "error";
    header('Location: ../account/user.php');
    return false;
  }
  //cek yang diupload gambar
  $ekstensigambarvalid = ['jpg', 'jpeg', 'png'];
  $ektensigambar = explode('.', $namafile);
  $ektensigambar = strtolower(end($ektensigambar));
  if (!in_array($ektensigambar, $ekstensigambarvalid)) {
    $_SESSION['status'] = 'Gunakan File .jpg .jpeg .png';
    $_SESSION['status_code'] = "error";
    header('Location: ../account/user.php');
    return false;
  }
  //cek size terlalu besar
  if ($ukuranfile > 1000000) {
    $_SESSION['status'] = 'Ukuran File Terlalu Besar ';
    $_SESSION['status_code'] = "error";
    header('Location: ../account/user.php');
    return false;
  }
  //lolos siap upload
  //generate nama file
  $namafilebaru = uniqid();
  $namafilebaru .= '.';
  $namafilebaru .= $ektensigambar;

  move_uploaded_file($tmpname, '../assets/img/avatars/' . $namafilebaru);
  return $namafilebaru;
}

if (isset($_POST['tambah-user'])) {
  $nama = $_POST['nama'];
  $username = $_POST['username'];
  $password = $_POST['password'];
  $email = $_POST['email'];
  $gambarlama = '3.png';
  $level = $_POST['level'];
  $id_departemen = $_POST['id_departemen'];
  $id_pic_serve = $_POST['id_pic_serve'];
  $password = md5($password);
  //upload gambar
  if ($_FILES['gambar']['error'] === 4) {
    $gambar = $gambarlama;
  } else {
    $gambar = uploaduser();
    if (!$gambar) {
      return false;
    }
  }
  if (!empty(trim($nama)) && !empty(trim($username)) && !empty(trim($password)) && !empty(trim($level)) && !empty(trim($id_departemen))) {
    $query_insert = "INSERT INTO admin(nama,email,username,password,level,avatar,id_departemen,id_pic_serve) VALUES ('$nama','$email','$username','$password','$level','$gambar','$id_departemen','$id_pic_serve')";
    if (mysqli_query($koneksi, $query_insert)) {
      $_SESSION['status'] = 'Data berhasil disimpan';
      $_SESSION['status_code'] = "success";
      header('Location: ../account/user.php');
    } else {
      $_SESSION['status'] = 'Data gagal disimpan';
      $_SESSION['status_code'] = "error";
      header('Location: ../account/user.php');
    }
  } else {
    $_SESSION['status'] = 'Data tidak boleh kosong';
    $_SESSION['status_code'] = "error";
    header('Location: ../account/user.php');
  }
}

//tambah departemen
if (isset($_POST["tambah-departemen"])) {
  $departemen = $_POST['departemen'];
  $email = $_POST['email'];

  if (!empty(trim($departemen))) {
    $query_insert = "INSERT INTO departemen(departemen,email) VALUES ('$departemen','$email')";
    if (mysqli_query($koneksi, $query_insert)) {
      $_SESSION['status'] = 'Data berhasil disimpan';
      $_SESSION['status_code'] = "success";
      header('Location: ../app/cctv/departemen/lihat.php');
    } else {
      $_SESSION['status'] = 'Data gagal disimpan';
      $_SESSION['status_code'] = "error";
      header('Location: ../app/cctv/departemen/lihat.php');
    }
  } else {
    $_SESSION['status'] = 'Data tidak boleh kosong';
    $_SESSION['status_code'] = "error";
    header('Location: ../app/cctv/departemen/lihat.php');
  }
}

//tambah dvr
if (isset($_POST["tambah-dvr"])) {
  $dvr = $_POST['dvr'];
  $jenis = $_POST['jenis'];

  if (!empty(trim($dvr))) {
    $query_insert = "INSERT INTO dvr(dvr,jenis) VALUES ('$dvr','$jenis')";
    if (mysqli_query($koneksi, $query_insert)) {
      $_SESSION['status'] = 'Data berhasil disimpan';
      $_SESSION['status_code'] = "success";
      header('Location: ../app/cctv/dvr/lihat.php');
    } else {
      $_SESSION['status'] = 'Data gagal disimpan';
      $_SESSION['status_code'] = "error";
      header('Location: ../app/cctv/dvr/lihat.php');
    }
  } else {
    $_SESSION['status'] = 'Data tidak boleh kosong';
    $_SESSION['status_code'] = "error";
    header('Location: ../app/cctv/dvr/lihat.php');
  }
}

//tambah kamera
if (isset($_POST["tambah-kamera"])) {
  $id_dvr = $_POST['id_dvr'];
  $kamera = $_POST['kamera'];
  $resolusi = $_POST['resolusi'];
  $merk = $_POST['merk'];
  $nightvision = $_POST['nightvision'];
  $monitor = $_POST['monitor'];
  $no = $_POST['no'];
  $area = $_POST['area'];
  $sub_area = $_POST['sub'];
  $ip = $_POST['ip'];

  if (!empty(trim($kamera))) {
    $query_insert = "INSERT INTO kamera(id_dvr,kamera,resolusi,merk,nightvision,monitor,no,area,sub_area,ip) VALUES ('$id_dvr','$kamera','$resolusi','$merk','$nightvision','$monitor','$no','$area','$sub_area','$ip')";
    if (mysqli_query($koneksi, $query_insert)) {
      $_SESSION['status'] = 'Data berhasil disimpan';
      $_SESSION['status_code'] = "success";
      header('Location: ../app/cctv/kamera/lihat.php');
    } else {
      $_SESSION['status'] = 'Data gagal disimpan';
      $_SESSION['status_code'] = "error";
      header('Location: ../app/cctv/kamera/lihat.php');
    }
  } else {
    $_SESSION['status'] = 'Data tidak boleh kosong';
    $_SESSION['status_code'] = "error";
    header('Location: ../app/cctv/kamera/lihat.php');
  }
}

//tambah pic
if (isset($_POST["tambah-pic"])) {
  $pic = $_POST['pic'];

  if (!empty(trim($pic))) {

    $query_insert = "INSERT INTO pic(pic) VALUES ('$pic')";
    if (mysqli_query($koneksi, $query_insert)) {
      $_SESSION['status'] = 'Data berhasil disimpan';
      $_SESSION['status_code'] = "success";
      header('Location: ../app/cctv/pic/lihat.php');
    } else {
      $_SESSION['status'] = 'Data gagal disimpan';
      $_SESSION['status_code'] = "error";
      header('Location: ../app/cctv/pic/lihat.php');
    }
  } else {
    $_SESSION['status'] = 'Data tidak boleh kosong';
    $_SESSION['status_code'] = "error";
    header('Location: ../app/cctv/pic/lihat.php');
  }
}

//tambah pic_feedback
if (isset($_POST["tambah-pic_feedback"])) {
  $pic_feedback = $_POST['pic_feedback'];

  if (!empty(trim($pic_feedback))) {

    $query_insert = "INSERT INTO pic_feedback(pic_feedback) VALUES ('$pic_feedback')";
    if (mysqli_query($koneksi, $query_insert)) {
      $_SESSION['status'] = 'Data berhasil disimpan';
      $_SESSION['status_code'] = "success";
      header('Location: ../app/cctv/pic_feedback/lihat.php');
    } else {
      $_SESSION['status'] = 'Data gagal disimpan';
      $_SESSION['status_code'] = "error";
      header('Location: ../app/cctv/pic_feedback/lihat.php');
    }
  } else {
    $_SESSION['status'] = 'Data tidak boleh kosong';
    $_SESSION['status_code'] = "error";
    header('Location: ../app/cctv/pic_feedback/lihat.php');
  }
}

//tambah temuan
function uploadgambartemuan()
{
  $namafile = $_FILES['gambar']['name'];
  $ukuranfile = $_FILES['gambar']['size'];
  $error = $_FILES['gambar']['error'];
  $tmpname = $_FILES['gambar']['tmp_name'];
  //cek gambar diupload atau tidak
  if ($error === 4) {
    $_SESSION['status'] = 'Pilih Gambar Terlebih Dahulu';
    $_SESSION['status_code'] = "error";
    header('Location: ../app/cctv/temuan/lihat.php');
    return false;
  }
  //cek yang diupload gambar
  $ekstensigambarvalid = ['jpg', 'jpeg', 'png'];
  $ektensigambar = explode('.', $namafile);
  $ektensigambar = strtolower(end($ektensigambar));
  if (!in_array($ektensigambar, $ekstensigambarvalid)) {
    $_SESSION['status'] = 'Gunakan File .jpg .jpeg .png';
    $_SESSION['status_code'] = "error";
    header('Location: ../app/cctv/temuan/lihat.php');
    return false;
  }
  //cek size terlalu besar
  if ($ukuranfile > 5000000) {
    $_SESSION['status'] = 'Ukuran File Terlalu Besar ';
    $_SESSION['status_code'] = "error";
    header('Location: ../app/cctv/temuan/lihat.php');
    return false;
  }
  //lolos siap upload
  //generate nama file
  $namafilebaru = uniqid();
  $namafilebaru .= '.';
  $namafilebaru .= $ektensigambar;

  move_uploaded_file($tmpname, '../assets/img_temuan/' . $namafilebaru);
  return $namafilebaru;
}

function uploadgambardetailtemuan()
{
  $namafile = $_FILES['detail_gambar']['name'];
  $ukuranfile = $_FILES['detail_gambar']['size'];
  $error = $_FILES['detail_gambar']['error'];
  $tmpname = $_FILES['detail_gambar']['tmp_name'];

  //cek gambar diupload atau tidak
  if ($error === 4) {
    $_SESSION['status'] = 'Pilih Gambar Terlebih Dahulu';
    $_SESSION['status_code'] = "error";
    header('Location: ../app/cctv/temuan/lihat.php');
    return false;
  }
  //cek yang diupload gambar
  $ekstensigambarvalid = ['jpg', 'jpeg', 'png'];
  $ektensigambar = explode('.', $namafile);
  $ektensigambar = strtolower(end($ektensigambar));
  if (!in_array($ektensigambar, $ekstensigambarvalid)) {
    $_SESSION['status'] = 'Gunakan File .jpg .jpeg .png';
    $_SESSION['status_code'] = "error";
    header('Location: ../app/cctv/temuan/lihat.php');
    return false;
  }
  //cek size terlalu besar
  if ($ukuranfile > 5000000) {
    $_SESSION['status'] = 'Ukuran File Terlalu Besar ';
    $_SESSION['status_code'] = "error";
    header('Location: ../app/cctv/temuan/lihat.php');
    return false;
  }
  //lolos siap upload
  //generate nama file
  $namafilebaru = uniqid();
  $namafilebaru .= '.';
  $namafilebaru .= $ektensigambar;

  move_uploaded_file($tmpname, '../assets/img_temuan/' . $namafilebaru);
  return $namafilebaru;
}

function uploadvideo()
{
  $namafile = $_FILES['video']['name'];
  $tmp = $_FILES['video']['tmp_name'];

  //cek yang diupload video
  $ekstensivideovalid = ['mp4', '3gp', 'avi', 'mkv'];
  $ektensivideo = explode('.', $namafile);
  $ektensivideo = strtolower(end($ektensivideo));
  if (!in_array($ektensivideo, $ekstensivideovalid)) {
    $_SESSION['status'] = 'Gunakan File .mp4 .3gp .avi .mkv';
    $_SESSION['status_code'] = "error";
    header('Location: ../app/cctv/temuan/lihat.php');
    return false;
  }

  $namafilebaru = uniqid();
  $namafilebaru .= '.';
  $namafilebaru .= $ektensivideo;
  move_uploaded_file($tmp, '../assets/videos/' . $namafilebaru);
  return $namafilebaru;
}

function uploadgambarpenyelesaian()
{
  $namafile = $_FILES['gambar_penyelesaian']['name'];
  $ukuranfile = $_FILES['gambar_penyelesaian']['size'];
  $error = $_FILES['gambar_penyelesaian']['error'];
  $tmpname = $_FILES['gambar_penyelesaian']['tmp_name'];

  //cek gambar diupload atau tidak
  if ($error === 4) {
    $_SESSION['status'] = 'Pilih Gambar Terlebih Dahulu';
    $_SESSION['status_code'] = "error";
    header('Location: ../app/cctv/temuan/lihat.php');
    return false;
  }
  //cek yang diupload gambar
  $ekstensigambarvalid = ['jpg', 'jpeg', 'png'];
  $ektensigambar = explode('.', $namafile);
  $ektensigambar = strtolower(end($ektensigambar));
  if (!in_array($ektensigambar, $ekstensigambarvalid)) {
    $_SESSION['status'] = 'Gunakan File .jpg .jpeg .png';
    $_SESSION['status_code'] = "error";
    header('Location: ../app/cctv/temuan/lihat.php');
    return false;
  }
  //cek size terlalu besar
  if ($ukuranfile > 5000000) {
    $_SESSION['status'] = 'Ukuran File Terlalu Besar ';
    $_SESSION['status_code'] = "error";
    header('Location: ../app/cctv/temuan/lihat.php');
    return false;
  }
  //lolos siap upload
  //generate nama file
  $namafilebaru = uniqid();
  $namafilebaru .= '.';
  $namafilebaru .= $ektensigambar;

  move_uploaded_file($tmpname, '../assets/img_temuan/' . $namafilebaru);
  return $namafilebaru;
}

if (isset($_POST["tambah-temuan"])) {
  $tanggal = $_POST['tanggal'];
  $id_pic = $_POST['id_pic'];
  $id_pelanggaran = $_POST['id_pelanggaran'];
  $deskripsi = $_POST['deskripsi'];
  $m = $_POST['m'];
  $klasifikasi = $_POST['klasifikasi'];
  $lokasi = $_POST['lokasi'];
  $waktu = $_POST['waktu'];
  $id_departemen = $_POST['id_departemen'];
  $atasan = $_POST['atasan'];
  $pica = $_POST['pica'];
  $pipa = $_POST['pipa'];
  $due_date = NULL;
  $no_nik = $_POST['no_nik'];
  $nama_karyawan = $_POST['nama_karyawan'];
  $status = "Open";
  $pic_feedback = NULL;
  $keterangan_feedback = $_POST['keterangan_feedback'];

  $gambar = uploadgambartemuan();
  if (!$gambar) {
    return false;
  }

  if ($_FILES['detail_gambar']['error'] === 4) {
    $detail_gambar = "";
  } else {
    $detail_gambar = uploadgambardetailtemuan();
  }

  if ($_FILES['video']['error'] === 4) {
    $video = "";
  } else {
    $video = uploadvideo();
  }

  if ($_FILES['gambar_penyelesaian']['error'] === 4) {
    $gambar_penyelesaian = "";
  } else {
    $gambar_penyelesaian = uploadgambarpenyelesaian();
  }

  if (!empty(trim($gambar)) && !empty(trim($id_pic)) && !empty(trim($id_pelanggaran)) && !empty(trim($id_departemen)) && !empty(trim($status))) {
    $query_insert = "INSERT INTO temuan(tanggal,
                                            id_pic,
                                            gambar,
                                            detail_gambar,
                                            video,
                                            id_pelanggaran,
                                            deskripsi,
                                            5m,
                                            klasifikasi,
                                            lokasi,
                                            waktu,
                                            id_departemen,
                                            atasan,
                                            pica,
                                            pipa,
                                            gambar_penyelesaian,
                                            due_date,
                                            no_nik,
                                            nama_karyawan,
                                            status,
                                            id_pic_feedback,
                                            keterangan_feedback) 
                          VALUES ('$tanggal',
                                  '$id_pic',
                                  '$gambar',
                                  '$detail_gambar',
                                  '$video',
                                  '$id_pelanggaran',
                                  '$deskripsi',
                                  '$m',
                                  '$klasifikasi',
                                  '$lokasi',
                                  '$waktu',
                                  '$id_departemen',
                                  '$atasan',
                                  '$pica',
                                  '$pipa',
                                  '$gambar_penyelesaian',
                                  '$due_date',
                                  '$no_nik',
                                  '$nama_karyawan',
                                  '$status',
                                  '$id_pic_feedback',
                                  '$keterangan_feedback')";
    if (mysqli_query($koneksi, $query_insert)) {

      include '../includes/send.php';

      $_SESSION['status'] = 'Data berhasil disimpan';
      $_SESSION['status_code'] = "success";
      header('Location: ../app/cctv/temuan/lihat.php');
    } else {
      $_SESSION['status'] = 'Data gagal disimpan';
      $_SESSION['status_code'] = "error";
      header('Location: ../app/cctv/temuan/lihat.php');
    }
  } else {
    $_SESSION['status'] = 'Data tidak boleh kosong';
    $_SESSION['status_code'] = "error";
    header('Location: ../app/cctv/temuan/lihat.php');
  }
}

//tambah karyawan
if (isset($_POST["tambah-karyawan"])) {
  $nik = $_POST['nik'];
  $karyawan = $_POST['karyawan'];
  $departemen = $_POST['departemen'];

  if (!empty(trim($nik))) {

    $query_insert = "INSERT INTO karyawan(nik,nama,departemen) VALUES ('$nik','$karyawan','$departemen')";
    if (mysqli_query($koneksi, $query_insert)) {
      $_SESSION['status'] = 'Data berhasil disimpan';
      $_SESSION['status_code'] = "success";
      header('Location: ../app/hc_services/karyawan/view.php');
    } else {
      $_SESSION['status'] = 'Data gagal disimpan';
      $_SESSION['status_code'] = "error";
      header('Location: ../app/hc_services/karyawan/view.php');
    }
  } else {
    $_SESSION['status'] = 'Data tidak boleh kosong';
    $_SESSION['status_code'] = "error";
    header('Location: ../app/hc_services/karyawan/view.php');
  }
}

//tambah pic
if (isset($_POST["tambah-pic_serve"])) {
  $nik = $_POST['nik'];
  $pic = $_POST['pic_serve'];
  $gambar = '3.png';

  if (!empty(trim($nik))) {

    $query_insert = "INSERT INTO pic_serve(nik,pic_serve,gambar) VALUES ('$nik','$pic','$gambar')";
    if (mysqli_query($koneksi, $query_insert)) {
      $_SESSION['status'] = 'Data berhasil disimpan';
      $_SESSION['status_code'] = "success";
      header('Location: ../app/hc_services/pic_serve/view.php');
    } else {
      $_SESSION['status'] = 'Data gagal disimpan';
      $_SESSION['status_code'] = "error";
      header('Location: ../app/hc_services/pic_serve/view.php');
    }
  } else {
    $_SESSION['status'] = 'Data tidak boleh kosong';
    $_SESSION['status_code'] = "error";
    header('Location: ../app/hc_services/pic_serve/view.php');
  }
}

//tambah keperluan
if (isset($_POST["tambah-keperluan"])) {
  $keperluan = $_POST['keperluan'];
  $id_pic = $_POST['id_pic_serve'];

  if (!empty(trim($id_pic))) {

    $query_insert = "INSERT INTO keperluan(keperluan,id_pic_serve) VALUES ('$keperluan','$id_pic')";
    if (mysqli_query($koneksi, $query_insert)) {
      $_SESSION['status'] = 'Data berhasil disimpan';
      $_SESSION['status_code'] = "success";
      header('Location: ../app/hc_services/keperluan/view.php');
    } else {
      $_SESSION['status'] = 'Data gagal disimpan';
      $_SESSION['status_code'] = "error";
      header('Location: ../app/hc_services/keperluan/view.php');
    }
  } else {
    $_SESSION['status'] = 'Data tidak boleh kosong';
    $_SESSION['status_code'] = "error";
    header('Location: ../app/hc_services/keperluan/view.php');
  }
}

//tambah pelayanan
if (isset($_POST["tambah-pelayanan"])) {
  $nik = $_POST['nik'];
  $id_pic_serve = $_POST['id_pic_serve'];
  $id_keperluan = $_POST['id_keperluan'];
  date_default_timezone_set('Asia/Jakarta');
  $tanggal = date("Y-m-d");
  $jam = date("H:i:s");
  $status = 'Open';

  if (!empty(trim($id_pic_serve))) {

    $query_insert = "INSERT INTO pelayanan(nik,id_keperluan,id_pic_serve,tanggal,jam,status) VALUES ('$nik','$id_keperluan','$id_pic_serve','$tanggal','$jam','$status')";
    if (mysqli_query($koneksi, $query_insert)) {
      $_SESSION['id_daftar_pic_serve'] = $id_pic_serve;
      $_SESSION['status'] = 'Data berhasil disimpan';
      $_SESSION['status_code'] = "success";
      header('Location: ../app/hc_services/pelayanan/view.php');
    } else {
      $_SESSION['status'] = 'Data gagal disimpan';
      $_SESSION['status_code'] = "error";
      header('Location: ../app/hc_services/pelayanan/view.php');
    }
  } else {
    $_SESSION['status'] = 'Data tidak boleh kosong';
    $_SESSION['status_code'] = "error";
    header('Location: ../app/hc_services/pelayanan/view.php');
  }
}
//tambah pelayanan di landing page
if (isset($_POST["tambah-pelayanan-lp"])) {
  $nik = $_POST['nik'];
  $id_pic_serve = $_POST['id_pic_serve'];
  $id_keperluan = $_POST['id_keperluan'];
  date_default_timezone_set('Asia/Jakarta');
  $tanggal = date("Y-m-d");
  $jam = date("H:i:s");
  $status = 'Open';
  $keterangan = '';
  if (!empty(trim($id_pic_serve)) && !empty(trim($nik)) && !empty(trim($id_keperluan))) {

    $query_insert = "INSERT INTO pelayanan(nik,id_keperluan,id_pic_serve,tanggal,jam,status,keterangan) VALUES ('$nik','$id_keperluan','$id_pic_serve','$tanggal','$jam','$status','$keterangan')";
    if (mysqli_query($koneksi, $query_insert)) {
      $_SESSION['id_daftar_pic_serve'] = $id_pic_serve;
      $_SESSION['status'] = 'Pendaftaran berhasil, Silahkan menunggu pemanggilan';
      $_SESSION['status_code'] = "success";
      header('Location: ../landing-page.php');
    } else {
      $_SESSION['status'] = 'Data gagal disimpan';
      $_SESSION['status_code'] = "error";
      header('Location: ../landing-page.php');
    }
  } else {
    $_SESSION['status'] = 'Data NIK, PIC & Keperluan tidak boleh kosong';
    $_SESSION['status_code'] = "error";
    header('Location: ../landing-page.php');
  }
}

//INSERT EXCEL TO MYSQL
if (isset($_POST["import"])) {
  $fileName = $_FILES["excel"]["name"];
  $fileExtension = explode('.', $fileName);
  $fileExtension = strtolower(end($fileExtension));
  $newFileName = date("Y.m.d") . " - " . date("h.i.sa") . "." . $fileExtension;

  $targetDirectory = "../includes/uploads/" . $newFileName;
  move_uploaded_file($_FILES['excel']['tmp_name'], $targetDirectory);

  error_reporting(0);
  ini_set('display_errors', 0);

  require '../includes/excelReader/excel_reader2.php';
  require '../includes/excelReader/SpreadsheetReader.php';

  $reader = new SpreadsheetReader($targetDirectory);
  foreach ($reader as $key => $row) {
    $nik = $row[0];
    $nama = $row[1];
    $departemen = $row[2];
    $ceknik = mysqli_num_rows(mysqli_query($koneksi, "SELECT nik FROM karyawan WHERE nik='$nik'"));

    if ($ceknik > 0) {
      $_SESSION['status'] = 'Nik ' . $nik . ' sudah ada';
      $_SESSION['status_code'] = "error";
      header('Location: ../app/hc_services/karyawan/view.php');
    } else {
      mysqli_query($koneksi, "INSERT INTO karyawan VALUES('', '$nik', '$nama', '$departemen')");
      $_SESSION['status'] = 'Data berhasil diupload';
      $_SESSION['status_code'] = "success";
      header('Location: ../app/hc_services/karyawan/view.php');
    }
  }
}
?>