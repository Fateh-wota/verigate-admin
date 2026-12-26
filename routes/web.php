<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\KioskController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
    Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

Route::get('/kiosk', [KioskController::class, 'show']);
Route::post('/kiosk', [KioskController::class, 'store'])->middleware('throttle:30,1');

Route::middleware('auth')->group(function () {
    Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
    Route::patch('/employees/{employee}/toggle', [EmployeeController::class, 'toggle'])->name('employees.toggle');
    Route::get('/employees/{employee}/card', [EmployeeController::class, 'card'])->name('employees.card');
});

Route::middleware('auth')->group(function () {
    Route::get('/settings', [\App\Http\Controllers\SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [\App\Http\Controllers\SettingController::class, 'update'])->name('settings.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/recap', [\App\Http\Controllers\RecapController::class, 'index'])->name('recap.index');
    Route::get('/recap/export', [\App\Http\Controllers\RecapController::class, 'export'])->name('recap.export');
});

Route::get('/attendances/{attendance}/photo/{type}', function (\App\Models\Attendance $attendance, string $type) {
    $path = $type === 'in' ? $attendance->check_in_photo : $attendance->check_out_photo;
    $disk = \Illuminate\Support\Facades\Storage::disk('local');
    abort_unless($path && $disk->exists($path), 404);

    return $disk->response($path);
})->middleware('auth')->whereIn('type', ['in', 'out'])->name('attendances.photo');

Route::middleware('auth')->group(function () {
    Route::get('/corrections', [\App\Http\Controllers\CorrectionController::class, 'index'])->name('corrections.index');
    Route::post('/corrections/{employee}', [\App\Http\Controllers\CorrectionController::class, 'save'])->name('corrections.save');
});

Route::middleware('auth')->group(function () {
    Route::get('/leaves', [\App\Http\Controllers\LeaveController::class, 'index'])->name('leaves.index');
    Route::post('/leaves', [\App\Http\Controllers\LeaveController::class, 'store'])->name('leaves.store');
    Route::delete('/leaves/{leave}', [\App\Http\Controllers\LeaveController::class, 'destroy'])->name('leaves.destroy');
});