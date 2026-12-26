<?php

namespace App\Models;

use App\Traits\AutoImagePathsTrait;
use App\Traits\BaseLogsActivity;
use GeneaLabs\LaravelModelCaching\Traits\Cachable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactChannel extends Model
{
    use AutoImagePathsTrait, BaseLogsActivity, Cachable, HasFactory;

    public const TYPES = [
        'phone' => 'Hotline / Điện thoại',
        'zalo' => 'Zalo Chat',
        'messenger' => 'Messenger / Facebook',
        'email' => 'Email',
        'link' => 'Liên kết khác',
    ];

    protected $table = 'tp_contact_channels';

    protected $fillable = [
        'uuid',
        'name',
        'type',
        'value',
        'avatar',
        'icon_class',
        'bg_color',
        'pulse',
        'open_new_tab',
        'stt',
        'status',
    ];

    protected $casts = [
        'pulse' => 'boolean',
        'open_new_tab' => 'boolean',
        'stt' => 'integer',
        'status' => 'boolean',
    ];

    protected $attributes = [
        'bg_color' => '#dc2626',
        'pulse' => false,
        'open_new_tab' => true,
        'stt' => 0,
        'status' => true,
    ];

    public function getAvatarUrlAttribute(): ?string
    {
        if (empty($this->attributes['avatar'])) {
            return null;
        }

        return $this->resolveImageUrl($this->attributes['avatar']);
    }

    public function getResolvedHrefAttribute(): string
    {
        $raw = trim((string) $this->value);
        if ($raw === '') {
            return '#';
        }

        return match ($this->type) {
            'phone' => 'tel:'.preg_replace('/[^0-9+]/', '', $raw),
            'zalo' => str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')
                ? $raw
                : 'https://zalo.me/'.preg_replace('/[^0-9]/', '', $raw),
            'email' => str_starts_with($raw, 'mailto:') ? $raw : 'mailto:'.$raw,
            default => $this->sanitizeExternalUrl($raw),
        };
    }

    public function getDefaultIconClassAttribute(): string
    {
        if (! empty($this->icon_class)) {
            return $this->icon_class;
        }

        return match ($this->type) {
            'phone' => 'fas fa-phone-volume',
            'zalo' => 'fas fa-comment-dots',
            'messenger' => 'fab fa-facebook-messenger',
            'email' => 'fas fa-envelope',
            default => 'fas fa-link',
        };
    }

    public function shouldOpenNewTab(): bool
    {
        if (in_array($this->type, ['phone', 'email'], true)) {
            return false;
        }

        return (bool) $this->open_new_tab;
    }

    protected function sanitizeExternalUrl(string $url): string
    {
        if (str_starts_with($url, '/')) {
            return $url;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        if (in_array($scheme, ['http', 'https', 'tel', 'mailto'], true)) {
            return $url;
        }

        return '#';
    }
}
