<?php
namespace App\Filament\Pages;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\File;
class RobotsManagement extends Page
{
    protected static ?string $navigationGroup='SEO';
    protected static ?string $navigationIcon='heroicon-o-document-text';
    protected static ?string $navigationLabel='Robots.txt Management';
    protected static string $view='filament.pages.robots-management';
    public string $rules='';
    public static function canAccess(): bool {return auth()->user()?->hasRole('Super Admin') ?? false;}
    public function mount(): void {$this->rules=is_file(public_path('robots.txt'))?File::get(public_path('robots.txt')):$this->defaults();}
    private function defaults(): string {return "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /search\n";}
    public function resetRules(): void {$this->rules=$this->defaults();}
    public function generate(): void {
        abort_unless(static::canAccess(),403);$this->validate(['rules'=>'required|string|max:500000']);
        if(!preg_match('/^\s*User-agent\s*:/mi',$this->rules)||preg_match('/^\s*Disallow\s*:\s*\/\s*(?:#.*)?$/mi',$this->rules)){$this->addError('rules','Include a User-agent and do not block the entire site.');return;}
        $content=trim(preg_replace('/^\s*Sitemap\s*:.*$/mi','',$this->rules))."\n\nSitemap: ".rtrim(config('app.url'),'/')."/sitemap.xml\n";
        try{File::replace(public_path('robots.txt'),$content);$this->rules=$content;Notification::make()->title('Robots.txt generated')->success()->send();}catch(\Throwable $e){report($e);Notification::make()->title('Generation failed')->danger()->send();}
    }
}
