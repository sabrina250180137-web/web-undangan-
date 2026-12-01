<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            if (!Schema::hasColumn('invitations', 'groom_photo')) {
                $table->string('groom_photo')->nullable()->after('couple_photo');
            }
            if (!Schema::hasColumn('invitations', 'bride_photo')) {
                $table->string('bride_photo')->nullable()->after('groom_photo');
            }
            if (!Schema::hasColumn('invitations', 'guest_token')) {
                $table->string('guest_token', 80)->nullable()->unique()->after('youtube_music_url');
            }
            if (!Schema::hasColumn('invitations', 'guest_token_active')) {
                $table->boolean('guest_token_active')->default(true)->after('guest_token');
            }
            if (!Schema::hasColumn('invitations', 'created_by')) {
                $table->string('created_by', 20)->default('customer')->after('guest_token_active');
            }
        });

        Schema::table('invitation_stories', function (Blueprint $table) {
            if (!Schema::hasColumn('invitation_stories', 'period')) {
                $table->string('period')->nullable()->after('title');
            }
        });
    }

    public function down(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $cols = array_filter([
                Schema::hasColumn('invitations', 'groom_photo') ? 'groom_photo' : null,
                Schema::hasColumn('invitations', 'bride_photo') ? 'bride_photo' : null,
                Schema::hasColumn('invitations', 'guest_token') ? 'guest_token' : null,
                Schema::hasColumn('invitations', 'guest_token_active') ? 'guest_token_active' : null,
                Schema::hasColumn('invitations', 'created_by') ? 'created_by' : null,
            ]);
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('invitation_stories', function (Blueprint $table) {
            if (Schema::hasColumn('invitation_stories', 'period')) {
                $table->dropColumn('period');
            }
        });
    }
};
