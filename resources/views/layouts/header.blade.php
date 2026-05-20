<header>
    <nav class="navbar navbar-expand-md navbar-dark fixed-top shadow-sm" style="background-color: #1e293b;">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-white" href="{{ route('home') }}">Akdemik</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <ul class="navbar-nav me-auto mb-2 mb-md-0 gap-1">
                    
                    {{-- Menu Home --}}
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('/') ? 'active text-white fw-bold' : 'text-white-50' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    
                    {{-- Menu Mahasiswa --}}
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('mahasiswa*') ? 'active text-white fw-bold' : 'text-white-50' }}" href="{{ route('mahasiswa.index') }}">Mahasiswa</a>
                    </li>
                    
                    {{-- Menu Dosen --}}
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('dosen*') ? 'active text-white fw-bold' : 'text-white-50' }}" href="{{ route('dosen.index') }}">Dosen</a>
                    </li>
                    
                    {{-- Menu Prodi --}}
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('prodi*') ? 'active text-white fw-bold' : 'text-white-50' }}" href="#">Prodi</a>
                    </li>
                </ul>

                {{-- Form Pencarian kanan dengan tombol outline-light agar minimalis --}}
                <form class="d-flex gap-2">
                    <input class="form-control border-0 bg-light text-dark shadow-sm" type="search" placeholder="Search" aria-label="Search" style="border-radius: 6px; font-size: 0.9rem;">
                    <button class="btn btn-outline-light px-3" type="submit" style="border-radius: 6px;">Search</button>
                </form>
            </div>
        </div>
    </nav>
</header>