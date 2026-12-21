<?php
//edit temuan 
session_start();
$id_temuan = $_POST['id_temuan'];
$level = $_SESSION['level'];

require_once "../../../functions/db.php";

$query = "SELECT temuan.*, pic.*, pelanggaran.*, departemen.* FROM temuan 
      LEFT JOIN pic on temuan.id_pic = pic.id_pic 
      LEFT JOIN pelanggaran on temuan.id_pelanggaran = pelanggaran.id_pelanggaran 
      LEFT JOIN departemen on temuan.id_departemen = departemen.id_departemen
      WHERE id_temuan='$id_temuan'";
$result = mysqli_query($koneksi, $query);
$rowtemuan = mysqli_fetch_assoc($result);

$id_pic = $rowtemuan['id_pic'];
$id_departemen = $rowtemuan['id_departemen'];
$id_pelanggaran = $rowtemuan['id_pelanggaran'];

?>
<?php if ($level == "Admin" or $level == "Super") { ?>
  <form action="../../../controllers/con_edit_data.php" method="POST" enctype="multipart/form-data">
    <div class="modal-body">
      <div class="row">
        <input type="hidden" name="id_temuan" class="form-control" value="<?= $rowtemuan['id_temuan']; ?>">
        <input type="hidden" name="gambarlama" value="<?= $rowtemuan['gambar']; ?>">
        <input type="hidden" name="detail_gambarlama" value="<?= $rowtemuan['detail_gambar']; ?>">
        <input type="hidden" name="gambarlama_penyelesaian" value="<?= $rowtemuan['gambar_penyelesaian']; ?>">
        <input type="hidden" name="video_lama" value="<?= $rowtemuan['video']; ?>">
      </div>
      <div class="col-md-12">
        <div class="d-flex align-items-start align-items-sm-center gap-4">
          <img src="../../../assets/img_temuan/<?= $rowtemuan['gambar']; ?>" alt="user-gambar" class="d-block rounded" id="uploadedAvatar" style="width: 200px; height: 200px; border-radius: 50%;" />
          <div class="col mb-3 row">
            <label class="form-label">Ubah Gambar Temuan CCTV</label>
            <input type="file" class="form-control" name="gambar">
          </div>
        </div>
      </div>

      <div class="col-md-12">
        <div class="d-flex align-items-start align-items-sm-center gap-4">
          <img src="../../../assets/img_temuan/<?= $rowtemuan['detail_gambar']; ?>" alt="user-gambar" class="d-block rounded" id="uploadedAvatar" style="width: 200px; height: 200px; border-radius: 50%;" />
          <div class="col mb-3 row">
            <label class="form-label">Ubah Detail Gambar Temuan CCTV</label>
            <input type="file" class="form-control" name="detail_gambar">
          </div>
        </div>
      </div>

      <div class="col-md-12">
        <div class="d-flex align-items-start align-items-sm-center gap-4">
          <video src="../../../assets/videos/<?= $rowtemuan['video']; ?>" alt="user-gambar" class="d-block rounded" id="uploadedAvatar" style="width: 200px; height: 200px; border-radius: 50%;" />
          <div class="col mb-3 row">
            <label class="form-label">Ubah Detail Video Temuan CCTV</label>
            <input type="file" class="form-control" name="video">
          </div>
        </div>
      </div>

      <div class="mb-3 row">
        <label for="html5-date-input" class="col-md-2 col-form-label">Tanggal</label>
        <input class="form-control" type="date" value="<?= $rowtemuan['tanggal']; ?>" name="tanggal" id="html5-date-input" />
      </div>

      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">PIC</label>

        <select class="form-select" name="id_pic">
          <option value="">
            ~~ Pilih PIC ~~
          </option>
          <?php
          $querypic = "SELECT * FROM pic";
          $hasil = mysqli_query($koneksi, $querypic);
          while ($rowpic = mysqli_fetch_assoc($hasil)) :
          ?>
            <option value="<?= $rowpic['id_pic']; ?>" <?= ($rowpic['id_pic'] == $id_pic) ? 'selected' : ''; ?>><?= $rowpic['pic']; ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">Kategori</label>
        <select class="form-select" name="id_pelanggaran">
          <option value="">
            ~~ Pilih Kategori ~~
          </option>
          <?php
          $querypelanggaran = "SELECT * FROM pelanggaran";
          $hasil = mysqli_query($koneksi, $querypelanggaran);
          while ($rowpelanggaran = mysqli_fetch_assoc($hasil)) :
          ?>
            <option value="<?= $rowpelanggaran['id_pelanggaran']; ?>" <?= ($rowpelanggaran['id_pelanggaran'] == $id_pelanggaran) ? 'selected' : ''; ?>><?= $rowpelanggaran['pelanggaran']; ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">Deskripsi</label>
        <input type="text" id="nameBasic" class="form-control" placeholder="Deskripsi" value="<?= $rowtemuan['deskripsi']; ?>" name="deskripsi" />
      </div>

      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">Kategori 5M</label>
        <select class="form-select" name="m">
          <option value="">
            ~~ Pilih Status ~~
          </option>
          <option class="form-control" value="Man" <?= ($rowtemuan['5m'] == 'Man') ? 'selected' : ''; ?>>Man</option>
          <option class="form-control" value="Machines" <?= ($rowtemuan['5m'] == 'Machines') ? 'selected' : ''; ?>>Machines
          </option><option class="form-control" value="Money" <?= ($rowtemuan['5m'] == 'Money') ? 'selected' : ''; ?>>Money
          </option><option class="form-control" value="Method" <?= ($rowtemuan['5m'] == 'Method') ? 'selected' : ''; ?>>Method
          </option><option class="form-control" value="Materials" <?= ($rowtemuan['5m'] == 'Materials') ? 'selected' : ''; ?>>Materials
          </option>
        </select>
      </div>

      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">Klasifikasi</label>
        <select class="form-select" name="klasifikasi">
          <option value="">
            ~~ Pilih Status ~~
          </option>
          <option class="form-control" value="Notes" <?= ($rowtemuan['klasifikasi'] == 'Notes') ? 'selected' : ''; ?>>Notes</option>
          <option class="form-control" value="Minor" <?= ($rowtemuan['klasifikasi'] == 'Minor') ? 'selected' : ''; ?>>Minor
          </option><option class="form-control" value="Major" <?= ($rowtemuan['klasifikasi'] == 'Major') ? 'selected' : ''; ?>>Major
          </option><option class="form-control" value="Critical" <?= ($rowtemuan['klasifikasi'] == 'Critical') ? 'selected' : ''; ?>>Critical
          </option>
        </select>
      </div>

      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">Lokasi</label>
        <input type="text" id="nameBasic" class="form-control" placeholder="Lokasi" value="<?= $rowtemuan['lokasi']; ?>" name="lokasi" />
      </div>

      <div class="mb-3 row">
        <label for="html5-date-input" class="col-md-2 col-form-label">Waktu</label>
        <input class="form-control" type="time" name="waktu" value="<?= date("H:i", strtotime($rowtemuan['waktu'])); ?>" id="html5-date-input" />
      </div>

      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">Departemen</label>
        <select class="form-select" name="id_departemen">
          <option value="">
            ~~ Pilih Departemen ~~
          </option>
          <?php
          $querydepartemen = "SELECT * FROM departemen";
          $hasil = mysqli_query($koneksi, $querydepartemen);
          while ($rowdepartemen = mysqli_fetch_assoc($hasil)) :
          ?>
            <option value="<?= $rowdepartemen['id_departemen']; ?>" <?= ($rowdepartemen['id_departemen'] == $id_departemen) ? 'selected' : ''; ?>><?= $rowdepartemen['departemen']; ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">Nama Atasan</label>
        <input type="text" id="nameBasic" class="form-control" placeholder="Nama Atasan" value="<?= $rowtemuan['atasan']; ?>" name="atasan" />
      </div>

      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">PICA</label>
        <input type="text" id="nameBasic" class="form-control" placeholder="pica" value="<?= $rowtemuan['pica']; ?>" name="pica" />
      </div>

      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">PIPA</label>
        <input type="text" id="nameBasic" class="form-control" value="<?= $rowtemuan['pipa']; ?>" placeholder="pipa" name="pipa" />
      </div>

      <div class="d-flex align-items-start align-items-sm-center gap-4">
        <img src="../../../assets/img_temuan/<?= $rowtemuan['gambar_penyelesaian']; ?>" alt="gambar penyelesaian tidak ada" class="d-block rounded" id="uploadedAvatar" style="width: 100px; height: 100px; border-radius: 50%;" />
        <div class="col mb-3 row">
          <label class="form-label">Upload Gambar Penyelesaian</label>
          <input type="file" class="form-control" name="gambar_penyelesaian">
        </div>
      </div>

      <div class="mb-3 row">
        <label for="html5-date-input" class="col-md-2 col-form-label">Due Date</label>
        <input class="form-control" type="date" value="<?= $rowtemuan['due_date']; ?>" name="due_date" id="html5-date-input" />
      </div>

      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">NIK</label>
        <input type="text" id="nameBasic" class="form-control" placeholder="Nomor Induk Karyawan" name="no_nik" value="<?= $rowtemuan['no_nik']; ?>" />
      </div>
      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">Karyawan</label>
        <input type="text" id="nameBasic" class="form-control" value="<?= $rowtemuan['nama_karyawan']; ?>" placeholder="Nama Karyawan" name="nama_karyawan" />
      </div>

      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">Status</label>
        <select class="form-select" name="status">
          <option value="">
            ~~ Pilih Status ~~
          </option>
          <option class="form-control" value="Open" <?= ($rowtemuan['status'] == 'Open') ? 'selected' : ''; ?>>Open</option>
          <option class="form-control" value="Close" <?= ($rowtemuan['status'] == 'Close') ? 'selected' : ''; ?>>Close
          </option>
        </select>
      </div>

      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">Keterangan Feedback</label>
        <input type="text" id="nameBasic" class="form-control" placeholder="Keterangan" value="<?= $rowtemuan['keterangan_feedback']; ?>" name="keterangan_feedback" />
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
      <button type="submit" name="edit-temuan" class="btn btn-primary">Update Data</button>
    </div>
  </form>
<?php } elseif ($level == "User") { ?>
  <form action="../../../controllers/con_edit_data.php" method="POST" enctype="multipart/form-data">
    <div class="modal-body">
      <div class="row">
        <input type="hidden" name="id_temuan" class="form-control" value="<?= $rowtemuan['id_temuan']; ?>">
        <input type="hidden" name="gambarlama" value="<?= $rowtemuan['gambar']; ?>">
        <input type="hidden" name="detail_gambarlama" value="<?= $rowtemuan['detail_gambar']; ?>">
        <input type="hidden" name="gambarlama_penyelesaian" value="<?= $rowtemuan['gambar_penyelesaian']; ?>">
      </div>
      <div class="col-md-12">
        <div class="d-flex align-items-start align-items-sm-center gap-4">
          <div class="input-group mb-3" style="display: none;">
            <label class="input-group-text" for="input"><i class="bx bx-upload"></i></label>
            <input type="file" class="form-control" name="gambar">
          </div>
        </div>
      </div>

      <div class="col-md-12">
        <div class="d-flex align-items-start align-items-sm-center gap-4">
          <div class="input-group mb-3" style="display: none;">
            <label class="input-group-text" for="input"><i class="bx bx-upload"></i></label>
            <input type="file" class="form-control" name="detail_gambar">
          </div>
        </div>
      </div>

      <div class="mb-3 row">
        <label for="html5-date-input" class="col-md-2 col-form-label">Tanggal</label>
        <input class="form-control" type="date" value="<?= $rowtemuan['tanggal']; ?>" name="tanggal" id="html5-date-input" readonly />
      </div>

      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">PIC</label>
        <select class="form-select" name="id_pic" style="pointer-events: none;">
          <option value="">
            ~~ Pilih PIC ~~
          </option>
          <?php
          $querypic = "SELECT * FROM pic";
          $hasil = mysqli_query($koneksi, $querypic);
          while ($rowpic = mysqli_fetch_assoc($hasil)) :
          ?>
            <option value="<?= $rowpic['id_pic']; ?>" <?= ($rowpic['id_pic'] == $id_pic) ? 'selected' : ''; ?>><?= $rowpic['pic']; ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">Kategori</label>
        <select class="form-select" name="id_pelanggaran" style="pointer-events: none;;">
          <option value="">
            ~~ Pilih Kategori ~~
          </option>
          <?php
          $querypelanggaran = "SELECT * FROM pelanggaran";
          $hasil = mysqli_query($koneksi, $querypelanggaran);
          while ($rowpelanggaran = mysqli_fetch_assoc($hasil)) :
          ?>
            <option value="<?= $rowpelanggaran['id_pelanggaran']; ?>" <?= ($rowpelanggaran['id_pelanggaran'] == $id_pelanggaran) ? 'selected' : ''; ?>><?= $rowpelanggaran['pelanggaran']; ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">Deskripsi</label>
        <input type="text" id="nameBasic" class="form-control" placeholder="Deskripsi" value="<?= $rowtemuan['deskripsi']; ?>" name="deskripsi" readonly />
      </div>

      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">Lokasi</label>
        <input type="text" id="nameBasic" class="form-control" placeholder="Lokasi" value="<?= $rowtemuan['lokasi']; ?>" name="lokasi" readonly />
      </div>

      <div class="mb-3 row">
        <label for="html5-date-input" class="col-md-2 col-form-label">Waktu</label>
        <input class="form-control" type="time" name="waktu" value="<?= date("H:i", strtotime($rowtemuan['waktu'])); ?>" id="html5-date-input" readonly />
      </div>

      <fieldset>
        <div class="col mb-3 row">
          <label for="nameBasic" class="form-label">Departemen</label>
          <select class="form-select" name="id_departemen" style="pointer-events: none;">
            <option value=""> ~~ Pilih Departemen ~~ </option>
            <?php
            $querydepartemen = "SELECT * FROM departemen";
            $hasil = mysqli_query($koneksi, $querydepartemen);
            while ($rowdepartemen = mysqli_fetch_assoc($hasil)) :
            ?>
              <option value="<?= $rowdepartemen['id_departemen']; ?>" <?= ($rowdepartemen['id_departemen'] == $id_departemen) ? 'selected' : ''; ?>><?= $rowdepartemen['departemen']; ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>
      </fieldset>

      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">Nama Atasan</label>
        <input type="text" id="nameBasic" class="form-control" placeholder="Nama atasan" value="<?= $rowtemuan['atasan']; ?>" name="atasan" readonly />
      </div>

      <div class="col mb-3 row">
        <label for="pica" class="form-label">PICA <small class="text-danger">*Harus diisi</small></label>
        <input autofocus type="text" id="pica" class="form-control" value="<?= $rowtemuan['pica']; ?>" placeholder="PICA" name="pica" />
      </div>

      <div class="col mb-3 row">
        <label for="pipa" class="form-label">PIPA <small class="text-danger">*Harus diisi</small></label>
        <input type="text" id="pipa" class="form-control" value="<?= $rowtemuan['pipa']; ?>" placeholder="PIPA" name="pipa" autofocus />
      </div>

      <div class="d-flex align-items-start align-items-sm-center gap-4">
        <img src="../../../assets/img_temuan/<?= $rowtemuan['gambar_penyelesaian']; ?>" class="d-block rounded" style="width: 100px; height: 100px; border-radius: 50%;" />
        <div class="col mb-3 row">
          <label class="form-label">Gambar Penyelesaian <small class="text-danger">*Harus diisi</small></label>
          <input type="file" class="form-control" name="gambar_penyelesaian">
        </div>
      </div>

      <div class="col mb-3 row">
        <label for="html5-date-input" class="form-label">Due Date <small class="text-danger">*Harus diisi</small></label>
        <input class="form-control" type="date" value="<?= $rowtemuan['due_date']; ?>" name="due_date" id="html5-date-input" />
      </div>

      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">NIK <small class="text-danger">*Harus diisi</small></label>
        <input type="text" id="nameBasic" class="form-control" placeholder="Nomor Induk Karyawan" name="no_nik" value="<?= $rowtemuan['no_nik']; ?>" />
      </div>
      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">Karyawan <small class="text-danger">*Harus diisi</small></label>
        <input type="text" id="nameBasic" class="form-control" value="<?= $rowtemuan['nama_karyawan']; ?>" placeholder="Nama Karyawan" name="nama_karyawan" />
      </div>

      <fieldset>
        <div class="col mb-3 row">
          <label for="nameBasic" class="form-label">Status</label>
          <select class="form-select" name="status" style="pointer-events: none;">
            <option value="">
              ~~ Pilih Status ~~
            </option>
            <option class="form-control" value="Open" <?= ($rowtemuan['status'] == 'Open') ? 'selected' : ''; ?>>Open</option>
            <option class="form-control" value="Close" <?= ($rowtemuan['status'] == 'Close') ? 'selected' : ''; ?>>Close
            </option>
          </select>
        </div>
      </fieldset>

      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">Keterangan Feedback</label>
        <input type="text" id="nameBasic" class="form-control" placeholder="Keterangan Feedback" value="<?= $rowtemuan['keterangan_feedback']; ?>" name="keterangan_feedback" readonly />
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
      <button type="submit" name="edit-temuan" class="btn btn-primary">Update Data</button>
    </div>
  </form>
<?php } elseif ($level == "Visitor") { ?>
  <form action="../../../controllers/con_edit_data.php" method="POST" enctype="multipart/form-data">
    <div class="modal-body">
      <div class="row">
        <input type="hidden" name="id_temuan" class="form-control" value="<?= $rowtemuan['id_temuan']; ?>">
        <input type="hidden" name="gambarlama" value="<?= $rowtemuan['gambar']; ?>">
        <input type="hidden" name="detail_gambarlama" value="<?= $rowtemuan['detail_gambar']; ?>">
        <input type="hidden" name="gambarlama_penyelesaian" value="<?= $rowtemuan['gambar_penyelesaian']; ?>">
      </div>
      <div class="col-md-12">
        <div class="d-flex align-items-start align-items-sm-center gap-4">
          <img src="../../../assets/img_temuan/<?= $rowtemuan['gambar']; ?>" alt="user-gambar" class="d-block rounded" id="uploadedAvatar" style="width: 200px; height: 200px; border-radius: 50%;" />
          <div class="input-group mb-3" style="display: none;">
            <label class="input-group-text" for="input"><i class="bx bx-upload"></i></label>
            <input type="file" class="form-control" name="gambar">
          </div>
        </div>
      </div>

      <div class="mb-3 row">
        <label for="html5-date-input" class="col-md-2 col-form-label">Tanggal</label>
        <input class="form-control" type="date" value="<?= $rowtemuan['tanggal']; ?>" name="tanggal" id="html5-date-input" readonly />
      </div>

      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">PIC</label>
        <select class="form-select" name="id_pic" style="pointer-events: none;">
          <option value="">
            ~~ Pilih PIC ~~
          </option>
          <?php
          $querypic = "SELECT * FROM pic";
          $hasil = mysqli_query($koneksi, $querypic);
          while ($rowpic = mysqli_fetch_assoc($hasil)) :
          ?>
            <option value="<?= $rowpic['id_pic']; ?>" <?= ($rowpic['id_pic'] == $id_pic) ? 'selected' : ''; ?>><?= $rowpic['pic']; ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">Kategori</label>
        <select class="form-select" name="id_pelanggaran" style="pointer-events: none;;">
          <option value="">
            ~~ Pilih Kategori ~~
          </option>
          <?php
          $querypelanggaran = "SELECT * FROM pelanggaran";
          $hasil = mysqli_query($koneksi, $querypelanggaran);
          while ($rowpelanggaran = mysqli_fetch_assoc($hasil)) :
          ?>
            <option value="<?= $rowpelanggaran['id_pelanggaran']; ?>" <?= ($rowpelanggaran['id_pelanggaran'] == $id_pelanggaran) ? 'selected' : ''; ?>><?= $rowpelanggaran['pelanggaran']; ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">Deskripsi</label>
        <input type="text" id="nameBasic" class="form-control" placeholder="Deskripsi" value="<?= $rowtemuan['deskripsi']; ?>" name="deskripsi" readonly />
      </div>

      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">Lokasi</label>
        <input type="text" id="nameBasic" class="form-control" placeholder="Lokasi" value="<?= $rowtemuan['lokasi']; ?>" name="lokasi" readonly />
      </div>

      <div class="mb-3 row">
        <label for="html5-date-input" class="col-md-2 col-form-label">Waktu</label>
        <input class="form-control" type="time" name="waktu" value="<?= date("H:i", strtotime($rowtemuan['waktu'])); ?>" id="html5-date-input" readonly />
      </div>

      <fieldset>
        <div class="col mb-3 row">
          <label for="nameBasic" class="form-label">Departemen</label>
          <select class="form-select" name="id_departemen">
            <option value=""> ~~ Pilih Departemen ~~ </option>
            <?php
            $querydepartemen = "SELECT * FROM departemen";
            $hasil = mysqli_query($koneksi, $querydepartemen);
            while ($rowdepartemen = mysqli_fetch_assoc($hasil)) :
            ?>
              <option value="<?= $rowdepartemen['id_departemen']; ?>" <?= ($rowdepartemen['id_departemen'] == $id_departemen) ? 'selected' : ''; ?>><?= $rowdepartemen['departemen']; ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>
      </fieldset>

      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">Nama Atasan</label>
        <input type="text" id="nameBasic" class="form-control" placeholder="Nama atasan" value="<?= $rowtemuan['atasan']; ?>" name="atasan" />
      </div>

      <div class="col mb-3 row">
        <label for="pica" class="form-label">PICA</label>
        <input type="text" id="pica" class="form-control" value="<?= $rowtemuan['pica']; ?>" placeholder="PICA" name="pica" readonly />
      </div>

      <div class="col mb-3 row">
        <label for="pipa" class="form-label">PIPA</label>
        <input type="text" id="pipa" class="form-control" value="<?= $rowtemuan['pipa']; ?>" placeholder="PIPA" name="pipa" readonly />
      </div>

      <div class="d-flex align-items-start align-items-sm-center gap-4">
        <img src="../../../assets/img_temuan/<?= $rowtemuan['gambar_penyelesaian']; ?>" class="d-block rounded" style="width: 100px; height: 100px; border-radius: 50%;" />
        <div class="col mb-3 row">
          <label class="form-label">Gambar Penyelesaian</label>
          <input type="file" class="form-control" name="gambar_penyelesaian">
        </div>
      </div>

      <div class="col mb-3 row">
        <label for="html5-date-input" class="form-label">Due Date</label>
        <input class="form-control" type="date" value="<?= $rowtemuan['due_date']; ?>" name="due_date" id="html5-date-input" readonly />
      </div>

      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">NIK</label>
        <input type="text" id="nameBasic" class="form-control" placeholder="Nomor Induk Karyawan" name="no_nik" value="<?= $rowtemuan['no_nik']; ?>" />
      </div>
      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">Karyawan</label>
        <input type="text" id="nameBasic" class="form-control" value="<?= $rowtemuan['nama_karyawan']; ?>" placeholder="Nama Karyawan" name="nama_karyawan" />
      </div>

      <fieldset>
        <div class="col mb-3 row">
          <label for="nameBasic" class="form-label">Status</label>
          <select class="form-select" name="status">
            <option value="">
              ~~ Pilih Status ~~
            </option>
            <option class="form-control" value="Open" <?= ($rowtemuan['status'] == 'Open') ? 'selected' : ''; ?>>Open</option>
            <option class="form-control" value="Close" <?= ($rowtemuan['status'] == 'Close') ? 'selected' : ''; ?>>Close
            </option>
          </select>
        </div>
      </fieldset>

      <div class="col mb-3 row">
        <label for="nameBasic" class="form-label">Keterangan Feedback</label>
        <input type="text" id="nameBasic" class="form-control" placeholder="Keterangan Feedback" value="<?= $rowtemuan['keterangan_feedback']; ?>" name="keterangan_feedback" />
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
      <button type="submit" name="edit-temuan" class="btn btn-primary">Update Data</button>
    </div>
  </form>
<?php } ?>