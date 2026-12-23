<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\ImageUpload;
use Illuminate\Http\Request;

class AppearanceController extends Controller
{
    public function index()
    {
        return view('admin.appearance.index', [
            'settings' => Setting::allAsArray(),
        ]);
    }

    public function update(Request $request)
    {
        $hex = ['regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'];
        $headingFonts = ['Playfair Display', 'Lora', 'Poppins', 'Montserrat', 'Inter'];
        $bodyFonts = ['Inter', 'Poppins', 'Montserrat', 'Lora'];

        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:80'],
            'site_tagline' => ['nullable', 'string', 'max:120'],
            'site_email' => ['nullable', 'email', 'max:120'],
            'site_phone' => ['nullable', 'string', 'max:40'],
            'site_whatsapp' => ['nullable', 'string', 'max:30'],
            'site_address' => ['nullable', 'string', 'max:160'],
            'theme_primary' => ['required', ...$hex],
            'theme_primary_dark' => ['required', ...$hex],
            'theme_secondary' => ['required', ...$hex],
            'theme_accent' => ['required', ...$hex],
            'theme_heading_font' => ['required', 'string', \Illuminate\Validation\Rule::in($headingFonts)],
            'theme_body_font' => ['required', 'string', \Illuminate\Validation\Rule::in($bodyFonts)],
            'hero_eyebrow' => ['nullable', 'string', 'max:60'],
            'hero_title' => ['nullable', 'string', 'max:120'],
            'hero_subtitle' => ['nullable', 'string', 'max:280'],
            'hero_cta_text' => ['nullable', 'string', 'max:40'],
            'hero_cta_link' => ['nullable', 'string', 'max:255'],
            'announcement_text' => ['nullable', 'string', 'max:160'],
            'footer_about' => ['nullable', 'string', 'max:500'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'tiktok_url' => ['nullable', 'url', 'max:255'],
            'whatsapp_url' => ['nullable', 'url', 'max:255'],
            'currency' => ['nullable', 'string', 'max:10'],
            'shipping_cost' => ['nullable', 'numeric', 'min:0', 'max:9999'],
            'free_shipping_from' => ['nullable', 'numeric', 'min:0', 'max:99999'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'favicon' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,ico,svg', 'max:1024'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $textKeys = [
            'site_name', 'site_tagline', 'site_email', 'site_phone', 'site_whatsapp', 'site_address',
            'theme_primary', 'theme_primary_dark', 'theme_secondary', 'theme_accent',
            'theme_heading_font', 'theme_body_font',
            'hero_eyebrow', 'hero_title', 'hero_subtitle', 'hero_cta_text', 'hero_cta_link',
            'announcement_text', 'footer_about',
            'instagram_url', 'facebook_url', 'tiktok_url', 'whatsapp_url',
            'currency', 'shipping_cost', 'free_shipping_from',
        ];

        foreach ($textKeys as $key) {
            if (array_key_exists($key, $validated)) {
                Setting::set($key, (string) ($validated[$key] ?? ''), 'general', 'string');
            }
        }

        $booleanKeys = [
            'announcement_active',
            'home_show_featured',
            'home_show_categories',
            'home_show_new',
        ];

        foreach ($booleanKeys as $key) {
            Setting::set($key, $request->boolean($key) ? '1' : '0', 'general', 'bool');
        }

        $files = [
            'logo' => 'logo_path',
            'favicon' => 'favicon_path',
            'hero_image' => 'hero_image',
        ];

        foreach ($files as $input => $settingKey) {
            if ($request->hasFile($input)) {
                $current = Setting::get($settingKey);
                ImageUpload::delete(is_string($current) ? $current : null);
                Setting::set($settingKey, ImageUpload::store($request->file($input), 'site'), 'appearance', 'image');
            }
        }

        return redirect()->route('admin.appearance.index')->with('success', 'Apariencia actualizada correctamente.');
    }
}
