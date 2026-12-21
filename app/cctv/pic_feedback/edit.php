<?php
 //edit pic_feedback 
  $id_pic_feedback = $_POST['id_pic_feedback'];

  require_once "../../../functions/db.php";

    $query = "SELECT * FROM pic_feedback WHERE id_pic_feedback='$id_pic_feedback'";
    $result = mysqli_query($koneksi,$query);
    $rowpic_feedback = mysqli_fetch_assoc($result);
 ?>

<form action="../../../controllers/con_edit_data.php" method="POST">
    <div class="modal-body">
          <div class="row">
            <input type="hidden" name="id_pic_feedback" class="form-control"  value="<?= $rowpic_feedback['id_pic_feedback']; ?>">
          </div>
            <div class="row">
              <div class="col mb-3">
                <label for="nameBasic" class="form-label">PIC Feedback</label>
                <input type="text" id="nameBasic" class="form-control" placeholder="PIC Feedback" name="pic_feedback" value="<?= $rowpic_feedback['pic_feedback']; ?>"/>
              </div>
            </div>
          </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
            <button type="submit" name="edit-pic_feedback" class="btn btn-primary">Update Data</button>
        </div>
</form>