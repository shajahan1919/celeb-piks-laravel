<?php
namespace App\Filament\Widgets;
use App\Models\Post;
use Filament\Widgets\ChartWidget;
class PostStatusChart extends ChartWidget
{
    protected static ?string $heading='Post publishing status';
    protected static ?int $sort=2;
    protected function getType(): string {return 'doughnut';}
    protected function getData(): array {$counts=Post::query()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total','status');return ['labels'=>$counts->keys()->all(),'datasets'=>[['data'=>$counts->values()->all(),'backgroundColor'=>['#16a34a','#d97706','#64748b','#2563eb']]]];}
}
