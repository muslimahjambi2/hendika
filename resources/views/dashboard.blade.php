<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Anggota
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="container">

            <div class="row justify-content-center">
                <div class="col-md-8">

                    <div class="card shadow-sm p-4">

                        {{-- FOTO ANGGOTA --}}
                        <div class="text-center mb-4">
                            @if ($anggota->foto_anggota)
                                <img src="{{ $anggota->foto_anggota 
                                    ? asset('storage/' . $anggota->foto_anggota) 
                                    : asset('images/no-photo.png') }}"
                                    class="border border-secondary shadow-sm"
									style="width: 120px; height: 160px; object-fit: cover; border-radius: 6px;">

                            @else
                                <img src="{{ asset('default-user.png') }}"
                                     class="rounded-circle shadow"
                                     width="100" height="100" alt="Default Foto">
                            @endif
                        </div>

                        {{-- TOMBOL LIHAT FILE SK --}}
                        <div class="text-center mb-4">
                            @if ($anggota->sk_jabatan_terakhir)
                                <a href="{{ asset('storage/' . $anggota->sk_jabatan_terakhir) }}"
                                   target="_blank"
                                   class="btn btn-info btn-sm">
                                    📄 Lihat File SK Jabatan Terakhir
                                </a>
                            @else
                                <span class="badge bg-secondary">Tidak ada file SK</span>
                            @endif
                        </div>

                        {{-- TABEL DATA ANGGOTA --}}
                        <h4 class="fw-bold mb-3 text-center">Data Anggota</h4>

                        <table class="table table-bordered table-striped">
                            <tbody>
                            <tr><th>No KTA</th><td>{{ $anggota->no_kta }}</td></tr>
                            <tr><th>Nama</th><td>{{ $anggota->user->name }}</td></tr>
                            <tr><th>Email</th><td>{{ $anggota->user->email }}</td></tr>

                            {{-- DATA PRIBADI --}}
                            <tr><th>Tempat Lahir</th><td>{{ $anggota->tempat_lahir }}</td></tr>
                            <tr><th>Tanggal Lahir</th><td>{{ $anggota->tanggal_lahir }}</td></tr>
                            <tr><th>Jenis Kelamin</th><td>{{ $anggota->jenis_kelamin }}</td></tr>
                            <tr><th>Agama</th><td>{{ $anggota->agama }}</td></tr>
                            <tr><th>NIK</th><td>{{ $anggota->nik }}</td></tr>

                            {{-- ALAMAT --}}
                            <tr><th>Alamat Rumah</th><td>{{ $anggota->alamat_rumah }}</td></tr>
                            <tr><th>Kelurahan</th><td>{{ $anggota->kelurahan }}</td></tr>
                            <tr><th>Kecamatan</th><td>{{ $anggota->kecamatan }}</td></tr>
                            <tr><th>Kabupaten</th><td>{{ $anggota->kabupaten }}</td></tr>
                            <tr><th>Provinsi</th><td>{{ $anggota->provinsi }}</td></tr>

                            {{-- PEKERJAAN --}}
                            <tr><th>Pekerjaan</th><td>{{ $anggota->pekerjaan ?: $anggota->pekerjaan_lainnya ?: '-' }}</td></tr>
                            <tr><th>jabatan</th><td>{{ $anggota->jabatan ?: $anggota->jabatan_lainnya ?: '-' }}</td></tr>
                            <tr><th>Pangkat / Gol</th><td>{{ $anggota->pangkat_gol_grade }}</td></tr>
                            <tr><th>TMT Awal TU</th><td>{{ $anggota->tmt_awal_tata_usaha }}</td></tr>

                            {{-- UNIT KERJA --}}
                            <tr><th>Unit Kerja</th><td>{{ $anggota->unit_kerja }}</td></tr>
                            <tr><th>Instansi</th><td>{{ $anggota->instansi }}</td></tr>
                            <tr><th>Alamat Unit</th><td>{{ $anggota->alamat_unit_kerja }}</td></tr>
                            <tr><th>Kelurahan Unit</th><td>{{ $anggota->kelurahan_unit }}</td></tr>
                            <tr><th>Kecamatan Unit</th><td>{{ $anggota->kecamatan_unit }}</td></tr>
                            <tr><th>Kabupaten Unit</th><td>{{ $anggota->kabupaten_unit }}</td></tr>
                            <tr><th>Provinsi Unit</th><td>{{ $anggota->provinsi_unit }}</td></tr>
                            </tbody>
                        </table>

                        {{-- TOMBOL CETAK --}}
                        <div class="text-center mt-4">
                           <a href="{{ route('anggota.cetak', $anggota->id) }}" target="_blank"
                               class="btn btn-success">
                                🖨️ Cetak Kartu Anggota
                            </a>
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
