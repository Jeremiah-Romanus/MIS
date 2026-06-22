<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class BrandingSetting extends Model
{
    protected $fillable = [
        'primary_color',
        'secondary_color',
        'text_color',
        'muted_text_color',
    ];

    public static function current(): self
    {
        $defaults = [
            'primary_color' => '#2563eb',
            'secondary_color' => '#10b981',
        ];

        if (Schema::hasColumn('branding_settings', 'text_color')) {
            $defaults['text_color'] = '#232c3a';
        }

        if (Schema::hasColumn('branding_settings', 'muted_text_color')) {
            $defaults['muted_text_color'] = '#64748b';
        }

        return static::query()->firstOrCreate([], $defaults);
    }

    public static function hexToRgb(string $hex): string
    {
        $hex = ltrim($hex, '#');

        return hexdec(substr($hex, 0, 2)).', '.hexdec(substr($hex, 2, 2)).', '.hexdec(substr($hex, 4, 2));
    }
}
