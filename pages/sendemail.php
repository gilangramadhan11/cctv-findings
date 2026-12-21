<?php 
//mbta evet yivt qkgc 

//required phpmailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


require '../phpmailer/src/PHPMailer.php';
require '../phpmailer/src/Exception.php';
require '../phpmailer/src/SMTP.php';
//define name spaces

if(isset($_POST["sendemail"])){

	$mail = new PHPMailer(true);
	$mail->isSMTP();
	
	$mail->Host = "smtp.gmail.com";
	$mail->SMTPAuth = true;
	$mail->Username = 'laporancctv14@gmail.com';
	$mail->Password = 'mbtaevetyivtqkgc';
	$mail->SMTPSecure = 'ssl';
	$mail->Port = 465;
	$mail->isHTML(true);

	$mail->setFrom('laporancctv14@gmail.com');
	$mail->addAddress($_POST["email"]);
	$mail->Subject = $_POST["subject"];
	$mail->Body = $_POST["message"];

	$mail->send();

	echo "
	<script>
		alert('sent Success');
		document.location.href = 'send.php';
	</script>
	";
}
/*//create instance of phpmailer
$mail = new PHPMailer();
//set mailer to use smtp
$mail->isSMTP();
//define smtp host
$mail->Host = "smtp.gmail.com";
//enable smtp auth
$mail->SMTPAuth = "true";
//set type of encryption (ssl/tls)
$mail->SMTPSecure = "tls";
//set port to connect smtp
$mail->Port = "587";
//set gmail username
$mail->Username = "gefinadi197@gmail.com";
//set gmail password
$mail->Password = "Suci1234";
//set email subject
$mail->Subject = "Test Email";
//set sender email
$mail->setFrom("gefinadi197@gmail.com");
//Enable HTML
$mail->isHTML(true);
//attachment
$mail->addAttachment('');
//email body
$mail->Body ="<h1>THis heading</h><br><p> this pharagraph</p>";
//add recipient
$mail->addAddress("gefinadi197@gmail.com");
//finaly send email
if($mail->Send()){
	echo" email sent";
}else{
	echo"error";
}
//closing smtp connect
$mail->smtpClose();*/
 ?>

 