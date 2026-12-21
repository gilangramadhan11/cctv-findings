<?php

require_once '..\phpexcel\phpexcel.php';

$excel = new PHPExcel();
$excel->getProperties()->setCreator('PT.KSNI')->setLastModifiedBy('PT.KSNI')->setTitle("Master Template")->setSubject("Import Excel")->setDescription("Master Template")->setKeywords("data karyawan");

//header

$excel->setActiveSheetIndex(0)->setCellValue('A1', 'NIK (Mulai isi disini)');
$excel->setActiveSheetIndex(0)->setCellValue('B1', 'Nama Lengkap Karyawan (Mulai isi disini)');
$excel->setActiveSheetIndex(0)->setCellValue('C1', 'Departemen/Gedung (Mulai isi disini)');

$excel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
$excel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
$excel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);

//end


$style = array(
  'alignment' => array(
      'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
      'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
  )
);
$excel->getActiveSheet()->getStyle('A1:C1')->applyFromArray($style);

//body

//judul file
    $excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
    $excel->getActiveSheet(0)->setTitle("Data Karyawan");
    $excel->setActiveSheetIndex(0);

    //proses
    $excel = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
    ob_end_clean();
    header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
    header("Content-Disposition: attachment; filename=Master Template Data Karyawan.xlsx");
	
    header('Cache-Control: max-age=0');
    // If you're serving to IE 9, then the following may be needed
    header('Cache-Control: max-age=1');

    $excel->save('php://output');

?>