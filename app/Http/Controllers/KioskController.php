<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\IpUtils;

class KioskController extends Controller
{
    public function show(Request $request)
    {
        $this->checkDevice($request);

        $recent = Attendance::with('employee')
            ->where('date', today()->toDateString())
            ->latest('updated_at')
            ->take(5)
            ->get();

        return view('pages.kiosk', compact('recent'));
    }

    public function store(Request $request)
    {
        $this->checkDevice($request);
        $data = $request->validate(['token' => 'required|string', 'pin' => 'required|digits:4']);

        $employee = Employee::where('qr_token', $data['token'])->where('is_active', true)->first();
        if (! $employee) {
            return response()->json(['message' => 'QR tidak dikenali.'], 422);
        }

        $key = 'pin:' . $employee->id;
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return response()->json(['message' => 'Terlalu banyak percobaan. Tunggu beberapa menit.'], 429);
        }
        if (! Hash::check($data['pin'], $employee->pin)) {
            RateLimiter::hit($key, 300);
            return response()->json(['message' => 'PIN salah.'], 422);
        }
        RateLimiter::clear($key);

        $now = now();
        $attendance = Attendance::where('employee_id', $employee->id)
            ->where('date', $now->toDateString())->first();

        if (! $attendance) {
            $setting = Setting::current();
            $limit = today()->setTimeFromTimeString($setting->shift_start)
                ->addMinutes((int) $setting->late_tolerance_minutes);
            $status = $now->format('H:i') > $limit->format('H:i') ? 'LATE' : 'ON_TIME';

            Attendance::create([
                'employee_id' => $employee->id,
                'date' => $now->toDateString(),
                'check_in_time' => $now,
                'ip_address' => $request->ip(),
                'status' => $status,
            ]);
            $message = 'Absen masuk ' . ($status === 'LATE' ? '(terlambat)' : '(tepat waktu)');
        } elseif ($attendance->check_out_time) {
            $message = 'Sudah absen pulang hari ini';
        } elseif ($attendance->check_in_time->diffInMinutes($now) < config('attendance.min_checkout_minutes')) {
            $message = 'Sudah absen masuk';
        } else {
            $attendance->update(['check_out_time' => $now]);
            $message = 'Absen pulang tercatat';
        }

        return response()->json(['message' => "$employee->name: $message"]);
    }

    private function checkDevice(Request $request): void
    {
        abort_unless(IpUtils::checkIp($request->ip(), Setting::current()->subnets()), 403);
    }
}