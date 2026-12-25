<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        return view('pages.employees', [
            'employees' => Employee::orderBy('name')->get(),
            'editing' => $request->filled('edit') ? Employee::findOrFail($request->edit) : null,
        ]);
    }

    public function store(Request $request)
    {
        Employee::create($this->validated($request) + ['qr_token' => Str::random(40)]);

        return redirect()->route('employees.index')->with('success', 'Karyawan ditambahkan.');
    }

    public function update(Request $request, Employee $employee)
    {
        $data = $this->validated($request, $employee);

        if (empty($data['pin'])) {
            unset($data['pin']);
        } else {
            RateLimiter::clear('pin:' . $employee->id);
        }

        $employee->update($data);

        return redirect()->route('employees.index')->with('success', 'Data karyawan diperbarui.');
    }

    public function toggle(Employee $employee)
    {
        $employee->forceFill(['is_active' => ! $employee->is_active])->save();

        return back()->with('success', 'Status karyawan diubah.');
    }

    public function card(Employee $employee)
    {
        return view('pages.card', compact('employee'));
    }

    private function validated(Request $request, ?Employee $employee = null): array
    {
        return $request->validate([
            'nik' => ['required', 'max:30', Rule::unique('employees')->ignore($employee)],
            'name' => ['required', 'max:100'],
            'department' => ['required', 'max:100'],
            'pin' => [$employee ? 'nullable' : 'required', 'digits:4'],
        ]);
    }
}