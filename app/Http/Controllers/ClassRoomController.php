<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use Illuminate\Http\Request;
use App\Helpers\ActivityLogger;

class ClassRoomController extends Controller
{
    public function index()
    {
        $classes = ClassRoom::all();
        return view('classes.index', compact('classes'));
    }

    public function create()
    {
        return view('classes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:class_rooms,name'
        ]);

        $class = ClassRoom::create([
            'name' => $request->name
        ]);

        ActivityLogger::log(
            'create',
            'Menambahkan kelas ' . $class->name
        );

        return redirect()->route('classes.index')
            ->with('success', 'Kelas berhasil ditambahkan');
    }
}
