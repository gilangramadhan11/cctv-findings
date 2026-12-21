<script> 
      var dataChart = {
        labels: [<?php $exe->data_seek(0); while ($b = mysqli_fetch_assoc($exe)) { echo '"' . $b['departemen'] . '",';}?>], 
          datasets: [{ 
            label: 'Total Temuan CCTV', 
            data: [<?php $exe->data_seek(0); while ($t = mysqli_fetch_assoc($exe)) { echo '"' . $t['total'] . '",';}?>], 
            backgroundColor: [ 
            'rgba(15, 99, 132, 0.7)', 
            'rgba(54, 162, 235, 0.7)', 
            'rgba(255, 26, 86, 0.7)', 
            'rgba(75, 192, 192, 0.7)', 
            'rgba(153, 102, 255, 0.7)', 
            'rgba(25, 159, 64, 0.7)', 
            'rgba(123, 126, 86, 0.7)',
            'rgba(25, 20, 186, 0.7)',
            'rgba(133, 2, 112, 0.7)',
            'rgba(56, 222, 3, 0.7)', 
            'rgba(75, 192, 192, 0.7)', 
            'rgba(13, 102, 255, 0.7)', 
            'rgba(54, 162, 35, 0.7)', 
            'rgba(255, 99, 132, 0.7)', 
            'rgba(265, 19, 164, 0.7)' ],  
            borderWidth: 1 
          },{
            hidden: true,
            label: 'GMP',
            data: [<?php $exe->data_seek(0); while ($t = mysqli_fetch_assoc($exe)) { echo '"' . $t['totalGMP'] . '",';}?>],
            backgroundColor: [ 
            'rgba(255, 177, 0, 0.3)', 
            'rgba(255, 177, 0, 0.3)', 
            'rgba(255, 177, 0, 0.3)', 
            'rgba(255, 177, 0, 0.3)',
            'rgba(255, 177, 0, 0.3)',
            'rgba(255, 177, 0, 0.3)',
            'rgba(255, 177, 0, 0.3)',
            'rgba(255, 177, 0, 0.3)',
            'rgba(255, 177, 0, 0.3)',
            'rgba(255, 177, 0, 0.3)',
            'rgba(255, 177, 0, 0.3)',
            'rgba(255, 177, 0, 0.3)',
            'rgba(255, 177, 0, 0.3)',
            'rgba(255, 177, 0, 0.3)', 
            'rgba(255, 177, 0, 0.3)' ]
        },{
            hidden: true,
            label: 'Pelanggaran PP',
            data: [<?php $exe->data_seek(0); while ($t = mysqli_fetch_assoc($exe)) { echo '"' . $t['totalPP'] . '",';}?>],
            backgroundColor: [ 
            'rgba(0,0,255, 0.3)', 
            'rgba(0,0,255, 0.3)', 
            'rgba(0,0,255, 0.3)', 
            'rgba(0,0,255, 0.3)',
            'rgba(0,0,255, 0.3)', 
            'rgba(0,0,255, 0.3)', 
            'rgba(0,0,255, 0.3)', 
            'rgba(0,0,255, 0.3)',
            'rgba(0,0,255, 0.3)', 
            'rgba(0,0,255, 0.3)', 
            'rgba(0,0,255, 0.3)', 
            'rgba(0,0,255, 0.3)',
            'rgba(0,0,255, 0.3)', 
            'rgba(0,0,255, 0.3)', 
            'rgba(0,0,255, 0.3)', 
            'rgba(0,0,255, 0.3)', 
            'rgba(0,0,255, 0.3)' ]                                
          },{
            hidden: true,
            label: 'Kesalahan Teknis',
            data: [<?php $exe->data_seek(0); while ($t = mysqli_fetch_assoc($exe)) { echo '"' . $t['totalTeknis'] . '",';}?>],
            backgroundColor: [ 
            'rgba(0,255,0, 0.3)', 
            'rgba(0,255,0, 0.3)', 
            'rgba(0,255,0, 0.3)', 
            'rgba(0,255,0, 0.3)',
            'rgba(0,255,0, 0.3)', 
            'rgba(0,255,0, 0.3)', 
            'rgba(0,255,0, 0.3)', 
            'rgba(0,255,0, 0.3)', 
            'rgba(0,255,0, 0.3)', 
            'rgba(0,255,0, 0.3)', 
            'rgba(0,255,0, 0.3)', 
            'rgba(0,255,0, 0.3)', 
            'rgba(0,255,0, 0.3)', 
            'rgba(0,255,0, 0.3)', 
            'rgba(0,255,0, 0.3)' ]                                
          },{
            hidden: true,
            label: 'Safety',
            data: [<?php $exe->data_seek(0); while ($t = mysqli_fetch_assoc($exe)) { echo '"' . $t['totalSafety'] . '",';}?>],
            backgroundColor: [ 
            'rgba(255,0,0, 0.3)', 
            'rgba(255,0,0, 0.3)', 
            'rgba(255,0,0, 0.3)', 
            'rgba(255,0,0, 0.3)', 
            'rgba(255,0,0, 0.3)', 
            'rgba(255,0,0, 0.3)', 
            'rgba(255,0,0, 0.3)', 
            'rgba(255,0,0, 0.3)', 
            'rgba(255,0,0, 0.3)', 
            'rgba(255,0,0, 0.3)', 
            'rgba(255,0,0, 0.3)', 
            'rgba(255,0,0, 0.3)', 
            'rgba(255,0,0, 0.3)', 
            'rgba(255,0,0, 0.3)', 
            'rgba(255,0,0, 0.3)' ]                                  
          }]
      };
      var ctx = document.getElementById("myChart").getContext("2d"); 
      var myChart = new Chart(ctx, { 
        type: 'bar', 
        data: dataChart,
        options: { 
          scales: { 
            yAxes: [{ 
              ticks: { 
                beginAtZero: true } 
              }] 
            } 
          } 
        }); 
      var ctx = document.getElementById("myChartpie").getContext("2d"); 
      var myChartpie = new Chart(ctx, { 
        type: 'doughnut', 
        data: dataChart,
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