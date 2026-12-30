<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Leave;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['date' => ['nullable', 'date_format:Y-m-d']]);
        $date = $request->filled('date') ? Carbon::parse($request->date) : today();
        $day = $date->toDateString();

        $logs = Attendance::with('employee')->where('date', $day)->latest('check_in_time')->get();
        $present = $logs->pluck('employee_id');

        return view('pages.monitoring', [
            'date' => $date,
            'logs' => $logs,
            'total' => Employee::where(fn($query) => $query
                ->where('is_active', true)->whereDate('created_at', '<=', $day))
                ->orWhereIn('id', $present)->count(),
            'onLeave' => Leave::whereDate('start_date', '<=', $day)
                ->whereDate('end_date', '>=', $day)
                ->whereNotIn('employee_id', $present)
                ->whereHas('employee', fn($query) => $query
                    ->where('is_active', true)->whereDate('created_at', '<=', $day))
                ->count(),
            'newThisMonth' => Employee::where('created_at', '>=', now()->startOfMonth())->count(),
            'lateYesterday' => Attendance::where('date', $date->copy()->subDay()->toDateString())
                ->where('status', 'LATE')->count(),
        ]);
    }
}