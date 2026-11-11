@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <div class="text-3xl font-extrabold text-slate-900 font-display tracking-tight">Input Aktivitas</div>
        <div class="text-slate-500 mt-1">Sesuai flowchart: admin mengelola aktivitas.</div>
    </div>

    <div class="max-w-2xl bg-white rounded-xl p-6 border border-slate-200 shadow-xs">
        <form method="POST" action="{{ route('aktivitas.store') }}" class="space-y-4">
            @csrf

            <div class="space-y-1">
                <label class="text-sm font-semibold text-slate-700">Nama Aktivitas</label>
                <input name="nama_aktivitas" value="{{ old('nama_aktivitas') }}" required
                    class="w-full rounded-lg border-slate-300 bg-slate-50 focus:border-[#e1251b] focus:ring-1 focus:ring-[#e1251b] p-2.5 text-sm" />
            </div>

            <div class="space-y-1">
                <label class="text-sm font-semibold text-slate-700">Tanggal Aktivitas</label>
                <input name="tanggal_aktivitas" type="date" value="{{ old('tanggal_aktivitas') }}" required
                    class="w-full rounded-lg border-slate-300 bg-slate-50 focus:border-[#e1251b] focus:ring-1 focus:ring-[#e1251b] p-2.5 text-sm" />
            </div>

            <div class="space-y-1">
                <label class="text-sm font-semibold text-slate-700">Keterangan</label>
                <textarea name="keterangan" rows="4"
                    class="w-full rounded-lg border-slate-300 bg-slate-50 focus:border-[#e1251b] focus:ring-1 focus:ring-[#e1251b] p-2.5 text-sm">{{ old('keterangan') }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 bg-[#e1251b] hover:bg-[#c81e15] active:bg-[#b01710] text-white rounded-lg text-sm font-semibold transition-colors shadow-xs">
                    <span class="text-white font-semibold">Simpan</span>
                </button>
                <a href="{{ route('aktivitas.index') }}" class="px-5 py-2.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 text-sm font-semibold transition-colors">
                    Kembali
                </a>
            </div>
        </form>
    </div>
@endsection
