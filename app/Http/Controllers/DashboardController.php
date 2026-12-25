<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['date' => ['nullable', 'date_format:Y-m-d']]);
        $date = $request->filled('date') ? Carbon::parse($request->date) : today();

        return view('pages.monitoring', [
            'date' => $date,
            'logs' => Attendance::with('employee')
                ->where('date', $date->toDateString())
                ->latest('check_in_time')->get(),
            'total' => Employee::where('is_active', true)
                ->whereDate('created_at', '<=', $date)->count(),
            'newThisMonth' => Employee::where('created_at', '>=', now()->startOfMonth())->count(),
            'lateYesterday' => Attendance::where('date', $date->copy()->subDay()->toDateString())
                ->where('status', 'LATE')->count(),
        ]);
    }
}