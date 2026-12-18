<?php
namespace App\Filament\Widgets;
use App\Models\Category;
use Filament\Widgets\ChartWidget;
class CategoryViewsChart extends ChartWidget
{
    protected static ?string $heading='Category post views (all time)';
    protected static ?int $sort=4;
    protected function getType(): string {return 'bar';}
    protected function getData(): array {$rows=Category::withSum('posts','view_count')->orderByDesc('posts_sum_view_count')->limit(15)->get();return ['labels'=>$rows->pluck('name')->all(),'datasets'=>[['label'=>'Views','data'=>$rows->map(fn($r)=>(int)$r->posts_sum_view_count)->all(),'backgroundColor'=>'#2563eb']]];}
}
