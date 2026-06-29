<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-slate-100">Detail Kost</h2>
                <p class="text-sm text-slate-400 mt-1">Informasi lengkap kost pilihan.</p>
            </div>

            <a href="{{ url('/') }}"
               class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-semibold shadow">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-950 py-10">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
                    @if($kost->gambar)
                        <img src="{{ asset('images/'.$kost->gambar) }}"
                             alt="{{ $kost->nama }}"
                             class="w-full h-[420px] object-cover">
                    @else
                        <div class="w-full h-[420px] bg-slate-800 flex items-center justify-center text-slate-500">
                            Tidak ada gambar
                        </div>
                    @endif
                </div>

                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-xl text-slate-100">
                    <div class="flex gap-2 mb-4">
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-600 text-white">
                            {{ ucfirst($kost->jenis ?? 'Kost') }}
                        </span>

                        @if($kost->status === 'tersedia')
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-600 text-white">
                                Tersedia
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-red-600 text-white">
                                Penuh
                            </span>
                        @endif
                    </div>

                    <h1 class="text-3xl font-bold mb-3">{{ $kost->nama }}</h1>

                    <p class="text-slate-400 mb-5">{{ $kost->alamat }}</p>

                    <p class="text-3xl font-bold text-indigo-400 mb-6">
                        Rp{{ number_format($kost->harga, 0, ',', '.') }}
                        <span class="text-sm text-slate-400 font-normal">/ bulan</span>
                    </p>

                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div class="bg-slate-800 rounded-xl p-4">
                            <p class="text-xs text-slate-400">Jumlah Kamar</p>
                            <p class="text-xl font-bold">{{ $kost->jumlah_kamar ?? 0 }}</p>
                        </div>

                        <div class="bg-slate-800 rounded-xl p-4">
                            <p class="text-xs text-slate-400">Kamar Tersedia</p>
                            <p class="text-xl font-bold">{{ $kost->kamar_tersedia ?? 0 }}</p>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h3 class="font-bold text-lg mb-2">Fasilitas</h3>
                        <p class="text-slate-300 leading-relaxed">
                            {{ $kost->fasilitas ?: 'Belum ada fasilitas yang dicantumkan.' }}
                        </p>
                    </div>

                    <div class="mb-6">
                        <h3 class="font-bold text-lg mb-2">Kontak Pemilik</h3>
                        <p class="text-slate-300">
                            {{ $kost->kontak ?: 'Belum ada kontak.' }}
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        @php
                            $wa = $kost->no_wa ?: $kost->kontak;
                            $pesan = urlencode('Halo, saya tertarik dengan '.$kost->nama.' di KostHub. Apakah kamar masih tersedia?');
                        @endphp

                        @if(session('success'))
    <div class="mb-6 bg-emerald-950 border border-emerald-800 text-emerald-200 px-4 py-3 rounded-xl">
        {{ session('success') }}
    </div>
@endif

@auth
    @if(auth()->user()->role === 'customer')
        <form action="{{ route('booking.store', $kost->id) }}" method="POST" class="mb-6 bg-slate-800 rounded-2xl p-5">
            @csrf

            <h3 class="font-bold text-lg mb-4">Booking Kost</h3>

            <div class="mb-4">
                <label class="block text-sm text-slate-300 mb-2">Tanggal Masuk</label>
                <input type="date" name="tanggal_masuk" required
                       class="w-full rounded-xl bg-slate-900 border-slate-700 text-slate-100">
            </div>

            <div class="mb-4">
                <label class="block text-sm text-slate-300 mb-2">Durasi Sewa / Bulan</label>
                <input type="number" name="durasi" min="1" value="1" required
                       class="w-full rounded-xl bg-slate-900 border-slate-700 text-slate-100">
            </div>

            <div class="mb-4">
                <label class="block text-sm text-slate-300 mb-2">Catatan</label>
                <textarea name="catatan" rows="3"
                          placeholder="Contoh: Saya ingin survei kamar dulu."
                          class="w-full rounded-xl bg-slate-900 border-slate-700 text-slate-100 placeholder-slate-500"></textarea>
            </div>

            <button type="submit"
                    class="w-full px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold">
                Booking Sekarang
            </button>
        </form>
    @endif
@endauth

                        @if($wa)
                            <a href="https://wa.me/{{ $wa }}?text={{ $pesan }}"
                               target="_blank"
                               class="flex-1 text-center px-5 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold">
                                Chat WhatsApp
                            </a>
                        @endif

                        <a href="{{ url('/') }}"
                           class="flex-1 text-center px-5 py-3 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl font-bold">
                            Lihat Kost Lain
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>