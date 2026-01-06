<x-app-layout>
    <x-slot name="header">
        <h2>Data Kelas</h2>
    </x-slot>

    <a href="{{ route('class.create') }}">Tambah Kelas</a>

    <ul>
        @foreach ($classes as $class)
            <li>{{ $class->name }}</li>
        @endforeach
    </ul>
</x-app-layout>
