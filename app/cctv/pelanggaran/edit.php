<?php
 //edit pelanggaran 
  $id_pelanggaran = $_POST['id_pelanggaran'];

  require_once "../../../functions/db.php";

    $query = "SELECT * FROM pelanggaran WHERE id_pelanggaran='$id_pelanggaran'";
    $result = mysqli_query($koneksi,$query);
    $rowpelanggaran = mysqli_fetch_assoc($result);
 ?>

<form action="../../../controllers/con_edit_data.php" method="POST">
    <div class="modal-body">
        <div class="row">
            <input type="hidden" name="id_pelanggaran" class="form-control" id="id_pelanggaran" value="<?= $rowpelanggaran['id_pelanggaran']; ?>">

            <div class="mb-3">
              <label for="pelanggaran" class="form-label text-start"> pelanggaran </label>
              <input type="text" name="pelanggaran" class="form-control" id="pelanggaran" value="<?= $rowpelanggaran['pelanggaran']; ?>" placeholder="Nama pelanggaran">
            </div>
        </div>
    </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
            <button type="submit" name="edit-pelanggaran" class="btn btn-primary">Update Data</button>
        </div>
</form>