<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kost;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class KostHubSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin KostHub',
            'email' => 'admin@kosthub.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $owner = User::create([
            'name' => 'Owner KostHub',
            'email' => 'owner@kosthub.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);

        User::create([
            'name' => 'Customer KostHub',
            'email' => 'customer@kosthub.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        Kost::create([
            'owner_id' => $owner->id,
            'nama' => 'Kost Mawar Indah',
            'alamat' => 'Jl. Melati No. 12, dekat kampus',
            'harga' => 750000,
            'jenis' => 'putri',
            'jumlah_kamar' => 12,
            'kamar_tersedia' => 4,
            'fasilitas' => 'Wifi, kasur, lemari, kamar mandi dalam, parkir motor',
            'kontak' => 'Pak Budi',
            'no_wa' => '6281234567890',
            'status' => 'tersedia',
            'gambar' => null,
        ]);

        Kost::create([
            'owner_id' => $owner->id,
            'nama' => 'Kost Anggrek Residence',
            'alamat' => 'Jl. Sudirman No. 20, pusat kota',
            'harga' => 1200000,
            'jenis' => 'campur',
            'jumlah_kamar' => 20,
            'kamar_tersedia' => 6,
            'fasilitas' => 'AC, Wifi, kamar mandi dalam, dapur bersama, CCTV',
            'kontak' => 'Ibu Sari',
            'no_wa' => '6289876543210',
            'status' => 'tersedia',
            'gambar' => null,
        ]);
    }
}