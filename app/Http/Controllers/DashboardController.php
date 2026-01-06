<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Attendance;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $totalStudents = Student::count();

        $totalAttendanceToday = Attendance::where('date', $today)->count();

        $alreadyCheckout = Attendance::where('date', $today)
            ->whereNotNull('check_out')
            ->count();

        $notCheckout = Attendance::where('date', $today)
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
