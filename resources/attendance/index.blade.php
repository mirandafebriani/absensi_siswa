<@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Data Absensi</h2>

    <a href="{{ route('attendance.create') }}" class="btn">+ Tambah Absensi</a>
    <br><br>

    <table>
    <thead>
        <tr>
            <th>Nama Siswa</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Check In</th>
            <th>Check Out</th>
        </tr>
    </thead>
    <tbody>
        @foreach($attendances as $item)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $item->student->name }}</td>
    <td>{{ $item->date }}</td>
    <td>{{ $item->status }}</td>
</tr>
@endforeach
