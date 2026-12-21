<?php 
	//hapus data dvr
	require_once '../../../functions/db.php';
	session_start(); 
	$id_dvr = $_GET['id_dvr'];

	if(hapusdvr($id_dvr)>=0){
        header('Location: ../app/cctv/dvr/lihat.php');
	} else {
        header('Location: ../app/cctv/dvr/lihat.php');
	}
	
	function hapusdvr($id_dvr){
		global $koneksi;
		$hapus = "DELETE FROM dvr WHERE id_dvr = '$id_dvr'";
		mysqli_query($koneksi,$hapus);	
	}
	 ?>