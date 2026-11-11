<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Masuk ke Sistem | Telda Labuan Bajo - Telkom Indonesia</title>
    
    <!-- Google Fonts: Inter & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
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
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 20;
        }
        .fill-icon {
            font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 20;
        }
        .shake {
            animation: shakeErr 0.4s cubic-bezier(0.36, 0.07, 0.19, 0.97) both;
        }
        @keyframes shakeErr {
            10%, 90% { transform: translate3d(-1px, 0, 0); }
            20%, 80% { transform: translate3d(2px, 0, 0); }
            30%, 50%, 70% { transform: translate3d(-3px, 0, 0); }
            40%, 60% { transform: translate3d(3px, 0, 0); }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 font-sans min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-8 antialiased selection:bg-[#e1251b] selection:text-white">

    <main class="w-full max-w-5xl bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden grid grid-cols-1 lg:grid-cols-12 min-h-[600px]">
        
        <!-- Sisi Kiri: Branding Telkom Indonesia (Solid Dark Crimson, No Gradient) -->
        <div class="hidden lg:flex lg:col-span-5 bg-[#8b1009] text-white p-10 flex-col justify-between relative overflow-hidden border-r border-[#700d07]">
            
            <!-- Top Branding -->
            <div class="relative z-10">
                <!-- Logo Resmi Telkom Indonesia (Varian Putih) -->
                <div class="mb-8">
                    <img src="{{ asset('images/telkom-logo-white.svg') }}" alt="Telkom Indonesia" class="h-11 w-auto">
                </div>

                <div class="space-y-2 mb-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md bg-[#6d0d07] border border-[#a1150c] text-xs font-semibold text-white">
                        <span class="w-2 h-2 rounded-full bg-white"></span>
                        <span>Sistem Monitoring Telda Terpadu</span>
                    </div>
                    <p class="text-sm text-red-100 leading-relaxed pt-2">
                        Platform resmi pemantauan data hasil survei lapangan potensi pasar dan penetrasi pelanggan Indibiz untuk kantor operasional Telkom Daerah Labuan Bajo.
                    </p>
                </div>

                <!-- Feature Highlights -->
                <div class="space-y-3.5 pt-4 border-t border-red-800/80">
                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-lg bg-[#6d0d07] flex items-center justify-center shrink-0 mt-0.5 text-white">
                            <span class="material-symbols-outlined text-base text-white">pin_drop</span>
                        </div>
                        <div>
                            <h4 class="text-xs font-semibold text-white">Pemetaan Geografis Akurat</h4>
                            <p class="text-[11px] text-red-100 leading-normal">Pemantauan titik koordinat GPS sebaran calon pelanggan & outlet aktif.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-lg bg-[#6d0d07] flex items-center justify-center shrink-0 mt-0.5 text-white">
                            <span class="material-symbols-outlined text-base text-white">trending_up</span>
                        </div>
                        <div>
                            <h4 class="text-xs font-semibold text-white">Performa Kinerja Petugas</h4>
                            <p class="text-[11px] text-red-100 leading-normal">Akumulasi rasio konversi survei dan transparansi leaderboard tim.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-lg bg-[#6d0d07] flex items-center justify-center shrink-0 mt-0.5 text-white">
                            <span class="material-symbols-outlined text-base text-white">verified_user</span>
                        </div>
                        <div>
                            <h4 class="text-xs font-semibold text-white">Audit & Log Terpusat</h4>
                            <p class="text-[11px] text-red-100 leading-normal">Pencatatan riwayat aktivitas operasional untuk akuntabilitas data.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Security Notice -->
            <div class="relative z-10 pt-6 border-t border-red-800/80">
                <div class="flex items-center gap-2 text-red-200 text-xs">
                    <span class="material-symbols-outlined text-sm text-white">lock</span>
                    <span class="text-white">Akses Terautentikasi & Dilindungi Enkripsi</span>
                </div>
                <p class="text-[11px] text-red-200 mt-1">© {{ date('Y') }} PT Telkom Indonesia (Persero) Tbk.</p>
            </div>
        </div>

        <!-- Sisi Kanan: Form Login (7 Kolom - Warna Merah & Putih) -->
        <div class="col-span-1 lg:col-span-7 p-6 sm:p-10 lg:p-12 flex flex-col justify-between bg-white">
            <div class="w-full max-w-md mx-auto">
                
                <!-- Header Form dengan Logo Resmi Telkom Indonesia -->
                <div class="mb-7">
                    <div class="mb-6">
                        <img src="{{ asset('images/telkom-logo.svg') }}" alt="Telkom Indonesia" class="h-10 w-auto">
                    </div>

                    <h2 class="font-display text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Masuk ke Portal</h2>
                    <p class="text-sm text-slate-600 mt-1.5">Pilih tingkat akses dan gunakan kredensial resmi Anda.</p>
                </div>

                <form method="POST" action="{{ route('login.store') }}" id="loginForm" class="space-y-5">
                    @csrf

                    <!-- Tingkat Akses (Role Selector Segmented Buttons - Merah Telkom saat aktif) -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                            Tingkat Akses <span class="text-[#e1251b]">*</span>
                        </label>
                        <input type="hidden" name="role" id="roleInput" value="{{ old('role', '') }}" required>
                        
                        <div class="grid grid-cols-2 gap-2 p-1 bg-slate-100 rounded-xl border border-slate-200" id="roleSegmentedContainer">
                            <button type="button" data-role-val="admin" class="role-btn flex items-center justify-center gap-2 py-2.5 px-3 rounded-lg text-xs font-semibold transition-colors text-slate-700 hover:text-slate-900">
                                <span class="material-symbols-outlined text-base">admin_panel_settings</span>
                                <span>Administrator</span>
                            </button>
                            <button type="button" data-role-val="officer" class="role-btn flex items-center justify-center gap-2 py-2.5 px-3 rounded-lg text-xs font-semibold transition-colors text-slate-700 hover:text-slate-900">
                                <span class="material-symbols-outlined text-base">engineering</span>
                                <span>Officer Lapangan</span>
                            </button>
                        </div>
                        <p id="roleValidationNotice" class="text-xs text-[#e1251b] font-medium mt-1.5 hidden flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm">error</span> Silakan pilih tingkat akses di atas.
                        </p>
                    </div>

                    <!-- Input Username -->
                    <div>
                        <label for="identity" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                            Nama Pengguna (Username) <span class="text-[#e1251b]">*</span>
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xl">
                                person
                            </span>
                            <input 
                                type="text" 
                                id="identity" 
                                name="username" 
                                value="{{ old('username') }}"
                                placeholder="Masukkan username Anda" 
                                class="w-full pl-10 pr-4 py-2.5 bg-slate-50 hover:bg-white focus:bg-white border border-slate-300 rounded-xl text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-[#e1251b] focus:ring-1 focus:ring-[#e1251b] transition-colors shadow-xs"
                                required 
                                autocomplete="username"
                            />
                        </div>
                    </div>

                    <!-- Input Password -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">
                                Kata Sandi <span class="text-[#e1251b]">*</span>
                            </label>
                            <a href="#" onclick="showHelpModal(); return false;" class="text-xs font-medium text-[#e1251b] hover:underline">
                                Bantuan login?
                            </a>
                        </div>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xl">
                                lock
                            </span>
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                placeholder="••••••••••••" 
                                class="w-full pl-10 pr-11 py-2.5 bg-slate-50 hover:bg-white focus:bg-white border border-slate-300 rounded-xl text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-[#e1251b] focus:ring-1 focus:ring-[#e1251b] transition-colors shadow-xs"
                                required 
                                autocomplete="current-password"
                            />
                            <button 
                                type="button" 
                                id="togglePasswordBtn" 
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 focus:outline-none p-1 rounded-md transition-colors"
                                title="Tampilkan / sembunyikan kata sandi"
                            >
                                <span class="material-symbols-outlined text-lg" id="passwordEyeIcon">visibility</span>
                            </button>
                        </div>
                    </div>

                    <!-- Remember Me Checkbox -->
                    <div class="flex items-center justify-between pt-1">
                        <label class="flex items-center gap-2 cursor-pointer select-none">
                            <input 
                                type="checkbox" 
                                name="remember" 
                                id="remember" 
                                class="w-4 h-4 rounded border-slate-300 text-[#e1251b] focus:ring-[#e1251b] cursor-pointer"
                            />
                            <span class="text-xs text-slate-600 font-medium">Ingat saya di perangkat ini</span>
                        </label>
                    </div>

                    <!-- Tombol Masuk: Merah Telkom Solid dengan Teks Putih -->
                    <div class="pt-2">
                        <button 
                            type="submit" 
                            id="submitBtn" 
                            class="w-full bg-[#e1251b] hover:bg-[#c81e15] active:bg-[#b01710] text-white font-semibold py-3 px-4 rounded-xl text-sm transition-colors flex items-center justify-center gap-2 shadow-xs focus:outline-none focus:ring-2 focus:ring-[#e1251b] focus:ring-offset-2"
                        >
                            <span class="text-white font-semibold">Masuk ke Dashboard</span>
                            <span class="material-symbols-outlined text-lg text-white">arrow_forward</span>
                        </button>
                    </div>
                </form>

                <!-- Akun Uji Coba (Demo Fast Access: Merah Telkom Solid dengan Teks Putih) -->
                <div class="mt-8 pt-5 border-t border-slate-200">
                    <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-2.5 text-center">
                        Akses Cepat Pengujian (Demo):
                    </p>
                    <div class="grid grid-cols-2 gap-2.5">
                        <button 
                            type="button" 
                            onclick="fillDemo('admin')" 
                            class="flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-lg bg-[#e1251b] hover:bg-[#c81e15] text-white text-xs font-semibold transition-colors shadow-xs"
                        >
                            <span class="material-symbols-outlined text-sm text-white">shield</span>
                            <span class="text-white">Admin Demo</span>
                        </button>
                        <button 
                            type="button" 
                            onclick="fillDemo('officer')" 
                            class="flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-lg bg-[#e1251b] hover:bg-[#c81e15] text-white text-xs font-semibold transition-colors shadow-xs"
                        >
                            <span class="material-symbols-outlined text-sm text-white">badge</span>
                            <span class="text-white">Officer Demo</span>
                        </button>
                    </div>
                </div>

            </div>

            <!-- Footer Hak Cipta -->
            <div class="mt-8 text-center text-xs text-slate-400">
                <span>Telkom Indonesia · Kantor Daerah Labuan Bajo, NTT</span>
            </div>
        </div>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const roleInput = document.getElementById('roleInput');
            const roleButtons = document.querySelectorAll('.role-btn');
            const roleNotice = document.getElementById('roleValidationNotice');
            const loginForm = document.getElementById('loginForm');
            const mainContainer = document.querySelector('main');

            // Saat aktif: Merah Telkom Solid dengan teks & ikon putih
            function setRoleActive(selectedRole) {
                roleInput.value = selectedRole;
                roleNotice.classList.add('hidden');

                roleButtons.forEach(btn => {
                    const role = btn.dataset.roleVal;
                    if (role === selectedRole) {
                        btn.className = 'role-btn flex items-center justify-center gap-2 py-2.5 px-3 rounded-lg text-xs font-semibold transition-colors bg-[#e1251b] text-white shadow-xs';
                        btn.querySelectorAll('span').forEach(el => {
                            el.className = el.classList.contains('material-symbols-outlined') 
                                ? 'material-symbols-outlined text-base text-white' 
                                : 'text-white font-semibold';
                        });
                    } else {
                        btn.className = 'role-btn flex items-center justify-center gap-2 py-2.5 px-3 rounded-lg text-xs font-semibold transition-colors text-slate-700 hover:text-slate-900 hover:bg-slate-200';
                        btn.querySelectorAll('span').forEach(el => {
                            el.className = el.classList.contains('material-symbols-outlined') 
                                ? 'material-symbols-outlined text-base text-slate-500' 
                                : 'text-slate-700';
                        });
                    }
                });
            }

            if (roleInput.value) {
                setRoleActive(roleInput.value);
            }

            roleButtons.forEach(btn => {
                btn.addEventListener('click', function () {
                    setRoleActive(this.dataset.roleVal);
                });
            });

            // Toggle Password
            const togglePasswordBtn = document.getElementById('togglePasswordBtn');
            const passwordInput = document.getElementById('password');
            const passwordEyeIcon = document.getElementById('passwordEyeIcon');

            togglePasswordBtn.addEventListener('click', function () {
                const isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                passwordEyeIcon.textContent = isPassword ? 'visibility_off' : 'visibility';
            });

            // Form Submit Validation
            loginForm.addEventListener('submit', function (e) {
                if (!roleInput.value) {
                    e.preventDefault();
                    roleNotice.classList.remove('hidden');
                    mainContainer.classList.add('shake');
                    setTimeout(() => mainContainer.classList.remove('shake'), 450);
                    
                    Swal.fire({
                        icon: 'warning',
                        title: 'Tingkat Akses Belum Dipilih',
                        text: 'Silakan pilih apakah Anda masuk sebagai Administrator atau Officer Lapangan.',
                        confirmButtonColor: '#e1251b',
                        confirmButtonText: 'Mengerti'
                    });
                }
            });
        });

        // Demo Fast Fill Helper
        function fillDemo(role) {
            const roleInput = document.getElementById('roleInput');
            const usernameInput = document.getElementById('identity');
            const passwordInput = document.getElementById('password');

            const roleButtons = document.querySelectorAll('.role-btn');
            roleButtons.forEach(btn => {
                if (btn.dataset.roleVal === role) {
                    btn.click();
                }
            });

            if (role === 'admin') {
                usernameInput.value = 'admin';
                passwordInput.value = 'admin12345';
            } else {
                usernameInput.value = 'officer';
                passwordInput.value = 'officer12345';
            }

            Swal.fire({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 1600,
                timerProgressBar: true,
                icon: 'info',
                title: `Kredensial ${role.toUpperCase()} terisi otomatis.`,
                background: '#ffffff',
                color: '#1e293b'
            });
        }

        function showHelpModal() {
            Swal.fire({
                title: 'Bantuan Akses Akun',
                html: `
                    <div style="text-align: left; font-size: 13px; line-height: 1.6; color: #475569;">
                        <p style="margin-bottom: 8px;">Jika Anda mengalami kendala saat masuk ke portal:</p>
                        <ol style="padding-left: 20px; margin-bottom: 12px;">
                            <li>Pastikan Anda memilih <b>Tingkat Akses</b> yang tepat.</li>
                            <li>Hubungi Administrator Telda Labuan Bajo untuk reset kredensial akun.</li>
                            <li>Untuk pengujian, gunakan tombol <b>Akses Cepat Pengujian (Demo)</b> di bawah formulir.</li>
                        </ol>
                        <p style="font-size: 11px; color: #94a3b8; margin: 0;">Kontak: IT Support Telkom Daerah Labuan Bajo</p>
                    </div>
                `,
                icon: 'info',
                confirmButtonColor: '#e1251b',
                confirmButtonText: 'Tutup'
            });
        }
    </script>

    @if($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Login Gagal',
                    text: '{{ addslashes($errors->first()) }}',
                    confirmButtonColor: '#e1251b',
                    confirmButtonText: 'Coba Lagi'
                });
            });
        </script>
    @endif
</body>
</html>