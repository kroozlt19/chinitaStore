<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'group',
        'key',
        'value',
        'type',
    ];

    public static function defaults(): array
    {
        return [
            // Identidad
            'site_name' => 'Chinita Store',
            'site_tagline' => 'Belleza que se siente',
            'site_email' => 'hola@chinitastore.com',
            'site_phone' => '+51 999 999 999',
            'site_whatsapp' => '51999999999',
            'site_address' => 'Lima, Perú',
            'logo_path' => '',
            'favicon_path' => '',

            // Apariencia
            'theme_primary' => '#c2185b',
            'theme_primary_dark' => '#8e1244',
            'theme_secondary' => '#fce4ec',
            'theme_accent' => '#b08968',
            'theme_heading_font' => 'Playfair Display',
            'theme_body_font' => 'Inter',

            // Hero
            'hero_eyebrow' => 'Nueva colección',
            'hero_title' => 'Descubre tu belleza natural',
            'hero_subtitle' => 'Cosméticos seleccionados para consentir tu piel cada día.',
            'hero_image' => '',
            'hero_cta_text' => 'Ver productos',
            'hero_cta_link' => '/productos',

            // Anuncio
            'announcement_text' => 'Envío gratis en compras desde S/ 150',
            'announcement_active' => '1',

            // Home
            'home_show_featured' => '1',
            'home_show_categories' => '1',
            'home_show_new' => '1',

            // Footer y redes
            'footer_about' => 'Chinita Store es una tienda de cosméticos creada para realzar tu belleza con productos de calidad.',
            'instagram_url' => 'https://instagram.com',
            'facebook_url' => 'https://facebook.com',
            'tiktok_url' => '',
            'whatsapp_url' => '',

            // Tienda
            'currency' => 'S/',
            'shipping_cost' => '12',
            'free_shipping_from' => '150',
        ];
    }

    public static function allAsArray(): array
    {
        if (! Schema::hasTable('settings')) {
            return static::defaults();
        }

        return Cache::rememberForever('settings.all', function () {
            $values = static::query()->pluck('value', 'key')->toArray();

            return array_merge(static::defaults(), $values);
        });
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $settings = static::allAsArray();

        return $settings[$key] ?? $default;
    }

    public static function set(string $key, mixed $value, string $group = 'general', string $type = 'string'): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group, 'type' => $type]
        );

        Cache::forget('settings.all');
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('settings.all'));
        static::deleted(fn () => Cache::forget('settings.all'));
    }
}
