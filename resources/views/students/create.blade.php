@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Siswa</h2>

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <div style="margin-bottom:10px;">
            <label>Nama</label><br>
            <input type="text" name="name" required>
        </div>

        <div style="margin-bottom:10px;">
            <label>NIS</label><br>
            <input type="text" name="nis" required>
        </div>

        <div style="margin-bottom:10px;">
            <label>Kelas</label><br>
            <select name="class_room_id" required>
                <option value="">-- Pilih Kelas --</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit">Simpan</button>
    </form>
</div>
@endsection
