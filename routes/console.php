<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('seo:sitemap', function () {
    $this->info('Generated '.app(\App\Services\SitemapService::class)->generate().' URLs');
})->purpose('Regenerate public sitemap');

\Illuminate\Support\Facades\Schedule::command('seo:sitemap')->hourly()->withoutOverlapping();
