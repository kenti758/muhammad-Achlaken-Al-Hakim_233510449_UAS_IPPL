<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('kosts', function (Blueprint $table) {
        $table->foreignId('owner_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
        $table->string('jenis')->nullable()->after('harga');
        $table->integer('jumlah_kamar')->default(0)->after('jenis');
        $table->integer('kamar_tersedia')->default(0)->after('jumlah_kamar');
        $table->string('no_wa')->nullable()->after('alamat');
        $table->string('status')->default('tersedia')->after('no_wa');
    });
}

public function down(): void
{
    Schema::table('kosts', function (Blueprint $table) {
        $table->dropForeign(['owner_id']);
        $table->dropColumn([
            'owner_id',
            'jenis',
            'jumlah_kamar',
            'kamar_tersedia',
            'no_wa',
            'status',
        ]);
    });
}
};
