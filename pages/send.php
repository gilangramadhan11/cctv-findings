<!DOCTYPE html>
 <html>
 <head>
 	<title>Body Email</title>
 </head>
 <body>
 	<h1 style="text-align: center;">Laporan Temuan CCTV</h1> 
	<hr>
	<br>
	<table border="1" cellpadding="10" cellspacing="0" align="center">
	  <thead>
	      <tr>
	          <th>Direct Report</th>
	          <td>User ('.$rowdepartemen["departemen"].')</td>
	      </tr>
	      <tr>
	          <th>Tanggal</th>
	          <td>'.$row["tanggal"].'</td>
	      </tr>
	      <tr>
	          <th>Kategori</th>
	          <td>'.$rowpelanggaran["pelanggaran"].'</td>
	      </tr>
	      <tr>
	          <th>Deskripsi</th>
	          <td>'.$deskripsi.'</td>
	      </tr>
	      <tr>
	          <th>Departemen</th>
	          <td>'.$rowdepartemen["departemen"].'</td>
	      </tr>
	      <tr>
	          <th>Lokasi</th>
	          <td>'.$lokasi.'</td>
	      </tr>
	      <tr>
	          <th>Status</th>
	          <td style="color:red">'.$status.'</td>
	      </tr>
	  </thead>
	</table>
	<br>
	<p>For more information, please login to your account
		<a href="https://localhost/cctv_nabati/login.php">Login</a>
	</p>
	<br>
	<p>Thank you</p>
	<p>Best Regards,</p>
	<p>Team CCTV</p>
 </body>
 </html>