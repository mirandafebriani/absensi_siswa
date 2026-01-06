<!DOCTYPE html>
<html>
<head>
    <title>Tambah Absensi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
        }

        header {
            background-color: #de67c8ff;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .container {
            width: 40%;
            margin: 40px auto;
        }

        .card {
            background-color: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        label {
            font-weight: bold;
        }

        select, input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            background-color: #22c55e;
            color: white;
            padding: 10px;
            border: none;
            width: 100%;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #16a34a;
        }

        a {
            display: block;
            margin-top: 15px;
            text-align: center;
            text-decoration: none;
            color: #de67c8ff;
        }
    </style>
</head>
<body>

@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Absensi</h2>

    <form method="POST" action="{{ route('attendance.store') }}">
        @csrf

        <label>Nama Siswa</label>
        <select name="student_id" required>
            <option value="">-- Pilih Siswa --</option>
            @foreach ($students as $student)
                <option value="{{ $student->id }}">
                    {{ $student->name }}
                </option>
            @endforeach
        </select>

        <label>Tanggal</label>
        <input type="date" name="date" required>

        <label>Status</label>
        <select name="status" required>
            <option value="Hadir">Hadir</option>
            <option value="Izin">Izin</option>
            <option value="Sakit">Sakit</option>
            <option value="Alpha">Alpha</option>
        </select>

        <br><br>
        <button type="submit">Simpan Absensi</button>
    </form>
</div>
@endsection
