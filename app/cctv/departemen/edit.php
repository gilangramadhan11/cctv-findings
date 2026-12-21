<?php
 //edit departemen 
  $id_departemen = $_POST['id_departemen'];

  require_once "../../../functions/db.php";

    $query = "SELECT * FROM departemen WHERE id_departemen='$id_departemen'";
    $result = mysqli_query($koneksi,$query);
    $rowdepartemen = mysqli_fetch_assoc($result);
 ?>

<form action="../../../controllers/con_edit_data.php" method="POST">
    <div class="modal-body">
          <div class="row">
            <input type="hidden" name="id_departemen" class="form-control"  value="<?= $rowdepartemen['id_departemen']; ?>">
          </div>
          <div class="row">
            <div class="col mb-3">
              <label for="nameBasic" class="form-label">Nama departemen</label>
              <input type="text" id="nameBasic" class="form-control" placeholder="Nama Departemen" name="departemen" value="<?= $rowdepartemen['departemen']; ?>"/>
            </div>
            <div class="col mb-3">
              <label for="nameBasic" class="form-label">Email</label>
              <input type="text" id="nameBasic" class="form-control" placeholder="email" name="email" value="<?= $rowdepartemen['email']; ?>"/>
            </div>
          </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
            <button type="submit" name="edit-departemen" class="btn btn-primary">Update Data</button>
        </div>
</form>