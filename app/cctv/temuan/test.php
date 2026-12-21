<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Preview Video dari DB + Reset</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    #videoPreview {
      width: 320px;
      height: 180px;
      object-fit: cover;
      background-color: #000;
    }
  </style>
</head>
<body>
  <div class="container mt-5">
    <h5>Preview Video dari Database</h5>
    <div class="row g-3 align-items-start">
      <!-- Input File -->
      <div class="col-md-6">
        <input type="file" class="form-control" id="videoInput" accept="video/*">
      </div>

      <!-- Tombol Reset -->
      <div class="col-md-2">
        <button class="btn btn-danger" id="resetBtn">Reset</button>
      </div>
    </div>
    <?php $video = 'https://www.youtube.com/watch?v=dlFA0Zq1k2A&list=PL12MYS0PFo7IvhOtEOW8CqfP9LOonze2x&index=35'; ?>
    <!-- Video Preview -->
    <div class="mt-4">
      <video id="videoPreview" controls>
        <source id="videoSource" src="<?= $video; ?>" type="video/mp4">
        Browser Anda tidak mendukung video.
      </video>
    </div>
  </div>

  <script>
    const videoInput = document.getElementById('videoInput');
    const videoPreview = document.getElementById('videoPreview');
    const videoSource = document.getElementById('videoSource');

    // Ambil default src dari elemen (dari server)
    const defaultSrc = videoSource.src;

    videoInput.addEventListener('change', function () {
      const file = this.files[0];
      if (file && file.type.startsWith('video/')) {
        const videoURL = URL.createObjectURL(file);
        videoSource.src = videoURL;
        videoPreview.load(); // refresh preview
      }
    });

    document.getElementById('resetBtn').addEventListener('click', function () {
      videoInput.value = '';
      videoSource.src = defaultSrc; // Kembalikan ke video dari DB
      videoPreview.load();
    });
  </script>
</body>
</html>
