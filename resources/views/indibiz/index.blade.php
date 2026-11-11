@extends('layouts.admin')

@section('content')
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
        <div>
            <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 font-display">Data Indibiz</h2>
            <p class="text-slate-500 mt-1">
                @can('admin')
                    Kelola langganan layanan korporat dan profil klien regional Labuan Bajo.
                @else
                    Menampilkan data langganan milik Anda.
                @endcan
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('indibiz.trash') }}" class="px-4 py-2 bg-white hover:bg-rose-50 hover:text-[#e1251b] hover:border-red-200 text-slate-700 border border-slate-300 rounded-lg font-semibold text-xs sm:text-sm transition-colors shadow-xs flex items-center gap-2">
                <span class="material-symbols-outlined text-base">delete_history</span>
                <span>Data Dihapus</span>
            </a>
            <a href="{{ route('indibiz.print', request()->query()) }}" target="_blank" class="px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-lg font-semibold text-xs sm:text-sm transition-colors shadow-xs flex items-center gap-2">
                <span class="material-symbols-outlined text-base">print</span>
                <span>Cetak Laporan</span>
            </a>
            <a href="{{ route('indibiz.create') }}" class="px-4 py-2 bg-[#e1251b] hover:bg-[#c81e15] active:bg-[#b01710] text-white rounded-lg font-semibold text-xs sm:text-sm transition-colors shadow-xs flex items-center gap-2">
                <span class="material-symbols-outlined text-base text-white">add</span>
                <span class="text-white font-semibold">Tambah Rekaman Baru</span>
            </a>
        </div>
    </div>

    {{-- Overview Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <!-- Total Klien -->
        <div class="p-5 bg-white rounded-xl shadow-xs border border-slate-200">
            <p class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Total Klien</p>
            <h3 class="text-2xl font-extrabold mt-1 text-slate-900 font-display">{{ number_format($totalIndibiz) }}</h3>
            <div class="mt-2 text-[10px] text-[#e1251b] font-bold flex items-center gap-1 uppercase tracking-wider">
                <span class="material-symbols-outlined text-xs fill-icon">corporate_fare</span> Semua Perusahaan
            </div>
        </div>
        <!-- Aktif -->
        <div class="p-5 bg-white rounded-xl shadow-xs border border-slate-200">
            <p class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Layanan Aktif</p>
            <h3 class="text-2xl font-extrabold mt-1 text-emerald-600 font-display">{{ number_format($aktifCount) }}</h3>
            <div class="mt-2 text-[10px] text-emerald-600 font-bold flex items-center gap-1 uppercase tracking-wider">
                <span class="material-symbols-outlined text-xs fill-icon">check_circle</span> Berlangganan Aktif
            </div>
        </div>
        <!-- Nonaktif -->
        <div class="p-5 bg-white rounded-xl shadow-xs border border-slate-200">
            <p class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Layanan Nonaktif</p>
            <h3 class="text-2xl font-extrabold mt-1 text-rose-600 font-display">{{ number_format($nonaktifCount) }}</h3>
            <div class="mt-2 text-[10px] text-rose-600 font-bold flex items-center gap-1 uppercase tracking-wider">
                <span class="material-symbols-outlined text-xs fill-icon">cancel</span> Tidak Berlangganan
            </div>
        </div>
    </div>

    <form method="GET" action="{{ route('indibiz.index') }}" class="flex flex-wrap items-center gap-3 mb-6 p-4 bg-white rounded-xl shadow-xs border border-slate-200">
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
            <input type="text" name="tipe" value="{{ request('tipe') }}" placeholder="Tipe Layanan..." class="border-slate-300 rounded-lg text-sm focus:ring-1 focus:ring-[#e1251b] focus:border-[#e1251b] w-48">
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
            <a href="{{ route('indibiz.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-semibold transition-colors">Reset</a>
        @endif
    </form>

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
                                <p class="text-[10px] text-slate-500">{{ optional($item->tanggal_input)->format('d M Y') }}</p>
                            </td>
                            <td class="px-6 py-5 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <form method="POST" action="{{ route('indibiz.destroy', $item->id_indibiz) }}" data-swal-confirm data-swal-title="Hapus Indibiz" data-swal-text="Pindahkan data ke tempat sampah?" data-swal-confirm-btn="Ya, hapus" data-swal-icon="warning">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus Data">
                                            <span class="material-symbols-outlined text-lg">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center gap-2 opacity-30">
                                    <span class="material-symbols-outlined text-4xl text-slate-400">database_off</span>
                                    <p class="text-slate-500 text-sm">Belum ada data Indibiz yang tercatat.</p>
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
