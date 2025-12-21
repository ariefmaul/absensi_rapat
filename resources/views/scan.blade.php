<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan QR Absensi</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- QR Scanner -->
    <script src="https://unpkg.com/html5-qrcode"></script>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* Mirror kamera */
        #reader video {
            transform: scaleX(-1);
            border-radius: 16px;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-50 to-gray-200 flex flex-col items-center min-h-screen p-6">

    <h1 class="text-4xl font-extrabold text-gray-900 mb-8 text-center">Absen Rapat Sosialisasi Kegiatan Akhir Tahun</h1>

    <!-- Scanner Card -->
    <div class="bg-white rounded-2xl shadow-lg p-4 w-full max-w-lg flex flex-col items-center">
        <div id="reader" class="w-full rounded-xl overflow-hidden border border-gray-200"></div>
        <p class="text-gray-500 mt-4 text-center text-sm">Arahkan kamera ke QR Code siswa.</p>

        <!-- Tombol balik kamera -->
        <button id="flipCamera"
            class="mt-4 bg-green-500 hover:bg-green-600 text-white font-semibold px-6 py-2 rounded-lg shadow transition">
            🔄 Balik Kamera
        </button>
    </div>

    <script>
        const html5QrCode = new Html5Qrcode("reader");
        let isProcessing = false;
        let currentFacingMode = "user"; // default kamera depan

        function startScanner() {
            html5QrCode.start({
                    facingMode: currentFacingMode
                }, {
                    fps: 10,
                    qrbox: 400
                },
                onScanSuccess
            ).catch(err => console.log(err));
        }

        function onScanSuccess(decodedText) {
            if (isProcessing) return;
            isProcessing = true;

            html5QrCode.stop().catch(err => console.log(err));

            fetch("/scan", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        qr_data: decodedText
                    })
                })
                .then(async res => {
                    const data = await res.json();

                    if (!res.ok) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: data.message || 'Terjadi kesalahan.',
                            timer: 800,
                            showConfirmButton: false,
                            timerProgressBar: true
                        });
                    } else {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            html: `<b>${data.siswa.nama_siswa}</b><br>Kelas: ${data.siswa.kelas}`,
                            timer: 800,
                            showConfirmButton: false,
                            timerProgressBar: true
                        });
                    }

                    setTimeout(() => {
                        startScanner();
                        isProcessing = false;
                    }, 850);
                })
                .catch(err => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Gagal menghubungi server.',
                        timer: 800,
                        showConfirmButton: false,
                        timerProgressBar: true
                    });

                    setTimeout(() => {
                        startScanner();
                        isProcessing = false;
                    }, 850);
                });
        }

        // Mulai scanner pertama kali
        startScanner();

        // Tombol balik kamera
        document.getElementById("flipCamera").addEventListener("click", () => {
            currentFacingMode = currentFacingMode === "user" ? "environment" : "user";
            html5QrCode.stop().then(() => {
                startScanner();
            }).catch(err => console.log(err));
        });
    </script>

</body>

</html>
