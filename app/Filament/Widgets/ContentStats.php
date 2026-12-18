<?php
namespace App\Filament\Widgets;
use App\Models\{Post,Category,Subcategory,Author,Tag,NewsletterSubscriber};
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
class ContentStats extends StatsOverviewWidget
{
    protected static ?int $sort=1;
    protected function getStats(): array {
        $published=\App\Services\SitemapService::posts();
        return [Stat::make('Total posts',Post::count()),Stat::make('Published posts',(clone $published)->count()),Stat::make('Draft posts',Post::where('status','draft')->count()),Stat::make('Scheduled posts',Post::where('status','scheduled')->count()),Stat::make('Archived posts',Post::where('status','archived')->count()),Stat::make('Post views (all time)',Post::sum('view_count')),Stat::make('Categories',Category::count()),Stat::make('Subcategories',Subcategory::count()),Stat::make('Authors',Author::count()),Stat::make('Tags',Tag::count()),Stat::make('Subscribers',NewsletterSubscriber::where('is_subscribed',true)->count()),Stat::make('Published posts missing SEO title',(clone $published)->where(fn($q)=>$q->whereNull('seo_title')->orWhereRaw("TRIM(seo_title) = ''"))->count()),Stat::make('Published posts missing SEO description',(clone $published)->where(fn($q)=>$q->whereNull('seo_description')->orWhereRaw("TRIM(seo_description) = ''"))->count()),Stat::make('Sitemap URLs',count(app(\App\Services\SitemapService::class)->rows()))];
    }
}
