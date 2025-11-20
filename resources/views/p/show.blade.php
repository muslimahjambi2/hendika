<x-app-layout>
<div class="container py-4">
     <!-- BREADCRUMB -->
    <nav class="container mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item">{{ $post->post_type == 'page' ? 'Halaman' : 'Berita' }}
</a></li>
            <li class="breadcrumb-item active">{{ $post->post_title }}</li>
        </ol>
    </nav>
    </div>
	<!-- KONTEN BERITA -->
    <main class="container my-4 flex-fill">
        <div class="card shadow-sm p-4 mb-5">

            <h2 class="fw-bold mb-2">{{ $post->post_title }}</h2>
			@if ($post->post_type == 'post')
            <p class="text-muted">Dipublikasikan pada: {{ $post->created_at }}</p>
            @endif
            <!-- GAMBAR BERITA -->
			@if ($post->post_thumbnail)
            <img src="{{ asset('storage/'.$post->post_thumbnail) }}"
     class="img-fluid rounded shadow-sm mb-4 d-block mx-auto" width="60%"
     alt="{{ $post->post_title }}">
            @endif
            {!! $post->post_content !!}

        </div>
		    {{-- BAGIAN BAGIKAN --}}
    @php
        $shareUrl = urlencode(url()->current());
        $shareText = urlencode($post->title);
    @endphp
		    <div class="mt-4">
        <strong>Bagikan:</strong>

        <!-- Facebook -->
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}"
           target="_blank" class="btn btn-primary btn-sm">
            <i class="bi bi-facebook"></i> Facebook
        </a>

        <!-- X (Twitter) -->
        <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareText }}"
           target="_blank" class="btn btn-dark btn-sm">
            <i class="bi bi-twitter-x"></i> X
        </a>

        <!-- WhatsApp -->
        <a href="https://api.whatsapp.com/send?text={{ $shareText }}%20{{ $shareUrl }}"
           target="_blank" class="btn btn-success btn-sm">
            <i class="bi bi-whatsapp"></i> WhatsApp
        </a>
    </div>

    </main>
</div>
</x-app-layout>
