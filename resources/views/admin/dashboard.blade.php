@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted">Total Anggota</h6>
                <h3 class="fw-bold text-primary mt-2">120</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted">Anggota Baru</h6>
                <h3 class="fw-bold text-success mt-2">8</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted">Total Pengumuman</h6>
                <h3 class="fw-bold text-warning mt-2">12</h3>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Aktivitas Terbaru</h5>
        <ul class="list-group list-group-flush">
            <li class="list-group-item">Admin menambah anggota baru</li>
            <li class="list-group-item">Galeri baru diunggah</li>
            <li class="list-group-item">Menu navigasi diperbarui</li>
        </ul>
    </div>
</div>
@endsection
