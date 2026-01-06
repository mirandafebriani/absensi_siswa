@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Laporan Absensi</h3>

    <form method="GET" action="{{ route('attendance.report') }}" class="mb-3">
        <div class="row">
            <div class="col-md-4">
                <input type="date" name="date" class="form-control"
                       value="{{ request('date') }}">
            </div>

            <div class="col-md-4">
                <select name="student_id" class="form-control">
                    <option value="">-- Semua Siswa --</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}"
                            {{ request('student_id') == $student->id ? 'selected' : '' }}>
                            {{ $student->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <button class="btn btn-primary">Filter</button>
            </div>
        </div>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Siswa</th>
                <th>Tanggal</th>
                <th>Jam Masuk</th>
                <th>Jam Pulang</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendances as $attendance)
                <tr>
                    <td>{{ $attendance->student->name }}</td>
                    <td>{{ $attendance->date }}</td>
                    <td>{{ $attendance->check_in }}</td>
                    <td>{{ $attendance->check_out ?? '-' }}</td>
                    <td>
                        @if($attendance->check_in && $attendance->check_out)
                            <span class="text-success">HADIR</span>
                        @else
                            <span class="text-danger">BELUM PULANG</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Data tidak ditemukan</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
