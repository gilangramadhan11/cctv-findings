<?php 
	//hapus data kamera
	require_once '../../../functions/db.php';
	session_start(); 
	$id_kamera = $_GET['id_kamera'];

	if(hapuskamera($id_kamera)>=0){
        header('Location: ../app/cctv/kamera/lihat.php');
	} else {
        header('Location: ../app/cctv/kamera/lihat.php');
	}
	
	function hapuskamera($id_kamera){
		global $koneksi;
		$hapus = "DELETE FROM kamera WHERE id_kamera = '$id_kamera'";
		mysqli_query($koneksi,$hapus);	
	}
	 ?>