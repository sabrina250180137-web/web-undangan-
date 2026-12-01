<?php

namespace App\Support;

use App\Models\ActivityLog;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class WeddingHelper
{
    /**
     * Safely extract a YouTube video ID from standard watch, short, embed, or music URLs.
     */
    public static function extractYoutubeId(?string $url): ?string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return null;
        }

        // Direct 11-char ID support
        if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $url)) {
            return $url;
        }

        $parsed = @parse_url($url);
        if (!is_array($parsed) || empty($parsed['host'])) {
            return null;
        }

        $host = strtolower($parsed['host']);
        $path = $parsed['path'] ?? '';

        if (str_contains($host, 'youtu.be')) {
            $id = trim($path, '/');
            $id = explode('/', $id)[0] ?? '';
            return preg_match('/^[a-zA-Z0-9_-]{11}$/', $id) ? $id : null;
        }

        if (str_contains($host, 'youtube.com') || str_contains($host, 'youtube-nocookie.com')) {
            if (!empty($parsed['query'])) {
                parse_str($parsed['query'], $query);
                if (!empty($query['v']) && preg_match('/^[a-zA-Z0-9_-]{11}$/', $query['v'])) {
                    return $query['v'];
                }
            }

            if (preg_match('#^/(embed|shorts|live|v)/([a-zA-Z0-9_-]{11})#', $path, $matches)) {
                return $matches[2];
            }
        }

        return null;
    }

    /**
     * Build a safe YouTube embed URL with JS API enabled.
     */
    public static function youtubeEmbedUrl(?string $url): ?string
    {
        $id = self::extractYoutubeId($url);
        if (!$id) {
            return null;
        }

        return "https://www.youtube.com/embed/{$id}?enablejsapi=1&rel=0&loop=1&playlist={$id}";
    }

    /**
     * Validate whether a given URL is empty or a valid YouTube link.
     */
    public static function isValidYoutubeUrl(?string $url): bool
    {
        $url = trim((string) $url);
        if ($url === '') {
            return true;
        }

        return self::extractYoutubeId($url) !== null;
    }

    /**
     * Normalize Indonesian / international phone number to wa.me format.
     */
    public static function normalizeWhatsappNumber(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }

        return $digits;
    }

    /**
     * Build a WhatsApp chat URL with an optional pre-filled message.
     */
    public static function whatsappUrl(?string $phone, string $message = ''): string
    {
        $normalized = self::normalizeWhatsappNumber($phone);
        $base = $normalized !== '' ? "https://wa.me/{$normalized}" : 'https://wa.me/';

        if ($message === '') {
            return $base;
        }

        return $base . '?text=' . rawurlencode($message);
    }

    /**
     * Retrieve single system-wide admin WhatsApp number from settings.
     */
    public static function adminWhatsappNumber(): string
    {
        try {
            if (!Schema::hasTable('system_settings')) {
                return '6281234567890';
            }

            $value = SystemSetting::where('key', 'contact_whatsapp')->value('value');
            $normalized = self::normalizeWhatsappNumber($value);

            return $normalized !== '' ? $normalized : '6281234567890';
        } catch (\Throwable) {
            return '6281234567890';
        }
    }

    /**
     * Retrieve a system setting value safely with fallback.
     */
    public static function setting(string $key, ?string $default = null): ?string
    {
        try {
            if (!Schema::hasTable('system_settings')) {
                return $default;
            }

            $value = SystemSetting::where('key', $key)->value('value');

            return ($value !== null && $value !== '') ? $value : $default;
        } catch (\Throwable) {
            return $default;
        }
    }

    /**
     * Resolve media URL safely (supports full URLs, public assets, and storage disk paths).
     */
    public static function mediaUrl(?string $path, string $fallback = 'images/default-cover.svg'): string
    {
        $path = trim((string) $path);
        if ($path === '') {
            return asset($fallback);
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'data:')) {
            return $path;
        }

        if (str_starts_with($path, 'images/') || str_starts_with($path, '/images/')) {
            return asset(ltrim($path, '/'));
        }

        if (str_starts_with($path, 'storage/')) {
            $relative = substr($path, strlen('storage/'));
            if (Storage::disk('public')->exists($relative)) {
                return asset($path);
            }
        }

        if (Storage::disk('public')->exists($path)) {
            return asset('storage/' . ltrim($path, '/'));
        }

        if (file_exists(public_path(ltrim($path, '/')))) {
            return asset(ltrim($path, '/'));
        }

        return asset($fallback);
    }

    /**
     * Record important system activity safely.
     */
    public static function logActivity(string $activity, ?string $description = null, ?int $userId = null): void
    {
        try {
            if (!Schema::hasTable('activity_logs')) {
                return;
            }

            ActivityLog::create([
                'user_id' => $userId ?? auth()->id(),
                'activity' => $activity,
                'description' => $description,
                'ip_address' => request()?->ip(),
                'user_agent' => substr((string) request()?->userAgent(), 0, 1000),
            ]);
        } catch (\Throwable) {
            // Do not break business flow if logging fails
        }
    }

    /**
     * Prepare shared template variables so they are available in the parent Blade view scope.
     */
    public static function prepareTemplateVars(array $vars): array
    {
        $invitation = $vars['invitation'] ?? null;
        $tpl = $invitation?->template ?? ($vars['template'] ?? null);
        $custom = is_array($tpl?->custom_settings) ? $tpl->custom_settings : [];

        $primaryColor = $tpl?->primary_color ?: ($vars['defaultPrimary'] ?? '#1A3C34');
        $secondaryColor = $tpl?->secondary_color ?: ($vars['defaultSecondary'] ?? '#C5A059');
        $accentColor = $custom['accent_color'] ?? ($vars['defaultAccent'] ?? '#1A3C34');
        $bgColor = $custom['bg_color'] ?? ($vars['defaultBg'] ?? '#FAF7F2');
        $textColor = $custom['text_color'] ?? ($vars['defaultText'] ?? '#182621');
        $headingFont = $tpl?->heading_font ?: ($vars['defaultHeadingFont'] ?? 'Playfair Display');
        $bodyFont = $tpl?->body_font ?: ($vars['defaultBodyFont'] ?? 'Plus Jakarta Sans');

        $groomNick = $invitation?->groom_nickname ?: ($invitation?->groom_full_name ?? 'Mempelai Pria');
        $brideNick = $invitation?->bride_nickname ?: ($invitation?->bride_full_name ?? 'Mempelai Wanita');
        $coupleTitle = $invitation?->title ?: ($groomNick . ' & ' . $brideNick);

        $coverImgUrl = self::mediaUrl($invitation?->thumbnail_path ?? null, $vars['defaultCoverAsset'] ?? 'images/default-cover.svg');
        $groomPhotoUrl = !empty($invitation?->groom_photo)
            ? self::mediaUrl($invitation->groom_photo, 'images/default-groom.svg')
            : (!empty($invitation?->couple_photo) ? self::mediaUrl($invitation->couple_photo, 'images/default-groom.svg') : self::mediaUrl(null, 'images/default-groom.svg'));
        $bridePhotoUrl = !empty($invitation?->bride_photo)
            ? self::mediaUrl($invitation->bride_photo, 'images/default-bride.svg')
            : (!empty($invitation?->couple_photo) ? self::mediaUrl($invitation->couple_photo, 'images/default-bride.svg') : self::mediaUrl(null, 'images/default-bride.svg'));

        $youtubeId = self::extractYoutubeId($invitation?->youtube_music_url ?? null);

        $eventDateTarget = $invitation?->akad_datetime ?? $invitation?->reception_datetime ?? now()->addDays(30);
        $countdownIso = \Carbon\Carbon::parse($eventDateTarget)->toIso8601String();

        $galleries = collect($invitation?->galleries ?? [])->where('is_active', true)->take(10);
        $stories = collect($invitation?->stories ?? [])->sortBy('sort_order');
        $wallets = collect($invitation?->wallets ?? [])->where('is_active', true)->sortBy('sort_order');
        $wishes = collect($vars['visibleWishes'] ?? ($invitation?->wishes ?? []))->where('is_visible', true)->sortByDesc('id');

        $isDemoMode = $vars['isDemoMode'] ?? $vars['isDemo'] ?? false;
        $guestObj = $vars['guest'] ?? null;
        $guestNameDisplay = $guestObj?->name ?? ($vars['guestName'] ?? null);
        $existingPersonalWish = $vars['existingPersonalWish'] ?? null;
        $existingPersonalRsvp = $vars['existingPersonalRsvp'] ?? null;

        $ogDesc = "Dengan memohon rahmat dan ridho Allah SWT, kami mengundang Anda ke pernikahan {$groomNick} & {$brideNick}.";

        return compact(
            'tpl', 'custom', 'primaryColor', 'secondaryColor', 'accentColor', 'bgColor', 'textColor',
            'headingFont', 'bodyFont', 'groomNick', 'brideNick', 'coupleTitle', 'coverImgUrl',
            'groomPhotoUrl', 'bridePhotoUrl', 'youtubeId', 'eventDateTarget', 'countdownIso',
            'galleries', 'stories', 'wallets', 'wishes', 'isDemoMode', 'guestObj',
            'guestNameDisplay', 'existingPersonalWish', 'existingPersonalRsvp', 'ogDesc'
        );
    }
}
