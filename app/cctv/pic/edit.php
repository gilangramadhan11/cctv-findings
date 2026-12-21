<?php
 //edit pic 
  $id_pic = $_POST['id_pic'];

  require_once "../../../functions/db.php";

    $query = "SELECT * FROM pic WHERE id_pic='$id_pic'";
    $result = mysqli_query($koneksi,$query);
    $rowpic = mysqli_fetch_assoc($result);
 ?>

<form action="../../../controllers/con_edit_data.php" method="POST">
    <div class="modal-body">
          <div class="row">
            <input type="hidden" name="id_pic" class="form-control"  value="<?= $rowpic['id_pic']; ?>">
          </div>
            <div class="row">
              <div class="col mb-3">
                <label for="nameBasic" class="form-label">Nama pic</label>
                <input type="text" id="nameBasic" class="form-control" placeholder="Nama pic" name="pic" value="<?= $rowpic['pic']; ?>"/>
              </div>
            </div>
          </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
            <button type="submit" name="edit-pic" class="btn btn-primary">Update Data</button>
        </div>
</form>