@extends('layouts.admin')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-3xl font-extrabold text-slate-900 font-display">Kelola Pengguna</h2>
            <p class="text-slate-500 mt-1">Daftar akun pengguna aktif.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('pengguna.trashed') }}" class="px-4 py-2 bg-white hover:bg-rose-50 hover:text-[#e1251b] hover:border-red-200 text-slate-700 border border-slate-300 rounded-lg font-semibold text-xs sm:text-sm transition-colors shadow-xs flex items-center gap-2">
                <span class="material-symbols-outlined text-base">delete_history</span>
                <span>Data Dihapus</span>
            </a>
            <a href="{{ route('pengguna.create') }}" class="px-4 py-2 bg-[#e1251b] hover:bg-[#c81e15] active:bg-[#b01710] text-white rounded-lg font-semibold text-xs sm:text-sm transition-colors shadow-xs flex items-center gap-2">
                <span class="material-symbols-outlined text-base text-white">add</span>
                <span class="text-white font-semibold">Tambah Pengguna</span>
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-xs overflow-hidden border border-slate-200">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200">
                        <th class="px-6 py-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Username</th>
                        <th class="px-6 py-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Role</th>
                        <th class="px-6 py-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($items as $item)
                        <tr class="hover:bg-slate-50 transition-colors group">
                            <td class="px-6 py-5 font-semibold text-slate-900">{{ $item->nama_lengkap }}</td>
                            <td class="px-6 py-5 text-slate-600">{{ $item->username }}</td>
                            <td class="px-6 py-5">
                                <span class="px-2.5 py-1 bg-slate-100 text-slate-700 border border-slate-200 rounded-md text-[10px] font-semibold uppercase tracking-wider">
                                    {{ $item->role }}
                                </span>
                            </td>
                            <td class="px-6 py-5 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('pengguna.edit', $item) }}" class="p-2 text-slate-500 hover:text-[#e1251b] transition-colors rounded-lg" title="Edit Pengguna">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </a>
                                    <form method="POST" action="{{ route('pengguna.destroy', $item) }}" data-swal-confirm data-swal-title="Hapus Pengguna" data-swal-text="Pindahkan akun pengguna ke tempat sampah?" data-swal-confirm-btn="Ya, hapus" data-swal-icon="warning">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus">
                                            <span class="material-symbols-outlined text-lg">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-slate-500">
                                Tidak ada data pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($items, 'hasPages') && $items->hasPages())
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200">
                {{ $items->links() }}
            </div>
        @endif
    </div>
@endsection
