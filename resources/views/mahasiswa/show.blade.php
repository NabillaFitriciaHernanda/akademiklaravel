@extends('layouts.main')

@section('title', 'Detail Data Mahasiswa')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm border-0">
        
        {{-- Header Card Biru Cerah --}}
        <div class="card-header text-white py-3 border-bottom-0 bg-primary">
            <h4 class="fw-bold mb-0">Detail Data Mahasiswa</h4>
        </div>
        
        <div class="card-body p-4 bg-white">
            
            {{-- 1. Input NIM --}}
            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary">NIM</label>
                <input type="text" class="form-control bg-light fw-semibold" value="{{ $mahasiswa->nim }}" disabled>
            </div>

            {{-- 2. Input Nama Lengkap --}}
            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary">Nama Lengkap</label>
                <input type="text" class="form-control bg-light fw-semibold" value="{{ $mahasiswa->nama_lengkap }}" disabled>
            </div>

            {{-- 3. Input Tempat Lahir --}}
            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary">Tempat Lahir</label>
                <input type="text" class="form-control bg-light fw-semibold" value="{{ $mahasiswa->tempat_lahir }}" disabled>
            </div>

            {{-- 4. Input Tanggal Lahir (Dropdown Terkunci Otomatis) --}}
            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary">Tanggal Lahir</label>
                <div class="row">
                    @php
                        // Memecah data string tanggal 'YYYY-MM-DD' dari database
                        $datePart = explode('-', $mahasiswa->tgl_lahir);
                        $tahun = isset($datePart[0]) ? (int)$datePart[0] : '';
                        $bulan = isset($datePart[1]) ? (int)$datePart[1] : '';
                        $tanggal = isset($datePart[2]) ? (int)$datePart[2] : '';
                        
                        $daftarBulan = [
                            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                        ];
                    @endphp

                    {{-- Dropdown Tanggal --}}
                    <div class="col-md-4 mb-2">
                        <select class="form-select bg-light fw-semibold" disabled>
                            @for ($i = 1; $i <= 31; $i++)
                                <option value="{{ $i }}" {{ $tanggal == $i ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>
                    </div>

                    {{-- Dropdown Bulan --}}
                    <div class="col-md-4 mb-2">
                        <select class="form-select bg-light fw-semibold" disabled>
                            @foreach ($daftarBulan as $key => $value)
                                <option value="{{ $key }}" {{ $bulan == $key ? 'selected' : '' }}>{{ $value }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Dropdown Tahun --}}
                    <div class="col-md-4 mb-2">
                        <select class="form-select bg-light fw-semibold" disabled>
                            @for ($i = date('Y'); $i >= 1900; $i--)
                                <option value="{{ $i }}" {{ $tahun == $i ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
            </div>

            {{-- 5. Input Email --}}
            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary">Email</label>
                <input type="email" class="form-control bg-light fw-semibold" value="{{ $mahasiswa->email }}" disabled>
            </div>

            {{-- 6. Input Program Studi --}}
            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary">Program Studi</label>
                <select class="form-select bg-light fw-semibold" disabled>
                    <option value="TRPL" {{ $mahasiswa->prodi == 'TRPL' ? 'selected' : '' }}>TRPL</option>
                    <option value="MI" {{ $mahasiswa->prodi == 'MI' ? 'selected' : '' }}>MI</option>
                    <option value="TK" {{ $mahasiswa->prodi == 'TK' ? 'selected' : '' }}>TK</option>
                    <option value="TEKKOM" {{ $mahasiswa->prodi == 'TEKKOM' ? 'selected' : '' }}>TEKKOM</option>
                </select>
            </div>

            {{-- 7. Input Alamat --}}
            <div class="mb-4">
                <label class="form-label fw-semibold text-secondary">Alamat</label>
                <textarea class="form-control bg-light fw-semibold" rows="3" disabled>{{ $mahasiswa->alamat }}</textarea>
            </div>

            {{-- Baris Tombol Kembali --}}
            <div class="d-flex gap-2">
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary px-4 text-white shadow-sm fw-semibold">
                    Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection