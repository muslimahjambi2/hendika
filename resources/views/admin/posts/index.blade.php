@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')


  <div class="mt-4 p-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                
    <a href="{{ route('post.create') }}" class="btn btn-primary mb-3">+ Tambah</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Thumbnail</th>
                <th>Judul</th>
                <th>Tipe</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($posts as $post)
            <tr>
                <td>{{ $post->id }}</td>
                <td>
                    @if($post->post_thumbnail)
                        <img src="{{ asset('storage/'.$post->post_thumbnail) }}" width="70">
                    @endif
                </td>
                <td>{{ $post->post_title }}</td>
                <td>{{ $post->post_type}}</td>
                <td>{{ ucfirst($post->post_status) }}</td>
                <td>{{ $post->post_date }}</td>
                <td>
                    <a href="{{ route('post.edit', $post) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('post.destroy', $post) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus artikel ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $posts->links() }}  
			   
          
    </div>
@endsection