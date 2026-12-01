<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guest_access_tokens', function (Blueprint $table) {
            $table->id();

            $table->foreignId('guest_id')
                ->constrained('guests')
                ->cascadeOnDelete();

            $table->string('token')->unique();

            $table->timestamp('expires_at')->nullable();
            $table->timestamp('used_at')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['guest_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guest_access_tokens');
    }
};
