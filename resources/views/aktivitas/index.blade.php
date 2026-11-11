@extends('layouts.admin')

@section('content')
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs text-slate-500 mb-2 uppercase tracking-wider font-semibold">
                <span>Sistem</span>
                <span class="material-symbols-outlined text-[10px]">chevron_right</span>
                <span class="text-[#e1251b]">Log Aktivitas</span>
            </nav>
            <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight font-display">Aktivitas Sistem</h2>
            <p class="text-slate-500 mt-1">Pantau riwayat perubahan dan aktivitas operasional secara real-time.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('aktivitas.trash') }}" class="px-4 py-2 bg-white hover:bg-rose-50 hover:text-[#e1251b] hover:border-red-200 text-slate-700 border border-slate-300 rounded-lg font-semibold text-xs sm:text-sm transition-colors shadow-xs flex items-center gap-2">
                <span class="material-symbols-outlined text-base">delete_history</span>
                <span>Log Dihapus</span>
            </a>
            <a href="{{ route('aktivitas.print') }}" target="_blank" class="px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-lg font-semibold text-xs sm:text-sm transition-colors shadow-xs flex items-center gap-2">
                <span class="material-symbols-outlined text-base">print</span>
                <span>Cetak Laporan</span>
            </a>
            <a href="{{ route('aktivitas.create') }}" class="px-4 py-2 bg-[#e1251b] hover:bg-[#c81e15] active:bg-[#b01710] text-white rounded-lg font-semibold text-xs sm:text-sm transition-colors shadow-xs flex items-center gap-2">
                <span class="material-symbols-outlined text-base text-white">add</span>
                <span class="text-white font-semibold">Input Aktivitas</span>
            </a>
        </div>
    </div>

    <div class="flex justify-between items-center mb-4">
        <div class="text-xs text-slate-500 font-medium">
            Menampilkan data log aktivitas sistem terbaru.
        </div>
        <form method="GET" action="{{ route('aktivitas.index') }}" class="flex items-center gap-2">
            <span class="text-xs text-slate-600 font-bold">Tampilkan:</span>
            <select name="limit" onchange="this.form.submit()" class="border-slate-300 rounded-lg text-xs focus:ring-1 focus:ring-[#e1251b] focus:border-[#e1251b] py-1 px-2.5 bg-white w-24">
                <option value="5" {{ request('limit') == 5 ? 'selected' : '' }}>5</option>
                <option value="10" {{ request('limit') == 10 || !request('limit') ? 'selected' : '' }}>10</option>
                <option value="20" {{ request('limit') == 20 ? 'selected' : '' }}>20</option>
                <option value="25" {{ request('limit') == 25 ? 'selected' : '' }}>25</option>
            </select>
        </form>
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
                        <th class="px-6 py-4"></th>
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
                                        <div class="text-[10px] text-[#e1251b] font-semibold uppercase tracking-wider">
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
                                <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <form method="POST" action="{{ route('aktivitas.destroy', $item) }}" data-swal-confirm data-swal-title="Hapus Log" data-swal-text="Pindahkan log ke tempat sampah?" data-swal-confirm-btn="Ya, hapus" data-swal-icon="warning">
                                        @csrf
                                        @method('DELETE')
                                        <button class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus">
                                            <span class="material-symbols-outlined text-sm">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center opacity-30">
                                    <span class="material-symbols-outlined text-5xl mb-2 text-slate-400">history_toggle_off</span>
                                    <p class="text-sm font-medium text-slate-500">Belum ada data aktivitas tersedia.</p>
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
