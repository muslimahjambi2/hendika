<x-app-layout>
<div class="container py-5">
    <h2 class="mb-4 fw-bold">Edit Profil Anggota</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('anggota.update') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Tempat Lahir</label>
            <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $anggota->tempat_lahir) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $anggota->tanggal_lahir) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat Rumah</label>
            <textarea name="alamat_rumah" class="form-control" rows="3" required>{{ old('alamat_rumah', $anggota->alamat_rumah) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Unit Kerja</label>
            <input type="text" name="unit_kerja" value="{{ old('unit_kerja', $anggota->unit_kerja) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Instansi</label>
            <input type="text" name="instansi" value="{{ old('instansi', $anggota->instansi) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Ganti Foto (optional)</label>
            <input type="file" name="foto_anggota" class="form-control" accept="image/*">
            @if($anggota->foto_anggota)
                <img src="{{ asset('storage/'.$anggota->foto_anggota) }}" width="120" class="mt-2 rounded">
            @endif
        </div>

        <div class="mb-3">
            <label class="form-label">Ganti SK Jabatan (PDF optional)</label>
            <input type="file" name="sk_jabatan_terakhir" class="form-control" accept="application/pdf">
        </div>

        <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
    </form>
</div>
</x-app-layout>
