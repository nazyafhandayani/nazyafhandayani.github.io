 const ctx = document.getElementById('bandwidthChart').getContext('2d');

  const chart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: @json($labels),
      datasets: [
        {
          label: 'Download Mbps',
          data: @json($downloads),
          borderColor: 'rgb(75, 192, 192)',
          tension: 0.3
        },
        {
          label: 'Upload Mbps',
          data: @json($uploads),
          borderColor: 'rgb(255, 99, 132)',
          tension: 0.3
        }
      ]
    },
    options: {
      responsive: true,
      interaction: {
        mode: 'index',
        intersect: false,
      },
      stacked: false,
      plugins: {
        title: {
          display: true,
          text: 'Grafik Bandwidth Bulanan'
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          title: {
            display: true,
            text: 'Mbps'
          }
        },
        x: {
          title: {
            display: true,
            text: 'Tanggal'
          }
        }
      }
    }
  });