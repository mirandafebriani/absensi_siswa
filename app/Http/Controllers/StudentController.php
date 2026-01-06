<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\ClassRoom;
use Illuminate\Http\Request;
use App\Helpers\ActivityLogger;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('classRoom')->get();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        $classes = ClassRoom::all();
        return view('students.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'nis' => 'required|unique:students,nis',
            'class_room_id' => 'required|exists:class_rooms,id'
        ]);

        $student = Student::create($request->all());

        ActivityLogger::log(
            'create',
            'Menambahkan siswa ' . $student->name
        );

        return redirect()->route('students.index');
    }
}
