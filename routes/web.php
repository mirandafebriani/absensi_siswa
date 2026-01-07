
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ClassRoomController;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : view('landing');
});

Route::middleware('auth')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // SISWA
    Route::get('/students', [StudentController::class, 'index'])
        ->name('students.index');
    Route::get('/students/create', [StudentController::class, 'create'])
        ->name('students.create');
    Route::post('/students', [StudentController::class, 'store'])
        ->name('students.store');

    // KELAS
    Route::get('/classes', [ClassRoomController::class, 'index'])
        ->name('classes.index');
    Route::get('/classes/create', [ClassRoomController::class, 'create'])
        ->name('classes.create');
    Route::post('/classes', [ClassRoomController::class, 'store'])
        ->name('classes.store');

    // ABSENSI
    Route::get('/attendance', [AttendanceController::class, 'index'])
        ->name('attendance.index');
    Route::get('/attendance/create', [AttendanceController::class, 'create'])
        ->name('attendance.create');
    Route::post('/attendance', [AttendanceController::class, 'store'])
        ->name('attendance.store');
    Route::delete('/attendance/{id}', [AttendanceController::class, 'destroy'])
    ->name('attendance.destroy');

    // LAPORAN ABSENSI
    Route::get('/attendance/report', [AttendanceController::class, 'report'])
        ->name('attendance.report');

    // ACTIVITY LOG
    Route::get('/activity-log', function () {
        $logs = \App\Models\ActivityLog::latest()->get();
        return view('activity-log.index', compact('logs'));
    })->name('activity.log');
    // CHECK OUT ABSENSI
    Route::put('/attendance/{id}/checkout', [AttendanceController::class, 'checkout'])
    ->name('attendance.checkout');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

});

require __DIR__.'/auth.php';
