<style>
    .navbar-bgc {
        background: linear-gradient(90deg, #005f6b 0%, #007b8a 100%);
        border-bottom: 1px solid rgba(255, 255, 255, .15);
    }
    .navbar-bgc .nav-link {
        opacity: .85;
        border-bottom: 3px solid transparent;
        transition: all .2s;
    }
    .navbar-bgc .nav-link:hover,
    .navbar-bgc .nav-link.active {
        opacity: 1;
        border-bottom-color: #00d4d8; /* teal terang, senada kartu "Selesai" */
    }
</style>

<nav class="navbar navbar-expand-lg navbar-dark navbar-bgc shadow-sm sticky-top">
    <div class="container-fluid">
        <!-- Nama Perusahaan Lengkap -->
        <a class="navbar-brand fw-bold d-flex align-items-center text-white" href="{{ route('dashboard') }}">
            <!-- Logo kecil (opsional) -->
            <img src="{{ asset('img/LogoBGC.png') }}" alt="Logo" width="30" height="30" class="me-2 rounded" onerror="this.style.display='none'">
            CV. Bangkit Global Construction
        </a>

        <!-- Tombol Toggle untuk Mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <!-- Menu Dashboard -->
                <li class="nav-item">
                    <a class="nav-link fw-semibold text-white {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                </li>

                <!-- Menu Khusus Admin -->
                @if(Auth::user()->role == 'admin')
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-white {{ request()->routeIs('proyek.*') ? 'active' : '' }}" href="{{ route('proyek.index') }}">Data Proyek</a>
                    </li>
                    <!-- Menu Kelola PIC -->
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-white {{ request()->routeIs('pic.*') ? 'active' : '' }}" href="{{ route('pic.index') }}">Kelola PIC</a>
                    </li>
                @endif

                <!-- Menu Khusus Owner -->
                @if(Auth::user()->role == 'owner')
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-white {{ request()->routeIs('rekap.*') ? 'active' : '' }}" href="{{ route('rekap.index') }}">Rekap Bulanan</a>
                    </li>
                @endif
            </ul>

            <!-- User Dropdown (Kanan) -->
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-bold text-white" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-solid fa-user-circle me-1"></i> {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="navbarDropdown">
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger fw-semibold">
                                    <i class="fa-solid fa-sign-out-alt me-1"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>