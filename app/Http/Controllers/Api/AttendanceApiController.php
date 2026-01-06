<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceApiController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'date' => 'required|date',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpha'
        ]);

        $attendance = Attendance::create([
            'student_id' => $request->student_id,
            'date' => $request->date,
            'status' => $request->status,
            'check_in' => now()->format('H:i:s'),
            'check_out' => null
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Absensi berhasil disimpan',
            'data' => $attendance
        ], 201);
    }
}
