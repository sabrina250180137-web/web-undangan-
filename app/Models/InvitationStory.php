<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvitationStory extends Model
{
    protected $fillable = [
        'invitation_id',
        'title',
        'period',
        'description',
        'story_date',
        'image',
        'sort_order',
    ];

    protected $casts = [
        'story_date' => 'date',
    ];

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }
}