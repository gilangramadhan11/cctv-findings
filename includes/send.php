<?php 
    $id_departemen = $_SESSION['id_departemen'];
    //menghubungkan dengan database
    require_once '../functions/db.php';

    //required phpmailer
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    use PHPMailer\PHPMailer\SMTP;

    //define name spaces
    require '../phpmailer/src/PHPMailer.php';
    require '../phpmailer/src/Exception.php';
    require '../phpmailer/src/SMTP.php';

    $queryuser = "SELECT * FROM admin WHERE id_departemen = '$id_departemen'";
    $resultuser = mysqli_query($koneksi,$queryuser);

    $mail = new PHPMailer;
    $mail->isSMTP();

    $nama_pengirim = 'Team CCTV';
    $mail->Host = "mail.nabatisnack.co.id";
    $mail->SMTPAuth = true;
    $mail->Username = 'cs.hrdcclk@nabatisnack.co.id';
    $mail->Password = 'NBT5TK?&j4a';
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;
    $mail->isHTML(true);

    /*$mail->Host = "smtp.gmail.com";
    $mail->SMTPAuth = true;
    $mail->Username = 'laporancctv14@gmail.com';
    $mail->Password = 'mbtaevetyivtqkgc';
    $mail->SMTPSecure = 'ssl';
    $mail->Port = 465;
    $mail->isHTML(true);*/

    $querypelanggaran = "SELECT * FROM pelanggaran WHERE id_pelanggaran='$id_pelanggaran'";
    $resultpelanggaran = mysqli_query($koneksi,$querypelanggaran);
    $rowpelanggaran = mysqli_fetch_assoc($resultpelanggaran);

    $querydepartemen = "SELECT * FROM departemen WHERE id_departemen='$id_departemen'";
    $resultdepartemen = mysqli_query($koneksi,$querydepartemen);
    $rowdepartemen = mysqli_fetch_assoc($resultdepartemen);

    $emailpenerima = $rowdepartemen['email'];

    $subject = "Laporan CCTV " . $tanggal;
    $message = '<h1 style="text-align: center;">Laporan Temuan CCTV</h1> 
                  <hr>
                  <br>
                  <table border="1" cellpadding="10" cellspacing="0" align="center">
                    <thead>
                        <tr>
                            <th>Direct Report</th>
                            <td>User ('.$rowdepartemen["departemen"].')</td>
                        </tr>
                        <tr>
                            <th>Tanggal</th>
                            <td>'.$tanggal.'</td>
                        </tr>
                        <tr>
                            <th>Kategori</th>
                            <td>'.$rowpelanggaran["pelanggaran"].'</td>
                        </tr>
                        <tr>
                            <th>Deskripsi</th>
                            <td>'.$deskripsi.'</td>
                        </tr>
                        <tr>
                            <th>Departemen</th>
                            <td>'.$rowdepartemen["departemen"].'</td>
                        </tr>
                        <tr>
                            <th>Lokasi</th>
                            <td>'.$lokasi.'</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td style="color:red">'.$status.'</td>
                        </tr>
                    </thead>
                  </table>
                  <br>
                  <p>For more information, please login to your account
                    <a href="https://localhost/cctv_nabati/login.php">Login</a>
                  </p>
                  <br>
                  <p>Thank you</p>
                  <p>Best Regards,</p>
                  <p>Team CCTV</p>
                ';

    $mail->setFrom('cs.hrdcclk@nabatisnack.co.id', $nama_pengirim);
    /*$mail->setFrom('adm_personalia_ccl@nabatisnack.co.id');*/
    /*while ($email=mysqli_fetch_assoc($resultuser)) {
      $mail->addBCC($email['email']);
    $mail->addAddress('$emailpenerima');
    }*/

    $mail->addAddress('laporancctv14@gmail.com');
    $mail->Subject = $subject;
    $mail->Body = $message;
    $mail->send();
 ?>