<nav class="navbar navbar-expand-lg shadow-sm sticky-top" style="background: linear-gradient(135deg, #005a66 0%, #007b8a 100%);">
    <div class="container-fluid">
        
        <!-- KIRI: Logo & Nama Perusahaan -->
        <a class="navbar-brand fw-bold d-flex align-items-center me-4" href="{{ route('dashboard') }}" style="color: #ffffff;">
            <img src="{{ asset('img/LogoBGC.png') }}" alt="Logo" width="35" height="35" class="me-2 rounded" onerror="this.style.display='none'">
            <span style="font-size: 1.1rem;">CV. Bangkit Global Construction</span>
        </a>

        <!-- TOMBOL TOGGLE (Mobile) -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
        </button>

        <!-- MENU (Di Kiri, Dibungkus Kotak) -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto gap-2">
                
                <!-- Menu Dashboard -->
                <li class="nav-item">
                    <a class="nav-link fw-semibold px-3 py-1 rounded {{ request()->routeIs('dashboard') ? 'bg-white text-dark' : 'text-white border border-light' }}" 
                       href="{{ route('dashboard') }}" style="border-radius: 8px;">
                        Dashboard
                    </a>
                </li>

                <!-- Menu Admin -->
                @if(Auth::user()->role == 'admin')
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-3 py-1 rounded {{ request()->routeIs('proyek.*') ? 'bg-white text-dark' : 'text-white border border-light' }}" 
                           href="{{ route('proyek.index') }}" style="border-radius: 8px;">
                            Data Proyek
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-3 py-1 rounded {{ request()->routeIs('pic.*') ? 'bg-white text-dark' : 'text-white border border-light' }}" 
                           href="{{ route('pic.index') }}" style="border-radius: 8px;">
                            Kelola PIC
                        </a>
                    </li>
                @endif

                <!-- Menu Owner -->
                @if(Auth::user()->role == 'owner')
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-3 py-1 rounded {{ request()->routeIs('rekap.*') ? 'bg-white text-dark' : 'text-white border border-light' }}" 
                           href="{{ route('rekap.index') }}" style="border-radius: 8px;">
                            Rekap Bulanan
                        </a>
                    </li>
                @endif
            </ul>

            <!-- KANAN: User Dropdown -->
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-bold" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: #ffffff;">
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