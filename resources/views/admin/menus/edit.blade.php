@extends('layouts.admin')

@section('title', 'Edit Menu')

@section('content')
    <div class="mt-4 p-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <h2 class="text-2xl font-bold mb-4">Edit Menu</h2>

        <form method="POST" action="{{ route('menu.update', $menu->id) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label>Nama Menu</label>
                <input 
                    type="text" 
                    name="name" 
                    class="w-full border rounded p-2" 
                    value="{{ old('name', $menu->name) }}">
                @error('name') 
                    <span class="text-red-500">{{ $message }}</span> 
                @enderror
            </div>

            <div>
                <label>Halaman (Post)</label>
                <select name="post_id" class="w-full border rounded p-2">
                    <option value="">-- Pilih Page --</option>
                    @foreach($posts as $post)
                        <option value="{{ $post->id }}" {{ old('post_id', $menu->post_id) == $post->id ? 'selected' : '' }}>
                            {{ $post->post_title }}
                        </option>
                    @endforeach
                </select>
                @error('post_id') 
                    <span class="text-red-500">{{ $message }}</span> 
                @enderror
            </div>

            <div>
                <label>URL Manual</label>
                <input 
                    type="text" 
                    name="url" 
                    class="w-full border rounded p-2"
                    value="{{ old('url', $menu->url) }}">
                @error('url') 
                    <span class="text-red-500">{{ $message }}</span> 
                @enderror
            </div>

            <div>
                <label>Parent Menu</label>
                <select name="parent_id" class="w-full border rounded p-2">
                    <option value="">-- Tidak Ada --</option>
                    @foreach($parents as $parent)
                        <option value="{{ $parent->id }}" {{ old('parent_id', $menu->parent_id) == $parent->id ? 'selected' : '' }}>
                            {{ $parent->name }}
                        </option>
                    @endforeach
                </select>
                @error('parent_id') 
                    <span class="text-red-500">{{ $message }}</span> 
                @enderror
            </div>

            <div>
                <label>Urutan</label>
                <input 
                    type="number" 
                    name="position" 
                    class="w-full border rounded p-2" 
                    value="{{ old('position', $menu->position) }}">
                @error('position') 
                    <span class="text-red-500">{{ $message }}</span> 
                @enderror
            </div>

            <div class="flex items-center space-x-2">
                <input 
                    type="checkbox" 
                    name="is_active" 
                    id="is_active" 
                    {{ old('is_active', $menu->is_active) ? 'checked' : '' }}>
                <label for="is_active">Aktif</label>
            </div>

            <div class="flex space-x-2">
                <button class="btn btn-success">Perbarui Menu</button>
                <a href="{{ route('menu.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
