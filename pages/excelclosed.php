<?php
require_once '../functions/db.php';
session_start(); 

$id = $_SESSION['id'];
$level = $_SESSION['level'];
$id_pic_serve = $_SESSION['id_pic_serve'];

if ($_SESSION["level"]=="") {
  header("Location: ../404error.html");
  exit;
}

require_once '..\phpexcel\phpexcel.php';

$excel = new PHPExcel();
$excel->getProperties()->setCreator('PT.KSNI Plant Cicalengka')->setLastModifiedBy('PT.KSNI Plant Cicalengka')->setTitle("Data Closed Pelayanan")->setSubject("Data Closed Pelayanan")->setDescription("Laporan Data Closed Pelayanan")->setKeywords("Data Closed Pelayanan");

//header

$excel->setActiveSheetIndex(0)->setCellValue('A1', 'Tanggal');
$excel->setActiveSheetIndex(0)->setCellValue('B1', 'NIK');
$excel->setActiveSheetIndex(0)->setCellValue('C1', 'Nama');
$excel->setActiveSheetIndex(0)->setCellValue('D1', 'Departemen');
$excel->setActiveSheetIndex(0)->setCellValue('E1', 'Keperluan');
$excel->setActiveSheetIndex(0)->setCellValue('F1', 'Jam Mulai');
$excel->setActiveSheetIndex(0)->setCellValue('G1', 'Jam Selesai');
$excel->setActiveSheetIndex(0)->setCellValue('H1', 'PIC');
$excel->setActiveSheetIndex(0)->setCellValue('I1', 'Status');
$excel->setActiveSheetIndex(0)->setCellValue('J1', 'Keterangan');

$excel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
$excel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
$excel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
$excel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
$excel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
$excel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
$excel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
$excel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
$excel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
$excel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);

$excel->getActiveSheet()->getRowDimension('1')->setRowHeight(30);
$excel->getActiveSheet()->getRowDimension('2')->setRowHeight(30);
$excel->getActiveSheet()->getRowDimension('3')->setRowHeight(30);
$excel->getActiveSheet()->getRowDimension('4')->setRowHeight(30);
$excel->getActiveSheet()->getRowDimension('5')->setRowHeight(30);
$excel->getActiveSheet()->getRowDimension('6')->setRowHeight(30);
$excel->getActiveSheet()->getRowDimension('7')->setRowHeight(30);
$excel->getActiveSheet()->getRowDimension('8')->setRowHeight(30);
$excel->getActiveSheet()->getRowDimension('9')->setRowHeight(30);
$excel->getActiveSheet()->getRowDimension('10')->setRowHeight(30);
//end

$styleArray = array(
  'borders' => array(
      'allborders' => array(
          'style' => PHPExcel_Style_Border::BORDER_THIN
          )
      )
  ); 

$style = array(
  'alignment' => array(
      'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
      'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
  )
);
$fontcolor=array(
  'font' => array(
    'bold' => true,
    'color' => array('rgb' => 'ffffff'),
    'size' => 11
  ));

$excel->getActiveSheet()->getStyle('A1:J200')->applyFromArray($styleArray);
$excel->getActiveSheet()->getStyle('A1:J200')->applyFromArray($style);
$excel->getActiveSheet()->getStyle('A1:J1')->applyFromArray($fontcolor);

$excel->getActiveSheet()->getStyle('A1:J1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB('ff3e1d');


if(isset($_GET['from']) && isset($_GET['to']));
	            $from = $_GET['from'];
	            $to = $_GET['to'];
              $pic_serve=$_GET['id_pic_serve'];
              $keperluan=$_GET['id_keperluan'];
              $status=$_GET['status'];
	            if ($keperluan=='') {
                $querycari = ("SELECT pelayanan.*, keperluan.*, karyawan.*, pic_serve.id_pic_serve, pic_serve.pic_serve FROM pelayanan LEFT JOIN pic_serve ON pelayanan.id_pic_serve = pic_serve.id_pic_serve LEFT JOIN keperluan ON pelayanan.id_keperluan = keperluan.id_keperluan LEFT JOIN karyawan ON pelayanan.nik = karyawan.nik WHERE pelayanan.tanggal BETWEEN '$from' AND '$to' AND pelayanan.id_pic_serve = '$pic_serve' AND pelayanan.status = '$status' ORDER BY tanggal ASC");
              } else {
                $querycari = ("SELECT pelayanan.*, keperluan.*, karyawan.*, pic_serve.id_pic_serve, pic_serve.pic_serve FROM pelayanan LEFT JOIN pic_serve ON pelayanan.id_pic_serve = pic_serve.id_pic_serve LEFT JOIN keperluan ON pelayanan.id_keperluan = keperluan.id_keperluan LEFT JOIN karyawan ON pelayanan.nik = karyawan.nik WHERE pelayanan.tanggal BETWEEN '$from' AND '$to' AND pelayanan.id_pic_serve = '$pic_serve' AND pelayanan.id_keperluan = '$keperluan' AND pelayanan.status = '$status' ORDER BY tanggal ASC");
              }
	         	    $execari = mysqli_query($koneksi,$querycari);
                $no = 1;
                $numrow = 2;
	          	while ($row = mysqli_fetch_assoc($execari)){ 
                    $excel->setActiveSheetIndex(0)->setCellValue('A'.$numrow, date("d-M-Y", strtotime($row['tanggal'])));
                    $excel->setActiveSheetIndex(0)->setCellValue('B'.$numrow, $row["nik"]);
                    $excel->setActiveSheetIndex(0)->setCellValue('C'.$numrow, $row["nama"]);
                    $excel->setActiveSheetIndex(0)->setCellValue('D'.$numrow, $row["departemen"]);
                    $excel->setActiveSheetIndex(0)->setCellValue('E'.$numrow, $row["keperluan"]);
                    $excel->setActiveSheetIndex(0)->setCellValue('F'.$numrow, $row["jam"]);
                    $excel->setActiveSheetIndex(0)->setCellValue('G'.$numrow, $row["jam_selesai"]);
                    $excel->setActiveSheetIndex(0)->setCellValue('H'.$numrow, $row["pic_serve"]);
                    $excel->setActiveSheetIndex(0)->setCellValue('I'.$numrow, $row["status"]);
                    $excel->setActiveSheetIndex(0)->setCellValue('J'.$numrow, $row["keterangan"]);
                    
                    $excel->getActiveSheet()->getStyle('J' . $numrow)->getAlignment()->setWrapText(true);
                    
                    $excel->getActiveSheet()->getRowDimension(1)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(2)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(3)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(5)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(6)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(7)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(8)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(9)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(10)->setRowHeight(-1);

                    $no++;
                    $numrow++;
                }
//body

//judul file
    $excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
    $excel->getActiveSheet(0)->setTitle("Data Closed Pelayanan");
    $excel->setActiveSheetIndex(0);

    //proses
    $excel = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
    ob_end_clean();
    header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
    header("Content-Disposition: attachment; filename=Laporan Data pelayanan periode ".date("d", strtotime($_GET['from']))." s.d ".date("d-M-Y", strtotime($_GET['to'])).".xls");
	
    header('Cache-Control: max-age=0');
    // If you're serving to IE 9, then the following may be needed
    header('Cache-Control: max-age=1');

    $excel->save('php://output');

?>