<x-app-layout>
    <x-slot name="header"><h2 class="h5 mb-0 fw-bold">QR Scanner</h2></x-slot>
    <div class="container py-4" x-data="scannerPage()">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0"><div class="card-body p-4">
                    <div class="mb-3"><label class="form-label fw-semibold" for="event_id">Acara yang dipindai</label><select id="event_id" class="form-select" x-model="eventId"><option value="">Pilih acara</option>@foreach($events as $event)<option value="{{ $event->id }}">{{ $event->title }}</option>@endforeach</select></div>
                    @if($events->isEmpty())<div class="alert alert-warning"><strong>Tidak ada acara dengan izin scanner aktif.</strong><br><small>Undangan harus diaktifkan terlebih dahulu melalui tautan yang dikirim kepada akun organizer. Pastikan Anda login dengan akun yang menerima undangan.</small></div>@else
                    <div id="qr-reader" class="border rounded-4 overflow-hidden bg-dark" style="min-height:320px"></div>
                    <div class="mt-3" x-show="cameras.length > 1">
                        <label class="form-label fw-semibold" for="camera-select">Pilih Kamera</label>
                        <select id="camera-select" class="form-select" x-model="cameraId" @change="switchCamera">
                            <template x-for="camera in cameras" :key="camera.id">
                                <option :value="camera.id" x-text="camera.label"></option>
                            </template>
                        </select>
                    </div>
                    <div class="d-flex gap-2 align-items-center mt-3"><button class="btn btn-primary" type="button" @click="startScanner" :disabled="isStarting || isScanning">Aktifkan Kamera</button><button class="btn btn-outline-secondary" type="button" @click="stopScanner" :disabled="!isScanning">Matikan Kamera</button></div>
                    <p class="small mt-2 mb-0" :class="statusClass" x-text="statusMessage"></p>
                    @endif
                </div></div>

                <div class="card border-0 mt-4"><div class="card-body p-4"><h2 class="h6 fw-bold">Pencarian Manual</h2><form class="d-flex gap-2" @submit.prevent="checkManual"><input class="form-control" type="text" x-model="ticketCode" placeholder="Kode tiket, contoh: EVT-XXXXXXXXXXXX" required><button class="btn btn-outline-primary" type="submit">Periksa</button></form></div></div>
            </div>
            <div class="col-lg-5">
                <div class="card border-0" x-show="result.status" x-cloak><div class="card-body p-4" :class="{'border-start border-success border-5': result.status === 'valid', 'border-start border-warning border-5': result.status === 'already_used', 'border-start border-danger border-5': result.status === 'invalid'}"><h2 class="h5 fw-bold mb-3" x-text="result.status === 'valid' ? 'VALID' : (result.status === 'already_used' ? 'ALREADY USED' : 'INVALID')"></h2><p class="mb-2" x-text="result.message"></p><template x-if="result.participant_name"><div class="d-grid gap-2"><div><small class="text-secondary d-block">Peserta</small><strong x-text="result.participant_name"></strong></div><div><small class="text-secondary d-block">Kode tiket</small><strong x-text="result.ticket_code"></strong></div><div><small class="text-secondary d-block">Acara</small><strong x-text="result.event_name"></strong></div></div></template></div></div>

                <div class="card border-0 mt-4"><div class="card-body p-4"><h2 class="h6 fw-bold">Check-in Terbaru</h2>@forelse($checkins as $checkin)<div class="border-bottom py-3"><strong>{{ $checkin->ticket->registration->participant->name }}</strong><br><small class="text-secondary">{{ $checkin->ticket->ticket_code }} • {{ $checkin->checked_in_at->translatedFormat('d M Y • H:i') }}</small></div>@empty<p class="text-secondary small mb-0">Belum ada check-in.</p>@endforelse</div></div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function scannerPage() {
            return {
                eventId: '', ticketCode: '', result: {}, scanner: null,
                isStarting: false, isScanning: false, scanLocked: false,
                cameras: [], cameraId: '',
                statusMessage: 'Kamera belum aktif.', statusClass: 'text-secondary',

                init() {
                    window.addEventListener('pagehide', () => this.stopScanner());
                },

                async startScanner() {
                    if (!this.eventId) { alert('Pilih acara terlebih dahulu.'); return; }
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
                    if (!this.eventId) return;
                    this.statusMessage = 'Memeriksa QR...';
                    this.statusClass = 'text-secondary';

                    try {
                        const response = await fetch('{{ route('organizer.scanner.scan') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({ event_id: this.eventId, token }),
                        });
                        this.result = await response.json();

                        if (this.result.status === 'valid') {
                            await this.stopScanner();
                            this.statusMessage = 'Check-in berhasil.';
                            this.statusClass = 'text-success';
                        } else {
                            this.statusMessage = this.result.message || 'QR tidak dapat diproses.';
                            this.statusClass = this.result.status === 'already_used' ? 'text-warning' : 'text-danger';
                            window.setTimeout(() => { this.scanLocked = false; }, 1500);
                        }
                    } catch (error) {
                        console.error('QR check-in error:', error);
                        this.statusMessage = 'Gagal memeriksa QR. Coba pindai ulang.';
                        this.statusClass = 'text-danger';
                        window.setTimeout(() => { this.scanLocked = false; }, 1500);
                    }
                },
                async checkManual() {
                    if (!this.eventId) { alert('Pilih acara terlebih dahulu.'); return; }
                    const response = await fetch('{{ route('organizer.scanner.manual') }}', { method: 'POST', headers: {'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'}, body: JSON.stringify({event_id:this.eventId, ticket_code:this.ticketCode}) });
                    this.result = await response.json();
                }
            }
        }
    </script>
    @endpush
</x-app-layout>
