<?php
 //edit pic_serve 
  $id_pic_serve = $_POST['id_pic_serve'];

  require_once "../../../functions/db.php";

    $query = "SELECT * FROM pic_serve WHERE id_pic_serve='$id_pic_serve'";
    $result = mysqli_query($koneksi,$query);
    $rowpic_serve = mysqli_fetch_assoc($result);
 ?>

<form action="../../../controllers/con_edit_data.php" method="POST" enctype="multipart/form-data">
    <div class="modal-body">
        <div class="row">
            <input type="hidden" name="id_pic_serve" class="form-control" id="id_pic_serve" value="<?= $rowpic_serve['id_pic_serve']; ?>">

            <div class="mb-3">
              <label for="pic_serve" class="form-label text-start"> NIK </label>
              <input type="text" name="nik" class="form-control" id="nik" value="<?= $rowpic_serve['nik']; ?>" placeholder="NIK">
            </div>
            <div class="mb-3">
              <label for="pic_serve" class="form-label text-start"> PIC </label>
              <input type="text" name="pic_serve" class="form-control" id="pic_serve" value="<?= $rowpic_serve['pic_serve']; ?>" placeholder="Nama PIC">
            </div>
            <div class="mb-3">
              <label for="pic_serve" class="form-label text-start"> Gambar </label>
              <input type="file" name="gambar" class="form-control" id="pic_serve" value="<?= $rowpic_serve['gambar']; ?>">
            </div>
        </div>
    </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
            <button type="submit" name="edit-pic_serve" class="btn btn-primary">Update Data</button>
        </div>
</form>