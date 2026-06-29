<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-slate-100">KostHub</h2>
                <p class="text-sm text-slate-400 mt-1">
                    Temukan kost sesuai lokasi, harga, dan kebutuhanmu.
                </p>
            </div>

            @auth
                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'owner')
                    <a href="{{ route('kost.create') }}"
                       class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-semibold shadow">
                        + Tambah Kost
                    </a>
                @endif
            @endauth
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-950 py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 bg-emerald-950 border border-emerald-800 text-emerald-200 px-4 py-3 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 mb-8 shadow-xl">
                <form action="{{ url('/') }}" method="GET">
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-200 mb-2">Cari Kost</label>
                            <input type="text" name="search" value="{{ request('search') }}"
                                   placeholder="Nama kost atau alamat"
                                   class="w-full rounded-xl bg-slate-800 border-slate-700 text-slate-100 placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-200 mb-2">Jenis</label>
                            <select name="jenis"
                                    class="w-full rounded-xl bg-slate-800 border-slate-700 text-slate-100 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Semua</option>
                                <option value="putra" {{ request('jenis') == 'putra' ? 'selected' : '' }}>Putra</option>
                                <option value="putri" {{ request('jenis') == 'putri' ? 'selected' : '' }}>Putri</option>
                                <option value="campur" {{ request('jenis') == 'campur' ? 'selected' : '' }}>Campur</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-200 mb-2">Status</label>
                            <select name="status"
                                    class="w-full rounded-xl bg-slate-800 border-slate-700 text-slate-100 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Semua</option>
                                <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="penuh" {{ request('status') == 'penuh' ? 'selected' : '' }}>Penuh</option>
                            </select>
                        </div>

                        <div class="flex items-end">
                            <button type="submit"
                                    class="w-full px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold shadow">
                                Cari
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-200 mb-2">Harga Minimum</label>
                            <input type="number" name="harga_min" value="{{ request('harga_min') }}"
                                   placeholder="Contoh: 500000"
                                   class="w-full rounded-xl bg-slate-800 border-slate-700 text-slate-100 placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-200 mb-2">Harga Maksimum</label>
                            <input type="number" name="harga_max" value="{{ request('harga_max') }}"
                                   placeholder="Contoh: 1500000"
                                   class="w-full rounded-xl bg-slate-800 border-slate-700 text-slate-100 placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div class="flex items-end">
                            <a href="{{ url('/') }}"
                               class="w-full text-center px-5 py-3 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl font-semibold">
                                Reset Filter
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <div class="flex items-center justify-between mb-5">
                <div>
                    <h3 class="text-xl font-bold text-slate-100">Daftar Kost</h3>
                    <p class="text-sm text-slate-400">
                        Menampilkan kost yang tersedia di KostHub.
                    </p>
                </div>

                <p class="text-sm text-slate-400">
                    Total: {{ $kosts->total() ?? $kosts->count() }} kost
                </p>
            </div>

            @if($kosts->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($kosts as $kost)
                        <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xl hover:-translate-y-1 hover:border-indigo-600 transition duration-200">

                            <div class="relative">
                                @if($kost->gambar)
                                    <img src="{{ asset('images/'.$kost->gambar) }}"
                                         alt="{{ $kost->nama }}"
                                         class="w-full h-52 object-cover">
                                @else
                                    <div class="w-full h-52 bg-slate-800 flex items-center justify-center text-slate-500">
                                        Tidak ada gambar
                                    </div>
                                @endif

                                <div class="absolute top-3 left-3 flex gap-2">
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
                            </div>

                            <div class="p-5">
                                <h4 class="text-lg font-bold text-slate-100 mb-1">
                                    {{ $kost->nama }}
                                </h4>

                                <p class="text-sm text-slate-400 mb-3 line-clamp-2">
                                    {{ $kost->alamat }}
                                </p>

                                <p class="text-2xl font-bold text-indigo-400 mb-4">
                                    Rp{{ number_format($kost->harga, 0, ',', '.') }}
                                    <span class="text-sm text-slate-400 font-normal">/ bulan</span>
                                </p>

                                <div class="grid grid-cols-2 gap-3 mb-4">
                                    <div class="bg-slate-800 rounded-xl p-3">
                                        <p class="text-xs text-slate-400">Jumlah Kamar</p>
                                        <p class="font-bold text-slate-100">{{ $kost->jumlah_kamar ?? 0 }}</p>
                                    </div>

                                    <div class="bg-slate-800 rounded-xl p-3">
                                        <p class="text-xs text-slate-400">Tersedia</p>
                                        <p class="font-bold text-slate-100">{{ $kost->kamar_tersedia ?? 0 }}</p>
                                    </div>
                                </div>

                                @if($kost->fasilitas)
                                    <p class="text-sm text-slate-300 mb-4 line-clamp-2">
                                        {{ $kost->fasilitas }}
                                    </p>
                                @endif

                                <div class="flex gap-2">
                                    <a href="{{ route('kost.show', $kost->id) }}"
                                       class="flex-1 text-center px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-bold">
                                        Detail
                                    </a>

                                    @auth
                                        @if(auth()->user()->role === 'admin' || auth()->id() === $kost->owner_id)
                                            <a href="{{ route('kost.edit', $kost->id) }}"
                                               class="px-4 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl text-sm font-bold">
                                                Edit
                                            </a>

                                            <form action="{{ route('kost.destroy', $kost->id) }}" method="POST"
                                                  onsubmit="return confirm('Yakin hapus kost ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-bold">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    @endauth
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $kosts->links() }}
                </div>
            @else
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-10 text-center">
                    <h3 class="text-xl font-bold text-slate-100 mb-2">Belum ada kost ditemukan</h3>
                    <p class="text-slate-400 mb-6">
                        Coba ubah kata kunci pencarian atau tambahkan data kost baru.
                    </p>

                    @auth
                        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'owner')
                            <a href="{{ route('kost.create') }}"
                               class="inline-block px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold">
                                Tambah Kost Pertama
                            </a>
                        @endif
                    @endauth
                </div>
            @endif

        </div>
    </div>
</x-app-layout>