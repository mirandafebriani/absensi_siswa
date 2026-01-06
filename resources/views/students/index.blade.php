@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Data Siswa</h2>

    <a href="{{ route('students.create') }}" class="btn">+ Tambah Siswa</a>

    <br><br>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>NIS</th>
                <th>Kelas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->nis }}</td>
                    <td>{{ $student->classRoom->name ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Belum ada data siswa</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
