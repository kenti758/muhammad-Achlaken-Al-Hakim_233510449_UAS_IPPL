<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Kost;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request, $kostId)
    {
        $request->validate([
            'tanggal_masuk' => 'required|date',
            'durasi' => 'required|integer|min:1',
            'catatan' => 'nullable|string',
        ]);

        Booking::create([
            'kost_id' => $kostId,
            'user_id' => auth()->id(),
            'tanggal_masuk' => $request->tanggal_masuk,
            'durasi' => $request->durasi,
            'catatan' => $request->catatan,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Booking berhasil dikirim. Tunggu konfirmasi pemilik kost.');
    }

    public function myBooking()
    {
        $bookings = Booking::with('kost')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('booking.my-booking', compact('bookings'));
    }

    public function incoming()
{
    $query = Booking::with(['kost', 'user'])->latest();

    if (auth()->user()->role === 'owner') {
        $query->whereHas('kost', function ($q) {
            $q->where('owner_id', auth()->id());
        });
    }

    $bookings = $query->get();

    return view('booking.incoming', compact('bookings'));
}

public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:accepted,rejected',
    ]);

    $booking = Booking::with('kost')->findOrFail($id);

    if (auth()->user()->role === 'owner' && $booking->kost->owner_id !== auth()->id()) {
        abort(403);
    }

    $booking->update([
        'status' => $request->status,
    ]);

    return redirect()->back()->with('success', 'Status booking berhasil diperbarui.');
}
}