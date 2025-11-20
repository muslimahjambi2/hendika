@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm p-4">

        <!-- Header Tengah -->
        <div class="text-center mb-4">
            <h2 class="fw-bold mb-0">Data Anggota</h2>
        </div>

        <!-- Filter & Export -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            
            <!-- Filter Status (kiri) -->
            <div>
                <label class="fw-semibold">Status:</label>
                <select id="filter_status" class="form-control d-inline-block" style="width:200px;">
                    <option value="">Semua</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Tidak Aktif">Tidak Aktif</option>
                </select>
            </div>

            <!-- Tombol Export (kanan) -->
            <button id="btn-export" class="btn btn-primary btn-sm">
                📤 Export Excel
            </button>
        </div>

        <script>
            document.getElementById('btn-export').addEventListener('click', function () {
                window.location.href = "{{ route('anggota.export') }}";
            });
        </script>
        <table class="table table-bordered table-striped" id="anggota-table" style="width: 100%">
          <thead class="table-dark">
            <tr>
              <th>
                <input type="checkbox" id="select-all">
              </th>
              <th>No</th>
              <th>Nama</th>
              <th>Email</th>
              <th>Masa Aktif</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
         </thead>
        </table>
    </div>
	  <button id="bulk-activate" class="btn btn-success btn-sm mt-3">Aktifkan Terpilih</button>
      <button id="bulk-deactivate" class="btn btn-warning btn-sm mt-3">Nonaktifkan Terpilih</button>

</div>

<div class="modal fade" id="modalDetail">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Detail Anggota</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <div class="row">

          <!-- KOLOM TABEL KIRI -->
          <div class="col-md-9">

            <table class="table table-bordered w-100">

              <!-- DATA USER -->
              <tr class="table-secondary"><th colspan="2">Data User</th></tr>
			  <tr><th>No KTA</th><td id="d_no_kta"></td></tr>
              <tr><th>Nama</th><td id="d_nama"></td></tr>
              <tr><th>Email</th><td id="d_email"></td></tr>

              <!-- DATA PRIBADI -->
              <tr class="table-secondary"><th colspan="2">Data Pribadi</th></tr>
              <tr><th>Tempat Lahir</th><td id="d_tempat_lahir"></td></tr>
              <tr><th>Tanggal Lahir</th><td id="d_tanggal_lahir"></td></tr>
              <tr><th>Jenis Kelamin</th><td id="d_jenis_kelamin"></td></tr>
              <tr><th>Agama</th><td id="d_agama"></td></tr>
              <tr><th>NIK</th><td id="d_nik"></td></tr>

              <!-- ALAMAT RUMAH -->
              <tr class="table-secondary"><th colspan="2">Alamat Rumah</th></tr>
              <tr><th>Alamat</th><td id="d_alamat_rumah"></td></tr>
              <tr><th>Kelurahan</th><td id="d_kelurahan"></td></tr>
              <tr><th>Kecamatan</th><td id="d_kecamatan"></td></tr>
              <tr><th>Kabupaten</th><td id="d_kabupaten"></td></tr>
              <tr><th>Provinsi</th><td id="d_provinsi"></td></tr>

              <!-- PEKERJAAN -->
              <tr class="table-secondary"><th colspan="2">Pekerjaan</th></tr>
              <tr><th>Pekerjaan</th><td id="d_pekerjaan"></td></tr>
              <tr><th>Jabatan</th><td id="d_jabatan"></td></tr>
              <tr><th>Pangkat / Gol</th><td id="d_pangkat"></td></tr>
              <tr><th>TMT Awal Tata Usaha</th><td id="d_tmt"></td></tr>

              <!-- SK -->
              <tr>
                <th>SK Jabatan Terakhir</th>
                <td>
                  <a id="d_sk" href="#" target="_blank" class="btn btn-outline-primary btn-sm">
                    📄 Lihat File SK
                  </a>
                </td>
              </tr>

              <!-- UNIT KERJA -->
              <tr class="table-secondary"><th colspan="2">Unit Kerja</th></tr>
              <tr><th>Unit Kerja</th><td id="d_unit_kerja"></td></tr>
              <tr><th>Instansi</th><td id="d_instansi"></td></tr>
              <tr><th>Alamat Unit</th><td id="d_alamat_unit"></td></tr>
              <tr><th>Kelurahan</th><td id="d_kelurahan_unit"></td></tr>
              <tr><th>Kecamatan</th><td id="d_kecamatan_unit"></td></tr>
              <tr><th>Kabupaten</th><td id="d_kabupaten_unit"></td></tr>
              <tr><th>Provinsi</th><td id="d_provinsi_unit"></td></tr>

            </table>

          </div>

          <!-- KOLOM FOTO KANAN -->
          <div class="col-md-3">
            <div class="card shadow-sm border">
              <div class="card-header text-center fw-bold">Foto Anggota</div>
              <div class="card-body text-center">
                <img id="d_foto"
                     class="img-fluid rounded shadow-sm"
                     style="display:none; cursor:pointer; max-height:260px;"
                     data-bs-toggle="modal"
                     data-bs-target="#modalZoomFoto">
              </div>
            </div>
          </div>

        </div>

      </div>

    </div>
  </div>
</div>

<!-- MODAL ZOOM FOTO -->
<div class="modal fade" id="modalZoomFoto">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content bg-dark text-center">
      <img id="zoomFotoImg" class="img-fluid rounded">
    </div>
  </div>
</div>

{{-- DataTables --}}
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/dataTables.bootstrap5.min.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap5.min.js"></script>
<script src="{{ asset('js/anggota.js') }}"></script


@endsection