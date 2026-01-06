<x-app-layout>
    <x-slot name="header">
        <h2>Tambah Kelas</h2>
    </x-slot>

    <form method="POST" action="{{ route('class.store') }}">
        @csrf
        <input type="text" name="name" placeholder="Nama Kelas" required>
        <button type="submit">Simpan</button>
    </form>
</x-app-layout>
