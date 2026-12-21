<?php
	require_once '../functions/db.php';
	session_start(); 
//hapus data mobil
	$id_model = $_GET['id_model'];

	if(hapusmodel($id_model)>=0){
		$_SESSION['status'] = 'Data berhasil dihapus ';
        $_SESSION['status_code'] = "success";
        header('Location: ../mobil/listmobil.php');
	} else {
		$_SESSION['status'] = 'Data gagal dihapus ';
        $_SESSION['status_code'] = "error";
        header('Location: ../mobil/listmobil.php');
	}
	
	function hapusmodel($id_model){
		global $koneksi;

		//hapus gambar di folder
		$querymodel = "SELECT * FROM model WHERE id_model = '$id_model'";
  		$resultmodel = mysqli_query($koneksi,$querymodel);
		$rowmodel = mysqli_fetch_assoc($resultmodel);
		unlink('../img/'.$rowmodel['gambar']);
		//hapus gambar overview di folder
		$queryoverview = "SELECT * FROM overview WHERE id_model = '$id_model'";
  		$resultoverview = mysqli_query($koneksi,$queryoverview);
		$rowoverview = mysqli_fetch_assoc($resultoverview);
		unlink('../img/'.$rowoverview['overview']);
		//hapus gambar warna di folder
		$querywarna = "SELECT * FROM warna WHERE id_model = '$id_model'";
  		$resultwarna = mysqli_query($koneksi,$querywarna);
		$rowwarna = mysqli_fetch_assoc($resultwarna);
		unlink('../img/'.$rowwarna['gambar']);

		//hapus data di DB
		$hapus = "DELETE FROM model WHERE id_model = '$id_model'";
		mysqli_query($koneksi,$hapus);	
		//hapus overview
		$hapusoverview = "DELETE FROM overview WHERE id_model = '$id_model'";
		mysqli_query($koneksi,$hapusoverview);
		//hapus spec_dimensi
		$hapusspec_dimensi = "DELETE FROM spec_dimensi WHERE id_model = '$id_model'";
		mysqli_query($koneksi,$hapusspec_dimensi);
		//hapus spec_keamanan
		$hapusspec_keamanan = "DELETE FROM spec_keamanan WHERE id_model = '$id_model'";
		mysqli_query($koneksi,$hapusspec_keamanan);	
		//hapus spec_kenyamanan
		$hapusspec_kenyamanan = "DELETE FROM spec_kenyamanan WHERE id_model = '$id_model'";
		mysqli_query($koneksi,$hapusspec_kenyamanan);	
		//hapus spec_lainnya
		$hapusspec_lainnya = "DELETE FROM spec_lainnya WHERE id_model = '$id_model'";
		mysqli_query($koneksi,$hapusspec_lainnya);	
		//hapus spec_mesin
		$hapusspec_mesin = "DELETE FROM spec_mesin WHERE id_model = '$id_model'";
		mysqli_query($koneksi,$hapusspec_mesin);
		//hapus spec_suspensi
		$hapusspec_suspensi = "DELETE FROM spec_suspensi WHERE id_model = '$id_model'";
		mysqli_query($koneksi,$hapusspec_suspensi);	
		//hapus tipe
		$hapustipe = "DELETE FROM tipe WHERE id_model = '$id_model'";
		mysqli_query($koneksi,$hapustipe);
		//hapus warna
		$hapuswarna = "DELETE FROM warna WHERE id_model = '$id_model'";
		mysqli_query($koneksi,$hapuswarna);
		//hapus cicilan
		$hapuscicilan = "DELETE FROM harga_cicilan WHERE id_model = '$id_model'";
		mysqli_query($koneksi,$hapuscicilan);	
	}
 ?>

<?php 
		require_once '../functions/db.php';
		session_start();
		if (isset($_POST['hapus_testimoni'])) {
		$id_testimoni = $_POST['id_testimoni'];
		$jumlah = count($id_testimoni);

		for ($i=0; $i < $jumlah ; $i++) { 
			$id = $id_testimoni[$i];

		$querytestimoni = "SELECT * FROM testimoni WHERE id_testimoni = '$id'";
  		$resulttestimoni = mysqli_query($koneksi,$querytestimoni);
  		$rowtestimoni = mysqli_fetch_assoc($resulttestimoni);
		unlink('../img/'.$rowtestimoni['testimoni']);
		$sql=$koneksi->query("DELETE FROM testimoni WHERE id_testimoni = '$id'");
		}
		if ($sql){
          $_SESSION['status'] = 'Data berhasil dihapus';
          $_SESSION['status_code'] = "success";
          header("Location: ../index.php");
        }
        else {
          $_SESSION['status'] = 'Data gagal dihapus';
          $_SESSION['status_code'] = "error";
          header("Location: ../index.php");
        }
	}
?>


