<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('borrows', function (Blueprint $table) {
            // Tambah kolom return_date jika belum ada
            if (! Schema::hasColumn('borrows', 'return_date')) {
                $table->date('return_date')->nullable()->after('borrowed_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('borrows', function (Blueprint $table) {
            if (Schema::hasColumn('borrows', 'return_date')) {
                $table->dropColumn('return_date');
            }
        });
    }
};
