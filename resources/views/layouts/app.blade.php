<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — VeriGate Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Text:wght@600;700&family=Instrument+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex bg-light-surface text-light-on-surface font-body antialiased">

    <aside class="w-64 shrink-0 bg-light-surface-container-lowest border-r border-light-outline-variant p-gutter-lg flex flex-col justify-between">
        <div class="flex flex-col gap-gutter-xl">
            <div>
                <div class="font-headline text-title-lg">VeriGate</div>
                <div class="text-label-md text-light-on-surface-variant">Admin Console</div>
            </div>

            <nav class="flex flex-col gap-gutter-xs">
                @foreach ([
                    ['dashboard', 'dashboard', 'Dashboard'],
                    [null, 'qr_code_2', 'Employees & QR'],
                    [null, 'assessment', 'Attendance Recap'],
                    [null, 'settings', 'Network & Shift Settings'],
                ] as [$route, $icon, $label])
                    <a href="{{ $route ? route($route) : '#' }}"
                        class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-md text-label-lg {{ $route && request()->routeIs($route) ? 'bg-light-surface-container text-light-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container-low' }}">
                        <span class="material-symbols-outlined">{{ $icon }}</span>
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex items-center gap-gutter-sm cursor-pointer text-label-lg text-light-on-surface-variant">
                <span class="material-symbols-outlined">logout</span> Logout
            </button>
        </form>
    </aside>

    <div class="flex-1 min-w-0 flex flex-col">
        <header class="flex items-center justify-between bg-light-surface-container-lowest border-b border-light-outline-variant px-gutter-xl py-gutter-md">
            <h1 class="font-headline text-headline-md">@yield('title')</h1>
            <span class="text-label-lg">{{ auth()->user()->name }}</span>
        </header>

        <main class="p-gutter-xl">
            @yield('content')
        </main>
    </div>
</body>
</html>