<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Template extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'thumbnail',
        'demo_url',
        'primary_color',
        'secondary_color',
        'heading_font',
        'body_font',
        'custom_settings',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'custom_settings' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    // =====================================
    // RELASI KE UNDANGAN
    // =====================================
    public function invitations(): HasMany
    {
        return $this->hasMany(Invitation::class);
    }

    // =====================================
    // RELASI KE KATALOG
    // =====================================
    public function catalogs(): HasMany
    {
        return $this->hasMany(Catalog::class);
    }

    // =====================================
    // SCOPE TEMPLATE AKTIF
    // =====================================
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // =====================================
    // SCOPE URUTAN TEMPLATE
    // =====================================
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')
                     ->orderBy('name');
    }

    /**
     * Resolve template theme key ('minang', 'jawa', 'palembang') safely.
     */
    public function resolveThemeKey(): string
    {
        $settings = is_array($this->custom_settings) ? $this->custom_settings : [];
        if (!empty($settings['theme']) && in_array($settings['theme'], ['minang', 'jawa', 'palembang'], true)) {
            return $settings['theme'];
        }

        $haystack = strtolower(($this->slug ?? '') . ' ' . ($this->name ?? ''));
        if (str_contains($haystack, 'minang')) {
            return 'minang';
        }
        if (str_contains($haystack, 'palembang') || str_contains($haystack, 'sriwijaya') || str_contains($haystack, 'limas')) {
            return 'palembang';
        }
        if (str_contains($haystack, 'jawa') || str_contains($haystack, 'mataram') || str_contains($haystack, 'keraton')) {
            return 'jawa';
        }

        return 'jawa';
    }

    /**
     * Get the Blade view name for this template.
     */
    public function resolveViewName(): string
    {
        $key = $this->resolveThemeKey();
        $candidate = "templates.{$key}";

        return view()->exists($candidate) ? $candidate : 'templates.jawa';
    }
}
