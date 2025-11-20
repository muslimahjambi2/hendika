@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

  <div class="mt-4 p-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="container mt-4">
	    <h2>Edit Artikel</h2>
        @if (session('success'))
         <div class="alert alert-success">
          {{ session('success') }}
         </div>
        @endif

        @if (session('error'))
          <div class="alert alert-danger">
            {{ session('error') }}
         </div>
        @endif

        @if ($errors->any())
        <div class="alert alert-danger">
           <strong>Terjadi kesalahan:</strong>
           <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
          </ul>
         </div>
        @endif

    <form action="{{ route('post.update', $post) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>Thumbnail</label><br>
            @if($post->post_thumbnail)
                <img src="{{ asset('storage/'.$post->post_thumbnail) }}" width="100" class="mb-2">
            @endif
            <input type="file" name="post_thumbnail" class="form-control">
        </div>
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="post_title" class="form-control" value="{{ $post->post_title }}">
        </div>
        <div class="mb-3">
            <label>Isi Artikel</label>
            <textarea name="post_content" class="form-control" rows="6">{{ $post->post_content }}</textarea>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="post_status" class="form-control">
                <option value="draft" @selected($post->post_status == 'draft')>Draft</option>
                <option value="published" @selected($post->post_status == 'published')>Published</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Tipe Post</label>
            <select name="post_type" class="form-select">
                <option value="page" @selected($post->post_type == 'page')>Halaman</option>
                <option value="post" @selected($post->post_type == 'post')>Berita</option>
            </select>
        </div>
        <button class="btn btn-success">Update</button>
        <a href="{{ route('post.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
	
<!-- Place the following <script> and <textarea> tags your HTML's <body> -->
<script>
  tinymce.init({
    selector: 'textarea',

    // ===============================
    //   PLUGIN YANG GRATIS SAJA
    // ===============================
    plugins: [
      'anchor', 'autolink', 'charmap', 'codesample',
      'emoticons', 'link', 'lists', 'media',
      'searchreplace', 'table', 'visualblocks',
      'wordcount'
    ],

    // ===============================
    //   TOOLBAR GRATIS SAJA
    // ===============================
    toolbar: 'undo redo | blocks | bold italic underline | ' +
             'alignleft aligncenter alignright | ' +
             'bullist numlist | link media table | ' +
             'codesample emoticons charmap | removeformat',

    promotion: false, // hilangkan banner upgrade
  });
</script>

	</div>
</div>
@endsection
