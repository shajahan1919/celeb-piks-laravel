<?php
namespace App\Filament\Widgets;
use App\Models\NewsletterSubscriber;
use Filament\Widgets\ChartWidget;
class SubscriberChart extends ChartWidget
{
    protected static ?string $heading='New newsletter subscriptions by month';
    protected static ?int $sort=5;
    protected function getType(): string {return 'line';}
    protected function getData(): array {$labels=[];$data=[];for($i=5;$i>=0;$i--){$m=now()->startOfMonth()->subMonths($i);$labels[]=$m->format('M Y');$data[]=NewsletterSubscriber::whereBetween('subscribed_at',[$m,$m->copy()->endOfMonth()])->count();}return ['labels'=>$labels,'datasets'=>[['label'=>'Subscriptions','data'=>$data,'borderColor'=>'#16a34a']]];}
}
