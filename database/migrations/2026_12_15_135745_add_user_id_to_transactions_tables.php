<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {$table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
        });

        Schema::table('point_histories', function (Blueprint $table) {$table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
        });

        Schema::table('carts', function (Blueprint $table) {$table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
        });

        // Pindahkan data demo lama khusus ke akun demo pembeli
        $demoBuyerId = DB::table('users')->where('email', 'pembeli@lapaksekota.id')->value('id');
        if ($demoBuyerId) {
            DB::table('orders')->whereNull('user_id')->update(['user_id' => $demoBuyerId]);
            DB::table('point_histories')->whereNull('user_id')->update(['user_id' => $demoBuyerId]);
            DB::table('carts')->whereNull('user_id')->update(['user_id' => $demoBuyerId]);
        }
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {$table->dropConstrainedForeignId('user_id');
        });
        Schema::table('point_histories', function (Blueprint $table) {$table->dropConstrainedForeignId('user_id');
        });
        Schema::table('carts', function (Blueprint $table) {$table->dropConstrainedForeignId('user_id');
        });
    }
};
