<?php 
  require_once '../../../functions/db.php';
  session_start();
 ?>
<html> 
<head> 
	<title>Belajarphp.net - ChartJS</title> 
	<script src="../../../js/chartjs/Chart.bundle.js"></script>
	<script src="../../../js/chartjs/Chart.bundle.min.js"></script>
	<script src="../../../js/chartjs/Chart.js"></script>
	<script src="../../../js/chartjs/Chart.min.js"></script>
	<style>
    canvas {
        -moz-user-select: none;
        -webkit-user-select: none;
        -ms-user-select: none;
    }
    </style>
<body>
    <div id="container" style="width: 25%;">
        <canvas id="myChart"></canvas>
    </div>
    <?php 
      $query = "SELECT pelayanan.id_pic_serve, pic_serve.pic_serve,
                COUNT(pic_serve.id_pic_serve) AS total
                FROM pelayanan 
                LEFT JOIN pic_serve ON pelayanan.id_pic_serve = pic_serve.id_pic_serve
                WHERE pelayanan.tanggal >= date_format(current_date(), '%Y-%m-01') 
                AND pelayanan.status='Close' 
                GROUP BY id_pic_serve
                ORDER BY total 
                DESC";
      $result = mysqli_query($koneksi,$query);
      $row = mysqli_fetch_assoc($result);

      $querypic = "SELECT * FROM pic_serve";
      $resultpic = mysqli_query($koneksi, $querypic);
      $rowpic = mysqli_fetch_assoc($resultpic);
     ?>
	<script> 
    var ctx = document.getElementById("myChart"); 
    var myChart = new Chart(ctx, { 
      type: 'doughnut', 
      data: { 
        labels: [<?php $resultpic->data_seek(0); while ($b = mysqli_fetch_assoc($resultpic)) { echo '"' . $b['pic_serve'] . '",';}?>], 
        datasets: [{ 
          label: 'Data Pelayanan', 
          data: [<?php $result->data_seek(0); while ($t = mysqli_fetch_assoc($result)) { echo '"' . $t['total'] . '",';}?>], 
          backgroundColor: [ 
          'rgba(255, 99, 132, 0.2)', 
          'rgba(54, 162, 235, 0.2)', 
          'rgba(255, 206, 86, 0.2)', 
          'rgba(75, 192, 192, 0.2)', 
          'rgba(153, 102, 255, 0.2)', 
          'rgba(255, 159, 64, 0.2)', 
          'rgba(255, 9, 13, 0.2)', 
          'rgba(54, 12, 23, 0.2)', 
          'rgba(25, 26, 86, 0.2)', 
          'rgba(7, 12, 192, 0.2)', 
          'rgba(15, 10, 25, 0.2)', 
          'rgba(255, 159, 64, 0.2)' ], 
          borderColor: [ 
          'rgba(255,99,132,1)', 
          'rgba(54, 162, 235, 1)', 
          'rgba(255, 206, 86, 1)', 
          'rgba(75, 192, 192, 1)', 
          'rgba(153, 102, 255, 1)', 
          'rgba(255, 159, 64, 1)', 
          'rgba(255, 9, 13, 1)', 
          'rgba(54, 12, 23, 1)', 
          'rgba(25, 26, 86, 0.2)', 
          'rgba(7, 12, 192, 0.2)', 
          'rgba(15, 102, 255, 0.2)', 
          'rgba(255, 159, 64, 0.2)' ], 
          borderWidth: 1 
        }] 
      },
      options: { 
        scales: { 
          yAxes: [{ 
            ticks: { 
              beginAtZero: true } 
            }] 
          } 
        } 
      }); 
  </script>
</body>

</html>