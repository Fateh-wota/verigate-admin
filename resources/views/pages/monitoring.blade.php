@extends('layouts.app')

@section('title', 'Real-Time Attendance Monitoring')

@section('actions')
    <form method="GET" action="{{ route('dashboard') }}">
        <input type="date" name="date" value="{{ $date->toDateString() }}" max="{{ today()->toDateString() }}"
            onchange="this.form.submit()"
            class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md px-gutter-md py-gutter-sm text-label-lg">
    </form>
@endsection

@section('content')
@php
    $present = $logs->count();
    $late = $logs->where('status', 'LATE')->count();
    $rate = $total ? round($present / $total * 100, 1) : 0;
    $cards = [
        ['Total Employees', $total, 'groups', "+$newThisMonth this month", 'bg-light-surface-container-low text-light-primary'],
        ['Present', $present, 'how_to_reg', "$rate% rate", 'bg-light-success-container text-light-on-success-container'],
        ['Late Check-ins', $late, 'schedule', sprintf('%+d vs previous day', $late - $lateYesterday), 'bg-light-warning-container text-light-on-warning-container'],
        ['Absent', max($total - $present, 0), 'person_off', 'Belum absen', 'bg-light-error-container text-light-on-error-container'],
    ];
@endphp

<section class="grid grid-cols-2 xl:grid-cols-4 gap-gutter-md">
    @foreach ($cards as [$label, $value, $icon, $note, $color])
        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-lg shadow-sm">
            <div class="flex items-center justify-between gap-gutter-sm">
                <span class="text-label-lg text-light-on-surface-variant">{{ $label }}</span>
                <span class="w-9 h-9 rounded-md flex items-center justify-center {{ $color }}">
                    <span class="material-symbols-outlined">{{ $icon }}</span>
                </span>
            </div>
            <div class="flex items-end justify-between gap-gutter-sm mt-gutter-md">
                <span class="font-headline text-display-lg">{{ $value }}</span>
                <span class="text-label-md text-light-on-surface-variant">{{ $note }}</span>
            </div>
        </article>
    @endforeach
</section>

<section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-xl shadow-sm overflow-hidden">
    <div class="p-gutter-lg border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-md">
        <h2 class="font-headline text-headline-md">
            Attendance Logs
            <span class="ml-gutter-sm rounded-full bg-light-surface-container text-light-primary px-gutter-sm py-gutter-xs text-label-md">{{ $present }} shown</span>
        </h2>
        <div class="flex flex-wrap gap-gutter-sm">
            <input id="log-search" type="search" placeholder="Search employee or ID..."
                class="w-64 rounded-md border border-light-outline-variant px-gutter-md py-gutter-sm text-body-md">
            <select id="status-filter" class="rounded-md border border-light-outline-variant px-gutter-md py-gutter-sm text-label-lg">
                <option value="all">All Statuses</option>
                <option value="ON_TIME">On Time</option>
                <option value="LATE">Late</option>
            </select>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-light-surface-container-low text-label-md text-light-on-surface-variant">
                <tr>
                    @foreach (['Employee Name & ID', 'Check-in', 'Check-out', 'Verification', 'Status'] as $head)
                        <th class="px-gutter-md py-gutter-md">{{ $head }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant">
                @forelse ($logs as $log)
                    <tr class="log-row hover:bg-light-surface-container-low" data-name="{{ strtolower($log->employee->name . ' ' . $log->employee->nik) }}" data-status="{{ $log->status }}">
                        <td class="px-gutter-md py-gutter-md">
                            <div class="flex items-center gap-gutter-md">
                                <span class="w-11 h-11 rounded-md bg-light-surface-container text-light-primary flex items-center justify-center text-title-md">
                                    {{ strtoupper(mb_substr($log->employee->name, 0, 1)) }}
                                </span>
                                <div>
                                    <div class="text-title-md">{{ $log->employee->name }}</div>
                                    <div class="text-label-md text-light-on-surface-variant">{{ $log->employee->nik }} · {{ $log->employee->department }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-gutter-md py-gutter-md font-mono text-body-md">{{ $log->check_in_time->format('H:i') }}</td>
                        <td class="px-gutter-md py-gutter-md font-mono text-body-md">{{ $log->check_out_time?->format('H:i') ?? '—' }}</td>
                        <td class="px-gutter-md py-gutter-md text-label-md">QR + PIN</td>
                        <td class="px-gutter-md py-gutter-md">
                            <span class="rounded-full px-gutter-md py-gutter-xs text-label-md whitespace-nowrap {{ $log->status === 'LATE' ? 'bg-light-warning-container text-light-on-warning-container' : 'bg-light-success-container text-light-on-success-container' }}">
                                {{ $log->status === 'LATE' ? 'Late' : 'On Time' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-gutter-md py-section text-center text-body-md text-light-on-surface-variant">Belum ada absensi pada tanggal ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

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

    @if ($date->isToday())
        setInterval(() => {
            if (!search.value && filter.value === 'all') location.reload();
        }, 15000);
    @endif
</script>
@endsection