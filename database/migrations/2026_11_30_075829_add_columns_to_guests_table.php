<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom guests sudah dibuat oleh migration utama.
    }

    public function down(): void
    {
        // Tidak menghapus kolom dari migration utama.
    }
};
