@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Absensi</h2>

    <form method="POST" action="{{ route('attendance.store') }}">
        @csrf

        <label>Nama Siswa</label>
        <select name="student_id" required>
            <option value="">-- Pilih Siswa --</option>
            @foreach($students as $student)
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
        <button type="submit">Simpan</button>
    </form>
</div>
@endsection
