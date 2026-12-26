<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Leave;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    public function index()
    {
        return view('pages.leaves', [
            'employees' => Employee::where('is_active', true)->orderBy('name')->get(),
            'leaves' => Leave::with('employee')->latest('start_date')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'type' => ['required', 'in:Izin,Sakit,Cuti'],
            'start_date' => ['required', 'date_format:Y-m-d'],
            'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $overlap = Leave::where('employee_id', $data['employee_id'])
            ->where('start_date', '<=', $data['end_date'])
            ->where('end_date', '>=', $data['start_date'])
            ->exists();

        if ($overlap) {
            return back()->withInput()->withErrors(['start_date' => 'Sudah ada izin/cuti di tanggal tersebut.']);
        }

        Leave::create($data);

        return back()->with('success', 'Data disimpan.');
    }

    public function destroy(Leave $leave)
    {
        $leave->delete();

        return back()->with('success', 'Data dihapus.');
    }
}