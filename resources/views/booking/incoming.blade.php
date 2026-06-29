<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-slate-100">Booking Masuk</h2>
                <p class="text-sm text-slate-400 mt-1">
                    Kelola permintaan booking dari pencari kost.
                </p>
            </div>

            <a href="{{ url('/') }}"
               class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-semibold shadow">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-950 py-10">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 bg-emerald-950 border border-emerald-800 text-emerald-200 px-4 py-3 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            @forelse($bookings as $booking)
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 mb-5 text-slate-100 shadow-xl">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">
                        <div>
                            <h3 class="text-xl font-bold">{{ $booking->kost->nama }}</h3>
                            <p class="text-slate-400">{{ $booking->kost->alamat }}</p>

                            <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-3">
                                <div class="bg-slate-800 rounded-xl p-3">
                                    <p class="text-xs text-slate-400">Pemesan</p>
                                    <p class="font-bold">{{ $booking->user->name }}</p>
                                </div>

                                <div class="bg-slate-800 rounded-xl p-3">
                                    <p class="text-xs text-slate-400">Tanggal Masuk</p>
                                    <p class="font-bold">{{ $booking->tanggal_masuk }}</p>
                                </div>

                                <div class="bg-slate-800 rounded-xl p-3">
                                    <p class="text-xs text-slate-400">Durasi</p>
                                    <p class="font-bold">{{ $booking->durasi }} bulan</p>
                                </div>
                            </div>

                            @if($booking->catatan)
                                <div class="mt-4 bg-slate-800 rounded-xl p-4">
                                    <p class="text-xs text-slate-400 mb-1">Catatan</p>
                                    <p>{{ $booking->catatan }}</p>
                                </div>
                            @endif
                        </div>

                        <div class="md:w-56">
                            <p class="text-sm text-slate-400 mb-2">Status</p>

                            @if($booking->status === 'pending')
                                <span class="inline-block mb-4 px-3 py-1 rounded-full bg-yellow-600 text-white text-sm font-bold">
                                    Pending
                                </span>

                                <form action="{{ route('booking.status', $booking->id) }}" method="POST" class="mb-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="accepted">
                                    <button class="w-full px-4 py-2 bg-emerald-600 hover:bg-emerald-700 rounded-xl font-bold">
                                        Terima
                                    </button>
                                </form>

                                <form action="{{ route('booking.status', $booking->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="rejected">
                                    <button class="w-full px-4 py-2 bg-red-600 hover:bg-red-700 rounded-xl font-bold">
                                        Tolak
                                    </button>
                                </form>
                            @elseif($booking->status === 'accepted')
                                <span class="inline-block px-3 py-1 rounded-full bg-emerald-600 text-white text-sm font-bold">
                                    Diterima
                                </span>
                            @else
                                <span class="inline-block px-3 py-1 rounded-full bg-red-600 text-white text-sm font-bold">
                                    Ditolak
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-10 text-center text-slate-300">
                    Belum ada booking masuk.
                </div>
            @endforelse

        </div>
    </div>
</x-app-layout>