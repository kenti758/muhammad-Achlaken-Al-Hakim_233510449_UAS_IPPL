@php
    $ownerId = auth()->id();

    $totalKost = \App\Models\Kost::where('owner_id', $ownerId)->count();
    $kostAktif = \App\Models\Kost::where('owner_id', $ownerId)->where('status', 'tersedia')->count();
    $totalKamar = \App\Models\Kost::where('owner_id', $ownerId)->sum('jumlah_kamar');
    $kamarTersedia = \App\Models\Kost::where('owner_id', $ownerId)->sum('kamar_tersedia');

    $totalBooking = \App\Models\Booking::whereHas('kost', function ($q) use ($ownerId) {
        $q->where('owner_id', $ownerId);
    })->count();

    $bookingPending = \App\Models\Booking::whereHas('kost', function ($q) use ($ownerId) {
        $q->where('owner_id', $ownerId);
    })->where('status', 'pending')->count();

    $bookingAccepted = \App\Models\Booking::whereHas('kost', function ($q) use ($ownerId) {
        $q->where('owner_id', $ownerId);
    })->where('status', 'accepted')->count();

    $latestBookings = \App\Models\Booking::with(['user', 'kost'])
        ->whereHas('kost', function ($q) use ($ownerId) {
            $q->where('owner_id', $ownerId);
        })
        ->latest()
        ->take(5)
        ->get();

    $myKosts = \App\Models\Kost::where('owner_id', $ownerId)->latest()->take(5)->get();
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Owner - KostHub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-950 text-slate-100 font-sans">
    <div class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(79,70,229,0.18),_transparent_32%),radial-gradient(circle_at_bottom_right,_rgba(16,185,129,0.10),_transparent_30%)]">

        <div class="max-w-7xl mx-auto px-6 py-10">

            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-black text-white">Dashboard Pemilik Kost 👋</h1>
                    <p class="text-slate-400 mt-2">
                        Kelola kost, kamar tersedia, dan booking masuk milikmu.
                    </p>
                </div>

                <div class="flex gap-3">
                    <a href="{{ route('kost.create') }}"
                       class="px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-bold">
                        + Tambah Kost
                    </a>

                    <a href="{{ url('/') }}"
                       class="px-5 py-3 bg-slate-900 border border-slate-800 hover:bg-slate-800 text-slate-200 rounded-2xl font-bold">
                        Homepage
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">
                <div class="bg-slate-900/85 border border-slate-800 rounded-3xl p-6 shadow-xl">
                    <p class="text-sm text-slate-400">Total Kost Saya</p>
                    <h3 class="text-4xl font-black mt-2 text-white">{{ $totalKost }}</h3>
                    <p class="text-xs text-slate-500 mt-2">Listing milik owner</p>
                </div>

                <div class="bg-slate-900/85 border border-slate-800 rounded-3xl p-6 shadow-xl">
                    <p class="text-sm text-slate-400">Kost Tersedia</p>
                    <h3 class="text-4xl font-black mt-2 text-emerald-400">{{ $kostAktif }}</h3>
                    <p class="text-xs text-slate-500 mt-2">Status aktif</p>
                </div>

                <div class="bg-slate-900/85 border border-slate-800 rounded-3xl p-6 shadow-xl">
                    <p class="text-sm text-slate-400">Kamar Tersedia</p>
                    <h3 class="text-4xl font-black mt-2 text-indigo-400">{{ $kamarTersedia }}</h3>
                    <p class="text-xs text-slate-500 mt-2">Dari {{ $totalKamar }} kamar</p>
                </div>

                <div class="bg-slate-900/85 border border-slate-800 rounded-3xl p-6 shadow-xl">
                    <p class="text-sm text-slate-400">Booking Pending</p>
                    <h3 class="text-4xl font-black mt-2 text-yellow-400">{{ $bookingPending }}</h3>
                    <p class="text-xs text-slate-500 mt-2">Perlu dikonfirmasi</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-7">
                <div class="lg:col-span-2 bg-slate-900/85 border border-slate-800 rounded-3xl p-6 shadow-xl">
                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-xl font-black text-white">Kost Saya</h2>
                        <a href="{{ route('kost.create') }}" class="text-sm text-indigo-400 hover:text-indigo-300">
                            Tambah baru
                        </a>
                    </div>

                    <div class="space-y-4">
                        @forelse($myKosts as $kost)
                            <div class="flex items-center justify-between gap-4 bg-slate-950/60 border border-slate-800 rounded-2xl p-4">
                                <div class="flex items-center gap-4">
                                    @if($kost->gambar)
                                        <img src="{{ asset('images/'.$kost->gambar) }}"
                                             class="w-16 h-16 object-cover rounded-2xl border border-slate-700">
                                    @else
                                        <div class="w-16 h-16 rounded-2xl bg-slate-800 flex items-center justify-center text-slate-500">
                                            🏠
                                        </div>
                                    @endif

                                    <div>
                                        <h3 class="font-bold text-slate-100">{{ $kost->nama }}</h3>
                                        <p class="text-sm text-slate-500">
                                            Rp{{ number_format($kost->harga, 0, ',', '.') }} / bulan
                                        </p>
                                        <p class="text-xs text-slate-500">
                                            Kamar tersedia: {{ $kost->kamar_tersedia }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex gap-2">
                                    <a href="{{ route('kost.show', $kost->id) }}"
                                       class="px-4 py-2 bg-slate-800 hover:bg-slate-700 rounded-xl text-sm font-bold">
                                        Detail
                                    </a>

                                    <a href="{{ route('kost.edit', $kost->id) }}"
                                       class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 rounded-xl text-sm font-bold">
                                        Edit
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-10 text-slate-500">
                                Belum ada kost yang kamu tambahkan.
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="bg-slate-900/85 border border-slate-800 rounded-3xl p-6 shadow-xl">
                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-xl font-black text-white">Booking Masuk</h2>
                        <a href="{{ route('booking.incoming') }}" class="text-sm text-indigo-400 hover:text-indigo-300">
                            Semua
                        </a>
                    </div>

                    <div class="space-y-4">
                        @forelse($latestBookings as $booking)
                            <div class="bg-slate-950/60 border border-slate-800 rounded-2xl p-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-bold text-sm text-slate-100">
                                            {{ $booking->user->name ?? '-' }}
                                        </p>
                                        <p class="text-xs text-slate-500">
                                            {{ $booking->kost->nama ?? '-' }}
                                        </p>
                                    </div>

                                    <span class="text-xs px-3 py-1 rounded-full
                                        @if($booking->status === 'pending') bg-yellow-500/10 text-yellow-300 border border-yellow-500/20
                                        @elseif($booking->status === 'accepted') bg-emerald-500/10 text-emerald-300 border border-emerald-500/20
                                        @else bg-red-500/10 text-red-300 border border-red-500/20 @endif">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </div>

                                <p class="text-xs text-slate-500 mt-3">
                                    Tanggal masuk: {{ $booking->tanggal_masuk }}
                                </p>
                            </div>
                        @empty
                            <div class="text-center py-10 text-slate-500">
                                Belum ada booking masuk.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-8">
                <div class="bg-slate-900/85 border border-slate-800 rounded-3xl p-6">
                    <p class="text-slate-400 text-sm">Total Booking</p>
                    <h3 class="text-3xl font-black text-white mt-2">{{ $totalBooking }}</h3>
                </div>

                <div class="bg-slate-900/85 border border-slate-800 rounded-3xl p-6">
                    <p class="text-slate-400 text-sm">Booking Diterima</p>
                    <h3 class="text-3xl font-black text-emerald-400 mt-2">{{ $bookingAccepted }}</h3>
                </div>

                <div class="bg-slate-900/85 border border-slate-800 rounded-3xl p-6">
                    <p class="text-slate-400 text-sm">Okupansi Sederhana</p>
                    <h3 class="text-3xl font-black text-indigo-400 mt-2">
                        {{ $totalKamar > 0 ? round((($totalKamar - $kamarTersedia) / $totalKamar) * 100) : 0 }}%
                    </h3>
                </div>
            </div>

        </div>
    </div>
</body>
</html>