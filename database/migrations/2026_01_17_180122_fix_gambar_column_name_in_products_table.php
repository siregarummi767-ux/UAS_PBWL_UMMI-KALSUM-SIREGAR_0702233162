<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ubah nama kolom 'Gambar' menjadi 'gambar' jika ada
        if (Schema::hasColumn('products', 'Gambar')) {
            DB::statement('ALTER TABLE `products` CHANGE `Gambar` `gambar` VARCHAR(255) NULL');
        }
        
        // Hapus kolom 'image' jika ada (tidak digunakan)
        if (Schema::hasColumn('products', 'image')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('image');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Kembalikan nama kolom jika perlu
        if (Schema::hasColumn('products', 'gambar')) {
            DB::statement('ALTER TABLE `products` CHANGE `gambar` `Gambar` VARCHAR(255) NOT NULL');
        }
    }
};
