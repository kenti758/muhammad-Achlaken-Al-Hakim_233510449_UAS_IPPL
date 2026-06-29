<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-100">Booking Saya</h2>
    </x-slot>

    <div class="min-h-screen bg-slate-950 py-10">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @forelse($bookings as $booking)
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 mb-4 text-slate-100">
                    <h3 class="text-xl font-bold">{{ $booking->kost->nama }}</h3>
                    <p class="text-slate-400">{{ $booking->kost->alamat }}</p>
                    <p class="mt-3">Tanggal masuk: {{ $booking->tanggal_masuk }}</p>
                    <p>Durasi: {{ $booking->durasi }} bulan</p>
                    <p>Status:
                        <span class="font-bold text-indigo-400">{{ ucfirst($booking->status) }}</span>
                    </p>
                </div>
            @empty
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-8 text-center text-slate-300">
                    Belum ada booking.
                </div>
            @endforelse

        </div>
    </div>
</x-app-layout>