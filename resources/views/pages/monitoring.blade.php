@extends('layouts.app')

@section('title', 'Real-Time Attendance Monitoring')

@section('content')
@php
    // Data dummy, nanti diganti data dari database
    $logs = collect([
        ['Ahmad Fauzi', 'EMP-1042', 'IT Dept', '08:54 AM', '—', 'On Time'],
        ['Nadia Kusuma', 'EMP-1018', 'Product Design', '08:52 AM', '—', 'On Time'],
        ['David Tan', 'EMP-1024', 'Engineering', '08:49 AM', '—', 'On Time'],
        ['Priya Nair', 'EMP-1009', 'People Ops', '08:45 AM', '05:15 PM', 'On Time'],
        ['Marcus Vance', 'EMP-1031', 'Finance', '09:04 AM', '—', 'Late'],
        ['Elena Rostova', 'EMP-1055', 'Marketing', '09:08 AM', '—', 'Late'],
    ]);
    $total = 8;
    $cards = [
        ['Total Employees', $total, 'groups', 'bg-light-surface-container-low text-light-primary'],
        ['Present Today', $logs->count(), 'how_to_reg', 'bg-light-success-container text-light-on-success-container'],
        ['Late Check-ins', $logs->where(5, 'Late')->count(), 'schedule', 'bg-light-warning-container text-light-on-warning-container'],
        ['Absent', $total - $logs->count(), 'person_off', 'bg-light-error-container text-light-on-error-container'],
    ];
@endphp

<div class="flex flex-col gap-gutter-lg">
    <p class="text-body-md text-light-on-surface-variant">{{ now()->translatedFormat('l, d F Y') }}</p>

    <section class="grid grid-cols-2 lg:grid-cols-4 gap-gutter-md">
        @foreach ($cards as [$label, $value, $icon, $color])
            <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-lg shadow-sm">
                <div class="flex items-center justify-between gap-gutter-sm">
                    <span class="text-label-lg text-light-on-surface-variant">{{ $label }}</span>
                    <span class="w-9 h-9 rounded-md flex items-center justify-center {{ $color }}">
                        <span class="material-symbols-outlined">{{ $icon }}</span>
                    </span>
                </div>
                <div class="font-headline text-display-lg mt-gutter-md">{{ $value }}</div>
            </article>
        @endforeach
    </section>

    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-xl shadow-sm overflow-hidden">
        <div class="p-gutter-lg border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-md">
            <h2 class="font-headline text-headline-md">Today's Attendance Logs</h2>
            <div class="flex flex-wrap gap-gutter-sm">
                <input id="log-search" type="search" placeholder="Search employee or ID..."
                    class="w-64 rounded-md border border-light-outline-variant px-gutter-md py-gutter-sm text-body-md">
                <select id="status-filter" class="rounded-md border border-light-outline-variant px-gutter-md py-gutter-sm text-label-lg">
                    <option value="all">All Statuses</option>
                    <option>On Time</option>
                    <option>Late</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-light-surface-container-low text-label-md text-light-on-surface-variant">
                    <tr>
                        @foreach (['Photo', 'Employee Name & ID', 'Check-in', 'Check-out', 'Verification', 'Status'] as $head)
                            <th class="px-gutter-md py-gutter-md">{{ $head }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @foreach ($logs as [$name, $id, $dept, $in, $out, $status])
                        <tr class="log-row" data-name="{{ strtolower("$name $id") }}" data-status="{{ $status }}">
                            <td class="px-gutter-md py-gutter-md">
                                <div class="w-11 h-11 rounded-md bg-light-surface-container text-light-primary flex items-center justify-center text-title-md">
                                    {{ substr($name, 0, 1) }}
                                </div>
                            </td>
                            <td class="px-gutter-md py-gutter-md">
                                <div class="text-title-md">{{ $name }}</div>
                                <div class="font-mono text-label-md text-light-on-surface-variant">{{ $id }} · {{ $dept }}</div>
                            </td>
                            <td class="px-gutter-md py-gutter-md font-mono text-body-md whitespace-nowrap">{{ $in }}</td>
                            <td class="px-gutter-md py-gutter-md font-mono text-body-md whitespace-nowrap">{{ $out }}</td>
                            <td class="px-gutter-md py-gutter-md text-label-md whitespace-nowrap">QR + PIN</td>
                            <td class="px-gutter-md py-gutter-md">
                                <span class="rounded-full px-gutter-md py-gutter-xs text-label-md whitespace-nowrap {{ $status === 'Late' ? 'bg-light-warning-container text-light-on-warning-container' : 'bg-light-success-container text-light-on-success-container' }}">
                                    {{ $status }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
    const search = document.getElementById('log-search');
    const filter = document.getElementById('status-filter');

    function filterRows() {
        const query = search.value.trim().toLowerCase();
        document.querySelectorAll('.log-row').forEach((row) => {
            const match = row.dataset.name.includes(query)
                && (filter.value === 'all' || row.dataset.status === filter.value);
            row.classList.toggle('hidden', !match);
        });
    }

    search.addEventListener('input', filterRows);
    filter.addEventListener('change', filterRows);
</script>
@endsection