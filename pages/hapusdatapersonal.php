<?php 
//menghubungkan ke database
	require_once '../functions/db.php';
	session_start();
//hapus data admin
	$id_admin = $_GET['id_admin'];

	if(hapus($id_admin)>=0){
		$_SESSION['status'] = 'Data Berhasil Dihapus ';
        $_SESSION['status_code'] = "success";
        session_unset();
		session_destroy();
        header('Location: ../index.php');
	} else {
		$_SESSION['status'] = 'Data Gagal Dihapus ';
        $_SESSION['status_code'] = "error";
        header('Location: ../index.php');
	}
	
	function hapus($id_admin){
		global $koneksi;
		$query = "SELECT * FROM admin WHERE id_admin = '$id_admin'";
  		$result = mysqli_query($koneksi,$query);
		$rowadmin = mysqli_fetch_assoc($result);
		unlink('../assets/img/avatars/'.$rowadmin['gambar']);
		$hapus = "DELETE FROM admin WHERE id_admin = '$id_admin'";
		mysqli_query($koneksi,$hapus);	
	}

 ?>