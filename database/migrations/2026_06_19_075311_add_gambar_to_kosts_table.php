<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom gambar sudah ada di create_kosts_table, jadi dikosongkan.
    }

    public function down(): void
    {
        // Tidak perlu drop kolom gambar.
    }
};