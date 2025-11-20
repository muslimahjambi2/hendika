@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

  <div class="mt-4 p-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="container mt-4">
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

    <form action="{{ route('post.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Thumbnail</label>
            <input type="file" name="post_thumbnail" class="form-control">
        </div>
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="post_title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Isi Artikel</label>
            <textarea name="post_content">  </textarea>
		</div>
        <div class="mb-3">
            <label>Status</label>
            <select name="post_status" class="form-select">
                <option value="draft">Draft</option>
                <option value="published">Published</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Tipe Post</label>
			<select name="post_type" class="form-select">
                <option value="post">berita</option>
                <option value="page">halaman</option>
            </select>
        </div>
        <button class="btn btn-success">Simpan</button>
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