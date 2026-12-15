<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('umkms', function (Blueprint $table) {
            $table->boolean('is_open')->default(true)->after('tagline');
            $table->boolean('izinkan_bank')->default(true)->after('status_bank');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->integer('stok')->default(20)->after('harga');
            $table->string('status')->default('tayang')->after('stok'); // tayang | draf | habis
            $table->boolean('is_active')->default(true)->after('status');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('jadwal_jemput')->nullable()->after('metode_pengiriman');
        });
    }

    public function down(): void
    {
        Schema::table('umkms', function (Blueprint $table) {
            $table->dropColumn(['is_open', 'izinkan_bank']);
        });
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['stok', 'status', 'is_active']);
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('jadwal_jemput');
        });
    }
};