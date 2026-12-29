<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kiosk Absensi — VeriGate</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2">
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Text:wght@600;700&family=Instrument+Sans:wght@400;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
</head>
<body class="min-h-screen bg-light-surface text-light-on-surface font-body">
    <header class="flex items-center justify-between bg-light-surface-container-lowest border-b border-light-outline-variant px-page-margin py-gutter-md">
        <img src="{{ asset('images/asabri.png') }}" alt="ASABRI" class="h-10 w-auto">
        <div class="text-center">
            <div id="clock" class="font-mono text-headline-md"></div>
            <div class="text-body-md text-light-on-surface-variant">{{ now()->translatedFormat('l, d F Y') }}</div>
        </div>
        <div class="text-label-md">Kiosk Absensi</div>
    </header>

    <main class="grid lg:grid-cols-[2fr_1fr] gap-gutter-lg p-page-margin items-start">
        <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-lg flex flex-col items-center gap-gutter-md">
            <h1 class="font-headline text-headline-md">Absensi QR Karyawan</h1>
            <div id="reader" class="w-full max-w-xl overflow-hidden rounded-xl"></div>
            <p id="info" class="text-title-md text-center">Arahkan QR ke kamera</p>

            <form id="pin-form" class="hidden w-full max-w-xs flex flex-col gap-gutter-sm">
                <input id="pin" type="password" inputmode="numeric" maxlength="4" pattern="\d{4}" required placeholder="PIN 4 digit"
                    class="text-center rounded-md border border-light-outline-variant py-gutter-md text-title-lg">
                <div class="grid grid-cols-3 gap-gutter-xs">
                    @foreach ([1, 2, 3, 4, 5, 6, 7, 8, 9, 'Hapus', 0, 'Batal'] as $key)
                        <button type="button" data-key="{{ $key }}" class="h-11 cursor-pointer rounded-md bg-light-surface-container-low text-title-md">{{ $key }}</button>
                    @endforeach
                </div>
                <button class="cursor-pointer rounded-md bg-light-primary-container text-light-on-primary-container py-gutter-md text-label-lg">Konfirmasi Absen</button>
            </form>
        </section>

        <aside class="bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-sm">
            <h2 class="font-headline text-title-lg">Absen Terbaru</h2>
            @forelse ($recent as $log)
                <div class="flex items-center justify-between gap-gutter-sm rounded-lg bg-light-surface-container-low p-gutter-sm">
                    <div>
                        <div class="text-title-md">{{ $log->employee->name }}</div>
                        <div class="text-body-md text-light-on-surface-variant">{{ $log->employee->department }}</div>
                    </div>
                    <div class="text-right">
                        <div class="font-mono text-body-md">{{ ($log->check_out_time ?? $log->check_in_time)->format('H:i') }}</div>
                        <div class="text-label-md">{{ $log->check_out_time ? 'Pulang' : ($log->status === 'LATE' ? 'Terlambat' : 'Tepat waktu') }}</div>
                    </div>
                </div>
            @empty
                <p class="text-body-md text-light-on-surface-variant">Belum ada absen hari ini.</p>
            @endforelse
        </aside>
    </main>

    <script>
        const form = document.getElementById('pin-form');
        const pin = document.getElementById('pin');
        const info = document.getElementById('info');
        const offset = {{ now()->getTimestampMs() }} - Date.now();
        let token = null;
        let timer = null;

        const tick = () => document.getElementById('clock').textContent =
            new Date(Date.now() + offset).toLocaleTimeString('id-ID', { timeZone: 'Asia/Jakarta' });
        tick();
        setInterval(tick, 1000);

        function takePhoto() {
            const video = document.querySelector('#reader video');
            if (!video || !video.videoWidth) return '';

            const canvas = document.createElement('canvas');
            canvas.width = 480;
            canvas.height = Math.round(480 * video.videoHeight / video.videoWidth);
            canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);

            return canvas.toDataURL('image/jpeg', 0.7);
        }

        function reset() {
            clearTimeout(timer);
            token = null;
            pin.value = '';
            form.classList.add('hidden');
            info.textContent = 'Arahkan QR ke kamera';
        }

        new Html5Qrcode('reader').start({ facingMode: 'user' }, { fps: 10, qrbox: 250 }, (text) => {
            if (token) return;
            token = text;
            form.classList.remove('hidden');
            info.textContent = 'Masukkan PIN. Foto Anda akan diambil.';
            pin.focus();
            timer = setTimeout(reset, 20000);
        }).catch(() => info.textContent = 'Kamera tidak bisa dibuka. Cek izin kamera.');

        document.querySelectorAll('[data-key]').forEach((btn) => btn.addEventListener('click', () => {
            const key = btn.dataset.key;
            if (key === 'Batal') return reset();
            if (key === 'Hapus') pin.value = pin.value.slice(0, -1);
            else if (pin.value.length < 4) pin.value += key;
        }));

                const thanks = new Audio("{{ asset('sounds/terima-kasih.mp3') }}");

        function sayThanks() {
            thanks.play().catch(() => {
                const voice = new SpeechSynthesisUtterance('Terima kasih');
                voice.lang = 'id-ID';
                speechSynthesis.speak(voice);
            });
        }

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            clearTimeout(timer);
            form.classList.add('hidden');

            try {
                const res = await fetch('/kiosk', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    },
                    body: JSON.stringify({ token, pin: pin.value, photo: takePhoto() }),
                });
                info.textContent = (await res.json()).message;
                if (res.ok) sayThanks();
            } catch {
                info.textContent = 'Gagal terhubung ke server.';
            }

            setTimeout(() => location.reload(), 3000);
        });
    </script>
</body>
</html>