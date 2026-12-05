<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class HomepageConfigurationSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [

            'homepage_enabled' => [
                'value' => '1',
                'type' => 'boolean',
            ],

            'homepage_meta_title' => [
                'value' =>
                    'CELEBPIKS - Celebrity News, Photos & Entertainment',
                'type' => 'text',
            ],

            'homepage_meta_description' => [
                'value' =>
                    'Latest celebrity news, gossip, photos, entertainment, fashion and technology updates.',
                'type' => 'text',
            ],

            'homepage_meta_keywords' => [
                'value' =>
                    'celebrity news, celebrity gossip, celebrity photos, entertainment, fashion, technology',
                'type' => 'text',
            ],

            'homepage_canonical_url' => [
                'value' => '',
                'type' => 'text',
            ],

            'homepage_show_trending' => [
                'value' => '1',
                'type' => 'boolean',
            ],

            'homepage_show_hero' => [
                'value' => '1',
                'type' => 'boolean',
            ],

            'homepage_show_news_gossip' => [
                'value' => '1',
                'type' => 'boolean',
            ],

            'homepage_show_banner' => [
                'value' => '1',
                'type' => 'boolean',
            ],

            'homepage_show_celebrity_gallery' => [
                'value' => '1',
                'type' => 'boolean',
            ],

            'homepage_show_lifestyle' => [
                'value' => '1',
                'type' => 'boolean',
            ],

            'homepage_show_technology' => [
                'value' => '1',
                'type' => 'boolean',
            ],

            'homepage_show_newsletter' => [
                'value' => '1',
                'type' => 'boolean',
            ],

            'homepage_show_instagram' => [
                'value' => '1',
                'type' => 'boolean',
            ],

            'homepage_default_section_posts' => [
                'value' => '5',
                'type' => 'integer',
            ],

            'homepage_default_view_all_text' => [
                'value' => 'Go to Stories',
                'type' => 'text',
            ],

            'homepage_lazy_loading' => [
                'value' => '1',
                'type' => 'boolean',
            ],

            'homepage_show_post_meta' => [
                'value' => '1',
                'type' => 'boolean',
            ],

            'homepage_show_view_all_links' => [
                'value' => '1',
                'type' => 'boolean',
            ],

            'homepage_slider_autoplay' => [
                'value' => '0',
                'type' => 'boolean',
            ],

            'homepage_slider_autoplay_speed' => [
                'value' => '3000',
                'type' => 'integer',
            ],

            'newsletter_title' => [
                'value' =>
                    'SUBSCRIBE TO OUR NEWSLETTER',
                'type' => 'text',
            ],

            'newsletter_description' => [
                'value' =>
                    'Get the latest celebrity news, gossip and entertainment updates directly in your inbox.',
                'type' => 'text',
            ],

            'newsletter_button_text' => [
                'value' => 'Subscribe',
                'type' => 'text',
            ],

            'instagram_title' => [
                'value' =>
                    'Follow Me On Instagram',
                'type' => 'text',
            ],

            'instagram_button_text' => [
                'value' => 'Follow Me',
                'type' => 'text',
            ],

            'instagram_url' => [
                'value' => '',
                'type' => 'text',
            ],
        ];

        foreach ($settings as $key => $setting) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => $setting['value'],
                    'type' => $setting['type'],
                ]
            );
        }
    }
}