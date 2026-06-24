@php $u = auth()->user(); @endphp

<aside class="navbar navbar-vertical navbar-expand-lg" data-bs-theme="dark" id="sidebar">
    <div class="container-fluid">

        {{-- Navbar toggler (mobile) --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-nav"
                aria-controls="sidebar-nav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Logo --}}
        <a href="{{ route('dashboard') }}" class="navbar-brand navbar-brand-autodark">
            <img src="{{ asset('images/logo-vertical.png') }}"
                 alt="{{ config('app.name') }}"
                 style="height:60px; width:auto; object-fit:contain;">
        </a>

        {{-- User info (mobile) --}}
        <div class="navbar-nav flex-row d-lg-none">
            <div class="nav-item dropdown">
                <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown"
                   aria-label="Open user menu">
                    <span class="avatar avatar-sm" style="background:var(--smamita-orange)">
                        {{ $u->initials }}
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <a href="{{ route('profile.edit') }}" class="dropdown-item">
                        <i class="bi bi-person me-2"></i>Profil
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

        {{-- Sidebar Nav --}}
        <div class="collapse navbar-collapse" id="sidebar-nav">
            <ul class="navbar-nav pt-lg-3">

                {{-- ══ PORTAL WALI SISWA ══ --}}
                @if($u->hasRole(\App\Models\User::GUARDIAN))
                <li class="nav-item">
                    <span class="nav-link text-uppercase small fw-bold" style="pointer-events:none;color:rgba(255,255,255,.4);font-size:.625rem;letter-spacing:.08em;">
                        Portal Wali Siswa
                    </span>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                       href="{{ route('dashboard') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="bi bi-speedometer2"></i></span>
                        <span class="nav-link-title">Dashboard</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('guardian.attendance') ? 'active' : '' }}"
                       href="{{ route('guardian.attendance') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="bi bi-calendar-check"></i></span>
                        <span class="nav-link-title">Rekap Kehadiran</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('guardian.grades') ? 'active' : '' }}"
                       href="{{ route('guardian.grades') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="bi bi-clipboard-data"></i></span>
                        <span class="nav-link-title">Nilai Siswa</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('guardian.rapor') ? 'active' : '' }}"
                       href="{{ route('guardian.rapor') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="bi bi-file-earmark-person"></i></span>
                        <span class="nav-link-title">Rapor Anak</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('guardian.tagihan') ? 'active' : '' }}"
                       href="{{ route('guardian.tagihan') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="bi bi-receipt"></i></span>
                        <span class="nav-link-title">Tagihan SPP</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('guardian.jadwal') ? 'active' : '' }}"
                       href="{{ route('guardian.jadwal') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="bi bi-calendar3-week"></i></span>
                        <span class="nav-link-title">Jadwal Pelajaran</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('guardian.achievements') ? 'active' : '' }}"
                       href="{{ route('guardian.achievements') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="bi bi-trophy"></i></span>
                        <span class="nav-link-title">Prestasi Siswa</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('announcements.*') ? 'active' : '' }}"
                       href="{{ route('announcements.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="bi bi-megaphone"></i></span>
                        <span class="nav-link-title">Pengumuman</span>
                    </a>
                </li>

                @else
                {{-- ══ MENU UTAMA (non-guardian) ══ --}}
                <li class="nav-item">
                    <span class="nav-link text-uppercase small fw-bold" style="pointer-events:none;color:rgba(255,255,255,.4);font-size:.625rem;letter-spacing:.08em;">
                        Menu Utama
                    </span>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                       href="{{ route('dashboard') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-speedometer2"></i>
                        </span>
                        <span class="nav-link-title">Dashboard</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('quizzes.*') ? 'active' : '' }}"
                       href="{{ route('quizzes.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-file-earmark-check"></i>
                        </span>
                        <span class="nav-link-title">Ujian Harian & UTS</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('assignments.*') ? 'active' : '' }}"
                       href="{{ route('assignments.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-file-earmark-text"></i>
                        </span>
                        <span class="nav-link-title">Tugas / LKPD</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('attendance.*') ? 'active' : '' }}"
                       href="{{ route('attendance.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-calendar-check"></i>
                        </span>
                        <span class="nav-link-title">Absensi</span>
                    </a>
                </li>

                {{-- Pengumuman untuk semua --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('announcements.index', 'announcements.show') ? 'active' : '' }}"
                       href="{{ route('announcements.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-megaphone"></i>
                        </span>
                        <span class="nav-link-title">Pengumuman</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('jadwal.*') ? 'active' : '' }}"
                       href="{{ $u->isStudent() || $u->isTeacher() ? route('jadwal.my') : route('jadwal.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-calendar3-week"></i>
                        </span>
                        <span class="nav-link-title">Jadwal Pelajaran</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('jadwal.kalender') ? 'active' : '' }}"
                       href="{{ route('jadwal.kalender') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-grid-3x3-gap"></i>
                        </span>
                        <span class="nav-link-title">Kalender Akademik</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('gamifikasi.*') ? 'active' : '' }}"
                       href="{{ route('gamifikasi.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-trophy-fill"></i>
                        </span>
                        <span class="nav-link-title">Gamifikasi</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('mengaji.*') ? 'active' : '' }}"
                       href="{{ $u->isStudent() ? route('mengaji.mine') : route('mengaji.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-book-half"></i>
                        </span>
                        <span class="nav-link-title">Progres Mengaji</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('prestasi.*') ? 'active' : '' }}"
                       href="{{ route('prestasi.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-trophy"></i>
                        </span>
                        <span class="nav-link-title">Prestasi Siswa</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('ekskul.*') && !request()->routeIs('ekskul.myScores') ? 'active' : '' }}"
                       href="{{ $u->isStudent() ? route('ekskul.myScores') : route('ekskul.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-star-half"></i>
                        </span>
                        <span class="nav-link-title">{{ $u->isStudent() ? 'Nilai Ekskul Saya' : 'Nilai Ekstrakulikuler' }}</span>
                    </a>
                </li>
                @endif

                {{-- Ruang Guru --}}
                @if($u->isTeacher() || $u->hasRole([\App\Models\User::SUPER_ADMIN, \App\Models\User::ADMIN]))
                <li class="nav-item mt-2">
                    <span class="nav-link text-uppercase small fw-bold" style="pointer-events:none;color:rgba(255,255,255,.4);font-size:.625rem;letter-spacing:.08em;">
                        Ruang Guru
                    </span>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('teacher.*') ? 'active' : '' }}"
                       href="{{ route('teacher.hub') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-house-gear"></i>
                        </span>
                        <span class="nav-link-title">Ruang Guru</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('quizzes.manage', 'quizzes.create', 'quizzes.edit', 'quizzes.questions.*') ? 'active' : '' }}"
                       href="{{ route('quizzes.manage') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-file-earmark-check"></i>
                        </span>
                        <span class="nav-link-title">Kelola Ujian</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('assignments.create') ? 'active' : '' }}"
                       href="{{ route('assignments.create') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-plus-square"></i>
                        </span>
                        <span class="nav-link-title">Buat Tugas / LKPD</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('nilai.*') ? 'active' : '' }}"
                       href="{{ route('nilai.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-clipboard-data"></i>
                        </span>
                        <span class="nav-link-title">Buku Nilai</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('rapor.*') ? 'active' : '' }}"
                       href="{{ route('rapor.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-file-earmark-person"></i>
                        </span>
                        <span class="nav-link-title">Rapor Siswa</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('bank-soal.*') ? 'active' : '' }}"
                       href="{{ route('bank-soal.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-collection"></i>
                        </span>
                        <span class="nav-link-title">Bank Soal</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('jurnal.*') ? 'active' : '' }}"
                       href="{{ route('jurnal.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-book"></i>
                        </span>
                        <span class="nav-link-title">Jurnal Mengajar</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('student-notes.*') && !request()->routeIs('student-notes.mine') ? 'active' : '' }}"
                       href="{{ route('student-notes.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-journal-medical"></i>
                        </span>
                        <span class="nav-link-title">Catatan Perkembangan</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('supervisions.*') ? 'active' : '' }}"
                       href="{{ route('supervisions.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-clipboard2-check"></i>
                        </span>
                        <span class="nav-link-title">Supervisi</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('announcements.admin', 'announcements.create', 'announcements.edit') ? 'active' : '' }}"
                       href="{{ route('announcements.admin') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-megaphone-fill"></i>
                        </span>
                        <span class="nav-link-title">Kelola Pengumuman</span>
                    </a>
                </li>

                @if($u->hasRole([\App\Models\User::SUPER_ADMIN, \App\Models\User::ADMIN]))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.certificates.*') ? 'active' : '' }}"
                       href="{{ route('admin.certificates.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-patch-check-fill"></i>
                        </span>
                        <span class="nav-link-title">Kelola Sertifikat</span>
                    </a>
                </li>
                @endif
                @endif

                {{-- Siswa: portal & catatan diri sendiri --}}
                @if($u->isStudent())
                <li class="nav-item mt-2">
                    <span class="nav-link text-uppercase small fw-bold" style="pointer-events:none;color:rgba(255,255,255,.4);font-size:.625rem;letter-spacing:.08em;">
                        Portal Siswa
                    </span>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('student.courses') ? 'active' : '' }}"
                       href="{{ route('student.courses') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="bi bi-collection-play"></i></span>
                        <span class="nav-link-title">Kursus Saya</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('student.assignments') ? 'active' : '' }}"
                       href="{{ route('student.assignments') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="bi bi-clipboard2-pulse"></i></span>
                        <span class="nav-link-title">Tugas Saya</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('student.grades') ? 'active' : '' }}"
                       href="{{ route('student.grades') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="bi bi-graph-up"></i></span>
                        <span class="nav-link-title">Nilai Saya</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('certificates.index') ? 'active' : '' }}"
                       href="{{ route('certificates.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="bi bi-patch-check"></i></span>
                        <span class="nav-link-title">Sertifikat Saya</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('student-notes.mine') ? 'active' : '' }}"
                       href="{{ route('student-notes.mine') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-journal-medical"></i>
                        </span>
                        <span class="nav-link-title">Catatan Perkembangan</span>
                    </a>
                </li>
                @endif

                {{-- Administrasi --}}
                @if ($u->hasRole([\App\Models\User::SUPER_ADMIN, \App\Models\User::ADMIN]))
                <li class="nav-item mt-2">
                    <span class="nav-link text-uppercase small fw-bold" style="pointer-events:none;color:rgba(255,255,255,.4);font-size:.625rem;letter-spacing:.08em;">
                        Administrasi
                    </span>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}"
                       href="{{ route('admin.siswa.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-mortarboard"></i>
                        </span>
                        <span class="nav-link-title">Data Siswa</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}"
                       href="{{ route('admin.kelas.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-building"></i>
                        </span>
                        <span class="nav-link-title">Kelas</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.mapel.*') ? 'active' : '' }}"
                       href="{{ route('admin.mapel.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-journal-bookmark"></i>
                        </span>
                        <span class="nav-link-title">Mata Pelajaran</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.mapel.guru') ? 'active' : '' }}"
                       href="{{ route('admin.mapel.guru') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-person-badge"></i>
                        </span>
                        <span class="nav-link-title">Guru Pengajar</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                       href="{{ route('admin.users.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-people"></i>
                        </span>
                        <span class="nav-link-title">Manajemen User</span>
                    </a>
                </li>

                @if ($u->isSuperAdmin())
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}"
                       href="{{ route('admin.roles.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-shield-lock"></i>
                        </span>
                        <span class="nav-link-title">Role & Hak Akses</span>
                    </a>
                </li>
                @endif


                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"
                       href="{{ route('admin.reports.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-bar-chart"></i>
                        </span>
                        <span class="nav-link-title">Laporan</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('tagihan.*') ? 'active' : '' }}"
                       href="{{ $u->hasRole([\App\Models\User::SUPER_ADMIN, \App\Models\User::ADMIN]) ? route('tagihan.manage') : route('tagihan.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="bi bi-receipt"></i>
                        </span>
                        <span class="nav-link-title">Tagihan Sekolah</span>
                    </a>
                </li>
                @endif

            </ul>

            {{-- User info bottom (desktop) --}}
            <div class="mt-auto d-none d-lg-block border-top border-white border-opacity-10 pt-3 pb-2 px-1">
                <div class="d-flex align-items-center gap-2 px-2">
                    <a href="{{ route('profile.edit') }}" class="text-decoration-none">
                        <span class="avatar avatar-sm flex-shrink-0" style="background:var(--smamita-orange)">
                            {{ $u->initials }}
                        </span>
                    </a>
                    <div class="flex-fill min-width-0">
                        <div class="text-white fw-semibold small text-truncate">{{ $u->name }}</div>
                        <div class="text-white-50" style="font-size:.7rem;">{{ $u->roles->first()?->display_name ?? 'User' }}</div>
                    </div>
                    <a href="{{ route('profile.security') }}" class="btn btn-sm btn-ghost-light p-1" title="Keamanan Akun">
                        <i class="bi bi-shield-lock"></i>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-ghost-light p-1" title="Keluar">
                            <i class="bi bi-box-arrow-right"></i>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</aside>
