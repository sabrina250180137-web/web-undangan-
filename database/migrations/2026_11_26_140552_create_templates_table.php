<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('templates', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            $table->string('thumbnail')->nullable();
            $table->string('demo_url')->nullable();

            $table->string('primary_color')->default('#4B1020');
            $table->string('secondary_color')->default('#B58A55');

            $table->string('heading_font')
                ->default('Cormorant Garamond');

            $table->string('body_font')->default('Lato');

            $table->json('custom_settings')->nullable();

            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('templates');
    }
};
