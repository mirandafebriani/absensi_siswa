@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Activity Log</h3>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>User</th>
                <th>Aksi</th>
                <th>Deskripsi</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
                <tr>
                    <td>{{ $log->user->name ?? '-' }}</td>
                    <td>{{ $log->action }}</td>
                    <td>{{ $log->description }}</td>
                    <td>{{ $log->created_at }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Belum ada aktivitas</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
