<?php 
	session_start();
	$_SESSION = [];
	//menghapus session yang ada 
	session_unset();
	session_destroy();
	header("Location: ../login.php");
 ?>