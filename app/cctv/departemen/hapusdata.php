<?php 
	//hapus data departemen
	require_once '../../../functions/db.php';
	session_start(); 
	$id_departemen = $_GET['id_departemen'];

	if(hapusdepartemen($id_departemen)>=0){
        header('Location: ../app/cctv/departemen/lihat.php');
	} else {
        header('Location: ../app/cctv/departemen/lihat.php');
	}
	
	function hapusdepartemen($id_departemen){
		global $koneksi;
		$hapus = "DELETE FROM departemen WHERE id_departemen = '$id_departemen'";
		mysqli_query($koneksi,$hapus);	
	}
	 ?>