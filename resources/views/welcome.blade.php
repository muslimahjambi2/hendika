<x-app-layout>
        {{-- HOME SECTION --}}
        <section id="home" class="d-flex align-items-center justify-content-center text-center text-white position-relative"
         style="height: 70vh; overflow: hidden;">

    <!-- Background Slideshow -->
    <div id="home-bg" class="position-absolute top-0 start-0 w-100 h-100 bg-dark"
         style="background-size: cover; background-position: center; transition: background-image 1s ease-in-out;">
    </div>

    <!-- Overlay hitam transparan agar teks tetap terbaca -->
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0, 0, 0, 0.5);"></div>

    <!-- Konten di tengah -->
    <div class="container position-relative z-3">
        <h1 class="fw-bold text-white mb-3">Asosiasi Tenaga Administrasi Sekolah (ATAS) Indonesia 🎉</h1>
        <p class="lead text-light mb-4">Temukan informasi & berita terkait Asosiasi Tenaga Administrasi Sekolah Indonesia atau jelajahi lebih banyak informasi disini.

</p>
    </div>

    <!-- Script Ganti Background -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const bg = document.getElementById("home-bg");
            const images = [
                "{{ asset('images/1.png') }}?auto=format&fit=crop&w=1600&q=80",
                "{{ asset('images/2.png') }}?auto=format&fit=crop&w=1600&q=80",
				"{{ asset('images/3.png') }}?auto=format&fit=crop&w=1600&q=80",
                "{{ asset('images/4.png') }}?auto=format&fit=crop&w=1600&q=80"
            ];

            let current = 0;
            bg.style.backgroundImage = `url(${images[current]})`;

            setInterval(() => {
                current = (current + 1) % images.length;
                bg.style.backgroundImage = `url(${images[current]})`;
            }, 5000); // Ganti setiap 5 detik
        });
    </script>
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
</x-app-layout>