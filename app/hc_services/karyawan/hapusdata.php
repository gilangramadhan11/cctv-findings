<?php 
	require_once '../../../functions/db.php';
	session_start();
//hapus data karyawan
	$id_karyawan = $_GET['id_karyawan'];

	if(hapuskaryawan($id_karyawan)>=0){
        header('Location: ../app/hc_services/karyawan/lihat.php');
	} else {
        header('Location: ../app/hc_services/karyawan/lihat.php');
	}
	
	function hapuskaryawan($id_karyawan){
		global $koneksi;
		$hapus = "DELETE FROM karyawan WHERE id_karyawan = '$id_karyawan'";
		mysqli_query($koneksi,$hapus);	
	}
 ?> 