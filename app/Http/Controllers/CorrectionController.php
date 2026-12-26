<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CorrectionController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['date' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today']]);
        $date = $request->input('date') ?: today()->toDateString();
        $logs = Attendance::where('date', $date)->get()->keyBy('employee_id');

        return view('pages.corrections', [
            'date' => $date,
            'logs' => $logs,
            'employees' => Employee::where('is_active', true)
                ->orWhereIn('id', $logs->keys())->orderBy('name')->get(),
        ]);
    }

    public function save(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'date' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'check_in' => ['required', 'date_format:H:i'],
            'check_out' => ['nullable', 'date_format:H:i', 'after:check_in'],
            'note' => ['required', 'string', 'max:255'],
        ]);

        $checkIn = Carbon::parse("{$data['date']} {$data['check_in']}");
        $checkOut = empty($data['check_out']) ? null : Carbon::parse("{$data['date']} {$data['check_out']}");

        if (($checkOut ?? $checkIn)->isFuture()) {
            return back()->withErrors(['check_in' => 'Jam tidak boleh melewati waktu sekarang.']);
        }

        $setting = Setting::current();
        $limit = $checkIn->copy()->setTimeFromTimeString($setting->shift_start)
            ->addMinutes((int) $setting->late_tolerance_minutes);

        $attendance = Attendance::firstOrNew(['employee_id' => $employee->id, 'date' => $data['date']]);

        if (! $attendance->exists) {
            $attendance->verification_method = 'MANUAL';
            $attendance->ip_address = $request->ip();
        }

        $attendance->fill([
            'check_in_time' => $checkIn,
            'check_out_time' => $checkOut,
            'status' => $checkIn->gt($limit) ? 'LATE' : 'ON_TIME',
            'correction_note' => $data['note'],
            'corrected_by' => $request->user()->id,
        ])->save();

        return back()->with('success', "Absensi $employee->name disimpan.");
    }
}