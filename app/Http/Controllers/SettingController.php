<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        return view('pages.settings', ['setting' => Setting::current()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'shift_start' => ['required', 'date_format:H:i'],
            'late_tolerance_minutes' => ['required', 'integer', 'between:0,120'],
            'allowed_wifi_subnets' => ['required', 'max:255', function ($attribute, $value, $fail) {
                foreach (explode(',', $value) as $entry) {
                    [$ip, $mask] = array_pad(explode('/', trim($entry), 2), 2, null);
                    $max = str_contains($ip, ':') ? 128 : 32;
                    $badMask = $mask !== null && (! ctype_digit($mask) || $mask < 8 || $mask > $max);

                    if (! filter_var($ip, FILTER_VALIDATE_IP) || $badMask) {
                        $fail("Alamat tidak valid: $entry");
                    }
                }
            }],
        ]);

        Setting::current()->update($data);

        return back()->with('success', 'Pengaturan disimpan.');
    }
}