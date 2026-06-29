<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kost;

class KostController extends Controller
{
    public function index(Request $request)
    {
        $kosts = Kost::query()
            ->when($request->search, function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('nama', 'like', '%' . $request->search . '%')
                      ->orWhere('alamat', 'like', '%' . $request->search . '%');
                });
            })
            ->when($request->jenis, function ($query) use ($request) {
                $query->where('jenis', $request->jenis);
            })
            ->when($request->status, function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->when($request->harga_min, function ($query) use ($request) {
                $query->where('harga', '>=', $request->harga_min);
            })
            ->when($request->harga_max, function ($query) use ($request) {
                $query->where('harga', '<=', $request->harga_max);
            })
            ->latest()
            ->paginate(8);

        return view('home', compact('kosts'));
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'jenis' => 'required|in:putra,putri,campur',
            'jumlah_kamar' => 'required|integer|min:0',
            'kamar_tersedia' => 'required|integer|min:0',
            'fasilitas' => 'nullable|string',
            'kontak' => 'nullable|string|max:30',
            'no_wa' => 'nullable|string|max:30',
            'status' => 'required|in:tersedia,penuh',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except('_token');

        if (auth()->check()) {
            $data['owner_id'] = auth()->id();
        }

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $name = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $name);
            $data['gambar'] = $name;
        }

        Kost::create($data);

        return redirect('/')->with('success', 'Data kost berhasil ditambahkan.');
    }

    public function show($id)
    {
        $kost = Kost::findOrFail($id);
        return view('detail', compact('kost'));
    }

    public function edit($id)
    {
        $kost = Kost::findOrFail($id);
        return view('edit', compact('kost'));
    }

    public function update(Request $request, $id)
    {
        $kost = Kost::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'jenis' => 'required|in:putra,putri,campur',
            'jumlah_kamar' => 'required|integer|min:0',
            'kamar_tersedia' => 'required|integer|min:0',
            'fasilitas' => 'nullable|string',
            'kontak' => 'nullable|string|max:30',
            'no_wa' => 'nullable|string|max:30',
            'status' => 'required|in:tersedia,penuh',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except('_token', '_method');

        if ($request->hasFile('gambar')) {
            if ($kost->gambar && file_exists(public_path('images/' . $kost->gambar))) {
                unlink(public_path('images/' . $kost->gambar));
            }

            $file = $request->file('gambar');
            $name = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $name);
            $data['gambar'] = $name;
        }

        $kost->update($data);

        return redirect('/')->with('success', 'Data kost berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kost = Kost::findOrFail($id);

        if ($kost->gambar && file_exists(public_path('images/' . $kost->gambar))) {
            unlink(public_path('images/' . $kost->gambar));
        }

        $kost->delete();

        return redirect('/')->with('success', 'Data kost berhasil dihapus.');
    }

    public function admin()
    {
        $totalKos = Kost::count();
        $latestKos = Kost::latest()->take(5)->get();
        $maxHarga = Kost::max('harga');

        return view('admin.dashboard', compact('totalKos', 'latestKos', 'maxHarga'));
    }
}