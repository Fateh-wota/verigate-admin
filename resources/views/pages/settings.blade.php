@extends('layouts.app')

@section('title', 'Pengaturan Jaringan & Jam Kerja')

@section('content')
<form method="POST" action="{{ route('settings.update') }}"
    class="max-w-xl bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
    @csrf @method('PUT')

    @if (session('success'))
        <p class="text-body-md text-light-primary">{{ session('success') }}</p>
    @endif
    @foreach ($errors->all() as $error)
        <p class="text-body-md text-light-error">{{ $error }}</p>
    @endforeach

    <label class="flex flex-col gap-gutter-xs text-label-md">
        Jam masuk
        <input type="time" name="shift_start" value="{{ old('shift_start', substr($setting->shift_start, 0, 5)) }}" required
            class="rounded-md border border-light-outline-variant px-gutter-md py-gutter-sm text-body-md">
    </label>

    <label class="flex flex-col gap-gutter-xs text-label-md">
        Toleransi terlambat (menit)
        <input type="number" name="late_tolerance_minutes" min="0" max="120" value="{{ old('late_tolerance_minutes', $setting->late_tolerance_minutes) }}" required
            class="rounded-md border border-light-outline-variant px-gutter-md py-gutter-sm text-body-md">
    </label>

    <label class="flex flex-col gap-gutter-xs text-label-md">
        IP / subnet perangkat kiosk (pisahkan dengan koma)
        <input name="allowed_wifi_subnets" value="{{ old('allowed_wifi_subnets', $setting->allowed_wifi_subnets) }}" required
            class="rounded-md border border-light-outline-variant px-gutter-md py-gutter-sm text-body-md">
        <span class="text-body-md text-light-on-surface-variant">Contoh: 127.0.0.1, 192.168.1.0/24. IP kamu sekarang: {{ request()->ip() }}</span>
    </label>

    <button class="cursor-pointer bg-light-primary-container text-light-on-primary-container rounded-md py-gutter-sm text-label-lg">Simpan</button>
</form>
@endsection