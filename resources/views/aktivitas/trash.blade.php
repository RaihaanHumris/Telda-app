@extends('layouts.admin')

@section('content')
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs text-slate-500 mb-2 uppercase tracking-wider font-semibold">
                <span>Sistem</span>
                <span class="material-symbols-outlined text-[10px]">chevron_right</span>
                <span class="text-blue-700">Log Aktivitas Dihapus</span>
            </nav>
            <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight font-display">Log Aktivitas Dihapus</h2>
            <p class="text-slate-500 mt-1">Daftar log aktivitas yang berada di tempat sampah.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('aktivitas.index') }}" class="flex items-center gap-2 px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-lg text-sm font-semibold transition-colors shadow-xs">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                <span>Kembali ke Log Aktif</span>
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl overflow-hidden shadow-xs border border-slate-200">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200">
                        <th class="px-6 py-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Waktu & Tanggal</th>
                        <th class="px-6 py-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Pengguna</th>
                        <th class="px-6 py-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Aksi/Modul</th>
                        <th class="px-6 py-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Keterangan</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($items as $item)
                        <tr class="hover:bg-slate-50 transition-colors group">
                            <td class="px-6 py-5">
                                <div class="text-sm font-semibold text-slate-900">
                                    {{ optional($item->tanggal_aktivitas)->format('d M Y') ?? '-' }}
                                </div>
                                <div class="text-[11px] text-slate-500 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[10px]">schedule</span>
                                    {{ optional($item->tanggal_aktivitas)->format('H:i') ?? '00:00' }} WITA
                                </div>
                            </td>

                            <td class="px-6 py-5">
                                <div class="flex items-center gap-3">
                                    @if($item->pengguna)
                                        @include('partials.avatar', ['user' => $item->pengguna, 'size' => 'sm'])
                                    @endif
                                    <div>
                                        <div class="text-sm font-bold text-slate-900">{{ $item->pengguna?->nama_lengkap ?? 'Unknown' }}</div>
                                        <div class="text-[10px] text-blue-700 font-semibold uppercase tracking-wider">
                                            {{ $item->pengguna?->role ?? 'User' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-5">     
                                <span class="px-2.5 py-1 bg-slate-100 text-slate-700 border border-slate-200 rounded-md text-[10px] font-semibold uppercase tracking-wider">
                                    {{ $item->nama_aktivitas }}
                                </span>
                            </td>

                            <td class="px-6 py-5">
                                <div class="text-sm text-slate-600 max-w-xs truncate" title="{{ $item->keterangan }}">
                                    {{ $item->keterangan }}
                                </div>
                            </td>

                            <td class="px-6 py-5 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <form method="POST" action="{{ route('aktivitas.restore', $item->id_aktivitas) }}">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 bg-blue-700 hover:bg-blue-800 text-white rounded-lg text-xs font-semibold transition-colors shadow-xs">
                                            <span class="text-white">Pulihkan</span>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('aktivitas.forceDelete', $item->id_aktivitas) }}" data-swal-confirm data-swal-title="Hapus Permanen" data-swal-text="Data akan dihapus permanen dan tidak dapat dikembalikan!" data-swal-confirm-btn="Ya, Hapus Permanen" data-swal-icon="warning">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus Permanen">
                                            <span class="material-symbols-outlined text-lg">delete_forever</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center opacity-30">
                                    <span class="material-symbols-outlined text-5xl mb-2 text-slate-400">delete</span>
                                    <p class="text-sm font-medium text-slate-500">Trash aktivitas kosong.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($items, 'hasPages') && $items->hasPages())
            <div class="px-6 py-4 border-t border-slate-200 flex items-center justify-between bg-slate-50">
                <p class="text-[11px] text-slate-500 font-bold uppercase tracking-wider">
                    Menampilkan {{ $items->firstItem() }} - {{ $items->lastItem() }} dari {{ $items->total() }} data
                </p>
                <div class="flex items-center gap-1">
                    {{ $items->links() }}
                </div>
            </div>
        @endif
    </div>
@endsection
