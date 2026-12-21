<?php 
	require_once '../functions/db.php';
	session_start();
//hapus data admin
	$id_admin = $_GET['id_admin'];

	if(hapusadmin($id_admin)>=0){
		$_SESSION['status'] = 'Data Berhasil Dihapus ';
        $_SESSION['status_code'] = "success";
        header('Location: user.php');
	} else {
		$_SESSION['status'] = 'Data Gagal Dihapus ';
        $_SESSION['status_code'] = "error";
        header('Location: user.php');
	}
	
	function hapusadmin($id_admin){
		global $koneksi;
		$hapus = "DELETE FROM admin WHERE id_admin = '$id_admin'";
		mysqli_query($koneksi,$hapus);	
	}
 ?> 