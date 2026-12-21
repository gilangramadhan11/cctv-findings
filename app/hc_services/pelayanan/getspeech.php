<?php 
	require_once '../../../functions/db.php';
	session_start();
	$id_pelayanan = $_GET['id_pelayanan'];

	$querypelayanan="SELECT * FROM pelayanan WHERE id_pelayanan = '$id_pelayanan'";
    $hasilpelayanan = mysqli_query($koneksi,$querypelayanan);
    $rowpelayanan=mysqli_fetch_assoc($hasilpelayanan);

    $nik = $rowpelayanan['nik'];
	
	$querykaryawan="SELECT * FROM karyawan WHERE nik = '$nik'";
    $hasilkaryawan = mysqli_query($koneksi,$querykaryawan);
    $rowkaryawan=mysqli_fetch_assoc($hasilkaryawan);  

    $nama = $rowkaryawan['nama'];
    
		$txt=$nama . 'silahkan masuk' . $no;
		$txt=htmlspecialchars($txt);
		$txt=rawurlencode($txt);
		$html=file_get_contents('https://translate.google.com.vn/translate_tts?ie=UTF-8&client=tw-ob&q='.$txt.'&tl=id');
		$player="<audio controls='controls' autoplay><source src='data:audio/mpeg;base64,".base64_encode($html)."''></audio>";
		echo $player;
 ?>