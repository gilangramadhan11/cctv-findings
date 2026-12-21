<?php 
	session_start();
    //menghubungkan dengan database
    require_once '../functions/db.php';
	//livesearch
    if(isset($_POST["input"])){
        $input = $_POST['input'];

        $querylivesearch = "SELECT * FROM karyawan WHERE nik like '{$input}' LIMIT 1";
        $exelivesearch = mysqli_query($koneksi,$querylivesearch);
        $result = mysqli_num_rows($exelivesearch);
        if($result > 0){ ?>
        	<div class="col-lg-10 m-auto mt-4">
        		<table class="table table-bordered teble-responsive">
        			<thead>
	        			<tr class="text-center text-white">
	        				<th class="text-white">NIK</th>
	        				<th class="text-white">Nama</th>
	        				<th class="text-white">Departemen</th>
	        			</tr>
	        		</thead>
	        		<tbody>
	        		<?php 
	        			while($row = mysqli_fetch_assoc($exelivesearch)){
	        				$id = $row['id_karyawan'];
	        				$nik = $row['nik'];
	        				$nama = $row['nama'];
	        				$departemen = $row['departemen'];
	        			
	        		 ?>
        			<tr class="text-center text-success fw-bold">
        				<td><?= $nik; ?></td>
        				<td><?= $nama; ?></td>
        				<td><?= $departemen; ?></td>
        			</tr>
        			<?php } ?>
	        		</tbody>
        		</table>
        	</div>
       	<?php 
        }else{ ?>
        	<div class="col-lg-10 ms-auto me-auto mt-4">
        		<h6 class="text-center text-danger">NIK Salah</h6>
        	</div>
        <?php 
        }
    }
 ?>