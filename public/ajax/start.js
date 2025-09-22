document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.starts-speedtest').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();

            const apId = this.getAttribute('data-ap');
            const statusDiv = document.getElementById(`status-${apId}`);
            const downloadInput = document.getElementById(`download-${apId}`);
            const uploadInput = document.getElementById(`upload-${apId}`);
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

            //Inisilisasi nilai terakhir
            let lastDownload = 0;
            let lastUpload = 0;

            st.onupdate = function (data) {
                statusDiv.innerHTML = `
                    Download: <b>${data.dlStatus || '0.00'}</b> Mbps<br>
                    Upload: <b>${data.ulStatus || '0.00'}</b> Mbps<br>
                    Ping: <b>${data.pingStatus || '0'}</b> ms`;

                // update nilai terakhir jika ada
                if (!isNaN(parseFloat(data.dlStatus))) {
                    lastDownload = parseFloat(data.dlStatus);
                }
                if (!isNaN(parseFloat(data.ulStatus))) {
                    lastUpload = parseFloat(data.ulStatus);
                }
            };

            st.onend = function (data) {
                console.log('Raw speedtest data:', data);

                //Ambil nilai terakhir speedtest
                const downloadValue = parseFloat(data.dlStatus) || lastDownload || 0;
                const uploadValue   = parseFloat(data.ulStatus) || lastUpload   || 0;

                //Masukkan ke hidden input
                downloadInput.value = downloadValue;
                uploadInput.value   = uploadValue;

                //Kirim form
                form.submit();
            };

            st.onerror = function (error) {
                console.error('Speedtest error:', error);
                statusDiv.innerHTML = `<span class="text-danger">Speedtest gagal disimpan: ${error}</span>`;
                btn.disabled = false;
            };

            st.selectServer(function () {
                st.start();
            });
        });
    });
});
