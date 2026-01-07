<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Attendance;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $totalStudents = Student::count();

        $totalAttendanceToday = Attendance::whereDate('date', $today)->count();

        $alreadyCheckout = Attendance::whereDate('date', $today)
            ->whereNotNull('check_out')
            ->count();

        $notCheckout = Attendance::whereDate('date', $today)
            ->whereNull('check_out')
            ->count();

        return view('dashboard', compact(
            'totalStudents',
            'totalAttendanceToday',
            'alreadyCheckout',
            'notCheckout'
        ));
    }
}
