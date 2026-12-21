<?php 
	require_once '../../../functions/db.php';
	session_start();
//hapus data pic_serve
	$id_pic_serve = $_GET['id_pic_serve'];

	if(hapuspic_serve($id_pic_serve)>=0){
        header('Location: ../app/hc_services/pic_serve/lihat.php');
	} else {
        header('Location: ../app/hc_services/pic_serve/lihat.php');
	}
	
	function hapuspic_serve($id_pic_serve){
		global $koneksi;
		$hapus = "DELETE FROM pic_serve WHERE id_pic_serve = '$id_pic_serve'";
		mysqli_query($koneksi,$hapus);	
	}
 ?> 