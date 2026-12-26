@extends('layouts.app')

@section('title', 'Izin & Cuti')

@section('content')
@if (session('success'))
    <p class="text-body-md text-light-primary">{{ session('success') }}</p>
@endif
@foreach ($errors->all() as $error)
    <p class="text-body-md text-light-error">{{ $error }}</p>
@endforeach

<form method="POST" action="{{ route('leaves.store') }}" class="flex flex-wrap items-end gap-gutter-md text-label-md">
    @csrf
    <label class="flex flex-col gap-gutter-xs">Karyawan
        <select name="employee_id" required class="bg-white border border-light-outline-variant rounded-md px-gutter-md py-gutter-sm">
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}">{{ $employee->name }}</option>
            @endforeach
        </select>
    </label>
    <label class="flex flex-col gap-gutter-xs">Jenis
        <select name="type" class="bg-white border border-light-outline-variant rounded-md px-gutter-md py-gutter-sm">
            <option>Izin</option><option>Sakit</option><option>Cuti</option>
        </select>
    </label>
    <label class="flex flex-col gap-gutter-xs">Mulai
        <input type="date" name="start_date" required class="bg-white border border-light-outline-variant rounded-md px-gutter-md py-gutter-sm">
    </label>
    <label class="flex flex-col gap-gutter-xs">Sampai
        <input type="date" name="end_date" required class="bg-white border border-light-outline-variant rounded-md px-gutter-md py-gutter-sm">
    </label>
    <label class="flex flex-col gap-gutter-xs">Keterangan
        <input name="note" maxlength="255" class="bg-white border border-light-outline-variant rounded-md px-gutter-md py-gutter-sm">
    </label>
    <button class="cursor-pointer bg-light-primary-container text-white rounded-md px-gutter-lg py-gutter-sm text-label-lg">Simpan</button>
</form>

<section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-lg overflow-x-auto">
    <table class="w-full text-left text-body-md">
        <thead>
            <tr><th>Nama</th><th>Jenis</th><th>Tanggal</th><th>Keterangan</th><th></th></tr>
        </thead>
        <tbody>
            @forelse ($leaves as $leave)
                <tr class="border-t border-light-outline-variant">
                    <td class="py-gutter-md">{{ $leave->employee->name }}</td>
                    <td>{{ $leave->type }}</td>
                    <td>{{ $leave->start_date->format('d/m/Y') }} – {{ $leave->end_date->format('d/m/Y') }}</td>
                    <td>{{ $leave->note ?? '—' }}</td>
                    <td>
                        <form method="POST" action="{{ route('leaves.destroy', $leave) }}" onsubmit="return confirm('Hapus data ini?')">
                            @csrf @method('DELETE')
                            <button class="cursor-pointer text-light-error">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="py-gutter-lg">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</section>
@endsection