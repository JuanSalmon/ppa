<?php
include "inc/koneksi.php";

// Hitung total anak PPA
$sql_total = "SELECT COUNT(*) AS total_anak FROM anak_ppa";
$result_total = mysqli_query($koneksi, $sql_total);
$total_anak = mysqli_fetch_assoc($result_total)['total_anak'];

// Hitung mentor
$sql_mentor = "SELECT COUNT(*) AS total_mentor FROM mentor";
$result_mentor = mysqli_query($koneksi, $sql_mentor);
$total_mentor = mysqli_fetch_assoc($result_mentor)['total_mentor'];

// Hitung sponsor
$sql_sponsor = "SELECT COUNT(*) AS total_sponsor FROM sponsor";
$result_sponsor = mysqli_query($koneksi, $sql_sponsor);
$total_sponsor = mysqli_fetch_assoc($result_sponsor)['total_sponsor'];

$sql_perkembangan = "SELECT COUNT(*) AS total_perkembangan FROM pertumbuhan";
$result_perkembangan = mysqli_query($koneksi, $sql_perkembangan);
$total_Perkembangan = mysqli_fetch_assoc($result_perkembangan)['total_perkembangan'];
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard PPA</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f8f9fa;
    }
    .stats-container {
      display: flex;
      justify-content: space-around;
      align-items: stretch;
      margin: 20px 10px; /* Mengurangi margin atas dari 50px menjadi 20px */
      gap: 20px;
      flex-wrap: wrap;
    }
    .card {
      width: 18%;
      min-height: 150px;
      background-color: white;
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 20px;
      text-align: center;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      opacity: 0;
      transform: translateY(30px);
      transition: all 0.8s ease-in-out;
      position: relative;
    }
    .icon {
      font-size: 60px;
      margin-bottom: 10px;
    }
    .card:nth-child(1) .icon { color: #007bff; } /* Biru - Total Pegawai */
    .card:nth-child(2) .icon { color: #28a745; } /* Hijau - Pegawai Tetap */
    .card:nth-child(3) .icon { color: #ffc107; } /* Kuning - Pegawai Honorer */

    /* Titik hijau untuk Pengguna Aktif */
    .card:nth-child(5) .icon::after {
        content: "";
        width: 12px;
        height: 12px;
        background: #28a745;
        border-radius: 50%;
        position: absolute;
        top: 5px;
        right: -8px;
        border: 2px solid white;
    }

    .card p {
      margin: 0;
      font-size: 16px;
      font-weight: bold;
      color: #333;
    }

    .card.visible {
      opacity: 1;
      transform: translateY(0);
    }

    .chart-container {
      background-color: white;
      margin: 10px auto; /* Mengurangi margin atas dari 20px menjadi 10px */
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      width: 90%;
      max-width: 800px;
      display: flex;
      flex-direction: column;
      align-items: center;
      transition: transform 0.3s ease;
    }

    .chart-container:hover {
      transform: scale(1.02);
    }

    .chart-container h3 {
      text-align: center;
      margin-bottom: 20px;
      font-size: 20px;
      color: #333;
      font-weight: 600;
      width: 100%;
    }

    .chart-wrapper {
      display: flex;
      flex-direction: row;
      align-items: center;
      width: 100%;
      justify-content: left;
    }

    .legend-wrapper {
      flex: 0 0 200px;
      padding-right: 20px;
    }

    .canvas-wrapper {
      flex: 0 0 450px;
      display: flex;
      justify-content: center;
    }

    canvas {
      max-width: 450px;
      max-height: 450px;
    }
  </style>
</head>
<body>

<div class="stats-container">
    <div class="card">
        <div class="icon"><i class="fas fa-child"></i></div>
        <p>Anak PPA<br><strong><?php echo $total_anak; ?></strong></p>
    </div>

    <div class="card">
        <div class="icon"><i class="fas fa-user-graduate"></i></div>
        <p>Mentor<br><strong><?php echo $total_mentor; ?></strong></p>
    </div>

    <div class="card">
        <div class="icon"><i class="fas fa-hand-holding-heart"></i></div>
        <p>Sponsor<br><strong><?php echo $total_sponsor; ?></strong></p>
    </div>
</div>

<div class="chart-container">
    <h3>Distribusi PPA</h3>
    <div class="chart-wrapper">
        <div class="legend-wrapper"></div>
        <div class="canvas-wrapper">
            <canvas id="pegawaiChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

  const data = {
  labels: ['Anak PPA', 'Mentor', 'Sponsor', 'Perkembangan'],
  datasets: [{
    label: 'Distribusi PPA',
    data: [
      <?php echo $total_anak; ?>,
      <?php echo $total_mentor; ?>,
      <?php echo $total_sponsor; ?>,
      <?php echo $total_Perkembangan; ?>
    ],
    backgroundColor: [
      'rgba(0, 123, 255, 0.8)',
      'rgba(40, 167, 69, 0.8)',
      'rgba(255, 193, 7, 0.8)',
      'rgba(255, 7, 226, 0.8)'
    ],
    borderWidth: 2,
    hoverOffset: 15
  }]
};

    // Konfigurasi untuk grafik
    const config = {
      type: 'pie',
      data: data,
      options: {
        responsive: true,
        maintainAspectRatio: false,
        animation: {
          animateScale: true,
          animateRotate: true,
          duration: 1500,
          easing: 'easeOutBounce'
        },
        plugins: {
          legend: {
            position: 'left',
            labels: {
              font: {
                size: 14,
                family: 'Arial',
                weight: 'bold'
              },
              padding: 20,
              usePointStyle: true,
              pointStyle: 'circle'
            }
          },
          tooltip: {
            backgroundColor: 'rgba(0, 0, 0, 0.9)',
            titleFont: { size: 16, weight: 'bold' },
            bodyFont: { size: 14 },
            padding: 10,
            cornerRadius: 8,
            callbacks: {
              label: function(context) {
                const dataset = context.chart.data.datasets[0];
                const total = dataset.data.reduce((prev, curr) => prev + curr, 0);
                const currentValue = dataset.data[context.dataIndex];
                const percentage = Math.round((currentValue / total) * 100);
                return `${context.label}: ${currentValue} (${percentage}%)`;
              }
            }
          },
          datalabels: {
            color: '#fff',
            font: {
              size: 14,
              weight: 'bold'
            },
            formatter: (value, context) => {
              const total = context.chart.data.datasets[0].data.reduce((prev, curr) => prev + curr, 0);
              const percentage = Math.round((value / total) * 100);
              return `${percentage}%`;
            },
            anchor: 'center',
            align: 'center'
          }
        }
      },
      plugins: [ChartDataLabels]
    };

    // Render grafik
    const ctx = document.getElementById('pegawaiChart').getContext('2d');
    new Chart(ctx, config);

    // Animasi fade-in untuk kartu
    const cards = document.querySelectorAll(".card");
    cards.forEach((card, index) => {
      setTimeout(() => {
        card.classList.add("visible");
      }, index * 200);
    });
  });
</script>

<!-- Tambahkan plugin Chart.js Data Labels -->
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
</body>
</html>

