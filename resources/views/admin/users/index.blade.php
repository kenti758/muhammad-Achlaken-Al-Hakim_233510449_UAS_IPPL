<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola User - KostHub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-950 text-slate-100">
<div class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(79,70,229,0.18),_transparent_32%),radial-gradient(circle_at_bottom_right,_rgba(16,185,129,0.10),_transparent_30%)]">

    <div class="max-w-7xl mx-auto px-6 py-10">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-black text-white">Kelola User</h1>
                <p class="text-slate-400 mt-2">Ubah role user menjadi admin, owner, atau customer.</p>
            </div>

            <a href="{{ route('dashboard') }}"
               class="px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-bold">
                Kembali Dashboard
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-emerald-500/10 border border-emerald-500/20 text-emerald-300 px-5 py-4 rounded-2xl">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-slate-900/85 border border-slate-800 rounded-3xl shadow-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-950/70 border-b border-slate-800">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm text-slate-400">Nama</th>
                            <th class="px-6 py-4 text-left text-sm text-slate-400">Email</th>
                            <th class="px-6 py-4 text-left text-sm text-slate-400">Role Saat Ini</th>
                            <th class="px-6 py-4 text-left text-sm text-slate-400">Ubah Role</th>
                            <th class="px-6 py-4 text-left text-sm text-slate-400">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($users as $user)
                            <tr class="border-b border-slate-800 hover:bg-slate-800/40">
                                <td class="px-6 py-4 font-bold text-slate-100">
                                    {{ $user->name }}
                                </td>

                                <td class="px-6 py-4 text-slate-400">
                                    {{ $user->email }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold
                                        @if($user->role === 'admin') bg-red-500/10 text-red-300 border border-red-500/20
                                        @elseif($user->role === 'owner') bg-indigo-500/10 text-indigo-300 border border-indigo-500/20
                                        @else bg-emerald-500/10 text-emerald-300 border border-emerald-500/20
                                        @endif">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>

                                <form action="{{ route('admin.users.role', $user->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <td class="px-6 py-4">
                                        <select name="role"
                                                class="rounded-xl bg-slate-800 border-slate-700 text-slate-100 focus:border-indigo-500 focus:ring-indigo-500">
                                            <option value="customer" {{ $user->role === 'customer' ? 'selected' : '' }}>Customer</option>
                                            <option value="owner" {{ $user->role === 'owner' ? 'selected' : '' }}>Owner</option>
                                            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                        </select>
                                    </td>

                                    <td class="px-6 py-4">
                                        <button type="submit"
                                                class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 rounded-xl text-sm font-bold">
                                            Simpan
                                        </button>
                                    </td>
                                </form>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-slate-500">
                                    Belum ada user.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{ $users->links() }}
        </div>
    </div>
</div>
</body>
</html>