<?php

namespace App\View;

use App\Models\Profile;
use App\Models\SocialLink;
use App\Support\Settings;
use Illuminate\View\View;

/** Data bersama seluruh halaman publik (layout, navbar, footer, meta). */
class SiteComposer
{
    public function compose(View $view): void
    {
        $data = $view->getData();
        $settings = Settings::all();
        $ogImage = Settings::media('og_image_id');
        $title = $settings['meta_title'] ?: $settings['site_title'];

        $view->with([
            'settings' => $settings,
            'profile' => $data['profile'] ?? Profile::current(),
            'socialLinks' => SocialLink::active()->ordered()->get(),
            'logo' => Settings::media('logo_id'),
            'favicon' => Settings::media('favicon_id'),
            'lanyardTexture' => Settings::media('lanyard_texture_id'),
            'cardTexture' => Settings::media('card_texture_id'),
            'seo' => array_merge([
                'title' => $title,
                'description' => $settings['site_description'],
                'image' => $ogImage?->url(),
                'type' => 'website',
            ], array_filter($data['seo'] ?? [])),
        ]);
    }
}
