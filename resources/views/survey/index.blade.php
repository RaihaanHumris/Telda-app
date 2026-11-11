@extends('layouts.admin')

@section('content')
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs text-slate-500 mb-2 uppercase tracking-wider font-semibold">
                <span>Operasional</span>
                <span class="material-symbols-outlined text-[10px]">chevron_right</span>
                <span class="text-[#e1251b]">Survey Indibiz</span>
            </nav>
            <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight font-display">Data Survey</h2>
            <p class="text-slate-500 mt-1">
                @can('admin')
                    Manajemen seluruh data survey dari semua petugas di lapangan.
                @else
                    Daftar hasil survey yang telah Anda kumpulkan.
                @endcan
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('survey.trash') }}" class="px-4 py-2 bg-white hover:bg-rose-50 hover:text-[#e1251b] hover:border-red-200 text-slate-700 border border-slate-300 rounded-lg font-semibold text-xs sm:text-sm transition-colors shadow-xs flex items-center gap-2">
                <span class="material-symbols-outlined text-base">delete_history</span>
                <span>Data Dihapus</span>
            </a>

            <a href="{{ route('survey.print', request()->query()) }}" target="_blank" class="px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-lg font-semibold text-xs sm:text-sm transition-colors shadow-xs flex items-center gap-2">
                <span class="material-symbols-outlined text-base">print</span>
                <span>Cetak Laporan</span>
            </a>

            <a href="{{ route('survey.create') }}" class="px-4 py-2 bg-[#e1251b] hover:bg-[#c81e15] active:bg-[#b01710] text-white rounded-lg font-semibold text-xs sm:text-sm transition-colors shadow-xs flex items-center gap-2">
                <span class="material-symbols-outlined text-base text-white">add</span>
                <span class="text-white font-semibold">Input Survey Baru</span>
            </a>
        </div>
    </div>
    {{-- Overview Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <!-- Total Survey -->
        <div class="p-5 bg-white rounded-xl shadow-xs border border-slate-200">
            <p class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Total Survey</p>
            <h3 class="text-2xl font-extrabold mt-1 text-slate-900 font-display">{{ number_format($totalSurvey) }}</h3>
            <div class="mt-2 text-[10px] text-[#e1251b] font-bold flex items-center gap-1 uppercase tracking-wider">
                <span class="material-symbols-outlined text-xs fill-icon">poll</span> Semua Responden
            </div>
        </div>
        <!-- Berminat -->
        <div class="p-5 bg-white rounded-xl shadow-xs border border-slate-200">
            <p class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Berminat</p>
            <h3 class="text-2xl font-extrabold mt-1 text-emerald-600 font-display">{{ number_format($berminatCount) }}</h3>
            <div class="mt-2 text-[10px] text-emerald-600 font-bold flex items-center gap-1 uppercase tracking-wider">
                <span class="material-symbols-outlined text-xs fill-icon">check_circle</span> Tertarik Layanan
            </div>
        </div>
        <!-- Pikir-pikir -->
        <div class="p-5 bg-white rounded-xl shadow-xs border border-slate-200">
            <p class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Pikir-pikir</p>
            <h3 class="text-2xl font-extrabold mt-1 text-amber-600 font-display">{{ number_format($pikirCount) }}</h3>
            <div class="mt-2 text-[10px] text-amber-600 font-bold flex items-center gap-1 uppercase tracking-wider">
                <span class="material-symbols-outlined text-xs fill-icon">pending</span> Pertimbangan
            </div>
        </div>
        <!-- Tidak Berminat -->
        <div class="p-5 bg-white rounded-xl shadow-xs border border-slate-200">
            <p class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Tidak Berminat</p>
            <h3 class="text-2xl font-extrabold mt-1 text-[#e1251b] font-display">{{ number_format($tidakBerminatCount) }}</h3>
            <div class="mt-2 text-[10px] text-[#e1251b] font-bold flex items-center gap-1 uppercase tracking-wider">
                <span class="material-symbols-outlined text-xs fill-icon">cancel</span> Menolak Layanan
            </div>
        </div>
    </div>

    <form method="GET" action="{{ route('survey.index') }}" class="flex flex-wrap items-center gap-3 mb-6 p-4 bg-white rounded-xl shadow-xs border border-slate-200">
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-slate-400">calendar_month</span>
            <select name="bulan" class="border-slate-300 rounded-lg text-sm focus:ring-1 focus:ring-[#e1251b] focus:border-[#e1251b] w-36">
                <option value="">Bulan...</option>
                @php
                    $months = ['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'];
                @endphp
                @foreach($months as $key => $name)
                    <option value="{{ $key }}" {{ request('bulan') == $key ? 'selected' : '' }}>{{ $name }}</option>
                @endforeach
            </select>
            <select name="tahun" class="border-slate-300 rounded-lg text-sm focus:ring-1 focus:ring-[#e1251b] focus:border-[#e1251b] w-28">
                <option value="">Tahun...</option>
                @php $currentYear = date('Y'); @endphp
                @foreach(range($currentYear, $currentYear - 5) as $y)
                    <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-slate-400">category</span>
            <select name="tipe" class="border-slate-300 rounded-lg text-sm focus:ring-1 focus:ring-[#e1251b] focus:border-[#e1251b] w-48">
                <option value="">Semua Hasil Survey</option>
                <option value="berminat" {{ request('tipe') == 'berminat' ? 'selected' : '' }}>Berminat</option>
                <option value="pikir-pikir" {{ request('tipe') == 'pikir-pikir' ? 'selected' : '' }}>Pikir-pikir</option>
                <option value="tidak berminat" {{ request('tipe') == 'tidak berminat' ? 'selected' : '' }}>Tidak Berminat</option>
            </select>
        </div>

        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-slate-400">group</span>
            <select name="petugas" class="border-slate-300 rounded-lg text-sm focus:ring-1 focus:ring-[#e1251b] focus:border-[#e1251b] w-48">
                <option value="">Semua Petugas</option>
                @foreach($usersList as $u)
                    <option value="{{ $u->id_pengguna }}" {{ request('petugas') == $u->id_pengguna ? 'selected' : '' }}>{{ $u->nama_lengkap }}</option>
                @endforeach
            </select>
        </div>
        
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-slate-400">format_list_bulleted</span>
            <select name="limit" onchange="this.form.submit()" class="border-slate-300 rounded-lg text-sm focus:ring-1 focus:ring-[#e1251b] focus:border-[#e1251b] w-28">
                <option value="5" {{ request('limit') == 5 ? 'selected' : '' }}>5 Data</option>
                <option value="10" {{ request('limit') == 10 || !request('limit') ? 'selected' : '' }}>10 Data</option>
                <option value="20" {{ request('limit') == 20 ? 'selected' : '' }}>20 Data</option>
                <option value="25" {{ request('limit') == 25 ? 'selected' : '' }}>25 Data</option>
            </select>
        </div>

        <button type="submit" class="px-4 py-2 bg-[#e1251b] hover:bg-[#c81e15] active:bg-[#b01710] text-white rounded-lg text-sm font-semibold transition-colors shadow-xs">
            <span class="text-white font-semibold">Filter</span>
        </button>
        @if(request('bulan') || request('tahun') || request('tipe') || request('petugas') || request('limit'))
            <a href="{{ route('survey.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-semibold transition-colors">Reset</a>
        @endif
    </form>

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
                                <div class="flex flex-col gap-1">
                                    <span class="inline-block px-2 py-0.5 w-max bg-slate-100 text-slate-700 rounded text-[10px] font-semibold border border-slate-200 uppercase tracking-wider">
                                        {{ $item->kriteria }}
                                    </span>
                                    @if($item->kecamatan)
                                        <div class="text-[11px] font-semibold text-[#e1251b] flex items-center gap-0.5">
                                            <span class="material-symbols-outlined text-[12px] fill-icon">location_on</span>
                                            {{ $item->kecamatan }}
                                        </div>
                                    @endif
                                    @if($item->alamat_detail)
                                        <div class="text-[10px] text-slate-500 line-clamp-1 max-w-[200px]" title="{{ $item->alamat_detail }}">
                                            {{ $item->alamat_detail }}
                                        </div>
                                    @endif
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                @php
                                    $statusStyle = match(strtolower($item->hasil_survey)) {
                                        'berminat' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'pikir-pikir' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'tidak berminat' => 'bg-red-50 text-[#e1251b] border-red-200',
                                        default => 'bg-slate-100 text-slate-700 border-slate-200'
                                    };
                                @endphp
                                <span class="{{ $statusStyle }} px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border">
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
                                    <form method="POST" action="{{ route('survey.destroy', $item->id_survey) }}" data-swal-confirm data-swal-title="Hapus Survey" data-swal-text="Pindahkan data ke tempat sampah?" data-swal-confirm-btn="Ya, hapus" data-swal-icon="warning">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-[#e1251b] hover:bg-red-50 rounded-lg transition-colors" title="Hapus (Pindah ke Trash)">
                                            <span class="material-symbols-outlined text-lg">delete_sweep</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center opacity-30">
                                    <span class="material-symbols-outlined text-6xl mb-3 text-slate-400">query_stats</span>
                                    <p class="text-base font-bold text-slate-700">Data Survey Kosong</p>
                                    <p class="text-xs text-slate-500">Mulai kumpulkan data dari lapangan hari ini.</p>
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
