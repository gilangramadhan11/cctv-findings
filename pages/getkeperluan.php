<?php 

session_start();
    //menghubungkan dengan database
    require_once '../functions/db.php';

    $id_pic_serve = $_POST['id_pic_serve'];
    $querykeperluan="SELECT * FROM keperluan WHERE id_pic_serve = '$id_pic_serve'";
    $hasil = mysqli_query($koneksi,$querykeperluan);
    ?>
    <div class="col-lg-6 m-auto text-center">
    <select class="form-select bg-secondary text-white" name="id_keperluan" aria-label="Default select example">
    <option value="">~~ Pilih Keperluan ~~</option>
    <?php 
    while ($row=mysqli_fetch_assoc($hasil)){
    	$id_keperluan = $row['id_keperluan'];
    	$keperluan = $row['keperluan'];
    ?>

        <option value="<?= $id_keperluan; ?>"><?= $keperluan; ?></option>
    <?php } ?>
    </select>
    </div>