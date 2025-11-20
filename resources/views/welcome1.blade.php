<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - HendikaApp</title>
    @vite(['resources/js/app.js'])
</head>

<body class="d-flex flex-column min-vh-100 bg-light">

    {{-- HEADER / NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold" href="#">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" width="40" height="40" class="me-2 rounded">HendikaApp</a>


            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                    data-bs-target="#navbarNav" aria-controls="navbarNav" 
                    aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link text-white" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="#profil">Profil</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="#berita">Berita</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="#struktur">Struktur Organisasi</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="#kontak">Kontak</a></li>

                    @auth
                        <li class="nav-item"><a class="nav-link text-white" href="{{ url('/dashboard') }}">Dashboard</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link text-white" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="{{ route('register') }}">Register</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    {{-- CONTENT --}}
    <main class="flex-fill">

        {{-- HOME SECTION --}}
        <section id="home" class="py-5 text-center bg-light">
            <div class="container">
                <h1 class="fw-bold text-primary mb-3">Selamat Datang di HendikaApp 🎉</h1>
                <p class="lead text-secondary">Aplikasi Laravel 10 + Breeze + Bootstrap</p>
                <a href="{{ route('login') }}" class="btn btn-outline-primary mt-3 me-2">Login</a>
                <a href="{{ route('register') }}" class="btn btn-primary mt-3">Register</a>
            </div>
        </section>

        {{-- PROFIL --}}
        <section id="profil" class="py-5 bg-white border-top">
            <div class="container">
                <h2 class="fw-bold text-center mb-3">Profil</h2>
                <p class="text-muted text-center mx-auto" style="max-width: 700px;">
                    HendikaApp adalah aplikasi berbasis Laravel 10 dengan autentikasi Breeze 
                    dan tampilan modern Bootstrap 5. Dirancang agar mudah dikembangkan dan cepat digunakan.
                </p>
            </div>
        </section>

        {{-- BERITA --}}
        <section id="berita" class="py-5 bg-light border-top">
            <div class="container">
                <h2 class="fw-bold text-center mb-4">Berita Terbaru</h2>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <img src="https://via.placeholder.com/400x200" class="card-img-top" alt="berita1">
                            <div class="card-body">
                                <h5 class="card-title">Berita 1</h5>
                                <p class="card-text text-muted">Isi singkat berita pertama.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <img src="https://via.placeholder.com/400x200" class="card-img-top" alt="berita2">
                            <div class="card-body">
                                <h5 class="card-title">Berita 2</h5>
                                <p class="card-text text-muted">Isi singkat berita kedua.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <img src="https://via.placeholder.com/400x200" class="card-img-top" alt="berita3">
                            <div class="card-body">
                                <h5 class="card-title">Berita 3</h5>
                                <p class="card-text text-muted">Isi singkat berita ketiga.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- STRUKTUR ORGANISASI --}}
        <section id="struktur" class="py-5 bg-white border-top">
            <div class="container text-center">
                <h2 class="fw-bold mb-3">Struktur Organisasi</h2>
                <img src="https://via.placeholder.com/600x400" class="img-fluid rounded shadow-sm" alt="Struktur Organisasi">
                <p class="text-muted mt-3">Gambar struktur organisasi bisa diganti sesuai kebutuhan.</p>
            </div>
        </section>

        {{-- KONTAK --}}
        <section id="kontak" class="py-5 bg-light border-top">
            <div class="container text-center">
                <h2 class="fw-bold mb-3">Kontak Kami</h2>
                <p class="text-muted mb-4">Hubungi kami untuk informasi lebih lanjut.</p>
                <form class="mx-auto" style="max-width: 500px;">
                    <div class="mb-3">
                        <input type="text" class="form-control" placeholder="Nama Lengkap" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" class="form-control" placeholder="Alamat Email" required>
                    </div>
                    <div class="mb-3">
                        <textarea class="form-control" rows="3" placeholder="Pesan Anda" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Kirim Pesan</button>
                </form>
            </div>
        </section>
    </main>

    {{-- FOOTER --}}
    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} HendikaApp. Semua Hak Dilindungi.</p>
        </div>
    </footer>

</body>
</html>
