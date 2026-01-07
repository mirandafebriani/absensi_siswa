@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Dashboard Absensi</h3>

    <div class="row">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Total Siswa</h5>
                    <h3>{{ $totalStudents }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Absen Hari Ini</h5>
                    <h3>{{ $totalAttendanceToday }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Sudah Pulang</h5>
                    <h3>{{ $alreadyCheckout }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Belum Pulang</h5>
                    <h3>{{ $notCheckout }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
</body>