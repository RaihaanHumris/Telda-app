<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>{{ $title ?? 'Dashboard Telda Labuan Bajo - PT Telkom Indonesia' }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        telkom: {
                            DEFAULT: '#e1251b',
                            hover: '#c81e15',
                            dark: '#99140e',
                            light: '#fef2f2',
                            border: '#fecaca'
                        },
                        primary: {
                            DEFAULT: '#e1251b',
                            hover: '#c81e15',
                            light: '#fef2f2',
                            border: '#fecaca'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                },
            },
        }
    </script>
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f8fafc; 
            color: #0f172a; 
            margin: 0; 
        }
        .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 20; }
        .fill-icon { font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 20; }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
    @stack('head')
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-[#e1251b] selection:text-white">

<!-- Overlay Mobile -->
<div id="sidebarOverlay" class="fixed inset-0 bg-slate-900/40 z-30 hidden md:hidden transition-opacity opacity-0"></div>

<!-- Sidebar Navigasi -->
<aside id="sidebar" class="flex flex-col h-screen fixed left-0 top-0 z-40 bg-white w-64 border-r border-slate-200 -translate-x-full md:translate-x-0 transition-transform duration-300 shadow-xs">
    
    <!-- Header Brand Sidebar: Logo Resmi Telkom Indonesia -->
    <div class="px-5 py-4 flex items-center justify-between border-b border-slate-200 bg-white">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 block">
            <img src="{{ asset('images/telkom-logo.svg') }}" alt="Telkom Indonesia" class="h-9 w-auto object-contain">
        </a>
        <button id="closeSidebarBtn" class="md:hidden text-slate-400 hover:text-slate-700 transition-colors p-1">
            <span class="material-symbols-outlined text-xl">close</span>
        </button>
    </div>
    
    <!-- Menu List -->
    <nav class="flex-1 px-3 py-4 space-y-6 overflow-y-auto">
        <div>
            <p class="px-3 text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Menu Utama</p>
            <div class="space-y-1">
                @php
                    $isDash = request()->routeIs('dashboard');
                @endphp
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors group {{ $isDash ? 'bg-[#e1251b] text-white font-semibold shadow-xs' : 'text-slate-700 hover:text-slate-900 hover:bg-slate-100' }}">
                    <span class="material-symbols-outlined text-xl {{ $isDash ? 'text-white fill-icon' : 'text-slate-500 group-hover:text-slate-700' }}">dashboard</span>
                    <span class="{{ $isDash ? 'text-white' : '' }}">Dashboard</span>
                </a>

                @php
                    $isSurvey = request()->routeIs('survey.*');
                @endphp
                <a href="{{ route('survey.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors group {{ $isSurvey ? 'bg-[#e1251b] text-white font-semibold shadow-xs' : 'text-slate-700 hover:text-slate-900 hover:bg-slate-100' }}">
                    <span class="material-symbols-outlined text-xl {{ $isSurvey ? 'text-white fill-icon' : 'text-slate-500 group-hover:text-slate-700' }}">fact_check</span>
                    <span class="{{ $isSurvey ? 'text-white' : '' }}">Data Survei</span>
                </a>

                @php
                    $isIndibiz = request()->routeIs('indibiz.*');
                @endphp
                <a href="{{ route('indibiz.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors group {{ $isIndibiz ? 'bg-[#e1251b] text-white font-semibold shadow-xs' : 'text-slate-700 hover:text-slate-900 hover:bg-slate-100' }}">
                    <span class="material-symbols-outlined text-xl {{ $isIndibiz ? 'text-white fill-icon' : 'text-slate-500 group-hover:text-slate-700' }}">dataset</span>
                    <span class="{{ $isIndibiz ? 'text-white' : '' }}">Data Indibiz</span>
                </a>
            </div>
        </div>

        @if (auth()->user()->role === 'admin')
            <div>
                <p class="px-3 text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Administrasi</p>
                <div class="space-y-1">
                    @php
                        $isUser = request()->routeIs('pengguna.*');
                    @endphp
                    <a href="{{ route('pengguna.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors group {{ $isUser ? 'bg-[#e1251b] text-white font-semibold shadow-xs' : 'text-slate-700 hover:text-slate-900 hover:bg-slate-100' }}">
                        <span class="material-symbols-outlined text-xl {{ $isUser ? 'text-white fill-icon' : 'text-slate-500 group-hover:text-slate-700' }}">group</span>
                        <span class="{{ $isUser ? 'text-white' : '' }}">Kelola Pengguna</span>
                    </a>

                    @php
                        $isAct = request()->routeIs('aktivitas.*');
                    @endphp
                    <a href="{{ route('aktivitas.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors group {{ $isAct ? 'bg-[#e1251b] text-white font-semibold shadow-xs' : 'text-slate-700 hover:text-slate-900 hover:bg-slate-100' }}">
                        <span class="material-symbols-outlined text-xl {{ $isAct ? 'text-white fill-icon' : 'text-slate-500 group-hover:text-slate-700' }}">history</span>
                        <span class="{{ $isAct ? 'text-white' : '' }}">Log Aktivitas</span>
                    </a>
                </div>
            </div>
        @endif
    </nav>

    <!-- Footer Sidebar Akun & Logout -->
    <div class="p-3 border-t border-slate-200 bg-slate-50 space-y-1">
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-700 hover:text-slate-900 hover:bg-white text-xs font-medium transition-colors">
            <span class="material-symbols-outlined text-lg text-slate-500">account_circle</span>
            <span>Profil Pengguna</span>
        </a>
        <form method="POST" action="{{ route('logout') }}" data-swal-confirm data-swal-title="Konfirmasi Keluar" data-swal-text="Apakah Anda yakin ingin keluar dari sistem Telda?" data-swal-confirm-btn="Ya, Keluar" data-swal-icon="question">
            @csrf
            <button type="submit" class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-700 hover:text-[#e1251b] hover:bg-red-50 text-xs font-medium w-full text-left transition-colors">
                <span class="material-symbols-outlined text-lg text-slate-500 group-hover:text-[#e1251b]">logout</span>
                <span>Keluar Sistem</span>
            </button>
        </form>
    </div>
</aside>

<!-- Top Navbar Header -->
<header class="flex justify-between items-center w-full px-4 md:px-8 py-3 md:ml-64 md:max-w-[calc(100%-16rem)] bg-white sticky top-0 border-b border-slate-200 z-20 shadow-xs">
    <div class="flex items-center gap-3">
        <button id="openSidebarBtn" class="md:hidden w-9 h-9 flex items-center justify-center rounded-lg bg-[#e1251b] text-white hover:bg-[#c81e15] transition-colors">
            <span class="material-symbols-outlined text-white">menu</span>
        </button>
        
        <div class="flex items-center gap-2.5 text-xs text-slate-600">
            <span class="w-2 h-2 rounded-full bg-[#e1251b]"></span>
            <span class="font-medium text-slate-800">Telkom Indonesia</span>
            <span class="text-slate-300">|</span>
            <span class="text-slate-500">Kantor Daerah Labuan Bajo · Witel NTT</span>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <!-- Notifikasi Dropdown -->
        <div class="relative">
            <button id="notifButton" class="w-9 h-9 flex items-center justify-center rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors relative">
                <span class="material-symbols-outlined text-xl">notifications</span>
                @if(isset($notifications) && $notifications->count() > 0)
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-[#e1251b] rounded-full"></span>
                @endif
            </button>
            
            <div id="notifDropdown" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden z-50">
                <div class="px-4 py-3 bg-slate-50 border-b border-slate-200 flex justify-between items-center">
                    <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Aktivitas Terkini</h3>
                    <span class="text-[10px] bg-[#e1251b] text-white px-2 py-0.5 rounded-full font-bold">Terbaru</span>
                </div>
                <div class="max-h-80 overflow-y-auto divide-y divide-slate-100">
                    @forelse($notifications ?? [] as $notif)
                        <div class="p-3.5 hover:bg-slate-50 transition-colors flex gap-3">
                            <div class="w-8 h-8 rounded-lg bg-red-50 text-[#e1251b] flex items-center justify-center shrink-0 mt-0.5">
                                <span class="material-symbols-outlined text-base text-[#e1251b]">history</span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-semibold text-slate-900 truncate">{{ $notif->nama_aktivitas }}</p>
                                <p class="text-[11px] text-slate-500 line-clamp-2 mt-0.5">{{ $notif->keterangan }}</p>
                                <p class="text-[10px] text-[#e1251b] mt-1 font-medium">{{ $notif->tanggal_aktivitas->diffForHumans() }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center">
                            <span class="material-symbols-outlined text-3xl text-slate-300 mb-1">notifications_off</span>
                            <p class="text-xs text-slate-500">Tidak ada notifikasi baru.</p>
                        </div>
                    @endforelse
                </div>
                @if(auth()->user()->role === 'admin')
                    <div class="p-2 border-t border-slate-200 text-center bg-slate-50">
                        <a href="{{ route('aktivitas.index') }}" class="block text-xs font-semibold text-[#e1251b] hover:text-[#c81e15] py-1">Lihat Semua Aktivitas →</a>
                    </div>
                @endif
            </div>
        </div>

        <div class="h-5 w-px bg-slate-200"></div>
        
        <!-- User Pill -->
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 p-1.5 pr-2.5 rounded-lg hover:bg-slate-100 transition-colors">
            @if (auth()->user()->foto)
                <img src="{{ auth()->user()->foto_url }}" alt="Profile" class="w-8 h-8 rounded-lg object-cover border border-slate-200">
            @else
                <div class="w-8 h-8 rounded-lg bg-[#e1251b] text-white font-bold flex items-center justify-center text-xs">
                    {{ strtoupper(substr(auth()->user()->nama_lengkap, 0, 1)) }}
                </div>
            @endif
            <div class="text-left hidden sm:block">
                <p class="text-xs font-semibold text-slate-900 leading-tight">{{ auth()->user()->nama_lengkap }}</p>
                <span class="inline-block text-[10px] font-medium text-slate-500 uppercase tracking-wider">
                    {{ auth()->user()->role === 'admin' ? 'Administrator' : 'Officer' }}
                </span>
            </div>
        </a>
    </div>
</header>

<!-- Konten Utama -->
<main class="md:ml-64 p-4 sm:p-6 lg:p-8 min-h-[calc(100vh-60px)]">
    @include('partials.flash')
    @yield('content')
</main>

@stack('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Mobile Sidebar Toggle
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const openBtn = document.getElementById('openSidebarBtn');
        const closeBtn = document.getElementById('closeSidebarBtn');

        function toggleSidebar(show) {
            if (show) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                setTimeout(() => overlay.classList.remove('opacity-0'), 10);
                document.body.style.overflow = 'hidden';
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('opacity-0');
                setTimeout(() => overlay.classList.add('hidden'), 300);
                document.body.style.overflow = '';
            }
        }

        if (openBtn) openBtn.addEventListener('click', () => toggleSidebar(true));
        if (closeBtn) closeBtn.addEventListener('click', () => toggleSidebar(false));
        if (overlay) overlay.addEventListener('click', () => toggleSidebar(false));

        // Notifikasi Dropdown
        const notifButton = document.getElementById('notifButton');
        const notifDropdown = document.getElementById('notifDropdown');
        if (notifButton && notifDropdown) {
            notifButton.addEventListener('click', (e) => {
                e.stopPropagation();
                notifDropdown.classList.toggle('hidden');
            });
            document.addEventListener('click', (e) => {
                if (!notifDropdown.contains(e.target)) {
                    notifDropdown.classList.add('hidden');
                }
            });
        }

        // Intercept native confirmation
        const customConfirmForms = document.querySelectorAll('form[data-swal-confirm]');
        customConfirmForms.forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                Swal.fire({
                    title: form.dataset.swalTitle || 'Konfirmasi',
                    text: form.dataset.swalText || 'Apakah Anda yakin?',
                    icon: form.dataset.swalIcon || 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#e1251b',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: form.dataset.swalConfirmBtn || 'Ya, Lanjutkan',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>
</body>
</html>