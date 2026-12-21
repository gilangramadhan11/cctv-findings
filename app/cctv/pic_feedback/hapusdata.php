<?php 
	//hapus data pic_feedback
	require_once '../../../functions/db.php';
	session_start(); 
	$id_pic_feedback = $_GET['id_pic_feedback'];

	if(hapuspic_feedback($id_pic_feedback)>=0){
        header('Location: ../app/cctv/pic_feedback/lihat.php');
	} else {
        header('Location: ../app/cctv/pic_feedback/lihat.php');
	}
	
	function hapuspic_feedback($id_pic_feedback){
		global $koneksi;
		$hapus = "DELETE FROM pic_feedback WHERE id_pic_feedback = '$id_pic_feedback'";
		mysqli_query($koneksi,$hapus);	
	}
	 ?>