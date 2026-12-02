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
            if ($request->has($key)) {
                Setting::set($key, (string) $request->input($key), 'general', 'string');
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
                ImageUpload::delete($request->input($settingKey.'_current'));
                Setting::set($settingKey, ImageUpload::store($request->file($input), 'site'), 'appearance', 'image');
            }
        }

        return redirect()->route('admin.appearance.index')->with('success', 'Apariencia actualizada correctamente.');
    }
}
