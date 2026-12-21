<?php
 //edit kamera 
  $id_kamera = $_POST['id_kamera'];

  require_once "../../../functions/db.php";

    $query = "SELECT * FROM kamera WHERE id_kamera='$id_kamera'";
    $result = mysqli_query($koneksi,$query);
    $rowkamera = mysqli_fetch_assoc($result);

    $id_dvr=$rowkamera['id_dvr'];
 ?>

<form action="../../../controllers/con_edit_data.php" method="POST">
    <div class="modal-body">
          <div class="row">
            <input type="hidden" name="id_kamera" class="form-control"  value="<?= $rowkamera['id_kamera']; ?>">
          </div>
          <div class="row">
            <div class="col mb-3">
              <label for="nameBasic" class="form-label">DVR</label>
              <select class="form-select" name="id_dvr">
                <option value="">
                      ~~ Pilih DVR ~~
                    </option>
                    <?php 
                      $querydvr="SELECT * FROM dvr";
                      $hasil = mysqli_query($koneksi,$querydvr);
                      while ($rowdvr=mysqli_fetch_assoc($hasil)):
                    ?>
                    <option value="<?= $rowdvr['id_dvr']; ?>"<?= ($rowdvr['id_dvr'] == $id_dvr) ? 'selected' : '' ;?> ><?= $rowdvr['id_dvr']; ?>
                    </option>
                  <?php endwhile; ?>
              </select>
            </div>
          </div>
          <div class="row">
              <div class="col mb-3">
                <label class="form-label">Nama Kamera</label>
                <input type="text" class="form-control" placeholder="" value="<?= $rowkamera['kamera'];?>" name="kamera" />
              </div>
            </div>
            <div class="row">
              <div class="col mb-3">
                <label class="form-label">Resolusi Kamera</label>
                <input type="text" class="form-control" placeholder="" value="<?= $rowkamera['resolusi'];?>" name="resolusi" />
              </div>
            </div>
            <div class="row">
              <div class="col mb-3">
                <label class="form-label">Merk Kamera</label>
                <input type="text" class="form-control" placeholder="" value="<?= $rowkamera['merk'];?>" name="merk" />
              </div>
            </div>
            <div class="row">
              <div class="col mb-3">
                <label class="form-label">Night Vision</label>
                <input type="text" class="form-control" placeholder="" value="<?= $rowkamera['nightvision'];?>" name="nightvision" />
              </div>
            </div>
            <div class="row">
              <div class="col mb-3">
                <label class="form-label">Monitor</label>
                <input type="text" class="form-control" placeholder="" value="<?= $rowkamera['monitor'];?>" name="monitor" />
              </div>
            </div>
            <div class="row">
              <div class="col mb-3">
                <label class="form-label">No. Kamera</label>
                <input type="text" class="form-control" placeholder="" value="<?= $rowkamera['no'];?>" name="no" />
              </div>
            </div>
            <div class="row">
              <div class="col mb-3">
                <label class="form-label">Area</label>
                <input type="text" class="form-control" placeholder="" value="<?= $rowkamera['area'];?>" name="area" />
              </div>
            </div>
            <div class="row">
              <div class="col mb-3">
                <label class="form-label">Sub Area</label>
                <input type="text" class="form-control" placeholder="" value="<?= $rowkamera['sub_area'];?>" name="sub" />
              </div>
            </div>
            <div class="row">
              <div class="col mb-3">
                <label class="form-label">Ip Number</label>
                <input type="text" class="form-control" placeholder="" value="<?= $rowkamera['ip'];?>" name="ip" />
              </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
            <button type="submit" name="edit-kamera" class="btn btn-primary">Update Data</button>
        </div>
</form>