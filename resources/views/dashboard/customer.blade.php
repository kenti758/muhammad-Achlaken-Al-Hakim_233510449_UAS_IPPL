@php
    $userId = auth()->id();

    $totalBooking = \App\Models\Booking::where('user_id', $userId)->count();
    $bookingPending = \App\Models\Booking::where('user_id', $userId)->where('status', 'pending')->count();
    $bookingAccepted = \App\Models\Booking::where('user_id', $userId)->where('status', 'accepted')->count();
    $bookingRejected = \App\Models\Booking::where('user_id', $userId)->where('status', 'rejected')->count();

    $myBookings = \App\Models\Booking::with('kost')
        ->where('user_id', $userId)
        ->latest()
        ->take(5)
        ->get();

    $recommendedKosts = \App\Models\Kost::where('status', 'tersedia')
        ->latest()
        ->take(4)
        ->get();
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Customer - KostHub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-950 text-slate-100 font-sans">
    <div class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(79,70,229,0.18),_transparent_32%),radial-gradient(circle_at_bottom_right,_rgba(16,185,129,0.10),_transparent_30%)]">

        <div class="max-w-7xl mx-auto px-6 py-10">

            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-black text-white">
                        Halo, {{ auth()->user()->name }} 👋
                    </h1>
                    <p class="text-slate-400 mt-2">
                        Pantau status booking dan temukan rekomendasi kost terbaik.
                    </p>
                </div>

                <a href="{{ url('/') }}"
                   class="px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-bold">
                    Cari Kost
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">
                <div class="bg-slate-900/85 border border-slate-800 rounded-3xl p-6 shadow-xl">
                    <p class="text-sm text-slate-400">Total Booking</p>
                    <h3 class="text-4xl font-black mt-2 text-white">{{ $totalBooking }}</h3>
                    <p class="text-xs text-slate-500 mt-2">Semua pengajuan</p>
                </div>

                <div class="bg-slate-900/85 border border-slate-800 rounded-3xl p-6 shadow-xl">
                    <p class="text-sm text-slate-400">Pending</p>
                    <h3 class="text-4xl font-black mt-2 text-yellow-400">{{ $bookingPending }}</h3>
                    <p class="text-xs text-slate-500 mt-2">Menunggu konfirmasi</p>
                </div>

                <div class="bg-slate-900/85 border border-slate-800 rounded-3xl p-6 shadow-xl">
                    <p class="text-sm text-slate-400">Diterima</p>
                    <h3 class="text-4xl font-black mt-2 text-emerald-400">{{ $bookingAccepted }}</h3>
                    <p class="text-xs text-slate-500 mt-2">Booking disetujui</p>
                </div>

                <div class="bg-slate-900/85 border border-slate-800 rounded-3xl p-6 shadow-xl">
                    <p class="text-sm text-slate-400">Ditolak</p>
                    <h3 class="text-4xl font-black mt-2 text-red-400">{{ $bookingRejected }}</h3>
                    <p class="text-xs text-slate-500 mt-2">Booking tidak disetujui</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-7">
                <div class="lg:col-span-2 bg-slate-900/85 border border-slate-800 rounded-3xl p-6 shadow-xl">
                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-xl font-black text-white">Booking Saya</h2>
                        <a href="{{ route('booking.my') }}" class="text-sm text-indigo-400 hover:text-indigo-300">
                            Lihat semua
                        </a>
                    </div>

                    <div class="space-y-4">
                        @forelse($myBookings as $booking)
                            <div class="flex items-center justify-between gap-4 bg-slate-950/60 border border-slate-800 rounded-2xl p-4">
                                <div>
                                    <h3 class="font-bold text-slate-100">
                                        {{ $booking->kost->nama ?? '-' }}
                                    </h3>
                                    <p class="text-sm text-slate-500">
                                        Tanggal masuk: {{ $booking->tanggal_masuk }}
                                    </p>
                                    <p class="text-xs text-slate-500">
                                        Durasi: {{ $booking->durasi }} bulan
                                    </p>
                                </div>

                                <span class="text-xs px-3 py-1 rounded-full
                                    @if($booking->status === 'pending') bg-yellow-500/10 text-yellow-300 border border-yellow-500/20
                                    @elseif($booking->status === 'accepted') bg-emerald-500/10 text-emerald-300 border border-emerald-500/20
                                    @else bg-red-500/10 text-red-300 border border-red-500/20 @endif">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </div>
                        @empty
                            <div class="text-center py-10 text-slate-500">
                                Belum ada booking. Silakan cari kost dan ajukan booking.
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="bg-slate-900/85 border border-slate-800 rounded-3xl p-6 shadow-xl">
                    <h2 class="text-xl font-black text-white mb-5">Aksi Cepat</h2>

                    <div class="space-y-3">
                        <a href="{{ url('/') }}"
                           class="block text-center px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-bold">
                            Cari Kost
                        </a>

                        <a href="{{ route('booking.my') }}"
                           class="block text-center px-5 py-3 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-2xl font-bold">
                            Booking Saya
                        </a>

                        <a href="{{ route('profile.edit') }}"
                           class="block text-center px-5 py-3 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-2xl font-bold">
                            Edit Profil
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-8">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xl font-black text-white">Rekomendasi Kost</h2>
                    <a href="{{ url('/') }}" class="text-sm text-indigo-400 hover:text-indigo-300">
                        Lihat semua
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                    @forelse($recommendedKosts as $kost)
                        <div class="bg-slate-900/85 border border-slate-800 rounded-3xl overflow-hidden shadow-xl">
                            @if($kost->gambar)
                                <img src="{{ asset('images/'.$kost->gambar) }}"
                                     class="w-full h-40 object-cover">
                            @else
                                <div class="w-full h-40 bg-slate-800 flex items-center justify-center text-slate-500">
                                    🏠
                                </div>
                            @endif

                            <div class="p-5">
                                <h3 class="font-bold text-slate-100">{{ $kost->nama }}</h3>
                                <p class="text-sm text-slate-500 mt-1 line-clamp-1">
                                    {{ $kost->alamat }}
                                </p>
                                <p class="text-indigo-400 font-black mt-3">
                                    Rp{{ number_format($kost->harga, 0, ',', '.') }}
                                </p>

                                <a href="{{ route('kost.show', $kost->id) }}"
                                   class="block mt-4 text-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 rounded-xl font-bold text-sm">
                                    Detail
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full bg-slate-900/85 border border-slate-800 rounded-3xl p-8 text-center text-slate-500">
                            Belum ada rekomendasi kost.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</body>
</html>