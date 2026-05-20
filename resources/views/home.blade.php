@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')
<div class="container py-4">

    {{-- Welcome Header Section --}}
    <div class="row align-items-center mb-5">
        <div class="col-lg-7">
            <span class="badge bg-light text-primary border px-3 py-2 rounded-pill fw-semibold mb-3">Selamat Datang di SIAKAD</span>
            <h1 class="display-5 fw-extrabold text-dark tracking-tight">
                Sistem Informasi <span class="text-primary">Akademik</span>
            </h1>
            <p class="text-muted fs-5 mt-2">
                Platform modern untuk efisiensi pengelolaan data mahasiswa dan dosen Jurusan Teknologi Informasi secara real-time.
            </p>
            <div class="d-flex gap-3 mt-4">
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-primary btn-lg px-4 shadow-sm rounded-3 fs-6">
                    <i class="bi bi-grid-3x3-gap-fill me-2"></i> Lihat Data Mahasiswa
                </a>
                <a href="{{ route('mahasiswa.create') }}" class="btn btn-outline-secondary btn-lg px-4 rounded-3 fs-6">
                    <i class="bi bi-person-plus-fill me-2"></i> Tambah Baru
                </a>
            </div>
        </div>
        <div class="col-lg-5 d-none d-lg-block text-center">
            {{-- Menggunakan SVG Vector Modern bawaan browser biar enteng dan minimalis --}}
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 500" width="320" class="img-fluid drop-shadow">
                <defs>
                    <linearGradient id="grad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#4e73df;stop-opacity:1" />
                        <stop offset="100%" style="stop-color:#224abe;stop-opacity:1" />
                    </linearGradient>
                </defs>
                <circle cx="250" cy="250" r="200" fill="url(#grad)" opacity="0.05" />
                <rect x="120" y="140" width="260" height="220" rx="20" fill="url(#grad)" />
                <rect x="150" y="180" width="200" height="15" rx="5" fill="#ffffff" opacity="0.9" />
                <rect x="150" y="210" width="140" height="15" rx="5" fill="#ffffff" opacity="0.7" />
                <circle cx="170" cy="270" r="20" fill="#ffffff" opacity="0.8" />
                <circle cx="230" cy="270" r="20" fill="#ffffff" opacity="0.8" />
                <circle cx="290" cy="270" r="20" fill="#ffffff" opacity="0.8" />
                <path d="M 120 330 L 380 330 L 350 360 L 150 360 Z" fill="#1a3ab2" />
            </svg>
        </div>
    </div>

    {{-- Grid Statistik ala Dashboard Kontemporer --}}
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-2 bg-white">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="p-3 bg-primary bg-opacity-10 rounded-4 text-primary">
                        <span class="fs-2">🎓</span>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 fw-medium text-uppercase tracking-wider small">Database</h6>
                        <h4 class="fw-bold text-dark mb-0">Total Mahasiswa</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-2 bg-white">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="p-3 bg-success bg-opacity-10 rounded-4 text-success">
                        <span class="fs-2">📂</span>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 fw-medium text-uppercase tracking-wider small">Kurikulum</h6>
                        <h4 class="fw-bold text-dark mb-0">Program Studi</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-2 bg-white">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="p-3 bg-warning bg-opacity-10 rounded-4 text-warning">
                        <span class="fs-2">⚙️</span>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 fw-medium text-uppercase tracking-wider small">Engine</h6>
                        <h4 class="fw-bold text-dark mb-0">Laravel Framework</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Info Section Terintegrasi: Warna disesuaikan menjadi Slate Dark (#1e293b) --}}
    <div class="card border-0 shadow-sm rounded-4 text-white p-4 position-relative overflow-hidden" style="background-color: #1e293b;">
        <div class="position-absolute top-0 end-0 p-3 opacity-10 pointer-events-none">
            <span style="font-size: 150px; line-height: 1;">📝</span>
        </div>
        <div class="card-body position-relative z-1" style="max-width: 600px;">
            <h4 class="fw-bold text-white mb-3">Mengenai Arsitektur Sistem</h4>
            <p class="text-white-50 lh-lg mb-0">
                Aplikasi ini menerapkan arsitektur standar industri **MVC (Model-View-Controller)**. Seluruh komponen data esensial mahasiswa seperti identitas pokok, riwayat program studi, serta validasi data terintegrasi penuh ke dalam sistem manajemen database terpusat.
            </p>
        </div>
    </div>

</div>

<style>
    /* Styling tambahan biar keliatan premium & beda dari yang lain */
    .fw-extrabold { font-weight: 800; }
    .tracking-tight { letter-spacing: -0.025em; }
    .tracking-wider { letter-spacing: 0.05em; }
    .drop-shadow { filter: drop-shadow(0 10px 15px rgba(0,0,0,0.05)); }
</style>
@endsection