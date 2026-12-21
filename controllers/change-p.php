<?php 

  session_start();
  if (isset($_SESSION['admin_username']) && isset($_SESSION['id'])){
  	require_once "../functions/db.php";
  

  if(isset($_POST['edit-password'])) {
        
        function validate($data){
        	$data = trim($data);
        	$data = stripslashes($data);
        	$data = htmlspecialchars($data);
        	return $data;
        }

        $oldpassword = validate($_POST['oldpassword']);
        $newpassword = validate($_POST['newpassword']);
        $confirmnewpassword = validate($_POST['confirmnewpassword']);

        if(empty($oldpassword)){
        	$_SESSION['status'] = "Masukan password lama";
	        $_SESSION['status_code'] = "warning";
	        header('Location: ../account/changepassword.php');
        }elseif (empty($newpassword)) {
        	$_SESSION['status'] = "Masukan password baru";
	        $_SESSION['status_code'] = "warning";
	        header('Location: ../account/changepassword.php');
        }elseif ($newpassword !== $confirmnewpassword) {
        	$_SESSION['status'] = "Konfirmasi password baru tidak cocok";
	        $_SESSION['status_code'] = "warning";
	        header('Location: ../account/changepassword.php');
        }else{
        	$oldpassword = md5($oldpassword);
        	$newpassword = md5($newpassword);
        	$id = $_SESSION['id'];

        	$query = "SELECT password FROM admin WHERE id_admin='$id' AND password='$oldpassword'";
        	$result = mysqli_query($koneksi,$query);
        	if(mysqli_num_rows($result) === 1){
        		$queryupdate = "UPDATE admin SET password='$newpassword' WHERE id_admin='$id'";
        		mysqli_query($koneksi,$queryupdate);

	        	$_SESSION['status'] = "Password berhasil diubah";
		        $_SESSION['status_code'] = "success";
		        header('Location: ../account/changepassword.php');
        		
        	}else{
        		$_SESSION['status'] = "Konfirmasi password baru tidak cocok";
		        $_SESSION['status_code'] = "warning";
		        header('Location: ../account/changepassword.php');
        	}

        }
    }
}
 ?>