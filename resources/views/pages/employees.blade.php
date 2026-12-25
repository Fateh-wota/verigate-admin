@extends('layouts.app')

@section('title', 'Employees & QR')

@section('content')
<div class="grid xl:grid-cols-[2fr_1fr] gap-gutter-lg items-start">
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-lg overflow-x-auto">
        <input id="search" type="search" placeholder="Search name or ID..."
            class="mb-gutter-md w-64 rounded-md border border-light-outline-variant px-gutter-md py-gutter-sm text-body-md">

        <table class="w-full text-left text-body-md">
            <thead>
                <tr><th>ID</th><th>Name</th><th>Division</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($employees as $employee)
                    <tr class="row border-t border-light-outline-variant" data-search="{{ strtolower($employee->nik . ' ' . $employee->name) }}">
                        <td class="py-gutter-md font-mono">{{ $employee->nik }}</td>
                        <td class="py-gutter-md">{{ $employee->name }}</td>
                        <td class="py-gutter-md">{{ $employee->department }}</td>
                        <td class="py-gutter-md">{{ $employee->is_active ? 'Active' : 'Inactive' }}</td>
                        <td class="py-gutter-md">
                            <div class="flex gap-gutter-md text-light-primary">
                                <a href="{{ route('employees.card', $employee) }}" target="_blank">Kartu QR</a>
                                <a href="{{ route('employees.index', ['edit' => $employee->id]) }}">Edit / PIN</a>
                                <form method="POST" action="{{ route('employees.toggle', $employee) }}">
                                    @csrf @method('PATCH')
                                    <button class="cursor-pointer text-light-error">{{ $employee->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-gutter-md">Belum ada karyawan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <form method="POST" action="{{ $editing ? route('employees.update', $editing) : route('employees.store') }}"
        class="bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
        @csrf
        @if ($editing) @method('PUT') @endif
        <h2 class="font-headline text-title-lg">{{ $editing ? 'Edit Employee' : 'New Employee' }}</h2>

        @if (session('success'))
            <p class="text-body-md text-light-primary">{{ session('success') }}</p>
        @endif
        @foreach ($errors->all() as $error)
            <p class="text-body-md text-light-error">{{ $error }}</p>
        @endforeach

        @foreach (['nik' => 'Employee ID', 'name' => 'Full Name', 'department' => 'Department'] as $field => $label)
            <label class="flex flex-col gap-gutter-xs text-label-md">
                {{ $label }}
                <input name="{{ $field }}" value="{{ old($field, $editing?->$field) }}" required
                    class="rounded-md border border-light-outline-variant px-gutter-md py-gutter-sm text-body-md">
            </label>
        @endforeach

        <label class="flex flex-col gap-gutter-xs text-label-md">
            {{ $editing ? 'PIN baru (kosongkan kalau tidak diganti)' : '4-Digit PIN' }}
            <input name="pin" type="password" inputmode="numeric" maxlength="4" autocomplete="new-password" @required(! $editing)
                class="rounded-md border border-light-outline-variant px-gutter-md py-gutter-sm text-body-md">
        </label>

        <button class="cursor-pointer bg-light-primary-container text-light-on-primary-container rounded-md py-gutter-sm text-label-lg">
            {{ $editing ? 'Simpan' : 'Add Employee' }}
        </button>
        @if ($editing)
            <a href="{{ route('employees.index') }}" class="text-center text-label-lg">Batal</a>
        @endif
    </form>
</div>

<script>
    document.getElementById('search').addEventListener('input', (e) => {
        const query = e.target.value.trim().toLowerCase();
        document.querySelectorAll('.row').forEach((row) => row.classList.toggle('hidden', !row.dataset.search.includes(query)));
    });
</script>
@endsection