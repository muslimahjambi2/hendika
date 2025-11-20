@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

    <div class="mt-4 p-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
        @if (session('success'))
           <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <a href="{{ route('menu.create') }}" class="btn btn-primary mb-3">+ Tambah</a>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Nama Menu</th>
                <th>Parent</th>
                <th>URL</th>
                <th>Urutan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        @foreach ($menus as $menu)
            {{-- ROW PARENT --}}
            <tr class="fw-bold bg-light">
                <td>{{ $menu->name }}</td>
                <td>-</td>
                <td>{{ $menu->url }}</td>
                <td>{{ $menu->position }}</td>
                <td>{{ $menu->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                <td>
                    <a href="{{ route('menu.edit', $menu) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('menu.destroy', $menu) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')">Hapus</button>
                    </form>
                </td>
            </tr>

            {{-- ROW CHILDREN --}}
            @foreach ($menu->children as $child)
                <tr>
                    <td>↳ {{ $child->name }}</td>
                    <td>{{ $menu->name }}</td>
                    <td>{{ $child->url }}</td>
                    <td>{{ $child->position }}</td>
                    <td>{{ $child->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                    <td>
                        <a href="{{ route('menu.edit', $child) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('menu.destroy', $child) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach

        @endforeach

        </tbody>
    </table>
    </div>

@endsection