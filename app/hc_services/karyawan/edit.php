<?php
 //edit karyawan 
  $id_karyawan = $_POST['id_karyawan'];

  require_once "../../../functions/db.php";

    $query = "SELECT * FROM karyawan WHERE id_karyawan='$id_karyawan'";
    $result = mysqli_query($koneksi,$query);
    $rowkaryawan = mysqli_fetch_assoc($result);
 ?>

<form action="../../../controllers/con_edit_data.php" method="POST">
    <div class="modal-body">
        <div class="row">
            <input type="hidden" name="id_karyawan" class="form-control" id="id_karyawan" value="<?= $rowkaryawan['id_karyawan']; ?>">

            <div class="mb-3">
              <label for="karyawan" class="form-label text-start"> NIK </label>
              <input type="number" name="nik" class="form-control" id="nik" value="<?= $rowkaryawan['nik']; ?>" placeholder="NIK">
            </div>
            <div class="mb-3">
              <label for="karyawan" class="form-label text-start"> Nama Karyawan </label>
              <input type="text" name="karyawan" class="form-control" id="karyawan" value="<?= $rowkaryawan['nama']; ?>" placeholder="Nama Karyawan">
            </div>
            <div class="mb-3">
              <label for="karyawan" class="form-label text-start"> Departemen </label>
              <input type="text" name="departemen" class="form-control" id="karyawan" value="<?= $rowkaryawan['departemen']; ?>" placeholder="Departemen">
            </div>
        </div>
    </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
            <button type="submit" name="edit-karyawan" class="btn btn-primary">Update Data</button>
        </div>
</form>