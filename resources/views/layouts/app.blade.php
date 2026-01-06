<!DOCTYPE html>
<html>
<head>
    <title>Sistem Absensi Siswa</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }
        header {
            background: #2c3e50;
            padding: 15px;
            color: white;
        }
        header a {
            color: white;
            margin-right: 15px;
            text-decoration: none;
            font-weight: bold;
        }
        .container {
            padding: 25px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th {
            background: #34495e;
            color: white;
        }
        .btn {
            padding: 8px 12px;
            background: #3498db;
            color: white;
            border-radius: 4px;
            text-decoration: none;
        }
    </style>
</head>
<body>

<header>
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <a href="{{ route('students.index') }}">Siswa</a>
    <a href="{{ route('classes.index') }}">Kelas</a>
    <a href="{{ route('attendance.index') }}">Absensi</a>
</header>


<div class="container">
    @yield('content')
</div>

</body>
</html>
