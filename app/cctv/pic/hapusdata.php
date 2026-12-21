<?php 
	//hapus data pic
	require_once '../../../functions/db.php';
	session_start(); 
	$id_pic = $_GET['id_pic'];

	if(hapuspic($id_pic)>=0){
        header('Location: ../app/cctv/pic/lihat.php');
	} else {
        header('Location: ../app/cctv/pic/lihat.php');
	}
	
	function hapuspic($id_pic){
		global $koneksi;
		$hapus = "DELETE FROM pic WHERE id_pic = '$id_pic'";
		mysqli_query($koneksi,$hapus);	
	}
	 ?>