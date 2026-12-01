<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wishes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('invitation_id')
                ->constrained('invitations')
                ->cascadeOnDelete();

            $table->foreignId('guest_id')
                ->nullable()
                ->constrained('guests')
                ->nullOnDelete();

            $table->string('guest_name');
            $table->text('message');

            $table->boolean('is_approved')->default(false);
            $table->boolean('is_visible')->default(true);

            $table->timestamps();

            $table->index(['invitation_id', 'is_approved']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishes');
    }
};
