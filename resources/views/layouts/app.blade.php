<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — VeriGate Admin</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2">
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Text:wght@600;700&family=Instrument+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex bg-light-surface text-light-on-surface font-body antialiased">

    <aside class="w-64 shrink-0 h-screen sticky top-0 bg-light-surface-container-lowest border-r border-light-outline-variant p-gutter-lg flex flex-col justify-between">
        <div class="flex flex-col gap-gutter-xl">
            <div class="flex items-center gap-gutter-sm">
                <div class="flex flex-col gap-gutter-xs">
    <img src="{{ asset('images/asabri.png') }}" alt="ASABRI" class="w-40 h-auto">
    <div class="text-label-md text-light-on-surface-variant">Panel Admin</div>
</div>
            </div>

            <nav class="flex flex-col gap-gutter-xs">
                @foreach ([
                    ['dashboard', 'dashboard', 'Dashboard'],
                    ['corrections.index', 'edit_calendar', 'Koreksi Absensi'],
                    ['leaves.index', 'event_busy', 'Izin & Cuti'],
                    ['employees.index', 'qr_code_2', 'Karyawan & QR'],
                    ['recap.index', 'assessment', 'Rekap Absensi'],
                    ['settings.edit', 'settings', 'Pengaturan'],
                ] as [$route, $icon, $label])
                    <a href="{{ $route ? route($route) : '#' }}"
                        class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-md text-label-lg {{ $route && request()->routeIs($route) ? 'bg-light-surface-container text-light-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container-low' }}">
                        <span class="material-symbols-outlined">{{ $icon }}</span>
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="border-t border-light-outline-variant pt-gutter-md flex items-center justify-between gap-gutter-sm">
            <span class="text-label-lg truncate">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="Keluar" class="cursor-pointer text-light-on-surface-variant">
                    <span class="material-symbols-outlined">logout</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 min-w-0 p-gutter-xl flex flex-col gap-gutter-lg">
        <header class="flex flex-wrap items-center justify-between gap-gutter-md">
            <h1 class="font-headline text-headline-md">@yield('title')</h1>
            @yield('actions')
        </header>

        @yield('content')
    </main>
</body>
</html>