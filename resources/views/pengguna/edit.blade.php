@extends('layouts.admin')

@section('content')
    <div class="mb-8">
        <nav class="flex items-center gap-2 text-xs text-slate-500 mb-2 uppercase tracking-wider font-semibold">
            <span>Manajemen</span>
            <span class="material-symbols-outlined text-[10px]">chevron_right</span>
            <span>Kelola User</span>
            <span class="material-symbols-outlined text-[10px]">chevron_right</span>
            <span class="text-[#e1251b]">Edit Pengguna</span>
        </nav>
        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight font-display">Edit Pengguna</h2>
    </div>

    <div class="max-w-3xl bg-white rounded-2xl shadow-xs border border-slate-200 overflow-hidden">
        <form method="POST" action="{{ route('pengguna.update', $pengguna->id_pengguna) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="p-8 space-y-6">
                <div class="flex items-center gap-6 mb-6">
                    <div class="relative group">
                        @if ($pengguna->foto)
                            <img id="avatar-preview" src="{{ $pengguna->foto_url }}" alt="Avatar" class="w-24 h-24 rounded-full object-cover border-4 border-slate-100 shadow-xs">
                        @else
                            <div id="avatar-placeholder" class="w-24 h-24 rounded-full bg-red-100 text-[#e1251b] flex items-center justify-center text-3xl font-bold border-4 border-slate-100 shadow-xs">
                                {{ $pengguna->inisial() }}
                            </div>
                            <img id="avatar-preview" src="" alt="Avatar" class="w-24 h-24 rounded-full object-cover border-4 border-slate-100 shadow-xs hidden">
                        @endif
                        <label for="foto" class="absolute inset-0 bg-black/50 text-white rounded-full flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 cursor-pointer transition-opacity">
                            <span class="material-symbols-outlined text-white">photo_camera</span>
                            <span class="text-[10px] font-bold uppercase mt-1 text-white">Ubah Foto</span>
                        </label>
                        <input type="file" id="foto" name="foto" class="hidden" accept="image/*" onchange="previewImage(this)">
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">{{ $pengguna->nama_lengkap }}</h3>
                        <p class="text-sm text-slate-500 mb-2">{{ $pengguna->role }}</p>
                        <label for="foto" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg cursor-pointer transition-colors border border-slate-300">
                            <span class="material-symbols-outlined text-sm">upload</span>
                            <span>Pilih Foto Profil</span>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $pengguna->nama_lengkap) }}" required
                            class="w-full bg-slate-50 border border-slate-300 focus:border-[#e1251b] focus:ring-1 focus:ring-[#e1251b] p-3 text-sm rounded-lg">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Username</label>
                        <input type="text" name="username" value="{{ old('username', $pengguna->username) }}" required
                            class="w-full bg-slate-50 border border-slate-300 focus:border-[#e1251b] focus:ring-1 focus:ring-[#e1251b] p-3 text-sm rounded-lg">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Role</label>
                    <select name="role" required class="w-full bg-slate-50 border border-slate-300 focus:border-[#e1251b] focus:ring-1 focus:ring-[#e1251b] p-3 text-sm rounded-lg">
                        <option value="officer" @selected(old('role', $pengguna->role) === 'officer')>Officer (Petugas Lapangan)</option>
                        <option value="admin" @selected(old('role', $pengguna->role) === 'admin')>Admin</option>
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t border-slate-200 pt-6">
                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Password Baru</label>
                        <input type="password" name="password" placeholder="Kosongkan jika tidak diubah"
                            class="w-full bg-slate-50 border border-slate-300 focus:border-[#e1251b] focus:ring-1 focus:ring-[#e1251b] p-3 text-sm rounded-lg">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" placeholder="Ulangi password baru"
                            class="w-full bg-slate-50 border border-slate-300 focus:border-[#e1251b] focus:ring-1 focus:ring-[#e1251b] p-3 text-sm rounded-lg">
                    </div>
                </div>

            </div>

            <div class="p-6 bg-slate-50 border-t border-slate-200 flex gap-4 justify-end items-center">
                <a href="{{ route('pengguna.index') }}" class="px-5 py-2.5 text-slate-700 font-semibold text-sm hover:bg-slate-200 rounded-lg transition-colors">Batal</a>
                <button type="submit" class="bg-[#e1251b] hover:bg-[#c81e15] active:bg-[#b01710] px-8 py-2.5 rounded-lg text-white font-semibold text-sm transition-colors shadow-xs">
                    <span class="text-white font-semibold">Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('avatar-preview');
                const placeholder = document.getElementById('avatar-placeholder');
                
                if (preview) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                }
                if (placeholder) {
                    placeholder.classList.add('hidden');
                }
            };
            reader.readAsDataURL(input.files[0]);

            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'info',
                title: 'Pratinjau foto diperbarui.',
                showConfirmButton: false,
                timer: 2500,
                timerProgressBar: true
            });
        }
    }
</script>
@endpush
