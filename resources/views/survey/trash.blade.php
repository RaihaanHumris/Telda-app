@extends('layouts.admin')

@section('content')
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs text-slate-500 mb-2 uppercase tracking-wider font-semibold">
                <span>Operasional</span>
                <span class="material-symbols-outlined text-[10px]">chevron_right</span>
                <span class="text-[#e1251b]">Survey Indibiz</span>
            </nav>
            <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight font-display">Survey Dihapus</h2>
            <p class="text-slate-500 mt-1">Daftar survey yang berada di tempat sampah.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('survey.index') }}" class="flex items-center gap-2 px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-lg text-sm font-semibold transition-colors shadow-xs">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                <span>Kembali ke Data Aktif</span>
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl overflow-hidden shadow-xs border border-slate-200">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200">
                        <th class="px-6 py-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider text-center">Petugas</th>
                        <th class="px-6 py-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Responden & Kontak</th>
                        <th class="px-6 py-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Kriteria</th>
                        <th class="px-6 py-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Hasil Survey</th>
                        <th class="px-6 py-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider text-right">Waktu Input</th>
                        <th class="px-6 py-4"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white text-sm">
                    @forelse ($items as $item)
                        <tr class="hover:bg-slate-50 transition-colors group">
                            <td class="px-6 py-4">
                                <div class="flex justify-center">
                                    @if($item->pengguna)
                                        @include('partials.avatar', ['user' => $item->pengguna, 'size' => 'sm', 'class' => 'ring-2 ring-slate-100 shadow-xs'])
                                    @endif
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-900">{{ $item->nama_responden }}</div>
                                <div class="flex items-center gap-1 text-[11px] text-slate-500 mt-0.5">
                                    <span class="material-symbols-outlined text-[12px]">call</span>
                                    {{ $item->no_telepon }}
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 bg-slate-100 text-slate-700 border border-slate-200 rounded-md text-[10px] font-semibold uppercase tracking-wider">
                                    {{ $item->kriteria }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                @php
                                    $badge = match(true) {
                                        str_contains(strtolower($item->hasil_survey), 'berminat') && !str_contains(strtolower($item->hasil_survey), 'tidak') => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        str_contains(strtolower($item->hasil_survey), 'pikir') => 'bg-amber-50 text-amber-700 border-amber-200',
                                        default => 'bg-rose-50 text-rose-700 border-rose-200'
                                    };
                                @endphp
                                <span class="px-2.5 py-1 rounded-md text-xs font-semibold border {{ $badge }}">
                                    {{ $item->hasil_survey }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-right">
                                <div class="text-slate-900 font-medium">{{ optional($item->tanggal_input)->format('d/m/y') }}</div>
                                <div class="text-[10px] text-slate-500">
                                    {{ optional($item->tanggal_input)->format('H:i') }} WITA
                                </div>
                            </td>

                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <form method="POST" action="{{ route('survey.restore', $item->id_survey) }}">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 bg-[#e1251b] hover:bg-[#c81e15] active:bg-[#b01710] text-white rounded-lg text-xs font-semibold transition-colors shadow-xs">
                                            <span class="text-white font-semibold">Pulihkan</span>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('survey.forceDelete', $item->id_survey) }}" data-swal-confirm data-swal-title="Hapus Permanen" data-swal-text="Data akan dihapus permanen dan tidak dapat dikembalikan!" data-swal-confirm-btn="Ya, Hapus Permanen" data-swal-icon="warning">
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
                            <td colspan="6" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center opacity-30">
                                    <span class="material-symbols-outlined text-6xl mb-3 text-slate-400">delete</span>
                                    <p class="text-base font-bold text-slate-600">Trash Kosong</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($items, 'hasPages') && $items->hasPages())
            <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">
                {{ $items->links() }}
            </div>
        @endif
    </div>
@endsection
