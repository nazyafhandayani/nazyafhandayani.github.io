document.addEventListener('DOMContentLoaded', function () {
  const wrapper = document.getElementById('bandwidthChartWrapper');

  if (!wrapper) return;

  const labels = JSON.parse(wrapper.dataset.labels);
  const downloads = JSON.parse(wrapper.dataset.downloads);
  const uploads = JSON.parse(wrapper.dataset.uploads);

  //Rata-rata download upload
  const avgDownload = (downloads.reduce((a, b) => a + b, 0) / downloads.length).toFixed(2);
  const avgUpload = (uploads.reduce((a, b) => a + b, 0) / uploads.length).toFixed(2);

  const ctx = document.getElementById('bandwidthChart').getContext('2d');

  new Chart(ctx, {
    type: 'line',
    data: {
      labels: labels,
      datasets: [
        {
          label: 'Download (Mbps)',
          data: downloads,
          borderColor: 'rgba(54, 162, 235, 1)',
          backgroundColor: 'rgba(54, 162, 235, 0.2)',
          tension: 0.2
        },
        {
          label: 'Upload (Mbps)',
          data: uploads,
          borderColor: 'rgba(255, 99, 132, 1)',
          backgroundColor: 'rgba(255, 99, 132, 0.2)',
          tension: 0.2
        }
      ]
    },
    options: {
      responsive: true,
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });

  //Tampilan rata rata
  document.getElementById('bandwidthAverage').innerText =
    `Average:\n Download: ${avgDownload} Mbps | Upload: ${avgUpload} Mbps`;
});