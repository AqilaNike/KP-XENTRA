window.proofCamera = function () {
    return {
        cameraOpen: false,
        cameraFacing: 'environment',
        cameraError: '',
        selectedFileName: '',
        previewUrl: '',
        stream: null,
        pageHideHandler: null,
        cameraRequestId: 0,

        init() {
            this.pageHideHandler = () => this.stopCamera();
            window.addEventListener('pagehide', this.pageHideHandler);
        },

        destroy() {
            this.stopCamera();
            if (this.pageHideHandler) {
                window.removeEventListener('pagehide', this.pageHideHandler);
            }
            this.clearPreview();
        },

        async startCamera(video) {
            this.cameraError = '';
            this.stopCamera();
            const requestId = this.cameraRequestId;

            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                this.cameraError = 'Kamera tidak tersedia di browser ini. Gunakan tombol Pilih File.';
                return;
            }

            try {
                const videoConstraints = [
                    { facingMode: { exact: this.cameraFacing } },
                    { facingMode: { ideal: this.cameraFacing } },
                    true
                ];
                let stream;
                let lastError;

                for (const videoConstraint of videoConstraints) {
                    try {
                        stream = await navigator.mediaDevices.getUserMedia({
                            audio: false,
                            video: videoConstraint
                        });
                        break;
                    } catch (error) {
                        lastError = error;
                        if (!['NotFoundError', 'OverconstrainedError', 'TypeError'].includes(error.name)) {
                            throw error;
                        }
                    }
                }

                if (!stream) {
                    throw lastError;
                }

                if (requestId !== this.cameraRequestId) {
                    stream.getTracks().forEach((track) => track.stop());
                    return;
                }

                this.stream = stream;
                video.srcObject = stream;
                await video.play();
                if (requestId !== this.cameraRequestId) {
                    stream.getTracks().forEach((track) => track.stop());
                    return;
                }
                this.cameraOpen = true;
            } catch (error) {
                if (requestId !== this.cameraRequestId) {
                    return;
                }

                this.stopCamera();
                this.cameraError = error.name === 'NotAllowedError'
                    ? 'Izin kamera ditolak. Izinkan akses kamera di browser lalu coba lagi.'
                    : error.name === 'NotFoundError' || error.name === 'OverconstrainedError'
                        ? 'Kamera yang dipilih tidak tersedia di perangkat ini.'
                        : 'Kamera gagal dibuka. Pastikan kamera tidak sedang digunakan aplikasi lain.';
            }
        },

        switchCamera(video) {
            this.cameraFacing = this.cameraFacing === 'environment' ? 'user' : 'environment';
            this.startCamera(video);
        },

        stopCamera() {
            this.cameraRequestId += 1;
            if (this.stream) {
                this.stream.getTracks().forEach((track) => track.stop());
                this.stream = null;
            }
            this.cameraOpen = false;
        },

        capturePhoto(video, input) {
            if (!video.videoWidth || !video.videoHeight) {
                this.cameraError = 'Kamera belum siap. Tunggu sebentar lalu ambil foto.';
                return;
            }

            const canvas = document.createElement('canvas');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            canvas.getContext('2d').drawImage(video, 0, 0);

            canvas.toBlob((blob) => {
                if (!blob) {
                    this.cameraError = 'Foto gagal dibuat. Silakan coba lagi.';
                    return;
                }

                const file = new File([blob], `bukti-${Date.now()}.jpg`, { type: 'image/jpeg' });
                if (file.size > 10 * 1024 * 1024) {
                    this.cameraError = 'Ukuran foto melebihi 10 MB. Silakan ambil foto dengan resolusi lebih rendah.';
                    return;
                }

                try {
                    const transfer = new DataTransfer();
                    transfer.items.add(file);
                    input.files = transfer.files;
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                    this.stopCamera();
                } catch (error) {
                    this.cameraError = 'Browser tidak mendukung penyimpanan foto kamera. Gunakan tombol Pilih File.';
                }
            }, 'image/jpeg', 0.9);
        },

        selectFile(event) {
            this.cameraError = '';
            this.stopCamera();
            const file = event.target.files[0];

            if (!file) {
                return;
            }

            if (file.size > 10 * 1024 * 1024) {
                this.cameraError = 'Ukuran file melebihi 10 MB.';
                event.target.value = '';
                this.selectedFileName = '';
                this.clearPreview();
                return;
            }

            this.selectedFileName = file.name + ' (' + (file.size / (1024 * 1024)).toFixed(2) + ' MB)';
            this.setPreview(URL.createObjectURL(file));
        },

        setPreview(url) {
            this.clearPreview();
            this.previewUrl = url;
        },

        clearPreview() {
            if (this.previewUrl) {
                URL.revokeObjectURL(this.previewUrl);
                this.previewUrl = '';
            }
        },

        clearSelection(input) {
            input.value = '';
            this.selectedFileName = '';
            this.clearPreview();
            this.cameraError = '';
        }
    };
};
