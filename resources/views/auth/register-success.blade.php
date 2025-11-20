<x-app-layout>
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="card shadow-lg p-5 text-center" style="max-width: 600px;">
            
            <div class="mb-4">
                <span class="badge bg-success text-white p-3" style="font-size: 22px;">
                    ✔ Registrasi Berhasil
                </span>
            </div>

            <h2 class="fw-bold mb-3">Terima kasih telah mendaftar!</h2>

            <p class="text-muted mb-4" style="font-size: 17px;">
                Pendaftaran Anda telah diterima.  
                <br>
                <strong>Silakan menghubungi admin untuk mengaktifkan akun</strong>  
                sebelum Anda dapat login ke aplikasi.
            </p>

            <a href="{{ url('/') }}" class="btn btn-primary px-4 py-2 fw-semibold">
                Kembali ke Halaman Utama
            </a>
        </div>
    </div>
</x-app-layout>
