<?php
//hapus data temuan
require_once '../../../functions/db.php';
session_start();
$id_temuan = $_GET['id_temuan'];

if (hapustemuan($id_temuan) >= 0) {
	header('Location: ../app/cctv/temuan/lihat.php');
} else {
	header('Location: ../app/cctv/temuan/lihat.php');
}

function hapustemuan($id_temuan)
{
	global $koneksi;
	$query = "SELECT * FROM temuan WHERE id_temuan = '$id_temuan'";
	$result = mysqli_query($koneksi, $query);
	$rowtemuan = mysqli_fetch_assoc($result);
	unlink('../../../assets/img_temuan/' . $rowtemuan['gambar']);
	unlink('../../../assets/img_temuan/' . $rowtemuan['detail_gambar']);
	unlink('../../../assets/videos/' . $rowtemuan['video']);
	unlink('../../../assets/img_temuan/' . $rowtemuan['gambar_penyelesaian']);
	$hapus = "DELETE FROM temuan WHERE id_temuan = '$id_temuan'";
	mysqli_query($koneksi, $hapus);
}
