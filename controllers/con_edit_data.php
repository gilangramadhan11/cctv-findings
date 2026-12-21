<?php 
  //edit admin
  require_once "../functions/db.php";
  session_start();
 
   function upload(){
     $namafile = $_FILES['gambar']['name'];
     $ukuranfile = $_FILES['gambar']['size'];
     $error = $_FILES['gambar']['error'];
     $tmpname = $_FILES['gambar']['tmp_name'];

     //cek gambar diupload atau tidak
       if ($error === 4) {
            $_SESSION['status'] = 'Pilih Gambar Terlebih Dahulu';
            $_SESSION['status_code'] = "error";
            header('Location: ../account/profile.php');
            return false;
       }
     //cek yang diupload gambar
       $ekstensigambarvalid = ['jpg','jpeg','png'];
       $ektensigambar = explode('.', $namafile);
       $ektensigambar = strtolower(end($ektensigambar));
       if (!in_array($ektensigambar, $ekstensigambarvalid)) {
            $_SESSION['status'] = 'Gunakan File .jpg .jpeg .png';
            $_SESSION['status_code'] = "error";
            header('Location: ../account/profile.php');
            return false;
       }   
     //cek size terlalu besar
       if ( $ukuranfile > 1000000 ) {
            $_SESSION['status'] = 'Ukuran File Terlalu Besar ';
            $_SESSION['status_code'] = "error";
            header('Location: ../account/profile.php');
            return false;
       }
     //lolos siap upload
     //generate nama file
           $namafilebaru = uniqid();
           $namafilebaru .= '.';
           $namafilebaru .= $ektensigambar;

           move_uploaded_file($tmpname, '../assets/img/avatars/'.$namafilebaru);
           return $namafilebaru;
    }

  if(isset($_POST['edit'])){
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];
    $gambarlama = $_POST['gambarlama'];
    $level = $_POST['level'];
    $id_departemen = $_POST['id_departemen'];

    if ($_FILES['gambar']['error'] === 4) {
      $gambar = $gambarlama;
    } else {
      $gambar = upload();
    if (!$gambar) {
      return false;
    }
  $query = "SELECT * FROM admin WHERE id_admin = '$id'";
  $result = mysqli_query($koneksi,$query);
  $rowpersonal = mysqli_fetch_assoc($result);
  unlink('../assets/img/avatars/'.$rowpersonal['avatar']);
    }
    
    $query_update = "UPDATE admin SET nama='$nama',
                      username='$username',
                      password='$password',
                      email='$email',
                      level='$level',
                      avatar='$gambar',
                      id_departemen='$id_departemen' 
                    WHERE id_admin = '$id'";
  if (mysqli_query($koneksi,$query_update)) {

          $_SESSION['status'] = 'Data berhasil di update';
          $_SESSION['status_code'] = "success";
      header('Location: ../account/profile.php'); 
    }
  }

  function uploaduser(){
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
       $ekstensigambarvalid = ['jpg','jpeg','png'];
       $ektensigambar = explode('.', $namafile);
       $ektensigambar = strtolower(end($ektensigambar));
       if (!in_array($ektensigambar, $ekstensigambarvalid)) {
            $_SESSION['status'] = 'Gunakan File .jpg .jpeg .png';
            $_SESSION['status_code'] = "error";
            header('Location: ../account/user.php');
            return false;
       }   
     //cek size terlalu besar
       if ( $ukuranfile > 1000000 ) {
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

           move_uploaded_file($tmpname, '../assets/img/avatars/'.$namafilebaru);
           return $namafilebaru;
    }

  if(isset($_POST['edit-admin'])){
    $id = $_POST['id_admin'];
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];
    $gambarlama = $_POST['gambarlama'];
    $level = $_POST['level'];
    $id_departemen = $_POST['id_departemen'];
    

    if ($_FILES['gambar']['error'] === 4) {
      $gambar = $gambarlama;
    } else {
      $gambar = uploaduser();
    if (!$gambar) {
      return false;
    }
  $query = "SELECT * FROM admin WHERE id_admin = '$id'";
  $result = mysqli_query($koneksi,$query);
  $rowpersonal = mysqli_fetch_assoc($result);
  unlink('../assets/img_temuan/'.$rowpersonal['avatar']);
    }
    
    $query_update = "UPDATE admin SET nama='$nama',
                      username='$username',
                      password='$password',
                      email='$email',
                      level='$level',
                      id_departemen='$id_departemen',
                      avatar='$gambar' 
                    WHERE id_admin = '$id'";
  if (mysqli_query($koneksi,$query_update)) {

          $_SESSION['status'] = 'Data berhasil di update';
          $_SESSION['status_code'] = "success";
      header('Location: ../account/user.php'); 
    }else{
          $_SESSION['status'] = 'Data gagal di update';
          $_SESSION['status_code'] = "error";
      header('Location: ../account/user.php'); 
    }
  } 

  function uploadgambar(){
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
       $ekstensigambarvalid = ['jpg','jpeg','png'];
       $ektensigambar = explode('.', $namafile);
       $ektensigambar = strtolower(end($ektensigambar));
       if (!in_array($ektensigambar, $ekstensigambarvalid)) {
            $_SESSION['status'] = 'Gunakan File .jpg .jpeg .png';
            $_SESSION['status_code'] = "error";
            header('Location: ../app/cctv/temuan/lihat.php');
            return false;
       }   
     //cek size terlalu besar
       if ( $ukuranfile > 5000000 ) {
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

           move_uploaded_file($tmpname, '../assets/img_temuan/'.$namafilebaru);
           return $namafilebaru;
    }

    function uploadgambardetailtemuan(){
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
       $ekstensigambarvalid = ['jpg','jpeg','png'];
       $ektensigambar = explode('.', $namafile);
       $ektensigambar = strtolower(end($ektensigambar));
       if (!in_array($ektensigambar, $ekstensigambarvalid)) {
            $_SESSION['status'] = 'Gunakan File .jpg .jpeg .png';
            $_SESSION['status_code'] = "error";
            header('Location: ../app/cctv/temuan/lihat.php');
            return false;
       }   
     //cek size terlalu besar
       if ( $ukuranfile > 5000000 ) {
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

           move_uploaded_file($tmpname, '../assets/img_temuan/'.$namafilebaru);
           return $namafilebaru;
    }

    function uploadgambarpenyelesaian(){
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
       $ekstensigambarvalid = ['jpg','jpeg','png'];
       $ektensigambar = explode('.', $namafile);
       $ektensigambar = strtolower(end($ektensigambar));
       if (!in_array($ektensigambar, $ekstensigambarvalid)) {
            $_SESSION['status'] = 'Gunakan File .jpg .jpeg .png';
            $_SESSION['status_code'] = "error";
            header('Location: ../app/cctv/temuan/lihat.php');
            return false;
       }   
     //cek size terlalu besar
       if ( $ukuranfile > 5000000 ) {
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

           move_uploaded_file($tmpname, '../assets/img_temuan/'.$namafilebaru);
           return $namafilebaru;
    }

    function uploadvideo(){
      $namafile = $_FILES['video']['name'];
      $tmp = $_FILES['video']['tmp_name'];
      
      //cek yang diupload video
      $ekstensivideovalid = ['mp4','3gp','avi','mkv'];
      $ektensivideo = explode('.', $namafile);
      $ektensivideo = strtolower(end($ektensivideo));
      if (!in_array($ektensivideo, $ekstensivideovalid)) {
           $_SESSION['status'] = 'Gunakan File .mp4 .3gp .avi .mkv';
           $_SESSION['status_code'] = "error";
           header('Location: ../temuan/lihat.php');
           return false;
      } 

      $namafilebaru = uniqid();
      $namafilebaru .= '.';
      $namafilebaru .= $ektensivideo;
      move_uploaded_file($tmp, '../assets/videos/'.$namafilebaru);
      return $namafilebaru;
    }

  if(isset($_POST['edit-temuan'])){
    $id = $_POST['id_temuan'];
    $tanggal = $_POST['tanggal'];
    $gambarlama = $_POST['gambarlama'];
    $detail_gambarlama = $_POST['detail_gambarlama'];
    $videolama = $_POST['video_lama'];
    $gambarlama_penyelesaian = $_POST['gambarlama_penyelesaian'];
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
    $due_date = $_POST['due_date'];
    $no_nik = $_POST['no_nik'];
    $nama_karyawan = $_POST['nama_karyawan'];
    $status = $_POST['status'];
    $pic_feedback = $_POST['id_pic_feedback'];
    $keterangan_feedback = $_POST['keterangan_feedback'];

    if ($_FILES['gambar']['error'] === 4) {
      $gambar = $gambarlama;
      } else {
        $gambar = uploadgambar();
          if (!$gambar) {
            return false;
          }
      $query = "SELECT * FROM temuan WHERE id_temuan = '$id'";
      $result = mysqli_query($koneksi,$query);
      $rowtemuan = mysqli_fetch_assoc($result);
      unlink('../assets/img_temuan/'.$rowtemuan['gambar']);
      }

    if($_FILES['detail_gambar']['error'] === 4){
      $detail_gambar = $detail_gambarlama;
    }else{
      $detail_gambar = uploadgambardetailtemuan();
      if(!$detail_gambar){
        return false;
      }
    $query = "SELECT * FROM temuan WHERE id_temuan = '$id'";
    $result = mysqli_query($koneksi,$query);
    $rowtemuan = mysqli_fetch_assoc($result);
    unlink('../assets/img_temuan/'.$rowtemuan['detail_gambar']);
    }
    
    if($_FILES['video']['error'] === 4){
      $video = $videolama;
    }else{
      $video = uploadvideo();
      if(!$video){
        return false;
      }
    $query = "SELECT * FROM temuan WHERE id_temuan = '$id'";
    $result = mysqli_query($koneksi,$query);
    $rowtemuan = mysqli_fetch_assoc($result);
    unlink('../assets/videos/'.$rowtemuan['video']);
    }

    if($_FILES['gambar_penyelesaian']['error'] === 4){
      $gambar_penyelesaian = $gambarlama_penyelesaian;
    }else{
      $gambar_penyelesaian = uploadgambarpenyelesaian();
      if(!$gambar_penyelesaian){
        return false;
      }
    $query = "SELECT * FROM temuan WHERE id_temuan = '$id'";
    $result = mysqli_query($koneksi,$query);
    $rowtemuan = mysqli_fetch_assoc($result);
    unlink('../assets/img_temuan/'.$rowtemuan['gambar_penyelesaian']);
    }


    $query_update = "UPDATE temuan SET  tanggal='$tanggal',
                                        id_pic='$id_pic',
                                        id_pelanggaran='$id_pelanggaran',
                                        deskripsi='$deskripsi',
                                        5m='$m',
                                        klasifikasi='$klasifikasi',
                                        lokasi='$lokasi',
                                        waktu='$waktu',
                                        id_departemen='$id_departemen',
                                        atasan='$atasan',
                                        pica='$pica',
                                        pipa='$pipa',
                                        due_date='$due_date',
                                        no_nik='$no_nik',
                                        nama_karyawan='$nama_karyawan',
                                        status='$status',
                                        keterangan_feedback='$keterangan_feedback',
                                        gambar='$gambar',
                                        detail_gambar='$detail_gambar',
                                        video='$video',
                                        gambar_penyelesaian='$gambar_penyelesaian', 
                                        id_pic_feedback='$pic_feedback' 
                    WHERE id_temuan = '$id'";
  if (mysqli_query($koneksi,$query_update)) {
          $_SESSION['status'] = 'Data berhasil di update';
          $_SESSION['status_code'] = "success";
      header('Location: ../app/cctv/temuan/lihat.php'); 
    }else{
          $_SESSION['status'] = 'Data gagal di update';
          $_SESSION['status_code'] = "error";
      header('Location: ../app/cctv/temuan/lihat.php'); 
    }
  } 

//edit pelanggaran
if(isset($_POST['edit-pelanggaran'])){
    $id = $_POST['id_pelanggaran'];
    $pelanggaran = $_POST['pelanggaran'];
    
    $query_update = "UPDATE pelanggaran SET pelanggaran='$pelanggaran' WHERE id_pelanggaran = '$id'";
  if (mysqli_query($koneksi,$query_update)) {

          $_SESSION['status'] = 'Data berhasil di update';
          $_SESSION['status_code'] = "success";
      header("Location: ../app/cctv/pelanggaran/lihat.php"); 
    }
  } 

//edit departemen
if(isset($_POST['edit-departemen'])){
    $id = $_POST['id_departemen'];
    $departemen = $_POST['departemen'];
    $email = $_POST['email'];
    
    $query_update = "UPDATE departemen SET  departemen='$departemen',
                                            email='$email' WHERE id_departemen = '$id'";
  if (mysqli_query($koneksi,$query_update)) {

          $_SESSION['status'] = 'Data berhasil di update';
          $_SESSION['status_code'] = "success";
      header("Location: ../app/cctv/departemen/lihat.php"); 
    }
  } 

  //edit dvr
if(isset($_POST['edit-dvr'])){
    $id = $_POST['id_dvr'];
    $dvr = $_POST['dvr'];
    $jenis = $_POST['jenis'];
    
    $query_update = "UPDATE dvr SET  dvr='$dvr',
                                            jenis='$jenis' WHERE id_dvr = '$id'";
  if (mysqli_query($koneksi,$query_update)) {

          $_SESSION['status'] = 'Data berhasil di update';
          $_SESSION['status_code'] = "success";
      header("Location: ../app/cctv/dvr/lihat.php"); 
    }
  } 
  
  //edit kamera
if(isset($_POST['edit-kamera'])){
    $id = $_POST['id_kamera'];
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
    
    $query_update = "UPDATE kamera SET  id_dvr='$id_dvr',
                                        kamera='$kamera',
                                        resolusi='$resolusi',
                                        merk='$merk',
                                        nightvision='$nightvision',
                                        monitor='$monitor',
                                        no='$no',
                                        area='$area',
                                        sub_area='$sub_area',
                                        ip='$ip' WHERE id_kamera = '$id'";
  if (mysqli_query($koneksi,$query_update)) {

          $_SESSION['status'] = 'Data berhasil di update';
          $_SESSION['status_code'] = "success";
      header("Location: ../app/cctv/kamera/lihat.php"); 
    }
  } 

//edit pic
if(isset($_POST['edit-pic'])){
    $id = $_POST['id_pic'];
    $pic = $_POST['pic'];
    
    $query_update = "UPDATE pic SET pic='$pic' WHERE id_pic = '$id'";
  if (mysqli_query($koneksi,$query_update)) {

          $_SESSION['status'] = 'Data berhasil di update';
          $_SESSION['status_code'] = "success";
      header("Location: ../app/cctv/pic/lihat.php"); 
    }
  }

  //edit pic feedback
if(isset($_POST['edit-pic_feedback'])){
    $id = $_POST['id_pic_feedback'];
    $pic_feedback = $_POST['pic_feedback'];
    
    $query_update = "UPDATE pic_feedback SET pic_feedback='$pic_feedback' WHERE id_pic_feedback = '$id'";
  if (mysqli_query($koneksi,$query_update)) {

          $_SESSION['status'] = 'Data berhasil di update';
          $_SESSION['status_code'] = "success";
      header("Location: ../app/cctv/pic_feedback/lihat.php"); 
    }
  }

//edit pic serve
function uploadgambarpic(){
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
    $ekstensigambarvalid = ['jpg','jpeg','png'];
    $ektensigambar = explode('.', $namafile);
    $ektensigambar = strtolower(end($ektensigambar));
    if (!in_array($ektensigambar, $ekstensigambarvalid)) {
         $_SESSION['status'] = 'Gunakan File .jpg .jpeg .png';
         $_SESSION['status_code'] = "error";
         header('Location: ../app/cctv/temuan/lihat.php');
         return false;
    }   
  //cek size terlalu besar
    if ( $ukuranfile > 5000000 ) {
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

        move_uploaded_file($tmpname, '../assets/img_temuan/'.$namafilebaru);
        return $namafilebaru;
 }
    if(isset($_POST['edit-pic_serve'])){
    $id = $_POST['id_pic_serve'];
    $nik = $_POST['nik'];
    $pic = $_POST['pic_serve'];

    if ($_FILES['gambar']['error'] === 4) {
      $gambar = $gambarlama;
    } else {
      $gambar = uploadgambarpic();
        if (!$gambar) {
          return false;
        }
    $query = "SELECT * FROM pic_serve WHERE id_pic_serve = '$id'";
    $result = mysqli_query($koneksi,$query);
    $rowpic_serve = mysqli_fetch_assoc($result);
    unlink('../assets/img_temuan/'.$rowpic_serve['gambar']);
    }
    
    $query_update = "UPDATE pic_serve SET nik='$nik',
                                    pic_serve='$pic', 
                                    gambar='$gambar' WHERE id_pic_serve = '$id'";
  if (mysqli_query($koneksi,$query_update)) {

          $_SESSION['status'] = 'Data berhasil di update';
          $_SESSION['status_code'] = "success";
      header("Location: ../app/hc_services/pic_serve/view.php"); 
    }else{
        $_SESSION['status'] = 'Data gagal di update';
        $_SESSION['status_code'] = "error";
        header('Location: ../app/hc_services/pic_serve/view.php'); 
    }
  } 

  //edit karyawan
  if(isset($_POST['edit-karyawan'])){
    $id = $_POST['id_karyawan'];
    $nik = $_POST['nik'];
    $karyawan = $_POST['karyawan'];
    $departemen = $_POST['departemen'];
    
    
    $query_update = "UPDATE karyawan SET nik='$nik',
                                    nama='$karyawan', 
                                    departemen='$departemen' WHERE id_karyawan = '$id'";
  if (mysqli_query($koneksi,$query_update)) {

          $_SESSION['status'] = 'Data berhasil di update';
          $_SESSION['status_code'] = "success";
      header("Location: ../app/hc_services/karyawan/view.php"); 
    }else{
        $_SESSION['status'] = 'Data gagal di update';
        $_SESSION['status_code'] = "error";
        header('Location: ../app/hc_services/karyawan/view.php'); 
    }
  } 

  //edit keperluan
  if(isset($_POST['edit-keperluan'])){
    $id = $_POST['id_keperluan'];
    $keperluan = $_POST['keperluan'];
    $id_pic = $_POST['id_pic_serve'];
    
    
    $query_update = "UPDATE keperluan SET keperluan='$keperluan',
                                          id_pic_serve='$id_pic' 
                                      WHERE id_keperluan = '$id'";
  if (mysqli_query($koneksi,$query_update)) {

          $_SESSION['status'] = 'Data berhasil di update';
          $_SESSION['status_code'] = "success";
      header("Location: ../app/hc_services/keperluan/view.php"); 
    }else{
        $_SESSION['status'] = 'Data gagal di update';
        $_SESSION['status_code'] = "error";
        header('Location: ../app/hc_services/keperluan/view.php'); 
    }
  }

  //edit pelayanan
  if(isset($_POST['edit-pelayanan'])){
    $id = $_POST['id_pelayanan'];
    $nik = $_POST['nik'];
    $id_keperluan = $_POST['id_keperluan'];
    $id_pic_serve = $_POST['id_pic_serve'];
    $tanggal = $_POST['tanggal'];
    $jam = $_POST['jam'];
    $status = $_POST['status'];
    $keterangan = $_POST['keterangan'];

    if($status = "Close"){
    date_default_timezone_set('Asia/Jakarta');
    $jam_selesai = date("H:i:s");
    }else{
      $jam_selesai = '';
    }
    
    $query_update = "UPDATE pelayanan SET nik='$nik',
                                          id_keperluan = '$id_keperluan',  
                                          id_pic_serve='$id_pic_serve',
                                          tanggal='$tanggal',
                                          jam='$jam',
                                          jam_selesai='$jam_selesai',
                                          status='$status',
                                          keterangan='$keterangan' 
                                      WHERE id_pelayanan = '$id'";
  if (mysqli_query($koneksi,$query_update)) {

          $_SESSION['status'] = 'Data berhasil di update';
          $_SESSION['status_code'] = "success";
      header("Location: ../app/hc_services/pelayanan/view.php"); 
    }else{
        $_SESSION['status'] = 'Data gagal di update';
        $_SESSION['status_code'] = "error";
        header('Location: ../app/hc_services/pelayanan/view.php'); 
    }
  }   

 ?>