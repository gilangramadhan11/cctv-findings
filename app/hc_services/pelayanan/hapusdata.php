<?php 
	require_once '../../../functions/db.php';
	session_start();
//hapus data pelayanan
	$id_pelayanan = $_GET['id_pelayanan'];

	if(hapuspelayanan($id_pelayanan)>=0){
        header('Location: ../app/hc_services/pelayanan/lihat.php');
	} else {
        header('Location: ../app/hc_services/pelayanan/lihat.php');
	}
	
	function hapuspelayanan($id_pelayanan){
		global $koneksi;
		$hapus = "DELETE FROM pelayanan WHERE id_pelayanan = '$id_pelayanan'";
		mysqli_query($koneksi,$hapus);	
	}
 ?> 