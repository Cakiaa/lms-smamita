@php
    $u = auth()->user();
    $unread = $u->unreadNotifications->count();
@endphp

<header class="navbar-expand-md">
    <div class="navbar navbar-expand-md navbar-light d-print-none">
        <div class="container-xl">

            {{-- Page title --}}
            <div class="me-auto me-md-3 overflow-hidden" style="min-width:0;">
                <h1 class="navbar-title fs-5 fw-semibold text-dark mb-0 text-truncate">
                    @yield('heading', 'Dashboard')
                </h1>
                @hasSection('subheading')
                <small class="text-muted d-none d-sm-block">@yield('subheading')</small>
                @endif
            </div>

            {{-- Right side --}}
            <div class="d-flex gap-2 align-items-center flex-shrink-0 ms-2">

                {{-- Breadcrumb (hidden on small screens) --}}
                @hasSection('breadcrumb')
                <div class="d-none d-md-block">
                    <ol class="breadcrumb breadcrumb-arrows mb-0" aria-label="breadcrumbs">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        @yield('breadcrumb')
                    </ol>
                </div>
                @endif

                {{-- Notifications --}}
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link px-0 text-secondary" data-bs-toggle="dropdown"
                       aria-label="Notifikasi" title="Notifikasi">
                        <span class="position-relative">
                            <i class="bi bi-bell fs-5"></i>
                            @if ($unread > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                      style="font-size:.55rem;padding:.2em .4em;">
                                    {{ $unread > 9 ? '9+' : $unread }}
                                </span>
                            @endif
                        </span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow" style="min-width:280px;max-width:340px;">
                        <div class="dropdown-header d-flex align-items-center justify-content-between">
                            <span class="fw-semibold">Notifikasi</span>
                            @if ($unread > 0)
                                <span class="badge bg-danger-lt text-danger">{{ $unread }} baru</span>
                            @endif
                        </div>
                        @forelse($u->unreadNotifications->take(5) as $notif)
                            <a href="{{ route('notifications.index') }}" class="dropdown-item d-flex gap-2 py-2">
                                <i class="bi bi-info-circle-fill text-primary flex-shrink-0 mt-1"></i>
                                <div class="flex-fill">
                                    <div class="small fw-medium">{{ $notif->data['title'] ?? 'Notifikasi' }}</div>
                                    <div class="text-muted" style="font-size:.7rem;">{{ $notif->created_at->diffForHumans() }}</div>
                                </div>
                            </a>
                        @empty
                            <div class="dropdown-item text-muted text-center py-3 small">
                                <i class="bi bi-bell-slash d-block fs-4 mb-1"></i>
                                Tidak ada notifikasi baru
                            </div>
                        @endforelse
                        <div class="dropdown-divider"></div>
                        <a href="{{ route('notifications.index') }}" class="dropdown-item text-center small text-primary">
                            Lihat semua notifikasi
                        </a>
                    </div>
                </div>

                {{-- User dropdown --}}
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link d-flex align-items-center lh-1 text-reset p-0 gap-2"
                       data-bs-toggle="dropdown" aria-label="Menu user">
                        <span class="avatar avatar-sm flex-shrink-0"
                              style="background:var(--smamita-orange);font-size:.75rem;">
                            {{ $u->initials }}
                        </span>
                        <div class="d-none d-xl-block lh-1">
                            <div class="small fw-semibold text-dark">{{ Str::limit($u->name, 20) }}</div>
                            <div class="text-muted" style="font-size:.7rem;">{{ $u->roles->first()?->display_name ?? 'User' }}</div>
                        </div>
                        <i class="bi bi-chevron-down text-muted d-none d-xl-inline" style="font-size:.625rem;"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                        <div class="dropdown-item-text d-flex align-items-center gap-2 py-2">
                            <span class="avatar flex-shrink-0" style="background:var(--smamita-orange)">
                                {{ $u->initials }}
                            </span>
                            <div>
                                <div class="fw-semibold small">{{ $u->name }}</div>
                                <div class="text-muted" style="font-size:.7rem;">{{ $u->email }}</div>
                            </div>
                        </div>
                        <div class="dropdown-divider"></div>
                        <a href="{{ route('profile.edit') }}" class="dropdown-item">
                            <i class="bi bi-person me-2 text-secondary"></i>Profil Saya
                        </a>
                        <a href="{{ route('profile.edit') }}#password" class="dropdown-item">
                            <i class="bi bi-shield-lock me-2 text-secondary"></i>Ganti Password
                        </a>
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>Keluar
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</header>
