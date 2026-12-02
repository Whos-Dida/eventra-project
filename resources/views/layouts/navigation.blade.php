<nav class="navbar navbar-expand-lg eventra-navbar sticky-top py-2">
    <div class="container">
        <a class="navbar-brand fw-bold text-dark" href="{{ route('dashboard') }}">
            <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary text-white me-2" style="width:38px;height:38px">E</span>
            EVENTRA
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#dashboardNavigation" aria-controls="dashboardNavigation" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="dashboardNavigation">
            <ul class="navbar-nav mx-auto gap-lg-2">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard', '*.dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a></li>

                @if(Auth::user()?->hasRole('participant'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('participant.registrations.*') ? 'active' : '' }}" href="{{ route('participant.registrations.index') }}">Pendaftaran</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('participant.tickets.*') ? 'active' : '' }}" href="{{ route('participant.tickets.index') }}">Tiket</a></li>
                @endif

                @if(Auth::user()?->hasRole('organizer'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('organizer.reports') ? 'active' : '' }}" href="{{ route('organizer.reports') }}">Laporan</a></li>
                @endif

                @if(Auth::user()?->hasRole('organizer'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('organizer.events.*') ? 'active' : '' }}" href="{{ route('organizer.events.index') }}">Acara</a></li>
                @endif

                @if(Auth::user()?->hasRole('organizer'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('organizer.scanner', 'organizer.scanner.events.*', 'organizer.checkins') ? 'active' : '' }}" href="{{ route('organizer.scanner') }}">Check-in</a></li>
                @endif

                @if(Auth::user()?->hasRole('administrator'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('organizer.events.*') ? 'active' : '' }}" href="{{ route('organizer.events.index') }}">Kelola Acara</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.scanner-access.*') ? 'active' : '' }}" href="{{ route('admin.scanner-access.index') }}">Akses Scanner</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Pengguna</a></li>
                @endif

                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda Publik</a></li>
            </ul>

            <div class="dropdown mt-3 mt-lg-0">
                <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    {{ Auth::user()->name }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profil</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item text-danger" type="submit">Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
