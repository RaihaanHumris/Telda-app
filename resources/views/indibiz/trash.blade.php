@extends('layouts.admin')

@section('content')
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
        <div>
            <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 font-display">Indibiz Dihapus</h2>
            <p class="text-slate-500 mt-1">Daftar data Indibiz yang berada di tempat sampah.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('indibiz.index') }}" class="px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-lg font-semibold text-sm transition-colors shadow-xs flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                <span>Kembali ke Data Aktif</span>
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-xs overflow-hidden border border-slate-200">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200">
                        <th class="px-6 py-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Nama Perusahaan</th>
                        <th class="px-6 py-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Tipe Layanan</th>
                        <th class="px-6 py-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Input Oleh</th>
                        <th class="px-6 py-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($items as $item)
                        <tr class="hover:bg-slate-50 transition-colors group">
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-slate-100 border border-slate-200 text-slate-700 flex items-center justify-center font-bold text-xs">
                                        {{ substr($item->nama_perusahaan, 0, 2) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-900 text-sm">{{ $item->nama_perusahaan }}</p>
                                        <p class="text-[11px] text-slate-500 line-clamp-1">{{ $item->alamat_perusahaan }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <span class="px-2.5 py-1 bg-slate-100 text-slate-700 border border-slate-200 rounded-md text-[10px] font-semibold uppercase tracking-wider">
                                    {{ $item->jenis_layanan }}
                                </span>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-1.5 text-xs font-semibold {{ strtolower($item->status_langganan) == 'aktif' ? 'text-emerald-600' : 'text-slate-500' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ strtolower($item->status_langganan) == 'aktif' ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                    {{ $item->status_langganan }}
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <p class="text-sm text-slate-900 font-medium">{{ $item->pengguna?->nama_lengkap }}</p>
                                <p class="text-[10px] text-slate-500">{{ optional($item->deleted_at)->format('d M Y') }}</p>
                            </td>
                            <td class="px-6 py-5 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <form method="POST" action="{{ route('indibiz.restore', $item->id_indibiz) }}">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 bg-[#e1251b] hover:bg-[#c81e15] active:bg-[#b01710] text-white rounded-lg text-xs font-semibold transition-colors shadow-xs">
                                            <span class="text-white font-semibold">Pulihkan</span>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('indibiz.forceDelete', $item->id_indibiz) }}" data-swal-confirm data-swal-title="Hapus Permanen" data-swal-text="Data akan dihapus permanen dan tidak dapat dikembalikan!" data-swal-confirm-btn="Ya, Hapus Permanen" data-swal-icon="warning">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus Permanen">
                                            <span class="material-symbols-outlined text-lg">delete_forever</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center gap-2 opacity-30">
                                    <span class="material-symbols-outlined text-4xl text-slate-400">delete</span>
                                    <p class="text-slate-500 text-sm">Trash Indibiz kosong.</p>
                                </div>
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
