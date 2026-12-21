<?php
 //edit keperluan 
  $id_keperluan = $_POST['id_keperluan'];

  require_once "../../../functions/db.php";

    $query = "SELECT * FROM keperluan WHERE id_keperluan='$id_keperluan'";
    $result = mysqli_query($koneksi,$query);
    $rowkeperluan = mysqli_fetch_assoc($result);
    $id_pic_serve = $rowkeperluan['id_pic_serve'];
 ?>

<form action="../../../controllers/con_edit_data.php" method="POST">
    <div class="modal-body">
        <div class="row">
            <input type="hidden" name="id_keperluan" class="form-control" id="id_keperluan" value="<?= $rowkeperluan['id_keperluan']; ?>">

            <div class="mb-3">
              <label for="keperluan" class="form-label text-start"> Kategori Keperluan </label>
              <input placeholder="Keperluan" type="text" class="form-control" name="keperluan" value="<?= $rowkeperluan['keperluan']; ?>">
            </div>
            <div class="mb-3">
              <label for="keperluan" class="form-label text-start"> PIC </label>
              <select class="form-select" name="id_pic_serve" aria-label="Default select example">
            <option value="">~~ Pilih PIC ~~</option>
              <?php 
                  $querypic_serve="SELECT * FROM pic_serve";
                  $hasil = mysqli_query($koneksi,$querypic_serve);
                  while ($rowpic_serve=mysqli_fetch_assoc($hasil)):
                ?>
                <option value="<?= $rowpic_serve['id_pic_serve']; ?>"<?= ($rowpic_serve['id_pic_serve'] == $id_pic_serve) ? 'selected' : '' ;?> ><?= $rowpic_serve['pic_serve']; ?>
                </option>
              <?php endwhile; ?>
            </select>
            </div>
        </div>
    </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
            <button type="submit" name="edit-keperluan" class="btn btn-primary">Update Data</button>
        </div>
</form>