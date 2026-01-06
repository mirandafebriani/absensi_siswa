<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    // TAMPILKAN DATA ABSENSI
    public function index()
    {
        $attendances = Attendance::with('student')->latest()->get();
        return view('attendance.index', compact('attendances'));
    }

    // FORM TAMBAH ABSENSI
    public function create()
    {
        $students = Student::all(); // WAJIB ADA
        return view('attendance.create', compact('students'));
    }

    // SIMPAN ABSENSI
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'date' => 'required|date',
            'status' => 'required',
        ]);

        Attendance::create([
            'student_id' => $request->student_id,
            'date' => $request->date,
            'status' => $request->status,
            'check_in' => now()->format('H:i:s'),
            'check_out' => null,
        ]);

        return redirect()->route('attendance.index')
            ->with('success', 'Absensi berhasil disimpan');
    }
}
