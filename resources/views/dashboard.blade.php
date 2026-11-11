@extends('layouts.admin')

@push('head')
    <style>
        #dashboardMap { min-height: 420px; z-index: 1; }
        .gm-style .gm-style-iw-c {
            padding: 0 !important;
            border-radius: 12px !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1) !important;
            border: 1px solid #cbd5e1 !important;
        }
        .gm-style .gm-style-iw-d {
            overflow: hidden !important;
            padding: 0 !important;
        }
        .gm-style .gm-style-iw-tc::after {
            background: #ffffff !important;
        }
    </style>
@endpush

@php
    $greeting = match (true) {
        now()->hour < 11 => 'Selamat pagi',
        now()->hour < 15 => 'Selamat siang',
        now()->hour < 18 => 'Selamat sore',
        default => 'Selamat malam',
    };
    $breakdownLabels = $surveyBreakdown->keys()->values();
    $breakdownValues = $surveyBreakdown->values();
@endphp

@section('content')
<div class="space-y-6">

    <!-- Header & Action Row -->
    <div class="bg-white rounded-xl p-5 sm:p-6 border border-slate-200 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1.5">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#e1251b] bg-red-50 px-2.5 py-0.5 rounded-md border border-red-200">
                    {{ now()->translatedFormat('l, d F Y') }}
                </span>
                <span class="text-slate-300">·</span>
                <span class="text-xs font-medium text-slate-500">Telkom Daerah Labuan Bajo</span>
            </div>
            <h2 class="text-2xl font-bold font-display text-slate-900 tracking-tight">
                {{ $greeting }}, {{ $user->nama_lengkap }}
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Ringkasan pemantauan survei potensi pasar dan penetrasi pelanggan Indibiz terkini.
            </p>
        </div>

        <!-- Action Buttons (Solid Telkom Red dengan Teks Putih) -->
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('survey.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#e1251b] hover:bg-[#c81e15] active:bg-[#b01710] text-white rounded-lg text-xs sm:text-sm font-semibold transition-colors shadow-xs">
                <span class="material-symbols-outlined text-base text-white">add_circle</span>
                <span class="text-white font-semibold">Input Survei</span>
            </a>
            <a href="{{ route('indibiz.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#e1251b] hover:bg-[#c81e15] active:bg-[#b01710] text-white rounded-lg text-xs sm:text-sm font-semibold transition-colors shadow-xs">
                <span class="material-symbols-outlined text-base text-white">add_business</span>
                <span class="text-white font-semibold">Input Indibiz</span>
            </a>
            @if($isAdmin)
                <a href="{{ route('survey.print') }}" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-[#e1251b] hover:bg-[#c81e15] active:bg-[#b01710] text-white rounded-lg text-xs sm:text-sm font-semibold transition-colors shadow-xs" title="Cetak Laporan Survei">
                    <span class="material-symbols-outlined text-base text-white">print</span>
                    <span class="text-white font-semibold">Cetak</span>
                </a>
            @endif
        </div>
    </div>

    <!-- KPI Metric Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        
        <!-- Card 1: Total Survei -->
        <a href="{{ route('survey.index') }}" class="group bg-white rounded-xl p-5 border border-slate-200 shadow-xs hover:border-[#e1251b] transition-colors flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Survei</span>
                    <div class="w-8 h-8 rounded-lg bg-red-50 text-[#e1251b] flex items-center justify-center">
                        <span class="material-symbols-outlined text-lg">fact_check</span>
                    </div>
                </div>
                <div class="text-3xl font-extrabold font-display text-slate-900 tabular-nums">
                    {{ number_format($surveyTotal) }}
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <span>{{ $surveyBreakdown['berminat'] ?? 0 }} Berminat</span>
                <span class="font-semibold text-[#e1251b] group-hover:underline flex items-center gap-0.5">
                    Detail <span class="material-symbols-outlined text-sm">chevron_right</span>
                </span>
            </div>
        </a>

        <!-- Card 2: Data Indibiz -->
        <a href="{{ route('indibiz.index') }}" class="group bg-white rounded-xl p-5 border border-slate-200 shadow-xs hover:border-[#e1251b] transition-colors flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Data Indibiz</span>
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center">
                        <span class="material-symbols-outlined text-lg">dataset</span>
                    </div>
                </div>
                <div class="text-3xl font-extrabold font-display text-slate-900 tabular-nums">
                    {{ number_format($indibizTotal) }}
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="inline-flex items-center gap-1 text-emerald-700 font-semibold bg-emerald-50 px-2 py-0.5 rounded-md">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    {{ $indibizAktif }} Aktif
                </span>
                <span class="font-semibold text-[#e1251b] group-hover:underline flex items-center gap-0.5">
                    Detail <span class="material-symbols-outlined text-sm">chevron_right</span>
                </span>
            </div>
        </a>

        <!-- Card 3: Target Bulanan -->
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Target Bulanan</span>
                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center">
                        <span class="material-symbols-outlined text-lg">trending_up</span>
                    </div>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold font-display text-slate-900 tabular-nums">{{ $achievementPercent }}%</span>
                    <span class="text-xs text-slate-500">dari {{ number_format($targetBulan) }} survei</span>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100">
                <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                    <div class="bg-[#e1251b] h-full rounded-full" style="width: {{ min(100, $achievementPercent) }}%"></div>
                </div>
                <div class="flex justify-between items-center text-[11px] text-slate-500 mt-1.5 font-medium">
                    <span>Progres target wilayah</span>
                    <span>{{ $surveyTotal }} / {{ $targetBulan }}</span>
                </div>
            </div>
        </div>

        <!-- Card 4: Log Aktivitas (Admin) atau Skor Kinerja (Officer) -->
        @if ($isAdmin)
            <a href="{{ route('aktivitas.index') }}" class="group bg-white rounded-xl p-5 border border-slate-200 shadow-xs hover:border-[#e1251b] transition-colors flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Aktivitas Sistem</span>
                        <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center">
                            <span class="material-symbols-outlined text-lg">history</span>
                        </div>
                    </div>
                    <div class="text-3xl font-extrabold font-display text-slate-900 tabular-nums">
                        {{ number_format($aktivitasTotal) }}
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                    <span>Audit trail operasional</span>
                    <span class="font-semibold text-[#e1251b] group-hover:underline flex items-center gap-0.5">
                        Lihat Log <span class="material-symbols-outlined text-sm">chevron_right</span>
                    </span>
                </div>
            </a>
        @else
            @php
                $myPerformance = $leaderboard->firstWhere('pengguna.id_pengguna', auth()->user()->id_pengguna);
            @endphp
            <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Skor Kinerja Saya</span>
                        <div class="w-8 h-8 rounded-lg bg-red-50 text-[#e1251b] flex items-center justify-center">
                            <span class="material-symbols-outlined text-lg">military_tech</span>
                        </div>
                    </div>
                    <div class="text-3xl font-extrabold font-display text-[#e1251b] tabular-nums">
                        {{ number_format($myPerformance['score'] ?? 0) }}
                        <span class="text-xs font-normal text-slate-500">poin</span>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                    <span>Konversi: <b>{{ $myPerformance['conversion_rate'] ?? 0 }}%</b></span>
                    <span class="text-emerald-600 font-semibold">{{ $myPerformance['total_indibiz_aktif'] ?? 0 }} Indibiz Aktif</span>
                </div>
            </div>
        @endif

    </div>

    <!-- Charts Row: Tren Volume & Distribusi Survei -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        
        <!-- Tren Input Data Chart (8 Kolom) -->
        <div class="lg:col-span-8 bg-white rounded-xl p-5 sm:p-6 border border-slate-200 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                <div>
                    <h3 class="font-display font-bold text-base text-slate-900">Tren Volume Data Lapangan</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Perbandingan jumlah input Survei vs Indibiz</p>
                </div>
                
                <!-- Period Toggle (Solid Telkom Red saat Aktif dengan Teks Putih) -->
                <div class="inline-flex bg-slate-100 p-1 rounded-lg border border-slate-200 self-start sm:self-auto" id="chartPeriodToggle">
                    <button type="button" data-period="week" class="chart-period-btn px-3 py-1.5 text-xs font-semibold rounded-md bg-[#e1251b] text-white transition-colors">
                        Mingguan
                    </button>
                    <button type="button" data-period="month" class="chart-period-btn px-3 py-1.5 text-xs font-semibold rounded-md text-slate-700 hover:text-slate-900 transition-colors">
                        Bulanan
                    </button>
                </div>
            </div>

            <div id="dashTrendChart" class="w-full min-h-[290px]"></div>
        </div>

        <!-- Distribusi Hasil Survei (4 Kolom) -->
        <div class="lg:col-span-4 bg-white rounded-xl p-5 sm:p-6 border border-slate-200 shadow-xs flex flex-col justify-between">
            <div>
                <h3 class="font-display font-bold text-base text-slate-900">Distribusi Hasil Survei</h3>
                <p class="text-xs text-slate-500 mt-0.5">Proporsi tanggapan dari {{ number_format($surveyTotal) }} responden</p>
                
                <div class="py-2">
                    <div id="dashDonutChart" class="min-h-[210px] flex items-center justify-center"></div>
                    @if ($surveyBreakdown->isEmpty())
                        <div class="py-12 text-center text-xs text-slate-400">
                            Belum ada rekaman hasil survei.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Ringkasan List -->
            @if (!$surveyBreakdown->isEmpty())
                <div class="pt-4 border-t border-slate-100 space-y-2 text-xs">
                    @foreach($surveyBreakdown as $status => $count)
                        @php
                            $dotColor = match(strtolower($status)) {
                                'berminat' => 'bg-emerald-500',
                                'pikir-pikir' => 'bg-amber-500',
                                'tidak berminat' => 'bg-[#e1251b]',
                                default => 'bg-slate-400'
                            };
                            $pct = $surveyTotal > 0 ? round(($count / $surveyTotal) * 100, 1) : 0;
                        @endphp
                        <div class="flex items-center justify-between text-slate-600">
                            <span class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full {{ $dotColor }}"></span>
                                <span class="capitalize">{{ $status }}</span>
                            </span>
                            <span class="font-semibold text-slate-900">{{ number_format($count) }} <span class="text-slate-400 font-normal">({{ $pct }}%)</span></span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>

    <!-- Leaderboard Tim Lapangan -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[#e1251b] text-xl">leaderboard</span>
                    <h3 class="font-display font-bold text-base text-slate-900">Klasemen Performa Tim Officer</h3>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">Peringkat kontribusi petugas berdasarkan akumulasi survei dan penutupan layanan aktif.</p>
            </div>
            
            <div class="text-[11px] font-medium text-slate-600 bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-200 self-start sm:self-auto flex items-center gap-1.5">
                <span class="material-symbols-outlined text-sm text-slate-400">info</span>
                <span>Formula: <b>10 poin</b>/survei + <b>50 poin</b>/Indibiz aktif</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="py-3 px-4 w-16 text-center">Posisi</th>
                        <th class="py-3 px-4">Nama Petugas</th>
                        <th class="py-3 px-4 text-center">Total Survei</th>
                        <th class="py-3 px-4 text-center">Indibiz Aktif</th>
                        <th class="py-3 px-4 text-center">Tingkat Konversi</th>
                        <th class="py-3 px-4 text-right">Skor Kinerja</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($leaderboard as $index => $item)
                        @php
                            $rank = $index + 1;
                            $isCurrentUser = $item['pengguna']->id_pengguna === auth()->user()->id_pengguna;
                        @endphp
                        <tr class="hover:bg-slate-50 transition-colors {{ $isCurrentUser ? 'bg-red-50/40' : '' }}">
                            <!-- Kolom Peringkat -->
                            <td class="py-3.5 px-4 text-center font-bold">
                                @if($rank === 1)
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-amber-100 text-amber-800 text-xs font-bold border border-amber-300">
                                        1
                                    </span>
                                @elseif($rank === 2)
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-slate-200 text-slate-800 text-xs font-bold border border-slate-300">
                                        2
                                    </span>
                                @elseif($rank === 3)
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-amber-50 text-amber-900 text-xs font-bold border border-amber-200">
                                        3
                                    </span>
                                @else
                                    <span class="text-slate-500 font-semibold">{{ $rank }}</span>
                                @endif
                            </td>

                            <!-- Nama Petugas -->
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    @if ($item['pengguna']->foto)
                                        <img src="{{ $item['pengguna']->foto_url }}" alt="Profile" class="w-8 h-8 rounded-lg object-cover border border-slate-200">
                                    @else
                                        <div class="w-8 h-8 rounded-lg bg-[#e1251b] text-white font-bold flex items-center justify-center text-xs">
                                            {{ $item['pengguna']->inisial() }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="font-semibold text-slate-900 text-sm">{{ $item['pengguna']->nama_lengkap }}</span>
                                            @if($isCurrentUser)
                                                <span class="text-[10px] bg-[#e1251b] text-white px-1.5 py-0.2 rounded font-semibold uppercase tracking-wider">Anda</span>
                                            @endif
                                        </div>
                                        <span class="text-[11px] text-slate-500 uppercase tracking-wider font-medium">{{ $item['pengguna']->role }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Total Survei -->
                            <td class="py-3.5 px-4 text-center font-semibold text-slate-800 tabular-nums">
                                {{ number_format($item['total_surveys']) }}
                            </td>

                            <!-- Indibiz Aktif -->
                            <td class="py-3.5 px-4 text-center tabular-nums">
                                <span class="inline-flex items-center gap-1 font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md">
                                    {{ number_format($item['total_indibiz_aktif']) }}
                                </span>
                            </td>

                            <!-- Rasio Konversi -->
                            <td class="py-3.5 px-4 text-center">
                                <div class="inline-flex items-center gap-1 text-xs font-semibold text-slate-700">
                                    <span>{{ $item['conversion_rate'] }}%</span>
                                </div>
                            </td>

                            <!-- Skor Performa -->
                            <td class="py-3.5 px-4 text-right">
                                <span class="font-extrabold text-sm text-slate-900 tabular-nums">{{ number_format($item['score']) }}</span>
                                <span class="text-[10px] text-slate-400 font-medium"> pts</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-slate-400 text-xs">
                                Belum ada data kontribusi yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Feed Operasional: Survei Terbaru & Log Aktivitas -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        
        <!-- Survei Terbaru -->
        <div class="bg-white rounded-xl p-5 sm:p-6 border border-slate-200 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="font-display font-bold text-base text-slate-900">Survei Lapangan Terbaru</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Input data survei responden terkini</p>
                    </div>
                    <a href="{{ route('survey.index') }}" class="text-xs font-semibold text-[#e1251b] hover:text-[#c81e15] hover:underline">
                        Lihat semua
                    </a>
                </div>

                <div class="space-y-3">
                    @forelse ($surveyTerbaru as $s)
                        @php
                            $badgeStyle = match(strtolower($s->hasil_survey)) {
                                'berminat' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'pikir-pikir' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'tidak berminat' => 'bg-red-50 text-[#e1251b] border-red-200',
                                default => 'bg-slate-100 text-slate-700 border-slate-200'
                            };
                        @endphp
                        <div class="p-3 rounded-lg border border-slate-100 hover:border-slate-200 hover:bg-slate-50 transition-colors flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-red-50 text-[#e1251b] font-bold flex items-center justify-center text-xs shrink-0">
                                    {{ strtoupper(substr($s->nama_responden, 0, 2)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold text-slate-900 truncate">{{ $s->nama_responden }}</p>
                                    <p class="text-[11px] text-slate-500 truncate">
                                        {{ $s->kecamatan ? 'Kec. ' . $s->kecamatan . ' · ' : '' }}{{ optional($s->tanggal_input)->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                            <span class="text-[10px] font-semibold uppercase px-2 py-0.5 rounded-md border shrink-0 {{ $badgeStyle }}">
                                {{ $s->hasil_survey }}
                            </span>
                        </div>
                    @empty
                        <div class="py-8 text-center text-xs text-slate-400">
                            Belum ada entri data survei.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Log Aktivitas Terkini -->
        <div class="bg-white rounded-xl p-5 sm:p-6 border border-slate-200 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="font-display font-bold text-base text-slate-900">Log Aktivitas Operasional</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Riwayat tindakan pengguna dalam sistem</p>
                    </div>
                    @if ($isAdmin)
                        <a href="{{ route('aktivitas.index') }}" class="text-xs font-semibold text-[#e1251b] hover:text-[#c81e15] hover:underline">
                            Lihat semua
                        </a>
                    @endif
                </div>

                <div class="space-y-3">
                    @forelse ($aktivitasTerbaru as $a)
                        <div class="p-3 rounded-lg border border-slate-100 hover:border-slate-200 hover:bg-slate-50 transition-colors flex items-start gap-3">
                            <div class="w-2 h-2 rounded-full bg-[#e1251b] mt-1.5 shrink-0"></div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-semibold text-slate-900 leading-snug">{{ $a->nama_aktivitas }}</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">
                                    {{ $a->pengguna?->nama_lengkap ?? 'Sistem' }} · {{ optional($a->tanggal_aktivitas)->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-xs text-slate-400">
                            Belum ada rekaman aktivitas terkini.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    <!-- Peta Sebaran Koordinat Labuan Bajo -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[#e1251b] text-xl">map</span>
                    <h3 class="font-display font-bold text-base text-slate-900">Peta Sebaran Koordinat Telda Labuan Bajo</h3>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">Visualisasi titik sebaran lokasi survei lapangan & pelanggan Indibiz</p>
            </div>

            <!-- Legenda Marker -->
            <div class="flex flex-wrap items-center gap-3 text-xs text-slate-600 font-medium">
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                    <span>Berminat / Aktif</span>
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    <span>Pikir-pikir</span>
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#e1251b]"></span>
                    <span>Tidak Berminat / Nonaktif</span>
                </span>
            </div>
        </div>

        <div class="h-[420px] w-full bg-slate-100">
            <div id="dashboardMap" class="w-full h-full"></div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    const chartData = {
        week: @json($chartWeekly),
        month: @json($chartMonthly),
    };
    const breakdownLabels = @json($breakdownLabels);
    const breakdownValues = @json($breakdownValues);
    const mapLocations = @json($mapLocations);

    document.addEventListener('DOMContentLoaded', function () {
        // Tren Input Chart (Solid Area Chart: Merah Telkom & Hijau)
        let currentPeriod = 'week';
        let trendChart = null;

        const renderTrend = (period) => {
            const data = chartData[period];
            const options = {
                chart: { 
                    type: 'area', 
                    height: 290, 
                    toolbar: { show: false }, 
                    fontFamily: 'Inter, sans-serif',
                    zoom: { enabled: false }
                },
                colors: ['#e1251b', '#059669'],
                series: [
                    { name: 'Survei', data: data.survey },
                    { name: 'Indibiz', data: data.indibiz },
                ],
                xaxis: { 
                    categories: data.labels, 
                    axisBorder: { show: false }, 
                    axisTicks: { show: false },
                    labels: {
                        style: { colors: '#64748b', fontSize: '11px', fontWeight: 500 }
                    }
                },
                yaxis: {
                    labels: {
                        style: { colors: '#64748b', fontSize: '11px' }
                    }
                },
                stroke: { curve: 'smooth', width: 2.5 },
                fill: { 
                    type: 'solid', 
                    opacity: 0.12
                },
                dataLabels: { enabled: false },
                grid: { 
                    borderColor: '#f1f5f9', 
                    strokeDashArray: 3,
                    xaxis: { lines: { show: false } }
                },
                legend: { 
                    position: 'top', 
                    horizontalAlign: 'right',
                    fontSize: '12px',
                    fontWeight: 600,
                    markers: { radius: 3 }
                },
                tooltip: { 
                    theme: 'light',
                    y: {
                        formatter: function (val) {
                            return val + " data";
                        }
                    }
                },
            };

            if (trendChart) {
                trendChart.updateOptions(options);
            } else {
                trendChart = new ApexCharts(document.querySelector('#dashTrendChart'), options);
                trendChart.render();
            }
        };

        renderTrend('week');

        // Toggle Period buttons: Merah Telkom saat aktif dengan teks putih
        document.querySelectorAll('.chart-period-btn').forEach((btn) => {
            btn.addEventListener('click', function () {
                const period = btn.dataset.period;
                if (period === currentPeriod) return;
                currentPeriod = period;

                document.querySelectorAll('.chart-period-btn').forEach((b) => {
                    b.className = 'chart-period-btn px-3 py-1.5 text-xs font-semibold rounded-md text-slate-700 hover:text-slate-900 transition-colors';
                });

                btn.className = 'chart-period-btn px-3 py-1.5 text-xs font-semibold rounded-md bg-[#e1251b] text-white transition-colors';
                renderTrend(period);
            });
        });

        // Donut Chart
        if (breakdownValues.length && document.querySelector('#dashDonutChart')) {
            new ApexCharts(document.querySelector('#dashDonutChart'), {
                chart: { 
                    type: 'donut', 
                    height: 220, 
                    fontFamily: 'Inter, sans-serif' 
                },
                labels: breakdownLabels.map(l => l.charAt(0).toUpperCase() + l.slice(1)),
                series: breakdownValues,
                colors: ['#10b981', '#f59e0b', '#e1251b', '#64748b'],
                legend: { show: false },
                stroke: { width: 2, colors: ['#ffffff'] },
                plotOptions: { 
                    pie: { 
                        donut: { 
                            size: '72%', 
                            labels: { 
                                show: true, 
                                total: { 
                                    show: true, 
                                    label: 'Total',
                                    fontSize: '12px',
                                    color: '#64748b',
                                    formatter: function (w) {
                                        return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                    }
                                } 
                            } 
                        } 
                    } 
                },
                dataLabels: { enabled: false },
                tooltip: { theme: 'light' }
            }).render();
        }

        // Google Maps Initialization
        window.initDashboardMap = function() {
            const defaultLat = -8.4908;
            const defaultLng = 119.8824;
            const mapContainer = document.getElementById('dashboardMap');
            if (!mapContainer) return;

            const dashboardMap = new google.maps.Map(mapContainer, {
                zoom: 13,
                center: { lat: defaultLat, lng: defaultLng },
                mapTypeControl: false,
                streetViewControl: false,
                fullscreenControl: true,
                styles: [
                    { featureType: "poi", elementType: "labels", stylers: [{ visibility: "off" }] }
                ]
            });

            const bounds = new google.maps.LatLngBounds();
            let hasMarkers = false;

            mapLocations.forEach(loc => {
                let markerColor = '#64748b'; // slate
                if (loc.status === 'berminat' || loc.status === 'aktif') {
                    markerColor = '#10b981'; // emerald
                } else if (loc.status === 'pikir-pikir') {
                    markerColor = '#f59e0b'; // amber
                } else if (loc.status === 'tidak berminat' || loc.status === 'nonaktif') {
                    markerColor = '#e1251b'; // Telkom red
                }

                const markerIcon = {
                    path: 'M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z',
                    fillColor: markerColor,
                    fillOpacity: 1.0,
                    strokeWeight: 1.5,
                    strokeColor: '#FFFFFF',
                    scale: 1.4,
                    anchor: new google.maps.Point(12, 21),
                };

                const marker = new google.maps.Marker({
                    position: { lat: loc.lat, lng: loc.lng },
                    map: dashboardMap,
                    title: loc.title,
                    icon: markerIcon
                });

                const popupHtml = `
                    <div style="font-family: 'Inter', sans-serif; padding: 12px; max-width: 220px;">
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                            <span style="font-size: 10px; font-weight: 700; text-transform: uppercase; color: ${loc.type === 'survey' ? '#e1251b' : '#059669'}; background: ${loc.type === 'survey' ? '#fef2f2' : '#ecfdf5'}; padding: 2px 6px; border-radius: 4px;">
                                ${loc.type}
                            </span>
                            <span style="font-size: 10px; font-weight: 600; color: ${markerColor}; text-transform: capitalize;">
                                ${loc.status}
                            </span>
                        </div>
                        <h4 style="margin: 0 0 4px 0; font-size: 13px; font-weight: 700; color: #0f172a; line-height: 1.3;">${loc.title}</h4>
                        <p style="margin: 0; font-size: 11px; color: #64748b; line-height: 1.4;">${loc.subtitle}</p>
                    </div>
                `;

                const infoWindow = new google.maps.InfoWindow({ content: popupHtml });

                marker.addListener('click', function() {
                    infoWindow.open(dashboardMap, marker);
                });

                bounds.extend(marker.getPosition());
                hasMarkers = true;
            });

            if (hasMarkers) {
                dashboardMap.fitBounds(bounds);
            }
        };
    });
</script>
<script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY', '') }}&callback=initDashboardMap" async defer></script>
@endpush