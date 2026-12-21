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
	header("Content-type: application/vnd-ms-excel");
	header("Content-Disposition: attachment; filename=Laporan temuan CCTV periode ".date("d", strtotime($_GET['from']))." s.d ".date("d-M-Y", strtotime($_GET['to'])).".xls");
	
 ?>
 <!DOCTYPE html>
 <html>
 <head>
 	<title>Convert Excel</title>
 </head>
 <body>
 	<style type="text/css">
 		body{
 			font-family: sans-serif;
 		}
 		table{
 			margin: 20px auto;	
 			border-collapse: collapse;
 		}
 		table th, table td{
 			border: 1px solid #3c3c3c;
 			padding: 3px 8px;
 		}

 	</style>
 	<style type="text/css">
      .setWidth{
        width: 250px;
      }

      .concat div{
        overflow: hidden;
        -ms-text-overflow: ellipsis;
        -o-text-overflow: ellipsis;
        -text-overflow: ellipsis;
        width: inherit;
      }

      .table {
        width: auto;
      }
    </style>

 	<table>
	    <thead>
	      <tr>
	        <th style="color: black; background-color: silver; font-weight: bold">Tanggal</th>
	        <th style="color: black; background-color: silver; font-weight: bold">PIC</th>
	        <th style="color: black; background-color: silver; font-weight: bold">No.</th>
	        <th style="color: black; background-color: silver; font-weight: bold">Gambar</th>
	        <th style="color: black; background-color: silver; font-weight: bold">Kategori</th>
	        <th style="color: black; background-color: silver; font-weight: bold">Deskripsi</th>
	        <th style="color: black; background-color: silver; font-weight: bold">Lokasi</th>
	        <th style="color: black; background-color: silver; font-weight: bold">Waktu</th>
	        <th style="color: black; background-color: silver; font-weight: bold">Departemen</th>
	        <th style="color: black; background-color: silver; font-weight: bold">Atasan</th>
	        <th style="color: black; background-color: silver; font-weight: bold">PICA</th>
	        <th style="color: black; background-color: silver; font-weight: bold">PIPA</th>
	        <th style="color: black; background-color: silver; font-weight: bold">Gambar Penyelesaian</th>
	        <th style="color: black; background-color: silver; font-weight: bold">Due Date</th>
	        <th style="color: black; background-color: silver; font-weight: bold">No. Nik</th>
	        <th style="color: black; background-color: silver; font-weight: bold">Nama Karyawan</th>
	        <th style="color: black; background-color: silver; font-weight: bold">Status</th>
	        <th style="color: black; background-color: silver; font-weight: bold">Keterangan Feedback</th>
	      </tr>
	    </thead>
	        <?php 
	          if(isset($_GET['from']) && isset($_GET['to']));
	            $from = $_GET['from'];
	            $to = $_GET['to'];
	            $querycari = ("SELECT temuan.*, pic.*, departemen.*, pelanggaran.* FROM temuan LEFT JOIN pic ON temuan.id_pic = pic.id_pic LEFT JOIN departemen ON temuan.id_departemen = departemen.id_departemen LEFT JOIN pelanggaran ON temuan.id_pelanggaran = pelanggaran.id_pelanggaran WHERE tanggal BETWEEN '$from' AND '$to' ORDER BY tanggal ASC");
	         	$execari = mysqli_query($koneksi,$querycari);
	         	$nomor=1;
	          	while ($row = mysqli_fetch_assoc($execari)):

	         ?>
	    <tbody>
	      <tr>
	        <td style="text-align: center; vertical-align: middle;"><?= date("d-M-Y", strtotime($row['tanggal'])); ?></td>
	        <td style="text-align: center; vertical-align: middle;"><?= $row['pic']; ?></td>
	        <td style="text-align: center; vertical-align: middle;"><?=$nomor; ?></td>
	        <td style="text-align: center; vertical-align: middle; width: 155px !important; height: 103px !important;" >
	        	<img src='http://localhost/cctv_nabati/assets/img_temuan/<?=$row['gambar'];?>' height="100" width="150"></td>
	        <td style="text-align: center; vertical-align: middle; vertical-align: middle;"><?= $row['pelanggaran']; ?></td>
	        <td style="text-align: center; vertical-align: middle;"><?= $row['deskripsi']; ?></td>
	        <td style="text-align: center; vertical-align: middle;"><?= $row['lokasi']; ?></td>
	        <td style="text-align: center; vertical-align: middle;"><?= date("H:i", strtotime($row['waktu'])); ?></td>
	        <td style="text-align: center; vertical-align: middle;"><?= $row['departemen']; ?></td>
	        <td style="text-align: center; vertical-align: middle;"><?= $row['atasan']; ?></td>
	        <td style="text-align: center; vertical-align: middle;"><?= $row['pica']; ?></td>
	        <td style="text-align: center; vertical-align: middle;"><?= $row['pipa']; ?></div></td>
	        <td style="text-align: center; vertical-align: middle; width: 150px !important; height: 100px !important;"><img alt="gambar_penyelesaian" src="http://localhost/cctv_nabati/assets/img_temuan/<?=$row['gambar_penyelesaian'];?>" height="100" width="150"></td>
	        <td style="text-align: center; vertical-align: middle;"><?= date("d-M-Y", strtotime($row['due_date'])); ?></td>
	        <td style="text-align: center; vertical-align: middle;"><?= $row['no_nik']; ?></td>
	        <td style="text-align: center; vertical-align: middle;"><?= $row['nama_karyawan']; ?></td>
	        <?php if($row['status'] == 'Open'){ ?>
	        <td style="text-align: center; vertical-align: middle; color: white; background-color: red"> <span><?= $row['status']; ?></span></td>
	        <?php } elseif($row['status'] == 'Close'){ ?>
	        <td style="text-align: center; vertical-align: middle; color: white; background-color: green"> <span class="badge rounded-pill bg-success"><?= $row['status']; ?></span></td>
	        <?php } ?>
	        <td style="text-align: center; vertical-align: middle;"><?= $row['keterangan_feedback']; ?></td>
	      </tr>
	    <?php
	        $nomor++;  
	        endwhile;
	    ?>
		</tbody>
	  </table>
 </body>
 </html>