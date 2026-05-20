@extends('layouts.main')

@section('title', 'Edit Data Dosen')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm border-0">
        
        {{-- Header Card: Warna Biru Cerah & Teks Rata Kiri sesuai Edit Mahasiswa --}}
        <div class="card-header text-white py-3 border-bottom-0 bg-primary">
            <h4 class="fw-bold mb-0">Edit Data Dosen</h4>
        </div>
        
        <div class="card-body p-4">
            {{-- Form Action mengarah ke dosen.update --}}
            <form action="{{ route('dosen.update', $dosen->id) }}" method="POST">
                @csrf
                @method('PUT')

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- 1. Input NIK --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">NIK</label>
                    <input type="text" name="nik" class="form-control @error('nik') is-invalid @enderror" 
                           value="{{ old('nik', $dosen->nik) }}" placeholder="Masukkan NIK" required>
                </div>

                {{-- 2. Input Nama --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" 
                           value="{{ old('nama', $dosen->nama) }}" placeholder="Masukkan Nama Lengkap" required>
                </div>

                {{-- 3. Input Email --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                           value="{{ old('email', $dosen->email) }}" placeholder="Masukkan Email" required>
                </div>

                {{-- 4. Input Nomor Telpon --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nomor Telpon</label>
                    <input type="text" name="notelp" class="form-control @error('notelp') is-invalid @enderror" 
                           value="{{ old('notelp', $dosen->notelp) }}" placeholder="Masukkan Nomor Telpon" required>
                </div>

                {{-- Prodi --}}
                <div class="mb-3">
                    <label class="form-label">Program Studi</label>

                    <select name="prodi" class="form-select">
    <option value="">-- Pilih Prodi --</option>
    <option value="TRPL" {{ old('prodi', $dosen->prodi) == 'TRPL' ? 'selected' : '' }}>TRPL</option>
    <option value="MI" {{ old('prodi', $dosen->prodi) == 'MI' ? 'selected' : '' }}>MI</option>
    <option value="TK" {{ old('prodi', $dosen->prodi) == 'TK' ? 'selected' : '' }}>TK</option>
    <option value="TEKKOM" {{ old('prodi', $dosen->prodi) == 'TEKKOM' ? 'selected' : '' }}>TEKKOM</option>
</select>
                </div>

                {{-- 6. Input Alamat --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Alamat</label>
                    <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" 
                              rows="3" placeholder="Masukkan Alamat" required>{{ old('alamat', $dosen->alamat) }}</textarea>
                </div>

                {{-- Baris Tombol: Rata Kiri sesuai dengan Edit Mahasiswa kamu --}}
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4 shadow-sm">
                        Perbarui Data
                    </button>
                    <a href="{{ route('dosen.index') }}" class="btn btn-secondary px-4 text-white">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection