<?php
namespace App\Filament\Pages;
use App\Services\SitemapService;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Livewire\WithPagination;
class SitemapManagement extends Page
{
    use WithPagination;
    protected static ?string $navigationGroup='SEO';
    protected static ?string $navigationIcon='heroicon-o-globe-alt';
    protected static string $view='filament.pages.sitemap-management';
    public string $search='';
    public static function canAccess(): bool {return auth()->user()?->hasRole('Super Admin') ?? false;}
    public function updatedSearch(): void {$this->resetPage();}
    public function generate(): void {abort_unless(static::canAccess(),403);try{$n=app(SitemapService::class)->generate();$this->resetPage();Notification::make()->title("Generated {$n} URLs")->success()->send();}catch(\Throwable $e){report($e);Notification::make()->title('Generation failed; check server logs')->danger()->send();}}
    protected function getViewData(): array {$all=app(SitemapService::class)->rows();$filtered=array_values(array_filter($all,fn($r)=>str_contains(strtolower($r['url']),strtolower($this->search))));$page=$this->getPage();return ['total'=>count($all),'rows'=>new \Illuminate\Pagination\LengthAwarePaginator(array_slice($filtered,($page-1)*25,25),count($filtered),25,$page,['path'=>request()->url()]),'modified'=>is_file(public_path('sitemap.xml'))?date('Y-m-d H:i:s',filemtime(public_path('sitemap.xml'))):'Not generated'];}
}
