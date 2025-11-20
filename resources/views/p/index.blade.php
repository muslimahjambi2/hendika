<x-app-layout>
<div class="container py-4">

    <!-- JUDUL HALAMAN -->
    <h2 class="fw-bold mb-4">Daftar Artikel</h2>

    <div class="row g-4">

        @foreach ($posts as $post)
        <div class="col-md-4">
            <div class="card shadow-sm h-100">

                {{-- Thumbnail --}}
                @if ($post->post_thumbnail)
                    <img src="{{ asset('storage/'.$post->post_thumbnail) }}"
                         class="card-img-top"
                         alt="{{ $post->post_title }}"
                         style="height: 200px; object-fit: cover;">
                @endif

                <div class="card-body">
                    {{-- Judul --}}
                    <h5 class="card-title fw-bold">
                        <a href="{{ url('/p/'.$post->post_slug) }}" class="text-dark text-decoration-none">
                            {{ $post->post_title }}
                        </a>
                    </h5>

                    {{-- Cuplikan Isi --}}
                    <p class="text-muted" style="font-size: 14px;">
                        {{ Str::limit(strip_tags($post->post_content), 120) }}
                    </p>

                    {{-- Tanggal --}}
                    <p class="text-secondary mb-0" style="font-size: 13px;">
                        {{ $post->created_at->format('d M Y') }}
                    </p>
                </div>

            </div>
        </div>
        @endforeach

    </div>

    <!-- PAGINATION -->
    <div class="mt-4">
        {{ $posts->links() }}
    </div>

</div>
</x-app-layout>
