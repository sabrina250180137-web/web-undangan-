<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invitation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'template_id',
        'title',
        'slug',

        'groom_full_name',
        'groom_nickname',
        'groom_father_name',
        'groom_mother_name',

        'bride_full_name',
        'bride_nickname',
        'bride_father_name',
        'bride_mother_name',

        'thumbnail_path',
        'couple_photo',
        'groom_photo',
        'bride_photo',

        'akad_datetime',
        'akad_address',
        'akad_maps_url',

        'reception_datetime',
        'reception_address',
        'reception_maps_url',

        'youtube_music_url',
        'guest_token',
        'guest_token_active',
        'created_by',

        'published_at',
        'expires_at',
        'status',
    ];

    protected $casts = [
        'akad_datetime' => 'datetime',
        'reception_datetime' => 'datetime',
        'published_at' => 'datetime',
        'expires_at' => 'datetime',
        'guest_token_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    public function stories(): HasMany
    {
        return $this->hasMany(InvitationStory::class);
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(InvitationGallery::class);
    }

    public function wallets(): HasMany
    {
        return $this->hasMany(InvitationWallet::class);
    }

    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class);
    }

    public function rsvps(): HasMany
    {
        return $this->hasMany(Rsvp::class);
    }

    public function wishes(): HasMany
    {
        return $this->hasMany(Wish::class);
    }

    public function isExpired(): bool
    {
        if ($this->status === 'expired') {
            return true;
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return true;
        }

        return false;
    }

    public function isExpiringSoon(int $days = 14): bool
    {
        if ($this->isExpired() || !$this->expires_at) {
            return false;
        }

        return $this->expires_at->isFuture() && now()->diffInDays($this->expires_at, false) <= $days;
    }
}
