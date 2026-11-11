@extends('layouts.admin')

@section('content')
    <div class="mb-8">
        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight font-display">Profil Saya</h2>
        <p class="text-slate-500 mt-1">Perbarui informasi dasar profil dan pengaturan akun Anda.</p>
    </div>

    <div class="max-w-3xl bg-white rounded-2xl shadow-xs border border-slate-200 overflow-hidden">
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="p-8 space-y-8">
                <div class="flex items-center gap-6">
                    <div class="relative group">
                        @if ($user->foto)
                            <img id="avatar-preview" src="{{ $user->foto_url }}" alt="Avatar" class="w-24 h-24 rounded-full object-cover border-4 border-slate-100 shadow-xs">
                        @else
                            <div id="avatar-placeholder" class="w-24 h-24 rounded-full bg-blue-100 text-blue-800 flex items-center justify-center text-3xl font-bold border-4 border-slate-100 shadow-xs">
                                {{ $user->inisial() }}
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
                        <h3 class="text-lg font-bold text-slate-900">{{ $user->nama_lengkap }}</h3>
                        <p class="text-sm text-slate-500">{{ $user->role }}</p>
                        <label for="foto" class="mt-2 inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg cursor-pointer transition-colors border border-slate-300">
                            <span class="material-symbols-outlined text-sm">upload</span>
                            <span>Pilih Foto Profil</span>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $user->nama_lengkap) }}" required
                            class="w-full bg-slate-50 border border-slate-300 focus:border-blue-700 focus:ring-1 focus:ring-blue-700 transition-colors p-3 text-sm rounded-lg">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Username</label>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}" required
                            class="w-full bg-slate-50 border border-slate-300 focus:border-blue-700 focus:ring-1 focus:ring-blue-700 transition-colors p-3 text-sm rounded-lg">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t border-slate-200 pt-8">
                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Password Baru</label>
                        <input type="password" name="password" placeholder="Biarkan kosong jika tidak ingin mengubah"
                            class="w-full bg-slate-50 border border-slate-300 focus:border-blue-700 focus:ring-1 focus:ring-blue-700 transition-colors p-3 text-sm rounded-lg">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" placeholder="Ulangi password baru"
                            class="w-full bg-slate-50 border border-slate-300 focus:border-blue-700 focus:ring-1 focus:ring-blue-700 transition-colors p-3 text-sm rounded-lg">
                    </div>
                </div>
            </div>

            <div class="p-6 bg-slate-50 border-t border-slate-200 flex gap-4 justify-end">
                <button type="submit" class="bg-blue-700 hover:bg-blue-800 active:bg-blue-900 px-8 py-2.5 rounded-lg text-white font-semibold text-sm transition-colors shadow-xs">
                    <span class="text-white font-semibold">Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>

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
                title: 'Pratinjau foto diperbarui. Klik Simpan Perubahan untuk mengunggah.',
                showConfirmButton: false,
                timer: 3500,
                timerProgressBar: true
            });
        }
    }
</script>
@endpush
@endsection