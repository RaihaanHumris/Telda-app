@extends('layouts.admin')

@push('head')
    <style>
        #map { z-index: 1; min-height: 288px; }
    </style>
@endpush

@section('content')
    <div class="mb-8">
        <nav class="flex items-center gap-2 text-xs text-slate-500 mb-2 uppercase tracking-wider font-semibold">
            <span>Manajemen</span>
            <span class="material-symbols-outlined text-[10px]">chevron_right</span>
            <span class="text-[#e1251b]">Input Data Indibiz</span>
        </nav>
        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight font-display">Tambah Data Pelanggan</h2>
        <p class="text-slate-500 mt-1">Daftarkan entitas bisnis baru ke dalam ekosistem Indibiz Labuan Bajo.</p>
    </div>

    <div class="max-w-3xl bg-white rounded-2xl shadow-xs border border-slate-200 overflow-hidden">
        <form method="POST" action="{{ route('indibiz.store') }}">
            @csrf

            <div class="p-8 space-y-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Nama Perusahaan / UMKM</label>
                        <input type="text" name="nama_perusahaan" value="{{ old('nama_perusahaan') }}" required
                            class="w-full bg-slate-50 border border-slate-300 focus:border-[#e1251b] focus:ring-1 focus:ring-[#e1251b] transition-colors p-3 text-sm rounded-lg" 
                            placeholder="misal: PT Maju Jaya">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Alamat Perusahaan</label>
                        <input type="text" name="alamat_perusahaan" value="{{ old('alamat_perusahaan') }}" required
                            class="w-full bg-slate-50 border border-slate-300 focus:border-[#e1251b] focus:ring-1 focus:ring-[#e1251b] transition-colors p-3 text-sm rounded-lg" 
                            placeholder="Jl. Soekarno Hatta, Labuan Bajo">
                    </div>
                </div>

                <div class="space-y-3">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Jenis Layanan Indibiz</label>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @php
                            $services = [
                                'Connectivity' => 'router',
                                'Digital Ads' => 'ads_click',
                                'SaaS' => 'cloud_done',
                                'Bundling' => 'inventory_2'
                            ];
                        @endphp
                        @foreach($services as $label => $icon)
                            <label class="cursor-pointer group">
                                <input type="radio" name="jenis_layanan" value="{{ $label }}" class="hidden peer" required @checked(old('jenis_layanan') === $label)>
                                <div class="border-2 border-slate-200 peer-checked:border-[#e1251b] peer-checked:bg-red-50/50 p-4 rounded-xl text-center transition-all group-hover:bg-slate-50 flex flex-col items-center gap-2 h-full justify-center">
                                    <span class="material-symbols-outlined text-slate-500 peer-checked:text-[#e1251b]">{{ $icon }}</span>
                                    <span class="text-xs font-bold text-slate-700 peer-checked:text-[#e1251b] uppercase tracking-wider">{{ $label }}</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-4">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Status Operasional</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <label class="flex items-center p-4 rounded-xl bg-slate-50 border-2 border-slate-200 hover:border-slate-300 cursor-pointer transition-all has-[:checked]:border-emerald-600 has-[:checked]:bg-white">
                            <input type="radio" name="status_langganan" value="aktif" class="text-emerald-600 focus:ring-emerald-600 w-5 h-5" required @checked(old('status_langganan') === 'aktif')>
                            <div class="ml-4">
                                <span class="block text-sm font-bold text-slate-900 leading-none">Aktif</span>
                                <span class="text-xs text-slate-500 mt-1 block">Layanan sedang berjalan normal</span>
                            </div>
                        </label>

                        <label class="flex items-center p-4 rounded-xl bg-slate-50 border-2 border-slate-200 hover:border-slate-300 cursor-pointer transition-all has-[:checked]:border-rose-600 has-[:checked]:bg-white">
                            <input type="radio" name="status_langganan" value="nonaktif" class="text-rose-600 focus:ring-rose-600 w-5 h-5" @checked(old('status_langganan') === 'nonaktif')>
                            <div class="ml-4">
                                <span class="block text-sm font-bold text-slate-900 leading-none">Nonaktif</span>
                                <span class="text-xs text-slate-500 mt-1 block">Layanan dihentikan atau ditangguhkan</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Map Location Selection Section -->
                <div class="space-y-3 pt-4 border-t border-slate-200">
                    <div class="flex justify-between items-center">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Pilih Lokasi Perusahaan di Peta</label>
                        <span class="text-[10px] bg-red-50 text-[#e1251b] border border-red-200 px-2.5 py-0.5 rounded-full font-bold uppercase tracking-wider">Klik Peta untuk Pin</span>
                    </div>
                    <div id="map" class="h-72 rounded-xl border border-slate-200"></div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Latitude</label>
                            <input type="text" id="latitude" name="latitude" readonly value="{{ old('latitude') }}"
                                class="w-full bg-slate-100 border border-slate-200 focus:outline-none p-2.5 text-xs rounded-lg text-slate-600 font-mono">
                        </div>
                        <div class="space-y-1">
                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Longitude</label>
                            <input type="text" id="longitude" name="longitude" readonly value="{{ old('longitude') }}"
                                class="w-full bg-slate-100 border border-slate-200 focus:outline-none p-2.5 text-xs rounded-lg text-slate-600 font-mono">
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-6 bg-slate-50 border-t border-slate-200 flex gap-3 justify-end items-center">
                <a href="{{ route('indibiz.index') }}" class="px-5 py-2.5 text-slate-700 font-semibold text-sm hover:bg-slate-200 rounded-lg transition-colors">
                    Batal
                </a>
                <button type="submit" class="bg-[#e1251b] hover:bg-[#c81e15] active:bg-[#b01710] text-white px-8 py-2.5 rounded-lg font-semibold text-sm transition-colors shadow-xs">
                    <span class="text-white font-semibold">Simpan Data Indibiz</span>
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const defaultLat = -8.5069;
            const defaultLng = 119.8807;
            const initialLat = parseFloat("{{ old('latitude') }}") || defaultLat;
            const initialLng = parseFloat("{{ old('longitude') }}") || defaultLng;

            const map = L.map('map').setView([initialLat, initialLng], 14);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            let marker;

            if ("{{ old('latitude') }}" && "{{ old('longitude') }}") {
                marker = L.marker([initialLat, initialLng]).addTo(map);
            }

            map.on('click', function(e) {
                const lat = e.latlng.lat.toFixed(6);
                const lng = e.latlng.lng.toFixed(6);

                if (marker) {
                    marker.setLatLng(e.latlng);
                } else {
                    marker = L.marker(e.latlng).addTo(map);
                }

                document.getElementById('latitude').value = lat;
                document.getElementById('longitude').value = lng;
            });
        });
    </script>
@endpush
