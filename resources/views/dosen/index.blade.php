@extends('layouts.main')

@section('title', 'Daftar Dosen')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar Dosen Jurusan TI</h2>

        <a href="{{ route('dosen.create') }}" class="btn btn-success">
            + Tambah Dosen
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0 overflow-hidden" style="border-radius: 0.375rem;">

            @if (session('success'))
                <div class="p-3 pb-0">
                    <div class="alert alert-success mb-0">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            <div class="table-responsive">
                {{-- Tabel Modern dengan Bayangan --}}
                <table class="table table-hover table-bordered align-middle mb-0 bg-white">
                    
                    {{-- HEADER DIPAKSA WARNA GRADASI BIRU CERAH --}}
                    <thead class="text-center align-middle" style="background: linear-gradient(135deg, #0d6efd, #0a58ca); border-bottom: none;">
                        <tr>
                            <th style="width: 60px; background: rgba(0,0,0,0.05); color: #ffffff !important; py: 3; font-weight: 600;">No</th>
                            <th style="color: #ffffff !important; font-weight: 600;">NIK</th>
                            <th style="color: #ffffff !important; font-weight: 600;">Nama</th>
                            <th style="color: #ffffff !important; font-weight: 600;">Email</th>
                            <th style="color: #ffffff !important; font-weight: 600;">Nomor Telpon</th>
                            <th style="color: #ffffff !important; font-weight: 600;">Prodi</th>
                            <th style="color: #ffffff !important; font-weight: 600;">Alamat</th>
                            <th style="width: 180px; background: rgba(0,0,0,0.05); color: #ffffff !important; font-weight: 600;">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($dosen as $item)
                            {{-- Baris belang-belang abu-abu tipis otomatis --}}
                            <tr class="{{ $loop->iteration % 2 == 0 ? 'table-light' : '' }}">
                                <td class="text-center fw-bold text-secondary" style="background-color: #f8f9fa;">
                                    {{ $loop->iteration + ($dosen->currentPage() - 1) * $dosen->perPage() }}
                                </td>
                                <td class="text-center fw-semibold text-primary">{{ $item->nik }}</td>
                                <td class="fw-bold text-dark">{{ $item->nama }}</td>
                                <td class="text-muted">{{ $item->email }}</td>
                                <td class="text-center">{{ $item->notelp }}</td>
                                <td class="text-center">
                                    {{-- Badge prodi --}}
                                    <span class="badge bg-secondary px-2 py-1 fw-semibold" style="font-size: 0.85rem;">{{ $item->prodi }}</span>
                                </td>
                                <td>{{ $item->alamat }}</td>

                                {{-- Kolom Action yang Terkunci Satu Baris Lurus --}}
                                <td class="text-center" style="white-space: nowrap; background-color: #f8f9fa;">
                                    <div class="d-flex justify-content-center align-items-center gap-1">
                                        <a href="{{ route('dosen.show', $item->id) }}" class="btn btn-primary btn-sm px-2 py-1 shadow-sm fw-semibold">
                                            Show
                                        </a>

                                        <a href="{{ route('dosen.edit', $item->id) }}" class="btn btn-warning btn-sm px-2 py-1 shadow-sm fw-semibold text-dark">
                                            Edit
                                        </a>

                                        <form action="{{ route('dosen.destroy', $item->id) }}" method="post" class="d-inline mb-0" onsubmit="return confirm('Hapus data dosen ini?');">
                                            @method('DELETE')
                                            @csrf
                                            <button class="btn btn-danger btn-smpx-2 py-1 shadow-sm fw-semibold">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

            {{-- Navigasi Pagination bawah --}}
            <div class="p-3 bg-light border-top">
                {{ $dosen->links() }}
            </div>

        </div>
    </div>

</div>

@endsection