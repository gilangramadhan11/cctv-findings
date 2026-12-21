<?php
 //edit admin 
  $id_admin = $_POST['id_admin'];

  require_once "../functions/db.php";

    $query = "SELECT admin.*, departemen.* FROM admin LEFT JOIN departemen ON admin.id_departemen = departemen.id_departemen WHERE id_admin='$id_admin'";
    $result = mysqli_query($koneksi,$query);
    $rowadmin = mysqli_fetch_assoc($result);

    $id_departemen = $rowadmin['id_departemen'];
 ?>

<form action="../controllers/con_edit_data.php" method="POST" enctype="multipart/form-data">
    <div class="modal-body">
        <div class="row">
            <input type="hidden" name="id_admin" class="form-control" id="id_admin" value="<?= $rowadmin['id_admin']; ?>">
            <input type="hidden" name="gambarlama" value="<?= $rowadmin['avatar']; ?>">
            <input type="hidden" name="password" value="<?= $rowadmin['password']; ?>">

            <div class="row">
              <div class="col-md-12 mb-3">
                <label class="form-label text-start"> Foto Profil </label>
                  <div class="d-flex align-items-start align-items-sm-center gap-4">
                    <img
                      src="../assets/img/avatars/<?=$rowadmin['avatar']; ?>"
                      alt="user-avatar"
                      class="d-block rounded"
                      id="uploadedAvatar"
                      style="width: 100px; height: 100px; border-radius: 50%;"
                    />
                      <div class="button-wrapper">
                        <label for="upload" tabindex="0">
                            <input
                              type="file"
                              name="gambar"
                              id="upload"
                              class="form-control mb-2"
                            />
                          </label>
                        <button type="reset" value="reset" class="btn btn-outline-secondary account-image-reset mb-4">
                          <i class="bx bx-reset d-block d-sm-none"></i>
                          <span class="d-none d-sm-block">Reset</span>
                        </button>
                        <p class="text-muted mb-0">Recommended to use image with ratio 1:1</p>
                    </div>
                  </div>
                </div>
              </div>

            <div class="mb-3">
              <label class="form-label text-start"> Nama </label>
              <input type="text" name="nama" class="form-control" value="<?= $rowadmin['nama']; ?>" placeholder="Nama Lengkap">
            </div>

            <div class="mb-3">
              <label class="form-label text-start"> Email </label>
              <input type="text" name="email" class="form-control" value="<?= $rowadmin['email']; ?>" placeholder="example@gmail.com">
            </div>

            <div class="mb-3">
              <label class="form-label text-start"> Username</label>
              <input type="text" name="username" class="form-control" value="<?= $rowadmin['username']; ?>" placeholder="Username">
            </div>

            <div class="mb-3">
              <label class="form-label text-start"> Level </label>
              <select class="form-select" name="level">
                <option value=""> ~~ Pilih Level ~~ </option>
                  <option value="Super"<?= ($rowadmin['level'] == 'Super') ? 'selected' : '' ;?> >Super Admin
                  </option>
                  <option value="Admin"<?= ($rowadmin['level'] == 'Admin') ? 'selected' : '' ;?> >Admin
                  </option>
                  <option value="User"<?= ($rowadmin['level'] == 'User') ? 'selected' : '' ;?> >User
                  </option>
                  <option value="Visitor"<?= ($rowadmin['level'] == 'Visitor') ? 'selected' : '' ;?> >Visitor
                  </option>
              </select>
            </div>

            <div class="mb-3">
                <label for="nameBasic" class="form-label text-start">Departemen</label>
                <select class="form-select" name="id_departemen">
                  <option value="">~~ Pilih Departemen ~~</option>
                   <?php 
                      $querydepartemen="SELECT * FROM departemen";
                      $hasil = mysqli_query($koneksi,$querydepartemen);
                      while ($rowdepartemen=mysqli_fetch_assoc($hasil)):
                    ?>
                    <option value="<?= $rowdepartemen['id_departemen']; ?>"<?= ($rowdepartemen['id_departemen'] == $id_departemen) ? 'selected' : '' ;?> ><?= $rowdepartemen['departemen']; ?>
                    </option>
                  <?php endwhile; ?>
                </select>
              </div>
              <div class="mb-3">
                <label for="nameBasic" class="form-label text-start">PIC Serve</label>
                <select class="form-select" name="id_pic_serve">
                  <option value="">~~ Pilih PIC Serve ~~</option>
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
            <button type="submit" name="edit-admin" class="btn btn-primary">Update Data</button>
        </div>
</form>