<x-app-layout>
    <x-slot name="header"><div class="d-flex align-items-center gap-3"><a class="btn btn-sm btn-outline-secondary" href="{{ route('organizer.scanner') }}">Kembali</a><h2 class="h5 mb-0 fw-bold">Check-in: {{ $event->title }}</h2></div></x-slot>

    <div class="container py-4" x-data="scannerPage()">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0">
                    <div class="card-body p-4">
                        <div id="qr-reader" class="border rounded-4 overflow-hidden bg-dark" style="min-height:320px"></div>
                        <div class="mt-3" x-show="cameras.length > 1">
                            <label class="form-label fw-semibold" for="camera-select">Pilih Kamera</label>
                            <select id="camera-select" class="form-select" x-model="cameraId" @change="switchCamera">
                                <template x-for="camera in cameras" :key="camera.id">
                                    <option :value="camera.id" x-text="camera.label"></option>
                                </template>
                            </select>
                        </div>
                        <div class="d-flex gap-2 align-items-center mt-3">
                            <button class="btn btn-primary" type="button" @click="startScanner" :disabled="isStarting || isScanning">Aktifkan Kamera</button>
                            <button class="btn btn-outline-secondary" type="button" @click="stopScanner" :disabled="!isScanning">Matikan Kamera</button>
                        </div>
                        <p class="small mt-2 mb-0" :class="statusClass" x-text="statusMessage"></p>
                    </div>
                </div>

                <div class="card border-0 mt-4">
                    <div class="card-body p-4">
                        <h2 class="h6 fw-bold">Pencarian Manual</h2>
                        <form class="d-flex gap-2" @submit.prevent="checkManual">
                            <input class="form-control" type="text" x-model="ticketCode" placeholder="Kode tiket, contoh: EVT-XXXXXXXXXXXX" required>
                            <button class="btn btn-outline-primary" type="submit">Periksa</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0" x-show="result.status" x-cloak>
                    <div class="card-body p-4" :class="{'border-start border-success border-5': result.status === 'valid', 'border-start border-warning border-5': result.status === 'already_used', 'border-start border-danger border-5': result.status === 'invalid'}">
                        <h2 class="h5 fw-bold mb-3" x-text="result.status === 'valid' ? 'CHECK-IN BERHASIL' : (result.status === 'already_used' ? 'PESERTA SUDAH CHECK-IN' : 'QR TIDAK DIKENALI')"></h2>
                        <p class="mb-2" x-text="result.message"></p>
                        <template x-if="result.participant_name">
                            <div class="d-grid gap-2">
                                <div><small class="text-secondary d-block">Peserta</small><strong x-text="result.participant_name"></strong></div>
                                <div><small class="text-secondary d-block">Kode tiket</small><strong x-text="result.ticket_code"></strong></div>
                                <div><small class="text-secondary d-block">Acara</small><strong x-text="result.event_name"></strong></div>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="card border-0 mt-4">
                    <div class="card-body p-4">
                        <h2 class="h6 fw-bold">Check-in Terbaru</h2>
                        <template x-for="checkin in recentCheckins" :key="checkin.ticket_code">
                            <div class="border-bottom py-3">
                                <strong x-text="checkin.participant_name"></strong><br>
                                <small class="text-secondary"><span x-text="checkin.ticket_code"></span> • <span x-text="checkin.checked_in_at"></span></small>
                            </div>
                        </template>
                        <p class="text-secondary small mb-0" x-show="recentCheckins.length === 0" x-cloak>Belum ada check-in untuk acara ini.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function scannerPage() {
            return {
                ticketCode: '', result: {}, resultTimeout: null, scanner: null,
                isStarting: false, isScanning: false, scanLocked: false,
                cameras: [], cameraId: '',
                recentCheckins: @js($recentCheckins),
                statusMessage: 'Kamera belum aktif.', statusClass: 'text-secondary',

                init() {
                    window.addEventListener('pagehide', () => this.stopScanner());
                },

                async startScanner() {
                    if (!window.Html5Qrcode) { alert('Pemindai kamera belum siap.'); return; }
                    if (!window.isSecureContext && location.hostname !== 'localhost' && location.hostname !== '127.0.0.1') {
                        this.statusMessage = 'Akses kamera membutuhkan koneksi HTTPS.';
                        this.statusClass = 'text-danger';
                        alert('Akses kamera membutuhkan koneksi HTTPS.');
                        return;
                    }
                    if (!navigator.mediaDevices?.getUserMedia) {
                        this.statusMessage = 'Browser ini tidak mendukung akses kamera.';
                        this.statusClass = 'text-danger';
                        alert('Browser ini tidak mendukung akses kamera.');
                        return;
                    }

                    this.isStarting = true;
                    this.statusMessage = 'Meminta izin kamera...';
                    this.statusClass = 'text-secondary';

                    try {
                        await this.stopScanner();
                        this.scanner = new window.Html5Qrcode('qr-reader', { verbose: false });

                        const cameras = await window.Html5Qrcode.getCameras();
                        this.cameras = cameras.map((camera, index) => ({
                            id: camera.id,
                            label: camera.label || `Kamera ${index + 1}`,
                        }));

                        if (!this.cameras.length) {
                            throw new Error('Tidak ada kamera yang ditemukan.');
                        }

                        if (!this.cameraId || !this.cameras.some((camera) => camera.id === this.cameraId)) {
                            const rearCamera = this.cameras.find((camera) =>
                                /back|rear|environment|belakang/i.test(camera.label)
                            );
                            this.cameraId = rearCamera?.id || this.cameras[0].id;
                        }

                        const cameraConfig = { deviceId: { exact: this.cameraId } };
                        await this.scanner.start(
                            cameraConfig,
                            { fps: 10, qrbox: (viewfinderWidth) => ({
                                width: Math.min(280, viewfinderWidth),
                                height: Math.min(280, viewfinderWidth),
                            }) },
                            (decodedText) => {
                                if (!this.scanLocked) {
                                    this.scanLocked = true;
                                    this.checkQr(decodedText);
                                }
                            },
                            () => {}
                        );

                        this.isScanning = true;
                        this.statusMessage = 'Kamera aktif. Arahkan QR ke dalam bingkai.';
                        this.statusClass = 'text-success';
                    } catch (error) {
                        console.error('QR scanner error:', error);
                        this.isScanning = false;
                        this.statusMessage = 'Kamera tidak dapat diakses. Izinkan kamera atau gunakan pencarian manual.';
                        this.statusClass = 'text-danger';
                        alert('Kamera tidak dapat diakses. Pastikan izin kamera sudah diberikan.');
                    } finally {
                        this.isStarting = false;
                    }
                },

                async stopScanner() {
                    if (this.scanner) {
                        try {
                            await this.scanner.stop();
                        } catch (_) {}
                        try {
                            this.scanner.clear();
                        } catch (_) {}
                    }
                    this.scanner = null;
                    this.isScanning = false;
                    this.scanLocked = false;
                    this.statusMessage = 'Kamera belum aktif.';
                    this.statusClass = 'text-secondary';
                },

                async switchCamera() {
                    if (!this.isScanning || !this.cameraId) {
                        return;
                    }

                    this.scanLocked = false;
                    await this.stopScanner();
                    await this.startScanner();
                },

                async checkQr(token) {
                    window.clearTimeout(this.resultTimeout);
                    this.result = {};
                    this.statusMessage = 'Memeriksa QR...';
                    this.statusClass = 'text-secondary';

                    try {
                        const response = await fetch('{{ route('organizer.scanner.scan', $event) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({ token }),
                        });
                        this.result = await response.json();

                        if (!response.ok) {
                            throw new Error(this.result.message || 'Gagal memeriksa QR.');
                        }

                        if (this.result.status === 'valid') {
                            this.rememberCheckin(this.result);
                            this.statusMessage = 'Check-in berhasil.';
                            this.statusClass = 'text-success';
                            this.hideResultAfterDelay();
                        } else {
                            this.statusMessage = this.result.message || 'QR tidak dapat diproses.';
                            this.statusClass = this.result.status === 'already_used' ? 'text-warning' : 'text-danger';
                            this.hideResultAfterDelay();
                        }
                    } catch (error) {
                        console.error('QR check-in error:', error);
                        this.result = { status: 'invalid', message: 'Gagal memeriksa QR. Coba pindai ulang.' };
                        this.statusMessage = 'Gagal memeriksa QR. Coba pindai ulang.';
                        this.statusClass = 'text-danger';
                        this.hideResultAfterDelay();
                    }
                },

                hideResultAfterDelay() {
                    window.clearTimeout(this.resultTimeout);
                    this.resultTimeout = window.setTimeout(() => {
                        this.result = {};
                        this.scanLocked = false;
                        this.resultTimeout = null;

                        if (this.isScanning) {
                            this.statusMessage = 'Kamera aktif. Arahkan QR ke dalam bingkai.';
                            this.statusClass = 'text-success';
                        }
                    }, 2500);
                },

                rememberCheckin(checkin) {
                    this.recentCheckins = [{
                        participant_name: checkin.participant_name,
                        ticket_code: checkin.ticket_code,
                        checked_in_at: new Date(checkin.checked_in_at).toLocaleString('id-ID', {
                            day: '2-digit',
                            month: 'short',
                            year: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit',
                        }),
                    }, ...this.recentCheckins.filter((recentCheckin) => recentCheckin.ticket_code !== checkin.ticket_code)].slice(0, 20);
                },

                async checkManual() {
                    window.clearTimeout(this.resultTimeout);
                    this.result = {};

                    try {
                        const response = await fetch('{{ route('organizer.scanner.manual', $event) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({ ticket_code: this.ticketCode }),
                        });
                        this.result = await response.json();

                        if (!response.ok) {
                            throw new Error(this.result.message || 'Gagal memeriksa kode tiket.');
                        }

                        if (this.result.status === 'valid') {
                            this.rememberCheckin(this.result);
                            this.ticketCode = '';
                        }
                        this.hideResultAfterDelay();
                    } catch (error) {
                        console.error('Manual ticket check-in error:', error);
                        this.result = { status: 'invalid', message: 'Gagal memeriksa kode tiket. Coba lagi.' };
                        this.hideResultAfterDelay();
                    }
                }
            }
        }
    </script>
    @endpush
</x-app-layout>
