<?php
 //edit dvr 
  $id_dvr = $_POST['id_dvr'];

  require_once "../../../functions/db.php";

    $query = "SELECT * FROM dvr WHERE id_dvr='$id_dvr'";
    $result = mysqli_query($koneksi,$query);
    $rowdvr = mysqli_fetch_assoc($result);
 ?>

<form action="../../../controllers/con_edit_data.php" method="POST">
    <div class="modal-body">
          <div class="row">
            <input type="hidden" name="id_dvr" class="form-control"  value="<?= $rowdvr['id_dvr']; ?>">
          </div>
          <div class="row">
            <div class="col mb-3">
              <label for="nameBasic" class="form-label">No. DVR</label>
              <input type="text" id="nameBasic" class="form-control" placeholder="Nama dvr" name="dvr" value="<?= $rowdvr['dvr']; ?>"/>
            </div>
            <div class="col mb-3">
              <label for="nameBasic" class="form-label">Jenis DVR</label>
              <input type="text" id="nameBasic" class="form-control" placeholder="jenis" name="jenis" value="<?= $rowdvr['jenis']; ?>"/>
            </div>
          </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
            <button type="submit" name="edit-dvr" class="btn btn-primary">Update Data</button>
        </div>
</form>