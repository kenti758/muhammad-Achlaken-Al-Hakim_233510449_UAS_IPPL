<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-slate-100">
                    Tambah Kost
                </h2>
                <p class="text-sm text-slate-400 mt-1">
                    Lengkapi data kost agar mudah ditemukan pencari kost.
                </p>
            </div>

            <a href="{{ url('/') }}"
               class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-semibold shadow">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-950 py-10">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-slate-900 border border-slate-800 shadow-xl rounded-2xl p-8 text-slate-100">

                @if ($errors->any())
                    <div class="mb-6 bg-red-950 border border-red-800 text-red-200 px-4 py-3 rounded-xl">
                        <strong>Data belum lengkap:</strong>
                        <ul class="list-disc ml-5 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('kost.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <label class="block text-sm font-semibold text-slate-200 mb-2">Nama Kost</label>
                            <input type="text" name="nama" value="{{ old('nama') }}" required
                                   class="w-full rounded-xl bg-slate-800 border border-slate-700 text-slate-100 placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-200 mb-2">Harga per Bulan</label>
                            <input type="number" name="harga" value="{{ old('harga') }}" required
                                   class="w-full rounded-xl bg-slate-800 border border-slate-700 text-slate-100 placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-200 mb-2">Jenis Kost</label>
                            <select name="jenis" required
                                    class="w-full rounded-xl bg-slate-800 border border-slate-700 text-slate-100 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">-- Pilih Jenis --</option>
                                <option value="putra">Putra</option>
                                <option value="putri">Putri</option>
                                <option value="campur">Campur</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-200 mb-2">Status</label>
                            <select name="status" required
                                    class="w-full rounded-xl bg-slate-800 border border-slate-700 text-slate-100 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="tersedia">Tersedia</option>
                                <option value="penuh">Penuh</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-200 mb-2">Jumlah Kamar</label>
                            <input type="number" name="jumlah_kamar" value="{{ old('jumlah_kamar') }}" required
                                   class="w-full rounded-xl bg-slate-800 border border-slate-700 text-slate-100 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-200 mb-2">Kamar Tersedia</label>
                            <input type="number" name="kamar_tersedia" value="{{ old('kamar_tersedia') }}" required
                                   class="w-full rounded-xl bg-slate-800 border border-slate-700 text-slate-100 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-200 mb-2">Kontak</label>
                            <input type="text" name="kontak" value="{{ old('kontak') }}"
                                   class="w-full rounded-xl bg-slate-800 border border-slate-700 text-slate-100 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-200 mb-2">No WhatsApp</label>
                            <input type="text" name="no_wa" value="{{ old('no_wa') }}"
                                   placeholder="6281234567890"
                                   class="w-full rounded-xl bg-slate-800 border border-slate-700 text-slate-100 placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-200 mb-2">Alamat</label>
                            <textarea name="alamat" rows="3" required
                                      class="w-full rounded-xl bg-slate-800 border border-slate-700 text-slate-100 focus:border-indigo-500 focus:ring-indigo-500">{{ old('alamat') }}</textarea>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-200 mb-2">Fasilitas</label>
                            <textarea name="fasilitas" rows="3"
                                      placeholder="Wifi, AC, kamar mandi dalam, dll"
                                      class="w-full rounded-xl bg-slate-800 border border-slate-700 text-slate-100 placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500">{{ old('fasilitas') }}</textarea>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-200 mb-2">Gambar Kost</label>

                            <div class="rounded-xl border border-dashed border-slate-700 bg-slate-800 p-5">
                                <input type="file" name="gambar"
                                       class="block w-full text-sm text-slate-300 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-600 file:px-4 file:py-2 file:text-white hover:file:bg-indigo-700">
                                <p class="text-xs text-slate-400 mt-3">
                                    JPG, PNG, WEBP maksimal 2MB
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="sticky bottom-0 mt-8 -mx-8 -mb-8 px-8 py-5 bg-slate-900 border-t border-slate-800 flex justify-end gap-3 rounded-b-2xl">
                        <a href="{{ url('/') }}"
                           class="px-5 py-3 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl">
                            Batal
                        </a>

                        <button type="submit"
                                class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-lg">
                            Simpan Kost
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>