<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $guarded = [];

    public static function current(): self
    {
        return static::firstOrCreate(['id' => 1], [
            'shift_start' => '08:00',
            'late_tolerance_minutes' => 15,
            'allowed_wifi_subnets' => '127.0.0.1',
        ]);
    }

    public function subnets(): array
    {
        return array_map('trim', explode(',', $this->allowed_wifi_subnets));
    }
}