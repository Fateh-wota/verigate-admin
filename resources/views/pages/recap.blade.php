@extends('layouts.app')

@section('title', 'Rekap Absensi')

@section('content')
<form method="GET" action="{{ route('recap.index') }}" class="flex flex-wrap items-end gap-gutter-md text-label-md">
    <label class="flex flex-col gap-gutter-xs">Dari
        <input type="date" name="from" value="{{ $from }}" class="bg-white border border-light-outline-variant rounded-md px-gutter-md py-gutter-sm">
    </label>
    <label class="flex flex-col gap-gutter-xs">Sampai
        <input type="date" name="to" value="{{ $to }}" class="bg-white border border-light-outline-variant rounded-md px-gutter-md py-gutter-sm">
    </label>
    <label class="flex flex-col gap-gutter-xs">Departemen
        <select name="department" class="bg-white border border-light-outline-variant rounded-md px-gutter-md py-gutter-sm">
            <option value="">Semua</option>
            @foreach ($departments as $item)
                <option @selected($item === $department)>{{ $item }}</option>
            @endforeach
        </select>
    </label>
    <button class="cursor-pointer bg-light-primary-container text-white rounded-md px-gutter-lg py-gutter-sm text-label-lg">Tampilkan</button>
    <button formaction="{{ route('recap.export') }}" class="cursor-pointer bg-white border border-light-outline-variant rounded-md px-gutter-lg py-gutter-sm text-label-lg">Export CSV</button>
</form>

<section class="bg-white border border-light-outline-variant rounded-xl p-gutter-lg overflow-x-auto">
    <table class="w-full text-left text-body-md">
        <thead><tr><th>Nama</th><th>Hadir</th><th>Terlambat</th><th>Izin</th><th>Sakit</th><th>Cuti</th></tr></thead>
        <tbody>
            @foreach ($summary as $row)
                <tr class="border-t border-light-outline-variant">
                    @foreach ($row as $value)
                        <td class="py-gutter-sm">{{ $value }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</section>

<section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-lg overflow-x-auto">
    <table class="w-full text-left text-body-md">
        <thead>
            <tr><th>Tanggal</th><th>Nama</th><th>Departemen</th><th>Masuk</th><th>Pulang</th><th>Status</th></tr>
        </thead>
        <tbody>
            @forelse ($logs as $log)
                <tr class="border-t border-light-outline-variant">
                    <td class="py-gutter-md">{{ $log->check_in_time->format('d/m/Y') }}</td>
                    <td>{{ $log->employee->name }}</td>
                    <td>{{ $log->employee->department }}</td>
                    <td class="font-mono">{{ $log->check_in_time->format('H:i') }}</td>
                    <td class="font-mono">{{ $log->check_out_time?->format('H:i') ?? '—' }}</td>
                    <td>{{ $log->status === 'LATE' ? 'Terlambat' : 'Tepat waktu' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="py-gutter-lg">Tidak ada data pada rentang ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</section>
@endsection