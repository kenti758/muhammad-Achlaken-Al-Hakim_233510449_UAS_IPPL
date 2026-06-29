@php
    $totalUser = \App\Models\User::count();
    $totalOwner = \App\Models\User::where('role', 'owner')->count();
    $totalCustomer = \App\Models\User::where('role', 'customer')->count();
    $totalKost = \App\Models\Kost::count();
    $totalBooking = \App\Models\Booking::count();
    $bookingPending = \App\Models\Booking::where('status', 'pending')->count();
    $bookingAccepted = \App\Models\Booking::where('status', 'accepted')->count();
    $bookingRejected = \App\Models\Booking::where('status', 'rejected')->count();

    $latestBookings = \App\Models\Booking::with(['user', 'kost'])->latest()->take(5)->get();
    $latestUsers = \App\Models\User::latest()->take(5)->get();
    $latestKosts = \App\Models\Kost::latest()->take(5)->get();

    $totalSummary = max($totalBooking, 1);
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - KostHub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-slate-950 text-slate-100 font-sans antialiased">
    <div class="min-h-screen flex bg-slate-950">

        <aside class="hidden lg:flex w-72 bg-slate-950 border-r border-slate-800 min-h-screen flex-col justify-between fixed left-0 top-0 bottom-0">
            <div>
                <div class="h-20 flex items-center gap-3 px-6 border-b border-slate-800">
                    <div class="w-11 h-11 rounded-2xl bg-indigo-600 flex items-center justify-center font-black text-xl shadow-lg shadow-indigo-950/50">
                        K
                    </div>
                    <div>
                        <h1 class="text-xl font-black text-white">KostHub</h1>
                        <p class="text-xs text-slate-500">Admin Panel</p>
                    </div>
                </div>

                <nav class="px-4 py-6 space-y-2">
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-indigo-600 text-white font-bold shadow-lg shadow-indigo-950/50">
                        <span>🏠</span> Dashboard
                    </a>

                    <p class="px-4 pt-6 pb-2 text-xs uppercase tracking-wider text-slate-600">Menu Utama</p>

                    <a href="{{ url('/') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-slate-900 text-slate-400 hover:text-slate-100 transition">
                        <span>🏘️</span> Data Kost
                    </a>

                    <a href="{{ route('booking.incoming') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-slate-900 text-slate-400 hover:text-slate-100 transition">
                        <span>📅</span> Booking
                    </a>

                    <a href="{{ route('admin.users.index') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-slate-900 text-slate-400 hover:text-slate-100 transition">
                        <span>👥</span> User
                    </a>

                    <a href="#"
                       class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-slate-900 text-slate-400 hover:text-slate-100 transition">
                        <span>⭐</span> Review
                    </a>
                </nav>
            </div>

            <div class="p-4">
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4 mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center font-bold text-indigo-300">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-bold text-sm text-slate-100">{{ auth()->user()->name ?? 'Admin' }}</p>
                            <p class="text-xs text-slate-500">Administrator</p>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full px-4 py-3 rounded-2xl bg-slate-900 hover:bg-red-600 border border-slate-800 text-left font-semibold transition">
                        🚪 Logout
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 lg:ml-72">
            <header class="sticky top-0 z-20 bg-slate-950/90 backdrop-blur-xl border-b border-slate-800">
                <div class="px-6 lg:px-10 py-5 flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-2xl lg:text-3xl font-black text-white">
                            Selamat Datang, Admin 👋
                        </h2>
                        <p class="text-sm text-slate-400 mt-1">
                            Berikut ringkasan aktivitas KostHub hari ini.
                        </p>
                    </div>

                    <div class="hidden md:flex items-center gap-4">
                        <a href="{{ url('/') }}"
                           class="px-4 py-3 rounded-2xl bg-slate-900 border border-slate-800 text-slate-300 hover:text-white hover:bg-slate-800 font-semibold transition">
                            Lihat Website
                        </a>

                        <div class="w-11 h-11 rounded-2xl bg-slate-900 border border-slate-800 flex items-center justify-center">
                            🔔
                        </div>

                        <div class="w-11 h-11 rounded-full bg-indigo-600 text-white flex items-center justify-center font-black">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </div>
                    </div>
                </div>
            </header>

            <section class="px-6 lg:px-10 py-8">
                <div class="mb-8 rounded-[2rem] bg-slate-900 border border-slate-800 p-7 shadow-xl">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                        <div>
                            <p class="text-sm text-indigo-400 font-bold mb-2">KostHub Analytics</p>
                            <h1 class="text-3xl lg:text-4xl font-black text-white">
                                Monitor performa aplikasi dalam satu dashboard.
                            </h1>
                            <p class="text-slate-400 mt-3 max-w-2xl">
                                Pantau jumlah user, data kost, booking masuk, dan aktivitas terbaru secara cepat.
                            </p>
                        </div>

                        <div class="grid grid-cols-2 gap-3 min-w-[260px]">
                            <a href="{{ route('kost.create') }}"
                               class="text-center rounded-2xl bg-indigo-600 hover:bg-indigo-700 px-4 py-3 font-bold transition">
                                + Kost
                            </a>
                            <a href="{{ route('booking.incoming') }}"
                               class="text-center rounded-2xl bg-emerald-600 hover:bg-emerald-700 px-4 py-3 font-bold transition">
                                Booking
                            </a>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-5 mb-7">
                    <div class="rounded-3xl p-6 bg-slate-900 border border-slate-800 shadow-xl hover:border-indigo-700 transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-slate-400">Total User</p>
                                <h3 class="text-4xl font-black mt-2 text-white">{{ $totalUser }}</h3>
                                <p class="text-xs text-slate-500 mt-2">Customer: {{ $totalCustomer }}</p>
                            </div>
                            <div class="w-14 h-14 rounded-2xl bg-indigo-600/15 text-indigo-300 border border-indigo-500/20 flex items-center justify-center text-2xl">👥</div>
                        </div>
                    </div>

                    <div class="rounded-3xl p-6 bg-slate-900 border border-slate-800 shadow-xl hover:border-indigo-700 transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-slate-400">Total Owner</p>
                                <h3 class="text-4xl font-black mt-2 text-white">{{ $totalOwner }}</h3>
                                <p class="text-xs text-slate-500 mt-2">Pemilik aktif</p>
                            </div>
                            <div class="w-14 h-14 rounded-2xl bg-indigo-600/15 text-indigo-300 border border-indigo-500/20 flex items-center justify-center text-2xl">👤</div>
                        </div>
                    </div>

                    <div class="rounded-3xl p-6 bg-slate-900 border border-slate-800 shadow-xl hover:border-emerald-700 transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-slate-400">Total Kost</p>
                                <h3 class="text-4xl font-black mt-2 text-white">{{ $totalKost }}</h3>
                                <p class="text-xs text-slate-500 mt-2">Listing tersedia</p>
                            </div>
                            <div class="w-14 h-14 rounded-2xl bg-emerald-600/15 text-emerald-300 border border-emerald-500/20 flex items-center justify-center text-2xl">🏠</div>
                        </div>
                    </div>

                    <div class="rounded-3xl p-6 bg-slate-900 border border-slate-800 shadow-xl hover:border-indigo-700 transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-slate-400">Total Booking</p>
                                <h3 class="text-4xl font-black mt-2 text-white">{{ $totalBooking }}</h3>
                                <p class="text-xs text-slate-500 mt-2">Semua booking</p>
                            </div>
                            <div class="w-14 h-14 rounded-2xl bg-indigo-600/15 text-indigo-300 border border-indigo-500/20 flex items-center justify-center text-2xl">📅</div>
                        </div>
                    </div>

                    <div class="rounded-3xl p-6 bg-slate-900 border border-slate-800 shadow-xl hover:border-yellow-700 transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-slate-400">Pending</p>
                                <h3 class="text-4xl font-black mt-2 text-white">{{ $bookingPending }}</h3>
                                <p class="text-xs text-yellow-500 mt-2">Perlu dicek</p>
                            </div>
                            <div class="w-14 h-14 rounded-2xl bg-yellow-500/15 text-yellow-300 border border-yellow-500/20 flex items-center justify-center text-2xl">⏳</div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-7 mb-7">
                    <div class="xl:col-span-2 bg-slate-900 border border-slate-800 rounded-3xl p-6 shadow-xl">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-black text-white">Statistik Booking</h3>
                            <span class="text-xs px-3 py-2 rounded-xl bg-slate-800 text-slate-400">Status Booking</span>
                        </div>
                        <canvas id="bookingChart" height="120"></canvas>
                    </div>

                    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 shadow-xl">
                        <h3 class="text-xl font-black mb-6 text-white">Ringkasan Booking</h3>

                        <div class="space-y-5">
                            <div>
                                <div class="flex justify-between text-sm mb-2">
                                    <span class="text-slate-400">Pending</span>
                                    <span class="text-yellow-400 font-bold">{{ $bookingPending }}</span>
                                </div>
                                <div class="h-3 bg-slate-800 rounded-full overflow-hidden">
                                    <div class="h-full bg-yellow-400 rounded-full" style="width: {{ ($bookingPending / $totalSummary) * 100 }}%"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between text-sm mb-2">
                                    <span class="text-slate-400">Diterima</span>
                                    <span class="text-emerald-400 font-bold">{{ $bookingAccepted }}</span>
                                </div>
                                <div class="h-3 bg-slate-800 rounded-full overflow-hidden">
                                    <div class="h-full bg-emerald-400 rounded-full" style="width: {{ ($bookingAccepted / $totalSummary) * 100 }}%"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between text-sm mb-2">
                                    <span class="text-slate-400">Ditolak</span>
                                    <span class="text-red-400 font-bold">{{ $bookingRejected }}</span>
                                </div>
                                <div class="h-3 bg-slate-800 rounded-full overflow-hidden">
                                    <div class="h-full bg-red-400 rounded-full" style="width: {{ ($bookingRejected / $totalSummary) * 100 }}%"></div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-7 grid grid-cols-2 gap-3">
                            <a href="{{ route('booking.incoming') }}"
                               class="text-center rounded-2xl bg-indigo-600 hover:bg-indigo-700 px-4 py-3 font-bold transition">
                                Kelola
                            </a>
                            <a href="{{ route('admin.users.index') }}"
                               class="text-center rounded-2xl bg-slate-800 hover:bg-slate-700 px-4 py-3 font-bold text-slate-200 transition">
                                User
                            </a>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-7">
                    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 shadow-xl">
                        <div class="flex items-center justify-between mb-5">
                            <h3 class="text-lg font-black text-white">Booking Terbaru</h3>
                            <a href="{{ route('booking.incoming') }}" class="text-xs text-indigo-400 hover:text-indigo-300">Lihat semua</a>
                        </div>

                        <div class="space-y-4">
                            @forelse($latestBookings as $booking)
                                <div class="flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-indigo-600/20 border border-indigo-500/20 text-indigo-300 flex items-center justify-center font-bold">
                                            {{ strtoupper(substr($booking->user->name ?? 'U', 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-sm text-slate-100">{{ $booking->user->name ?? '-' }}</p>
                                            <p class="text-xs text-slate-500">{{ $booking->kost->nama ?? '-' }}</p>
                                        </div>
                                    </div>

                                    <span class="text-xs px-3 py-1 rounded-full
                                        @if($booking->status === 'pending') bg-yellow-500/10 text-yellow-300 border border-yellow-500/20
                                        @elseif($booking->status === 'accepted') bg-emerald-500/10 text-emerald-300 border border-emerald-500/20
                                        @else bg-red-500/10 text-red-300 border border-red-500/20 @endif">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </div>
                            @empty
                                <p class="text-slate-500">Belum ada booking.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 shadow-xl">
                        <h3 class="text-lg font-black mb-5 text-white">User Terbaru</h3>

                        <div class="space-y-4">
                            @forelse($latestUsers as $user)
                                <div class="flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-slate-800 border border-slate-700 text-slate-300 flex items-center justify-center font-bold">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-sm text-slate-100">{{ $user->name }}</p>
                                            <p class="text-xs text-slate-500">{{ $user->email }}</p>
                                        </div>
                                    </div>

                                    <span class="text-xs px-3 py-1 rounded-full bg-indigo-500/10 text-indigo-300 border border-indigo-500/20">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </div>
                            @empty
                                <p class="text-slate-500">Belum ada user.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 shadow-xl">
                        <h3 class="text-lg font-black mb-5 text-white">Kost Terbaru</h3>

                        <div class="space-y-4">
                            @forelse($latestKosts as $kost)
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <p class="font-bold text-sm text-slate-100">{{ $kost->nama }}</p>
                                        <p class="text-xs text-slate-500">
                                            Rp{{ number_format($kost->harga, 0, ',', '.') }} / bulan
                                        </p>
                                    </div>

                                    <span class="text-xs px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-300 border border-emerald-500/20">
                                        {{ ucfirst($kost->status) }}
                                    </span>
                                </div>
                            @empty
                                <p class="text-slate-500">Belum ada kost.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <p class="text-xs text-slate-600 mt-8">© {{ date('Y') }} KostHub. All rights reserved.</p>
            </section>
        </main>
    </div>

    <script>
        const ctx = document.getElementById('bookingChart');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Pending', 'Diterima', 'Ditolak', 'Total'],
                datasets: [{
                    label: 'Jumlah Booking',
                    data: [
                        {{ $bookingPending }},
                        {{ $bookingAccepted }},
                        {{ $bookingRejected }},
                        {{ $totalBooking }}
                    ],
                    borderColor: 'rgba(129, 140, 248, 1)',
                    backgroundColor: 'rgba(79, 70, 229, 0.16)',
                    fill: true,
                    tension: 0.45,
                    borderWidth: 3,
                    pointBackgroundColor: '#0f172a',
                    pointBorderColor: '#818cf8',
                    pointRadius: 5
                }]
            },
            options: {
                plugins: {
                    legend: {
                        labels: { color: '#cbd5e1' }
                    }
                },
                scales: {
                    x: {
                        ticks: { color: '#94a3b8' },
                        grid: { color: 'rgba(30, 41, 59, 0.65)' }
                    },
                    y: {
                        ticks: { color: '#94a3b8', precision: 0 },
                        grid: { color: 'rgba(30, 41, 59, 0.65)' },
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>