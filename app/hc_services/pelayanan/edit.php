<?php
 //edit pelayanan 
    session_start();
    require_once "../../../functions/db.php";

    $id_pelayanan = $_POST['id_pelayanan'];



    $query = "SELECT pelayanan.*, keperluan.*, karyawan.*, pic_serve.id_pic_serve, pic_serve.pic_serve FROM pelayanan LEFT JOIN pic_serve ON pelayanan.id_pic_serve = pic_serve.id_pic_serve LEFT JOIN keperluan ON pelayanan.id_keperluan = keperluan.id_keperluan LEFT JOIN karyawan ON pelayanan.nik = karyawan.nik WHERE id_pelayanan = '$id_pelayanan'";
    $result = mysqli_query($koneksi,$query);
    $rowpelayanan = mysqli_fetch_assoc($result);

    $id_pic_serve = $rowpelayanan['id_pic_serve'];
    $id_keperluan = $rowpelayanan['id_keperluan'];
 ?>

<form action="../../../controllers/con_edit_data.php" method="POST">
    <div class="modal-body">
        <div class="row">
            <input type="hidden" name="id_pelayanan" class="form-control"  value="<?= $rowpelayanan['id_pelayanan']; ?>">
            <input type="hidden" name="tanggal" class="form-control"  value="<?= $rowpelayanan['tanggal']; ?>">
            <input type="hidden" name="jam" class="form-control"  value="<?= $rowpelayanan['jam']; ?>">

            <div class="mb-3">
              <label for="pelayanan" class="form-label text-start"> NIK </label>
              <input placeholder="nik" type="text" class="form-control" name="nik" value="<?= $rowpelayanan['nik']; ?>" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label text-start"> Nama Karyawan </label>
              <input type="text" class="form-control" name="" value="<?= $rowpelayanan['nama']; ?>" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label text-start"> PIC </label>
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
            <div class="mb-3">
              <label class="form-label text-start">Keperluan</label>
              <select class="form-select" name="id_keperluan" aria-label="Default select example">
              <option value="">~~ Pilih keperluan ~~</option>
                <?php 
                    $querykeperluan="SELECT * FROM keperluan";
                    $hasil = mysqli_query($koneksi,$querykeperluan);
                    while ($rowkeperluan=mysqli_fetch_assoc($hasil)):
                  ?>
                  <option value="<?= $rowkeperluan['id_keperluan']; ?>"<?= ($rowkeperluan['id_keperluan'] == $id_keperluan) ? 'selected' : '' ;?> ><?= $rowkeperluan['keperluan']; ?>
                  </option>
                <?php endwhile; ?>
              </select>
            </div>
            <div class="mb-3">
                  <label for="nameBasic" class="form-label">Status</label>
                  <select class="form-select" name="status">
                    <option value="">
                          ~~ Pilih Status ~~
                    </option>
                         <option class="form-control" value="Open"<?= ($rowpelayanan['status'] == 'Open') ? 'selected' : '' ;?>>Open</option>
                         <option class="form-control" value="Close"<?= ($rowpelayanan['status'] == 'Close') ? 'selected' : '' ;?>>Close
                         </option>
                  </select>
                </div>
            <div class="mb-3">
              <label class="form-label">Keterangan</label>
              <input placeholder="Keterangan (Optional)" type="text" class="form-control" name="keterangan" value="<?= $rowpelayanan['keterangan']; ?>">
            </div>
        </div>
    </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
            <button type="submit" name="edit-pelayanan" class="btn btn-primary">Update Data</button>
        </div>
</form>