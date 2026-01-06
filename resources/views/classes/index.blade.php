@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Data Kelas</h2>

    <a href="{{ route('classes.create') }}" class="btn">+ Tambah Kelas</a>

    <br><br>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kelas</th>
                <th>Jumlah Siswa</th>
            </tr>
        </thead>
        <tbody>
            @forelse($classes as $class)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $class->name }}</td>
                    <td>{{ $class->students->count() }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Belum ada kelas</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
