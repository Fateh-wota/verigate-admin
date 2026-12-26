@extends('layouts.app')

@section('title', 'Koreksi Absensi')

@section('actions')
    <form method="GET" action="{{ route('corrections.index') }}">
        <input type="date" name="date" value="{{ $date }}" max="{{ today()->toDateString() }}" onchange="this.form.submit()"
            class="bg-white border border-light-outline-variant rounded-md px-gutter-md py-gutter-sm text-label-lg">
    </form>
@endsection

@section('content')
    @if (session('success'))
        <p class="text-body-md text-light-primary">{{ session('success') }}</p>
    @endif
    @foreach ($errors->all() as $error)
        <p class="text-body-md text-light-error">{{ $error }}</p>
    @endforeach

    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-lg overflow-x-auto">
        <table class="w-full text-left text-body-md">
            <thead>
                <tr><th>Nama</th><th>Masuk</th><th>Pulang</th><th>Alasan koreksi</th><th></th></tr>
            </thead>
            <tbody>
                @foreach ($employees as $employee)
                    @php $log = $logs->get($employee->id); @endphp
                    <tr class="border-t border-light-outline-variant">
                        <td class="py-gutter-md">{{ $employee->name }}</td>
                        <td><input form="f{{ $employee->id }}" type="time" name="check_in" value="{{ $log?->check_in_time->format('H:i') }}" required></td>
                        <td><input form="f{{ $employee->id }}" type="time" name="check_out" value="{{ $log?->check_out_time?->format('H:i') }}"></td>
                        <td><input form="f{{ $employee->id }}" name="note" value="{{ $log?->correction_note }}" required maxlength="255" placeholder="Misal: lupa scan pulang"
                                class="w-full border border-light-outline-variant rounded-md px-gutter-sm py-gutter-xs"></td>
                        <td class="text-right">
                            <form id="f{{ $employee->id }}" method="POST" action="{{ route('corrections.save', $employee) }}">
                                @csrf
                                <input type="hidden" name="date" value="{{ $date }}">
                                <button class="cursor-pointer text-light-primary text-label-lg">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
@endsection