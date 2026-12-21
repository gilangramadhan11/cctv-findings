<?php 
	require_once '../../../functions/db.php';
	session_start();
//hapus data keperluan
	$id_keperluan = $_GET['id_keperluan'];

	if(hapuskeperluan($id_keperluan)>=0){
        header('Location: ../app/hc_services/keperluan/lihat.php');
	} else {
        header('Location: ../app/hc_services/keperluan/lihat.php');
	}
	
	function hapuskeperluan($id_keperluan){
		global $koneksi;
		$hapus = "DELETE FROM keperluan WHERE id_keperluan = '$id_keperluan'";
		mysqli_query($koneksi,$hapus);	
	}
 ?> 