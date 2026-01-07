<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Absensi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
        }

       header {
        background-color: #073645ff;
        color: white;
        padding: 40px 20px;
        text-align: center;
      }

        .container {
            width: 90%;
            margin: 30px auto;
        }

        .card {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .btn {
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            font-size: 14px;
        }

        .btn-add {
            background-color: #22c55e;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th {
            background-color: #073645ff;
            color: white;
            padding: 10px;
        }

        table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        .status-hadir {
            color: green;
            font-weight: bold;
        }

        .status-izin {
            color: orange;
            font-weight: bold;
        }

        .status-sakit {
            color: blue;
            font-weight: bold;
        }

        .status-alpha {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>

<header>
    <h1>Sistem Absensi Siswa</h1>
    <p>Dashboard Absensi</p>
</header>

<div class="container">
    <div class="card">
        <a href="/attendance/create" class="btn btn-add">+ Tambah Absensi</a>

        <table>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>

            @foreach($attendances as $item)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $item->student->name ?? '-' }}</td>
    <td>{{ $item->date }}</td>
    <td>{{ $item->status }}</td>
    <td>
        {{-- Pulang / Sudah Pulang --}}
        @if($item->check_out == null)
            <form action="{{ route('attendance.checkout', $item->id) }}"
                  method="POST" style="display:inline;">
                @csrf
                @method('PUT')
                <button type="submit">Pulang</button>
            </form>
        @else
            <span>Sudah Pulang</span>
        @endif

        {{-- Hapus --}}
        <form action="{{ route('attendance.destroy', $item->id) }}"
              method="POST"
              style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">Hapus</button>
        </form>
    </td>
</tr>
@endforeach
    </table>
    </div>
    