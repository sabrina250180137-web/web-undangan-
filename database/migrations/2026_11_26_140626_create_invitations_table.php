<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invitations', function (Blueprint $table) {
            $table->id();

            // Pemilik undangan
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Template undangan
            $table->foreignId('template_id')
                ->nullable()
                ->constrained('templates')
                ->nullOnDelete();

            // Identitas undangan
            $table->string('title');
            $table->string('slug')->unique();

            // Mempelai pria
            $table->string('groom_full_name');
            $table->string('groom_nickname')->nullable();
            $table->string('groom_father_name')->nullable();
            $table->string('groom_mother_name')->nullable();

            // Mempelai wanita
            $table->string('bride_full_name');
            $table->string('bride_nickname')->nullable();
            $table->string('bride_father_name')->nullable();
            $table->string('bride_mother_name')->nullable();

            // Foto
            $table->string('thumbnail_path');
            $table->string('couple_photo')->nullable();

            // Akad nikah
            $table->dateTime('akad_datetime')->nullable();
            $table->string('akad_address')->nullable();
            $table->text('akad_maps_url')->nullable();

            // Resepsi
            $table->dateTime('reception_datetime')->nullable();
            $table->string('reception_address')->nullable();
            $table->text('reception_maps_url')->nullable();

            // Musik
            $table->string('youtube_music_url')->nullable();

            // Masa tayang
            $table->timestamp('published_at')->nullable();
            $table->timestamp('expires_at')->nullable();

            // Status
            $table->enum('status', [
                'draft',
                'published',
                'expired'
            ])->default('draft');

            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'status']);
            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitations');
    }
};
