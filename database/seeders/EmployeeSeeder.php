<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $employees = [
            ['PKL-001', 'Akhtar Fatih Rasyad', 'PKL', '1111'],
            ['PKL-002', 'Novrila Aulia Zahrin', 'PKL', '2222'],
            ['FIN-001', 'Moniqa', 'Staf Finance', '3333'],
        ];

        foreach ($employees as [$nik, $name, $department, $pin]) {
            $employee = Employee::firstOrNew(['nik' => $nik]);
            $employee->forceFill([
                'name' => $name,
                'department' => $department,
                'pin' => $pin,
                'qr_token' => $employee->qr_token ?? Str::random(40),
            ])->save();
        }
    }
}