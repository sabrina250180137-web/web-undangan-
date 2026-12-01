<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rsvps', function (Blueprint $table) {
            $table->id();

            $table->foreignId('invitation_id')
                ->constrained('invitations')
                ->cascadeOnDelete();

            $table->foreignId('guest_id')
                ->nullable()
                ->constrained('guests')
                ->nullOnDelete();

            $table->string('guest_name');
            $table->string('phone', 20)->nullable();

            $table->enum('attendance', [
                'attending',
                'not_attending',
                'undecided'
            ])->default('undecided');

            $table->unsignedInteger('guest_count')->default(1);

            $table->text('message')->nullable();

            $table->timestamp('responded_at')->nullable();

            $table->timestamps();

            $table->index(['invitation_id', 'attendance']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rsvps');
    }
};
