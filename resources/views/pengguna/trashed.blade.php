@extends('layouts.admin')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-3xl font-extrabold text-slate-900 font-display">Pengguna Terhapus</h2>
            <p class="text-slate-500 mt-1">Mengelola akun pengguna yang berada di tempat sampah.</p>
        </div>
        <div>
            <a href="{{ route('pengguna.index') }}" class="px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-lg font-semibold text-sm transition-colors shadow-xs flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                <span>Kembali ke Pengguna Aktif</span>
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
                                    <form method="POST" action="{{ route('pengguna.restore', $item->id_pengguna) }}">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#e1251b] hover:bg-[#c81e15] active:bg-[#b01710] text-white text-xs font-semibold transition-colors shadow-xs">
                                            <span class="text-white font-semibold">Pulihkan</span>
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('pengguna.forceDelete', $item->id_pengguna) }}" data-swal-confirm data-swal-title="Hapus Permanen" data-swal-text="Akun pengguna akan dihapus permanen!" data-swal-confirm-btn="Ya, Hapus Permanen" data-swal-icon="warning">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus Permanen">
                                            <span class="material-symbols-outlined text-lg">delete_forever</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                                Trash pengguna kosong.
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
