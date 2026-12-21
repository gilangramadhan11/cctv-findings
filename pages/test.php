<?php
require_once '../functions/db.php';
session_start(); 

$id = $_SESSION['id'];
$level = $_SESSION['level'];
$id_departemen = $_SESSION['id_departemen'];



if ($_SESSION["level"]=="") {
  header("Location: ../404error.html");
  exit;
}

require '../assets/vendor/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;


//header
$spreadsheet = new Spreadsheet();
$excel = $spreadsheet->getActiveSheet();
$excel->setCellValue('A1', "Tangga;");
$excel->setCellValue('B1', "PIC");
$excel->setCellValue('C1', "No.");
$excel->setCellValue('D1', "Gambar");
$excel->setCellValue('E1', "Kategori");
$excel->setCellValue('F1', "Deskripsi");
$excel->setCellValue('G1', "Lokasi");
$excel->setCellValue('H1', "Waktu");
$excel->setCellValue('I1', "Departemen");
$excel->setCellValue('J1', "Atasan");
$excel->setCellValue('K1', "PICA");
$excel->setCellValue('L1', "PIPA");
$excel->setCellValue('M1', "Gambar Penyelesaian");
$excel->setCellValue('N1', "Due Date");
$excel->setCellValue('01', "No. NIK");
$excel->setCellValue('P1', "Nama Karyawan");
$excel->setCellValue('Q1', "Status");
$excel->setCellValue('R1', "Keterangan Feedback");

if(isset($_GET['from']) && isset($_GET['to']));
	            $from = $_GET['from'];
	            $to = $_GET['to'];
	            $querycari = ("SELECT temuan.*, pic.*, departemen.*, pelanggaran.* FROM temuan LEFT JOIN pic ON temuan.id_pic = pic.id_pic LEFT JOIN departemen ON temuan.id_departemen = departemen.id_departemen LEFT JOIN pelanggaran ON temuan.id_pelanggaran = pelanggaran.id_pelanggaran WHERE tanggal BETWEEN '$from' AND '$to' ORDER BY tanggal ASC");
	         	$execari = mysqli_query($koneksi,$querycari);
                $no = 1;
                $numrow = 2;
	          	while ($row = mysqli_fetch_assoc($execari)){ 
                    $excel->setCellValue('A',$numrow, date("d-M-Y", strtotime($row['tanggal'])));
                    $excel->setCellValue('B',$numrow, $row["pic"]);
                    $excel->setCellValue('C',$numrow, $no);
                    $excel->setCellValue('D',$numrow, $row["gambar"]);
                    $excel->setCellValue('E',$numrow, $row["deskripsi"]);
                    $excel->setCellValue('F',$numrow, $row["lokasi"]);
                    $excel->setCellValue('G',$numrow, date("H:i", strtotime($row['waktu'])));
                    $excel->setCellValue('H',$numrow, $row["departemen"]);
                    $excel->setCellValue('I',$numrow, $row["atasan"]);
                    $excel->setCellValue('J',$numrow, $row["pica"]);
                    $excel->setCellValue('K',$numrow, $row["pipa"]);
                    $excel->setCellValue('L',$numrow, $row["gambar_penyelesaian"]);
                    $excel->setCellValue('M',$numrow, date("d-M-Y", strtotime($row['due_date'])));
                    $excel->setCellValue('N',$numrow, $row["no_nik"]);
                    $excel->setCellValue('O',$numrow, $row["nama_karyawan"]);
                    $excel->setCellValue('P',$numrow, $row["status"]);
                    $excel->setCellValue('Q',$numrow, $row["keterangan_feedback"]);
                    $no++;
                    $numrow++;
                }
//body
    // $write = PHP$Excel_IOFactory::createWrite($$excel, '$Excel2007');
    $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');

    $writer = new Xlsx($spreadsheet);
    $writer->save('temuan.xlsx');

?>