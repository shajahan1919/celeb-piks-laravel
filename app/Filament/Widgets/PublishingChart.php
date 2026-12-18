<?php
namespace App\Filament\Widgets;
use App\Models\Post;
use Filament\Widgets\ChartWidget;
class PublishingChart extends ChartWidget
{
    protected static ?string $heading='Monthly published posts';
    protected static ?int $sort=3;
    public ?string $filter='6';
    protected function getFilters(): ?array {return ['3'=>'Last 3 months','6'=>'Last 6 months','12'=>'Last 12 months'];}
    protected function getType(): string {return 'bar';}
    protected function getData(): array {$labels=[];$data=[];for($i=(int)$this->filter-1;$i>=0;$i--){$m=now()->startOfMonth()->subMonths($i);$labels[]=$m->format('M Y');$data[]=Post::where('status','published')->whereBetween('published_at',[$m,$m->copy()->endOfMonth()])->where('published_at','<=',now())->count();}return ['labels'=>$labels,'datasets'=>[['label'=>'Posts','data'=>$data,'backgroundColor'=>'#d97706']]];}
}
