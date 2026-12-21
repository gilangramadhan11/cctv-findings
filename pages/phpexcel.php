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

require_once '..\phpexcel\phpexcel.php';

$excel = new PHPExcel();
$excel->getProperties()->setCreator('PT.KSNI')->setLastModifiedBy('PT.KSNI')->setTitle("temuan")->setSubject("temuan")->setDescription("Laporan Temuan")->setKeywords("data temuan");

//header

$excel->setActiveSheetIndex(0)->setCellValue('A1', 'No.');
$excel->setActiveSheetIndex(0)->setCellValue('B1', 'Tanggal');
$excel->setActiveSheetIndex(0)->setCellValue('C1', 'PIC');
$excel->setActiveSheetIndex(0)->setCellValue('D1', 'Gambar');
$excel->setActiveSheetIndex(0)->setCellValue('E1', 'Detail Gambar');
$excel->setActiveSheetIndex(0)->setCellValue('F1', 'Kategori');
$excel->setActiveSheetIndex(0)->setCellValue('G1', 'Deskripsi');
$excel->setActiveSheetIndex(0)->setCellValue('H1', 'Kategori 5M');
$excel->setActiveSheetIndex(0)->setCellValue('I1', 'Klasifikasi');
$excel->setActiveSheetIndex(0)->setCellValue('J1', 'Lokasi');
$excel->setActiveSheetIndex(0)->setCellValue('K1', 'Waktu');
$excel->setActiveSheetIndex(0)->setCellValue('L1', 'Departemen');
$excel->setActiveSheetIndex(0)->setCellValue('M1', 'Atasan');
$excel->setActiveSheetIndex(0)->setCellValue('N1', 'PICA');
$excel->setActiveSheetIndex(0)->setCellValue('O1', 'PIPA');
$excel->setActiveSheetIndex(0)->setCellValue('P1', 'Gambar Penyelesaian');
$excel->setActiveSheetIndex(0)->setCellValue('Q1', 'Lama Penyelesaian');
$excel->setActiveSheetIndex(0)->setCellValue('R1', 'Due Date');
$excel->setActiveSheetIndex(0)->setCellValue('S1', 'No. NIK');
$excel->setActiveSheetIndex(0)->setCellValue('T1', 'Nama Karyawan');
$excel->setActiveSheetIndex(0)->setCellValue('U1', 'Status');
$excel->setActiveSheetIndex(0)->setCellValue('V1', 'PIC Feedback');
$excel->setActiveSheetIndex(0)->setCellValue('W1', 'Keterangan Feedback');

$excel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
$excel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
$excel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
$excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
$excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
$excel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
$excel->getActiveSheet()->getColumnDimension('G')->setWidth(30);
$excel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
$excel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
$excel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
$excel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
$excel->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
$excel->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);
$excel->getActiveSheet()->getColumnDimension('N')->setWidth(30);
$excel->getActiveSheet()->getColumnDimension('O')->setWidth(30);
$excel->getActiveSheet()->getColumnDimension('P')->setAutoSize(true);
$excel->getActiveSheet()->getColumnDimension('Q')->setAutoSize(true);
$excel->getActiveSheet()->getColumnDimension('R')->setAutoSize(true);
$excel->getActiveSheet()->getColumnDimension('S')->setAutoSize(true);
$excel->getActiveSheet()->getColumnDimension('T')->setAutoSize(true);
$excel->getActiveSheet()->getColumnDimension('U')->setAutoSize(true);
$excel->getActiveSheet()->getColumnDimension('V')->setAutoSize(true);
$excel->getActiveSheet()->getColumnDimension('W')->setAutoSize(true);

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
$excel->getActiveSheet()->getRowDimension('11')->setRowHeight(30);
$excel->getActiveSheet()->getRowDimension('12')->setRowHeight(30);
$excel->getActiveSheet()->getRowDimension('13')->setRowHeight(30);
$excel->getActiveSheet()->getRowDimension('14')->setRowHeight(30);
$excel->getActiveSheet()->getRowDimension('15')->setRowHeight(30);
$excel->getActiveSheet()->getRowDimension('16')->setRowHeight(30);
$excel->getActiveSheet()->getRowDimension('17')->setRowHeight(30);
$excel->getActiveSheet()->getRowDimension('18')->setRowHeight(30);
$excel->getActiveSheet()->getRowDimension('19')->setRowHeight(30);
$excel->getActiveSheet()->getRowDimension('20')->setRowHeight(30);
$excel->getActiveSheet()->getRowDimension('21')->setRowHeight(30);
$excel->getActiveSheet()->getRowDimension('22')->setRowHeight(30);
$excel->getActiveSheet()->getRowDimension('23')->setRowHeight(30);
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

$excel->getActiveSheet()->getStyle('A1:W200')->applyFromArray($styleArray);
$excel->getActiveSheet()->getStyle('A1:W200')->applyFromArray($style);
$excel->getActiveSheet()->getStyle('A1:W1')->applyFromArray($fontcolor);

$excel->getActiveSheet()->getStyle('A1:W1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB('f41e1e');


if(isset($_GET['from']) && isset($_GET['to']));
	            $from = $_GET['from'];
	            $to = $_GET['to'];
	            $querycari = ("SELECT temuan.*, pic.*, departemen.*, pelanggaran.*, pic_feedback.* FROM temuan LEFT JOIN pic ON temuan.id_pic = pic.id_pic LEFT JOIN departemen ON temuan.id_departemen = departemen.id_departemen LEFT JOIN pelanggaran ON temuan.id_pelanggaran = pelanggaran.id_pelanggaran LEFT JOIN pic_feedback ON temuan.id_pic_feedback = pic_feedback.id_pic_feedback WHERE tanggal BETWEEN '$from' AND '$to' ORDER BY tanggal ASC");
	         	$execari = mysqli_query($koneksi,$querycari);
                $no = 1;
                $numrow = 2;
	          	while ($row = mysqli_fetch_assoc($execari)){ 
                    $excel->setActiveSheetIndex(0)->setCellValue('A'.$numrow, $no);
                    $excel->setActiveSheetIndex(0)->setCellValue('B'.$numrow, date("d-m-Y", strtotime($row['tanggal'])));
                    $excel->setActiveSheetIndex(0)->setCellValue('C'.$numrow, $row["pic"]);

                    if(file_exists($_SERVER['DOCUMENT_ROOT'] . '/hc_dashboard/assets/img_temuan/'.$row["gambar"])){
                      //Add the image to the cell
                      $objDrawing = new PHPExcel_Worksheet_Drawing();
                      $objDrawing->setName('Logo ' . $numrow);
                      $objDrawing->setDescription('Logo ' . $numrow);
                      $url = $_SERVER['DOCUMENT_ROOT'] . '/hc_dashboard/assets/img_temuan/'.$row["gambar"];  
                      $objDrawing->setPath($url);
                      $objDrawing->setResizeProportional(true);
                      $objDrawing->setWidth(50);
                      $objDrawing->setOffsetX(5);    // setOffsetX works properly
                      $objDrawing->setOffsetY(5);  //setOffsetY has no effect
                      $objDrawing->setCoordinates('D' . $numrow);
                      $objDrawing->setWorksheet($excel->getActiveSheet());
                      
                      $excel->getActiveSheet()->getRowDimension(4)->setRowHeight(30);
                    }else{
                      $excel->setActiveSheetIndex(0)->setCellValue('D'.$numrow, '');
                      $excel->getActiveSheet()->getRowDimension(4)->setRowHeight(30);
                    }
                    if($row['detail_gambar']==null){ 
                        $excel->setActiveSheetIndex(0)->setCellValue('E'.$numrow, $row["detail_gambar"]);
                      } elseif ($row['detail_gambar']){
                          if(file_exists($_SERVER['DOCUMENT_ROOT'] . '/hc_dashboard/assets/img_temuan/'.$row["detail_gambar"])){
                            //Add the image to the cell
                            $objDrawing = new PHPExcel_Worksheet_Drawing();
                            $objDrawing->setName('Logo ' . $numrow);
                            $objDrawing->setDescription('Logo ' . $numrow);
                            $url = $_SERVER['DOCUMENT_ROOT'] . '/hc_dashboard/assets/img_temuan/'.$row["detail_gambar"];  
                            $objDrawing->setPath($url);
                            $objDrawing->setResizeProportional(true);
                            $objDrawing->setWidth(50);
                            $objDrawing->setOffsetX(5);    // setOffsetX works properly
                            $objDrawing->setOffsetY(5);  //setOffsetY has no effect
                            $objDrawing->setCoordinates('E' . $numrow);
                            $objDrawing->setWorksheet($excel->getActiveSheet());
                            
                            $excel->getActiveSheet()->getRowDimension(4)->setRowHeight(30);
                          }else{
                            $excel->setActiveSheetIndex(0)->setCellValue('E'.$numrow, '');
                            $excel->getActiveSheet()->getRowDimension(4)->setRowHeight(30);
                          }
                    }
                    $excel->setActiveSheetIndex(0)->setCellValue('F'.$numrow, $row["pelanggaran"]);
                    $excel->setActiveSheetIndex(0)->setCellValue('G'.$numrow, $row["deskripsi"]);
                    $excel->setActiveSheetIndex(0)->setCellValue('H'.$numrow, $row["5m"]);
                    $excel->setActiveSheetIndex(0)->setCellValue('I'.$numrow, $row["klasifikasi"]);
                    $excel->setActiveSheetIndex(0)->setCellValue('J'.$numrow, $row["lokasi"]);
                    $excel->setActiveSheetIndex(0)->setCellValue('K'.$numrow, date("H:i", strtotime($row['waktu'])));
                    $excel->setActiveSheetIndex(0)->setCellValue('L'.$numrow, $row["departemen"]);
                    $excel->setActiveSheetIndex(0)->setCellValue('M'.$numrow, $row["atasan"]);
                    $excel->setActiveSheetIndex(0)->setCellValue('N'.$numrow, $row["pica"]);
                    $excel->setActiveSheetIndex(0)->setCellValue('O'.$numrow, $row["pipa"]);
                    if($row['gambar_penyelesaian']==null){ 
                        $excel->setActiveSheetIndex(0)->setCellValue('P'.$numrow, $row["gambar_penyelesaian"]);
                      } elseif ($row['gambar_penyelesaian']){
                          if(file_exists($_SERVER['DOCUMENT_ROOT'] . '/hc_dashboard/assets/img_temuan/'.$row["gambar_penyelesaian"])){
                            //Add the image to the cell
                            $objDrawing = new PHPExcel_Worksheet_Drawing();
                            $objDrawing->setName('Logo ' . $numrow);
                            $objDrawing->setDescription('Logo ' . $numrow);
                            $url = $_SERVER['DOCUMENT_ROOT'] . '/hc_dashboard/assets/img_temuan/'.$row["gambar_penyelesaian"];  
                            $objDrawing->setPath($url);
                            $objDrawing->setResizeProportional(true);
                            $objDrawing->setWidth(50);
                            $objDrawing->setOffsetX(5);    // setOffsetX works properly
                            $objDrawing->setOffsetY(5);  //setOffsetY has no effect
                            $objDrawing->setCoordinates('P' . $numrow);
                            $objDrawing->setWorksheet($excel->getActiveSheet());
                            
                            $excel->getActiveSheet()->getRowDimension(4)->setRowHeight(30);
                          }else{
                            $excel->setActiveSheetIndex(0)->setCellValue('P'.$numrow, '');
                            $excel->getActiveSheet()->getRowDimension(4)->setRowHeight(30);
                          }
                    }
                    $excel->setActiveSheetIndex(0)->setCellValue('Q'.$numrow, $row[""]);
                    $excel->setActiveSheetIndex(0)->setCellValue('R'.$numrow, date("d-m-Y", strtotime($row['due_date'])));
                    $excel->setActiveSheetIndex(0)->setCellValue('S'.$numrow, $row["no_nik"]);
                    $excel->setActiveSheetIndex(0)->setCellValue('T'.$numrow, $row["nama_karyawan"]);
                    $excel->setActiveSheetIndex(0)->setCellValue('U'.$numrow, $row["status"]);
                    $excel->setActiveSheetIndex(0)->setCellValue('V'.$numrow, $row["pic_feedback"]);
                    $excel->setActiveSheetIndex(0)->setCellValue('W'.$numrow, $row["keterangan_feedback"]);
                    
                    $excel->getActiveSheet()->getStyle('F' . $numrow)->getAlignment()->setWrapText(true);
                    $excel->getActiveSheet()->getStyle('G' . $numrow)->getAlignment()->setWrapText(true);
                    $excel->getActiveSheet()->getStyle('N' . $numrow)->getAlignment()->setWrapText(true);
                    $excel->getActiveSheet()->getStyle('O' . $numrow)->getAlignment()->setWrapText(true);
                    
                    $excel->getActiveSheet()->getRowDimension(1)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(2)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(3)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(5)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(6)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(7)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(8)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(9)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(10)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(11)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(12)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(13)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(14)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(15)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(16)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(17)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(18)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(19)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(20)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(21)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(22)->setRowHeight(-1);
                    $excel->getActiveSheet()->getRowDimension(23)->setRowHeight(-1);

                    $no++;
                    $numrow++;
                }
//body

//judul file
    $excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
    $excel->getActiveSheet(0)->setTitle("All Departemen");
    $excel->setActiveSheetIndex(0);

    //proses
    $excel = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
    ob_end_clean();
    header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
    header("Content-Disposition: attachment; filename=Laporan temuan CCTV periode ".date("d", strtotime($_GET['from']))." s.d ".date("d-M-Y", strtotime($_GET['to'])).".xls");
	
    header('Cache-Control: max-age=0');
    // If you're serving to IE 9, then the following may be needed
    header('Cache-Control: max-age=1');

    $excel->save('php://output');

?>