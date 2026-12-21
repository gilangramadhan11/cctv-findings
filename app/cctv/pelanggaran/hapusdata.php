<?php 
	require_once '../../../functions/db.php';
	session_start();
//hapus data pelanggaran
	$id_pelanggaran = $_GET['id_pelanggaran'];

	if(hapuspelanggaran($id_pelanggaran)>=0){
        header('Location: ../app/cctv/pelanggaran/lihat.php');
	} else {
        header('Location: ../app/cctv/pelanggaran/lihat.php');
	}
	
	function hapuspelanggaran($id_pelanggaran){
		global $koneksi;
		$hapus = "DELETE FROM pelanggaran WHERE id_pelanggaran = '$id_pelanggaran'";
		mysqli_query($koneksi,$hapus);	
	}
 ?> 