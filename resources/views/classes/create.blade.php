@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Kelas</h2>

    <form action="{{ route('classes.store') }}" method="POST">
        @csrf

        <div>
            <label>Nama Kelas</label><br>
            <input type="text" name="name" required>
        </div>

        <br>
        <button type="submit">Simpan</button>
    </form>
</div>
@endsection
