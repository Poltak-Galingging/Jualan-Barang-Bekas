@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14">
        <!-- Image Gallery -->
        <div class="lg:col-span-5 space-y-6">
            <div class="aspect-[4/5] sm:aspect-square rounded-3xl overflow-hidden shadow-2xl shadow-indigo-500/10 glass-card bg-white/5 flex items-center justify-center p-6 relative group transition-all duration-300 hover:shadow-indigo-500/20 hover:bg-white/10">
                @if($produk->photos->count() > 0)
                    <img id="mainImage" src="{{ asset('storage/' . $produk->photos->first()->url_foto) }}" class="w-full h-full object-contain drop-shadow-2xl transition-transform duration-500 group-hover:scale-105" alt="{{ $produk->nama_produk }}">
                @else
                    <div class="w-full h-full flex items-center justify-center text-slate-400 font-medium">Belum ada foto</div>
                @endif
                <div class="absolute inset-0 ring-1 ring-inset ring-white/10 rounded-3xl pointer-events-none"></div>
            </div>
            
            @if($produk->photos->count() > 1)
            <div class="grid grid-cols-4 sm:grid-cols-5 gap-3">
                @foreach($produk->photos as $photo)
                    <button onclick="document.getElementById('mainImage').src='{{ asset('storage/' . $photo->url_foto) }}'" class="aspect-square rounded-2xl overflow-hidden border-2 border-transparent hover:border-indigo-500 focus:outline-none focus:border-indigo-500 glass-card bg-white/5 shadow-sm flex items-center justify-center p-2 transition-all duration-200 active:scale-95 group">
                        <img src="{{ asset('storage/' . $photo->url_foto) }}" class="w-full h-full object-cover rounded-xl transition-transform duration-300 group-hover:scale-110">
                    </button>
                @endforeach
            </div>
            @endif
        </div>

        <!-- Product Info -->
        <div class="lg:col-span-7 flex flex-col pt-2 lg:pt-4">
            <div class="mb-8">
                <!-- Breadcrumbs -->
                <nav class="flex mb-6 text-sm font-medium text-slate-400">
                    <a href="/" class="hover:text-white transition-colors">Beranda</a>
                    <span class="mx-3 text-slate-600">/</span>
                    <a href="{{ route('produks.index') }}" class="hover:text-white transition-colors">Produk</a>
                    <span class="mx-3 text-slate-600">/</span>
                    <span class="text-white truncate max-w-[200px] sm:max-w-xs">{{ $produk->nama_produk }}</span>
                </nav>

                <!-- Title & Price -->
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold gradient-text mb-4 tracking-tight leading-tight">{{ $produk->nama_produk }}</h1>
                
                <div class="flex flex-wrap items-center gap-4 mb-8">
                    <span class="text-4xl font-black text-white tracking-tight">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                    <span class="px-4 py-1.5 bg-emerald-500/20 text-emerald-400 border border-emerald-500/20 text-xs font-black rounded-full uppercase tracking-widest shadow-sm">Tersedia</span>
                </div>
                
                <!-- Seller Card -->
                <div class="group flex items-center gap-4 p-5 glass-card bg-white/5 shadow-lg border border-white/10 mb-10 hover:bg-white/10 transition-all duration-300">
                    <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-white font-black text-2xl shadow-inner ring-4 ring-white/5 group-hover:ring-white/10 transition-all">
                        {{ substr($produk->nama_penjual ?? $produk->user->nama ?? 'P', 0, 1) }}
                    </div>
                    <div class="flex-1">
                        <p class="text-xs text-indigo-300 font-bold uppercase tracking-widest mb-1 shadow-sm">Informasi Penjual</p>
                        <p class="font-bold text-white text-lg sm:text-xl">{{ $produk->nama_penjual ?? $produk->user->nama ?? 'Penjual Terpercaya' }}</p>
                        @if($produk->no_telp_penjual)
                            <p class="text-sm text-slate-300 font-medium mt-1 flex items-center gap-2">
                                <span class="bg-white/10 p-1.5 rounded-full text-indigo-300"><svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347M12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg></span>
                                {{ $produk->no_telp_penjual }}
                            </p>
                        @endif
                    </div>
                    
                    @if($produk->no_telp_penjual)
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $produk->no_telp_penjual) }}" target="_blank" class="hidden sm:flex items-center gap-2 bg-[#25D366] text-white px-6 py-3 rounded-xl hover:bg-[#128C7E] transition-all shadow-md hover:shadow-lg active:scale-95 font-bold ml-auto border border-[#25D366]/50">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347M12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        Hubungi
                    </a>
                    @endif
                </div>

                <!-- Product Description -->
                <div class="mb-10 block">
                    <h3 class="text-white font-extrabold text-xl mb-4 flex items-center gap-2">
                        <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Deskripsi Produk
                    </h3>
                    <div class="glass-card bg-white/5 p-6 sm:p-8 rounded-2xl border border-white/10 relative">
                        <div class="text-slate-300 leading-relaxed whitespace-pre-line relative z-10">
                            {{ $produk->deskripsi }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="mt-auto pt-8 border-t border-white/10 flex gap-4 sticky bottom-4 z-10 glass-card bg-[#1e1b4b]/80 p-4 lg:p-0 lg:bg-transparent lg:border-t-0 lg:backdrop-blur-none rounded-2xl shadow-lg lg:shadow-none">
                <button onclick="openCheckoutModal()" class="flex-1 bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-8 py-4 sm:py-5 rounded-2xl font-black text-lg hover:from-indigo-600 hover:to-purple-700 transition-all duration-300 shadow-xl shadow-indigo-500/20 hover:shadow-indigo-500/40 hover:-translate-y-1 active:translate-y-0 active:scale-[0.98] flex items-center justify-center gap-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Beli Sekarang
                </button>
                <a href="{{ route('produks.index') }}" class="p-4 sm:p-5 glass-card bg-white/5 border-2 border-white/10 text-slate-400 rounded-2xl hover:text-white hover:border-white/30 transition-all duration-300 hover:bg-white/10 flex items-center justify-center group">
                    <svg class="w-6 h-6 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
            </div>
            
            @if($produk->no_telp_penjual)
            <!-- Mobile WhatsApp Button -->
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $produk->no_telp_penjual) }}" target="_blank" class="sm:hidden mt-4 flex items-center justify-center gap-2 bg-[#25D366] text-white px-6 py-4 rounded-2xl hover:bg-[#128C7E] transition-all shadow-md font-bold w-full">
                <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                Hubungi Penjual via WhatsApp
            </a>
            @endif
        </div>
    </div>
</div>

<!-- Checkout Modal -->
<div id="checkoutModal" class="fixed inset-0 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300 p-4 sm:p-0">
    <div class="absolute inset-0 bg-[#030617]/80 backdrop-blur-md transition-opacity" onclick="closeCheckoutModal()"></div>
    
    <div class="glass-card bg-[#1e1b4b]/95 rounded-[2rem] border border-white/10 w-full max-w-xl relative z-10 shadow-2xl shadow-indigo-500/20 overflow-hidden transform scale-95 transition-all duration-300 flex flex-col max-h-[90vh]" id="modalContent">
        <!-- Modal Header -->
        <div class="px-8 py-6 border-b border-white/10 flex justify-between items-center bg-white/5 backdrop-blur-sm sticky top-0 z-20">
            <div>
                <h3 class="text-2xl font-extrabold text-white tracking-tight">Alamat Pengiriman</h3>
                <p class="text-sm text-slate-400 font-medium mt-1">Lengkapi informasi pengiriman Anda</p>
            </div>
            <button onclick="closeCheckoutModal()" class="text-slate-400 hover:text-red-400 hover:bg-white/5 transition-all rounded-full p-2.5">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <!-- Modal Body -->
        <div class="p-8 overflow-y-auto" style="scrollbar-width: thin; scrollbar-color: rgba(255,255,255,0.2) transparent;">
            <div class="space-y-6">
                <!-- Map Section -->
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <label class="block text-sm font-bold text-slate-300">Pilih Lokasi Peta</label>
                        <span class="text-xs font-semibold text-indigo-300 bg-indigo-500/20 px-2 flex items-center py-1 rounded-md">Bantu kurir mencari rute</span>
                    </div>
                    <div class="relative group rounded-2xl overflow-hidden ring-1 ring-white/10">
                        <div id="map" class="w-full h-56 z-0 brightness-90 contrast-125" style="z-index: 10;"></div>
                        <div class="absolute inset-0 pointer-events-none ring-1 ring-inset ring-white/10 rounded-2xl z-20"></div>
                    </div>
                </div>
                
                <!-- Form Section -->
                <form action="{{ route('checkout', $produk) }}" method="POST" class="flex flex-col flex-1" id="checkoutForm">
                    @csrf
                    <div class="space-y-3">
                        <label class="block text-sm font-bold text-slate-300" for="alamat_input">Detail Alamat Lengkap <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <textarea name="alamat" id="alamat_input" rows="4" class="w-full border-2 border-white/10 rounded-2xl glass-card bg-white/5 p-5 text-sm sm:text-base text-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/20 transition-all font-medium placeholder-slate-500" placeholder="Ketik atau pilih lokasi dari peta...&#10;&#10;Contoh: Jl. Sudirman No 4, RT 01/RW 02. Patokan: Rumah cat biru pagar hitam." required></textarea>
                            <div class="absolute right-4 top-4 text-slate-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-8 pt-6 border-t border-white/10">
                        <button type="submit" class="w-full bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-8 py-4 sm:py-5 rounded-2xl font-bold hover:from-indigo-600 hover:to-purple-700 transition-all shadow-xl shadow-indigo-500/20 active:scale-[0.98] text-lg flex justify-center items-center gap-2">
                            <span>Lanjutkan ke Pembayaran</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    var map;
    var marker;
    var mapInitialized = false;

    function openCheckoutModal() {
        const modal = document.getElementById('checkoutModal');
        const modalContent = document.getElementById('modalContent');
        modal.classList.remove('hidden');
        
        // Trigger reflow for animation
        void modal.offsetWidth;
        modal.classList.remove('opacity-0');
        modalContent.classList.remove('scale-95');

        if (!mapInitialized) {
            initMap();
        } else {
            // Need to invalidate size when map container becomes visible
            setTimeout(() => {
                map.invalidateSize();
            }, 100);
        }
    }

    function closeCheckoutModal() {
        const modal = document.getElementById('checkoutModal');
        const modalContent = document.getElementById('modalContent');
        
        modal.classList.add('opacity-0');
        modalContent.classList.add('scale-95');
        
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }

    function initMap() {
        var mapLoc = [-6.200000, 106.816666]; // Default to Jakarta
        map = L.map('map').setView(mapLoc, 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(map);

        marker = L.marker(mapLoc, {draggable: true}).addTo(map);
        var alamatInput = document.getElementById('alamat_input');
        mapInitialized = true;

        function fetchAddress(lat, lng) {
            alamatInput.value = "Mencari alamat...";
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
                .then(response => response.json())
                .then(data => {
                    if (data && data.display_name) {
                        alamatInput.value = data.display_name;
                    } else {
                        alamatInput.value = "";
                    }
                })
                .catch(err => {
                    console.error("Error fetching address:", err);
                    alamatInput.value = "";
                });
        }

        map.on('click', function(e) {
            var lat = e.latlng.lat;
            var lng = e.latlng.lng;
            marker.setLatLng([lat, lng]);
            fetchAddress(lat, lng);
        });

        marker.on('dragend', function(e) {
            var latStr = marker.getLatLng().lat;
            var lngStr = marker.getLatLng().lng;
            fetchAddress(latStr, lngStr);
        });
        
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var lat = position.coords.latitude;
                var lng = position.coords.longitude;
                map.setView([lat, lng], 15);
                marker.setLatLng([lat, lng]);
                fetchAddress(lat, lng);
            });
        }
    }
</script>
@endsection
