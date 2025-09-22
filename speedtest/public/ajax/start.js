// document.addEventListener('DOMContentLoaded', function () {
//   document.querySelectorAll('.starts-speedtest').forEach(btn => {
//     btn.addEventListener('click', function (e) {
//       e.preventDefault();

//       const apId = this.getAttribute('data-ap');
//       const statusDiv = document.getElementById(`status-${apId}`);
//       const downloadInput = document.getElementById(`download-${apId}`);
//       const uploadInput = document.getElementById(`upload-${apId}`);
//       const form = this.closest('form');

//       this.disabled = true;
//       statusDiv.innerHTML = 'Memulai tes...';

//       const st = new Speedtest();

//       st.addTestPoint({
//         name: "Server Local",
//         server: window.location.origin + "/librespeed/backend/",
//         dlURL: "garbage.php",
//         ulURL: "empty.php",
//         pingURL: "empty.php",
//         getIpURL: "getIP.php"
//       });

//       st.onupdate = function (data) {
//         statusDiv.innerHTML = `
//           Download: <b>${data.dlStatus}</b> Mbps<br>
//           Upload: <b>${data.ulStatus}</b> Mbps<br>
//           Ping: <b>${data.pingStatus}</b> ms
//         `;
//       };

//       st.onend = function (data) {
//         statusDiv.innerHTML = `Cek bandwith selesai`;

//         downloadInput.value = data.dl;
//         uploadInput.value = data.ul;

//         form.submit();
//       };

//       st.selectServer(function() {
//         st.start();
//       });

//     });
//   });
// });



// document.addEventListener('DOMContentLoaded', function () {
//   document.querySelectorAll('.starts-speedtest').forEach(btn => {
//     btn.addEventListener('click', function (e) {
//       e.preventDefault();

//       const apId = this.getAttribute('data-ap');
//       const statusDiv = document.getElementById(`status-${apId}`);
//       const downloadInput = document.getElementById(`download-${apId}`);
//       const uploadInput = document.getElementById(`upload-${apId}`);
//       const form = document.getElementById(`form-${apId}`);

//       this.disabled = true;
//       statusDiv.innerHTML = 'Memulai tes...';

//       const st = new Speedtest();

//       st.addTestPoint({
//         name: "Server Local",
//         server: window.location.origin + "/librespeed/backend/",
//         dlURL: "garbage.php",
//         ulURL: "empty.php",
//         pingURL: "empty.php",
//         getIpURL: "getIP.php"
//       });

//       st.onupdate = function (data) {
//         statusDiv.innerHTML = `
//           Download: <b>${data.dlStatus}</b> Mbps<br>
//           Upload: <b>${data.ulStatus}</b> Mbps<br>
//           Ping: <b>${data.pingStatus}</b> ms
//         `;
//       };

//       st.onend = function (data) {
//         console.log('Hasil:', data);

//         if (!data || data === false || !data.dl || !data.ul) {
//           statusDiv.innerHTML = `<span style="color:red;">❌ Gagal tes, coba lagi.</span>`;
//           btn.disabled = false; // biar bisa tes ulang
//           return;
//         }

//         statusDiv.innerHTML = `✅ Tes selesai. Menyimpan hasil...`;

//         downloadInput.value = data.dl;
//         uploadInput.value = data.ul;

//         form.submit();
//       };

//       st.selectServer(function() {
//         st.start();
//       });

//     });
//   });
// });

document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.starts-speedtest').forEach(btn => {
    btn.addEventListener('click', function (e) {
      e.preventDefault();

      const apId = this.getAttribute('data-ap');
      const statusDiv = document.getElementById(`status-${apId}`);
      const downloadInput = document.getElementById(`download-${apId}`);
      const uploadInput = document.getElementById(`upload-${apId}`);
      const pingInput = document.getElementById(`ping-${apId}`) || {}; // Optional jika ada field ping
      const form = document.getElementById(`form-${apId}`);

      this.disabled = true;
      statusDiv.innerHTML = 'Memulai tes... <div class="spinner-border spinner-border-sm"></div>';

      const st = new Speedtest();

      st.addTestPoint({
        name: "Server Local",
        server: window.location.origin + "/librespeed/backend/",
        dlURL: "garbage.php",
        ulURL: "empty.php",
        pingURL: "empty.php",
        getIpURL: "getIP.php"
      });

      st.onupdate = function (data) {
        statusDiv.innerHTML = `
          Download: <b>${data.dlStatus}</b> Mbps<br>
          Upload: <b>${data.ulStatus}</b> Mbps<br>
          Ping: <b>${data.pingStatus}</b> ms
        `;
      };

      st.onend = function (data) {
        console.log('Raw speedtest data:', data); // Debug

        // Pastikan nilai tidak null/undefined
        const downloadValue = parseFloat(data.dl) || 0;
        const uploadValue = parseFloat(data.ul) || 0;

        // Update form values
        downloadInput.value = downloadValue.toFixed(2); // Format 2 desimal
        uploadInput.value = uploadValue.toFixed(2);

        // Debug sebelum kirim
        console.log('Data yang akan dikirim:', {
          download: downloadInput.value,
          upload: uploadInput.value,
          ap_id: form.ap_id.value
        });

        fetch(form.action, {
          method: 'POST',
          body: new FormData(form),
          headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          }
        })
          .then(async response => {
            if (!response.ok) {
              const errorData = await response.json();
              throw new Error(
                errorData.message ||
                Object.values(errorData.errors || {}).join(', ') ||
                'Gagal menyimpan hasil'
              );
            }
            return response.json();
          })
          .then(data => {
            console.log('Save success:', data);
            statusDiv.innerHTML = `<span class="text-success">✓ Berhasil disimpan!</span>`;

            // Optional: Update UI tanpa reload
            const row = btn.closest('tr');
            if (row) {
              row.querySelector('.download-value').textContent = downloadValue.toFixed(2);
              row.querySelector('.upload-value').textContent = uploadValue.toFixed(2);
            }
          })
          .catch(error => {
            console.error('Save error:', error);
            statusDiv.innerHTML = `<span class="text-danger">✗ ${error.message}</span>`;
            btn.disabled = false;
          });
      };
      st.selectServer(function () {
        st.start();
      });
    });
  });
});

//  document.addEventListener('DOMContentLoaded', function () {
//   document.querySelectorAll('.starts-speedtest').forEach(btn => {
//     btn.addEventListener('click', function (e) {
//       e.preventDefault();

//       const apId = this.getAttribute('data-ap');
//       const statusDiv = document.getElementById(`status-${apId}`);
//       const downloadInput = document.getElementById(`download-${apId}`);
//       const uploadInput = document.getElementById(`upload-${apId}`);
//       const form = document.getElementById(`form-${apId}`);

//       this.disabled = true;
//       statusDiv.innerHTML = 'Memulai tes...';

//       const st = new Speedtest();

//       st.addTestPoint({
//         name: "Server Local",
//         server: window.location.origin + "/librespeed/backend/",
//         dlURL: "garbage.php",
//         ulURL: "empty.php",
//         pingURL: "empty.php",
//         getIpURL: "getIP.php"
//       });

//       st.onupdate = function (data) {
//         statusDiv.innerHTML = `
//           Download: <b>${data.dlStatus}</b> Mbps<br>
//           Upload: <b>${data.ulStatus}</b> Mbps<br>
//           Ping: <b>${data.pingStatus}</b> ms
//         `;
//       };

//       st.onend = function (data) {
//         console.log('Hasil:', data);
//         statusDiv.innerHTML = `Menyimpan hasil...`;

//         downloadInput.value = data.dl;
//         uploadInput.value = data.ul;

//         form.submit();
//       };

//       st.selectServer(function() {
//         st.start();
//       });

//     });
//   });
// });
