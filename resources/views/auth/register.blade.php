<x-app-layout>
<div class="container py-4">
  <div class="container-fluid py-5 bg-light">
    <div class="container bg-white p-5 shadow-lg rounded-4">
      <h2 class="text-center mb-4 fw-bold">Formulir Registrasi Anggota</h2>

      <form id="registerForm" method="POST" action="{{ route('anggota.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">

          {{-- === KOLOM KIRI === --}}
          <div class="col-lg-8">

            {{-- === DATA PRIBADI === --}}
            <h4 class="fw-semibold mb-3 border-bottom pb-2">Data Pribadi</h4>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">NIK</label>
                <input type="text" name="nik" maxlength="20" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-select" required>
                  <option value="">Pilih</option>
                  <option>Laki-laki</option>
                  <option>Perempuan</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Agama</label>
                <select name="agama" class="form-select" required>
                  <option value="">Pilih</option>
                  <option>Islam</option>
                  <option>Kristen Protestan</option>
                  <option>Katolik</option>
                  <option>Hindu</option>
                  <option>Buddha</option>
                  <option>Konghucu</option>
                  <option>Kepercayaan terhadap Tuhan YME</option>
                </select>
              </div>
            </div>

            {{-- === ALAMAT TEMPAT TINGGAL === --}}
            <h4 class="fw-semibold mt-5 mb-3 border-bottom pb-2">Alamat Tempat Tinggal</h4>
            <div class="row g-3">
              <div class="col-12">
                <textarea name="alamat_rumah" class="form-control" rows="3" placeholder="Alamat lengkap" required></textarea>
              </div>
              <div class="col-md-6">
                <label class="form-label">Provinsi</label>
                <select id="provinsi" class="form-select" required></select>
				<input type="hidden" id="provinsi_text" name="provinsi">
              </div>
              <div class="col-md-6">
                <label class="form-label">Kabupaten</label>
                <select id="kabupaten" class="form-select" required></select>
				<input type="hidden" id="kabupaten_text" name="kabupaten">
              </div>
              <div class="col-md-6">
                <label class="form-label">Kecamatan</label>
                <select id="kecamatan" class="form-select" required></select>
				<input type="hidden" id="kecamatan_text" name="kecamatan">
              </div>
              <div class="col-md-6">
                <label class="form-label">Kelurahan</label>
                <select id="kelurahan" class="form-select" required></select>
				<input type="hidden" id="kelurahan_text" name="kelurahan">
              </div>
            </div>

            {{-- === DATA PEKERJAAN === --}}
            <h4 class="fw-semibold mt-5 mb-3 border-bottom pb-2">Data Pekerjaan & Unit Kerja</h4>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Pekerjaan</label>
                <select id="pekerjaan" name="pekerjaan" class="form-select" required>
                  <option value="">Pilih Pekerjaan</option>
                  <option value="PNS">PNS</option>
                  <option value="PPPK">PPPK</option>
                  <option value="PPPK Paruh Waktu">PPPK Paruh Waktu</option>
                  <option value="Lainnya">Lainnya...</option>
                </select>
                <input type="text" id="pekerjaan_lainnya" name="pekerjaan_lainnya" class="form-control mt-2 d-none" placeholder="Tulis pekerjaan lainnya">
              </div>
              <div class="col-md-6">
                <label class="form-label">Jabatan</label>
                <select id="jabatan" name="jabatan" class="form-select" required>
                  <option value="">Pilih Jabatan</option>
                  <option>Kasubbag Tata Usaha / Kepala Tata Usaha</option>
                  <option>Penata Layanan Operasional</option>
                  <option>Pengelola Layanan Operasional</option>
                  <option>Staf Administrasi</option>
                  <option>Operator Layanan Operasional</option>
                  <option>Layanan Khusus</option>
                  <option value="Lainnya">Lainnya...</option>
                </select>
                <input type="text" id="jabatan_lainnya" name="jabatan_lainnya" class="form-control mt-2 d-none" placeholder="Tulis jabatan lainnya">
              </div>
              <div class="col-md-6">
                <label class="form-label">Pangkat / Gol / Grade</label>
                <input type="text" name="pangkat" class="form-control" placeholder="Contoh: III/b" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">TMT Awal di Tata Usaha</label>
                <input type="date" name="tmt_tu" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Unit Kerja</label>
                <input type="text" name="unit_kerja" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Instansi</label>
                <input type="text" name="instansi" class="form-control" required>
              </div>
              <div class="col-12">
                <textarea name="alamat_unit_kerja" class="form-control" rows="3" placeholder="Alamat unit kerja" required></textarea>
              </div>
              <div class="col-md-6">
                <label class="form-label">Provinsi</label>
                <select id="provinsi_unit" class="form-select" required></select>
				<input type="hidden" id="provinsi_unit_text" name="provinsi_unit">
              </div>
              <div class="col-md-6">
                <label class="form-label">Kabupaten</label>
                <select id="kabupaten_unit" class="form-select" required></select>
				<input type="hidden" id="kabupaten_unit_text" name="kabupaten_unit">
              </div>
              <div class="col-md-6">
                <label class="form-label">Kecamatan</label>
                <select id="kecamatan_unit" class="form-select" required></select>
				<input type="hidden" id="kecamatan_unit_text" name="kecamatan_unit">

              </div>
              <div class="col-md-6">
                <label class="form-label">Kelurahan</label>
                <select id="kelurahan_unit" class="form-select" required></select>
				<input type="hidden" id="kelurahan_unit_text" name="kelurahan_unit">

              </div>
            </div>

            {{-- === AKSES LOGIN === --}}
            <h4 class="fw-semibold mt-5 mb-3 border-bottom pb-2">Akses Login</h4>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" required
                       pattern="^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$"
                       title="Minimal 8 karakter, kombinasi huruf dan angka">
              </div>
              <div class="col-md-6">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" required>
              </div>
            </div>

            {{-- === CAPTCHA === --}}
            <div class="mt-4">
              <label class="form-label fw-semibold">Captcha: 
                <span id="captchaValue" class="fw-bold text-danger"></span>
              </label>
              <input id="captchaInput" type="text" class="form-control w-25" placeholder="Jawaban" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 mt-4 py-2 fw-semibold">Daftar Sekarang</button>
          </div>

          {{-- === KOLOM KANAN FOTO === --}}
          <div class="col-lg-4">
            <div class="card p-3 border-0 shadow-sm">
              <div class="text-center mb-3">
                <div class="border rounded-3 bg-light mx-auto" style="width: 240px; height: 320px; overflow: hidden;">
                  <img id="preview_foto" class="img-fluid h-100 w-100 object-fit-cover d-none">
                  <div id="placeholder_text" class="text-muted mt-5">Preview Foto Anggota</div>
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label">Upload Foto (max 1MB)</label>
<input type="file" id="foto_anggota" class="form-control" accept="image/*" required>

<input type="hidden" id="foto_anggota_cropped" name="foto_anggota">

			  </div>

              <div>
                <label class="form-label">Upload SK Jabatan (PDF max 1MB)</label>
                <input type="file" id="sk_jabatan_terakhir" name="sk_jabatan_terakhir" class="form-control" accept="application/pdf" required>
              </div>
            </div>
          </div>

        </div>
      </form>
<script>
document.getElementById('provinsi').addEventListener('change', function () {
    let text = this.options[this.selectedIndex].text; 
    document.getElementById('provinsi_text').value = text;
});
document.getElementById('kabupaten').addEventListener('change', function () {
    let text = this.options[this.selectedIndex].text; 
    document.getElementById('kabupaten_text').value = text;
});
document.getElementById('kecamatan').addEventListener('change', function () {
    let text = this.options[this.selectedIndex].text; 
    document.getElementById('kecamatan_text').value = text;
});
document.getElementById('kelurahan').addEventListener('change', function () {
    let text = this.options[this.selectedIndex].text; 
    document.getElementById('kelurahan_text').value = text;
});

document.getElementById('provinsi_unit').addEventListener('change', function () {
    let text = this.options[this.selectedIndex].text; 
    document.getElementById('provinsi_unit_text').value = text;
});
document.getElementById('kabupaten_unit').addEventListener('change', function () {
    let text = this.options[this.selectedIndex].text; 
    document.getElementById('kabupaten_unit_text').value = text;
});
document.getElementById('kecamatan_unit').addEventListener('change', function () {
    let text = this.options[this.selectedIndex].text; 
    document.getElementById('kecamatan_unit_text').value = text;
});
document.getElementById('kelurahan_unit').addEventListener('change', function () {
    let text = this.options[this.selectedIndex].text; 
    document.getElementById('kelurahan_unit_text').value = text;
});
</script>

      {{-- === Include JS === --}}
      <script src="{{ asset('js/register.js') }}"></script>
    </div>
  </div>
</div>

<!-- === MODAL CROPPER === -->
<div class="modal fade" id="cropModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Crop Foto 3x4</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <img id="crop_image" style="max-width:100%;">
      </div>
      <div class="modal-footer">
        <button type="button" id="cropButton" class="btn btn-primary">Crop</button>
      </div>
    </div>
  </div>
</div>

<script>
let cropper;
let croppedBlob = null;

// === HANDLE UPLOAD FOTO ===
document.getElementById("foto_anggota").addEventListener("change", function (e) {
    const file = e.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function (e) {
        document.getElementById("crop_image").src = e.target.result;

        const modal = new bootstrap.Modal(document.getElementById("cropModal"));
        modal.show();

        document.getElementById("cropModal").addEventListener("shown.bs.modal", function () {
            if (cropper) cropper.destroy();

            cropper = new Cropper(document.getElementById("crop_image"), {
                aspectRatio: 3 / 4,
                viewMode: 1,
                zoomable: true,
                movable: true,
                scalable: false
            });
        }, { once: true });
    };

    reader.readAsDataURL(file);
});

// === TOMBOL CROP ===
document.getElementById("cropButton").addEventListener("click", function () {

    const canvas = cropper.getCroppedCanvas({
        width: 480,
        height: 640
    });

    canvas.toBlob(function (blob) {
        croppedBlob = blob;

        // Preview hasil crop
        const previewURL = URL.createObjectURL(blob);
        const preview = document.getElementById("preview_foto");
        preview.src = previewURL;
        preview.classList.remove("d-none");
        document.getElementById("placeholder_text").classList.add("d-none");

        const modal = bootstrap.Modal.getInstance(document.getElementById("cropModal"));
        modal.hide();
    }, "image/jpeg", 0.9);
});

// === FORM SUBMIT ===
document.getElementById("registerForm").addEventListener("submit", function (e) {
    e.preventDefault(); // Mencegah submit biasa

    const formData = new FormData(this);

    if (croppedBlob) {
        formData.delete("foto_anggota"); // hapus file asli
        formData.append("foto_anggota", croppedBlob, "foto-anggota.jpg");
    }

    fetch(this.action, {
        method: "POST",
        body: formData
    })
    .then(res => {
        if (res.redirected) location.href = res.url;
        else return res.text();
    })
    .then(console.log)
    .catch(console.error);
});
</script>

</script>

<!-- Bootstrap JS (wajib untuk modal) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- CropperJS (wajib) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>


</x-app-layout>
