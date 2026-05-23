<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Ubah kolom status menjadi ENUM dengan nilai baru
        DB::statement("ALTER TABLE borrows MODIFY status ENUM('menunggu', 'dipinjam', 'dikembalikan', 'ditolak', 'menunggu_kembali') DEFAULT 'menunggu'");
    }

    public function down()
    {
        DB::statement("ALTER TABLE borrows MODIFY status ENUM('menunggu', 'dipinjam', 'dikembalikan', 'ditolak') DEFAULT 'menunggu'");
    }
};