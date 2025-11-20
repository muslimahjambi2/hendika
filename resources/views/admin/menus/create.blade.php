@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="mt-4 p-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <h2 class="text-2xl font-bold mb-4">Tambah Menu</h2>

        <form method="POST" action="{{ route('menu.store') }}" class="space-y-4">
            @csrf
            <div>
                <label>Nama Menu</label>
                <input type="text" name="name" class="w-full border rounded p-2" value="{{ old('name') }}">
                @error('name') <span class="text-red-500">{{ $message }}</span> @enderror
            </div>

            <div>
                <label>Halaman (Post)</label>
                <select name="post_id" class="w-full border rounded p-2">
                    <option value="">-- Pilih Page --</option>
                    @foreach($posts as $post)
                        <option value="{{ $post->id }}">{{ $post->post_title }}</option>
                    @endforeach
                </select>
		        <input type="hidden" name="url" class="w-full border rounded p-2">
            </div>
            <div>
                <label>Urutan</label>
                <input type="number" name="position" class="w-full border rounded p-2">
            </div>

            <div class="flex items-center space-x-2">
                <input type="checkbox" name="is_active" id="is_active" checked>
                <label for="is_active">Aktif</label>
            </div>

            <button class="btn btn-success">Simpan</button>
            <a href="{{ route('menu.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
@endsection
