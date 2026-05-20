@extends('layouts.main')

@section('title', 'Detail Data Dosen')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm border-0">
        
        {{-- Header Card Gradasi Biru Premium --}}
        <div class="card-header text-white py-3 border-bottom-0 bg-primary" style="background: linear-gradient(135deg, #0d6efd, #0a58ca);">
            <h4 class="fw-bold mb-0">Detail Data Dosen</h4>
        </div>
        
        <div class="card-body p-4 bg-white">
            {{-- Input dikunci dengan 'disabled' agar tidak bisa diubah --}}
            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary">NIK</label>
                <input type="text" class="form-control bg-light fw-semibold" value="{{ $dosen->nik }}" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary">Nama Lengkap</label>
                <input type="text" class="form-control bg-light fw-semibold" value="{{ $dosen->nama }}" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary">Email</label>
                <input type="email" class="form-control bg-light fw-semibold" value="{{ $dosen->email }}" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary">Nomor Telpon</label>
                <input type="text" class="form-control bg-light fw-semibold" value="{{ $dosen->notelp }}" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary">Program Studi</label>
                <input type="text" class="form-control bg-light fw-semibold" value="{{ $dosen->prodi }}" disabled>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold text-secondary">Alamat</label>
                <textarea class="form-control bg-light fw-semibold" rows="3" disabled>{{ $dosen->alamat }}</textarea>
            </div>

            {{-- Tombol Kembali --}}
            <div class="d-flex gap-2">
                <a href="{{ route('dosen.index') }}" class="btn btn-secondary px-4 text-white shadow-sm fw-semibold">
                    Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection