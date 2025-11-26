<!DOCTYPE html>
<html>

<head>
    <title>Scan QR Absensi</title>

    <!-- QR Scanner -->
    <script src="https://unpkg.com/html5-qrcode"></script>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body>

    <h2>Scan QR untuk Absen</h2>

    <div id="reader" style="width:350px"></div>

    <script>
        const html5QrCode = new Html5Qrcode("reader");
        let isProcessing = false; // agar tidak scan berkali-kali

        function onScanSuccess(decodedText) {
            if (isProcessing) return;
            isProcessing = true;

            console.log("QR:", decodedText);

            // STOP scanner sementara
            html5QrCode.stop().catch(err => console.log(err));

            // Tampilkan loading
            Swal.fire({
                title: 'Memproses...',
                text: 'Mohon tunggu sebentar',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading(),
            });

            // Kirim ke backend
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
                .then(async (res) => {
                    const data = await res.json();

                    // Jika gagal
                    if (!res.ok) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: data.message || 'Terjadi kesalahan.',
                        });

                        // hidupkan scanner lagi
                        setTimeout(() => {
                            html5QrCode.start({
                                    facingMode: "environment"
                                }, {
                                    fps: 10,
                                    qrbox: 250
                                },
                                onScanSuccess
                            );
                            isProcessing = false;
                        }, 2000);

                        return;
                    }

                    // Jika sukses
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        html: `
                            <b>${data.siswa.nama_siswa}</b><br>
                            Kelas: ${data.siswa.kelas}
                        `,
                        timer: 2000,
                        showConfirmButton: false
                    });

                    // hidupkan scanner lagi
                    setTimeout(() => {
                        html5QrCode.start({
                                facingMode: "environment"
                            }, {
                                fps: 10,
                                qrbox: 250
                            },
                            onScanSuccess
                        );
                        isProcessing = false;
                    }, 2200);
                })
                .catch(err => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Gagal menghubungi server.',
                    });

                    setTimeout(() => {
                        html5QrCode.start({
                                facingMode: "environment"
                            }, {
                                fps: 10,
                                qrbox: 250
                            },
                            onScanSuccess
                        );
                        isProcessing = false;
                    }, 2000);
                });
        }

        // MULAI SCANNER
        html5QrCode.start({
                facingMode: "environment"
            }, {
                fps: 10,
                qrbox: 250
            },
            onScanSuccess
        );
    </script>

</body>

</html>
