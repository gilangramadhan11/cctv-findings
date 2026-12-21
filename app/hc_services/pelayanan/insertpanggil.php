<?php 
	require_once '../../../functions/db.php';
	session_start();

	$id_pelayanan = $_GET['id_pelayanan'];

	$querypelayanan="SELECT * FROM pelayanan WHERE id_pelayanan = '$id_pelayanan'";
    $hasilpelayanan = mysqli_query($koneksi,$querypelayanan);
    $rowpelayanan=mysqli_fetch_assoc($hasilpelayanan);

    $nik = $rowpelayanan['nik'];
	
	$querykaryawan="SELECT * FROM karyawan WHERE nik = '$nik'";
    $hasilkaryawan = mysqli_query($koneksi,$querykaryawan);
    $rowkaryawan=mysqli_fetch_assoc($hasilkaryawan);  

    $nama = $rowkaryawan['nama'];
    
    $id_pelayanan = $id_pelayanan;
    $nik = $nik;
    $nama = strtolower($nama);
    $status = 1;
    $query_insert = "INSERT INTO panggil(id_pelayanan,nik,nama,status) VALUES ('$id_pelayanan','$nik','$nama','$status')";
    mysqli_query($koneksi,$query_insert);	
 ?> 