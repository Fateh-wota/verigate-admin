<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu {{ $employee->name }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2">
    <style>
        body { font-family: sans-serif; display: flex; flex-direction: column; align-items: center; gap: 16px; padding: 24px; }
        .card { width: 260px; border: 1px solid #999; border-radius: 12px; padding: 20px; text-align: center; }
        @media print { button { display: none; } }
    </style>
</head>
<body>
    <div class="card">
        <img src="{{ asset('images/asabri.png') }}" alt="ASABRI" style="width: 160px">
        <div>{!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(200)->margin(2)->generate($employee->qr_token) !!}</div>
        <h3>{{ $employee->name }}</h3>
        <div>{{ $employee->nik }} · {{ $employee->department }}</div>
    </div>
    <button onclick="window.print()">Cetak</button>
</body>
</html>php artisan make:model Setting -mc