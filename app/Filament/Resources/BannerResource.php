<?php
namespace App\Filament\Resources;
use App\Models\Banner;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
class BannerResource extends Resource {
    protected static ?string $model = Banner::class;
    protected static ?string $navigationGroup = 'Homepage';
    public static function form(Form $form): Form { return $form->schema([
        Forms\Components\TextInput::make('title')->required()->maxLength(255),
        Forms\Components\FileUpload::make('image')->disk('r2')->directory('banners')->image()->required()->maxSize(10240),
        Forms\Components\TextInput::make('url')->url()->maxLength(255),
        Forms\Components\Select::make('target')->options(['_self'=>'Same tab','_blank'=>'New tab'])->default('_self')->required(),
        Forms\Components\TextInput::make('alt_text')->maxLength(255),
        Forms\Components\DateTimePicker::make('start_date'),
        Forms\Components\DateTimePicker::make('end_date')->afterOrEqual('start_date'),
        Forms\Components\TextInput::make('sort_order')->numeric()->integer()->minValue(0)->default(0),
        Forms\Components\Toggle::make('is_active')->default(true),
    ]); }
    public static function table(Table $table): Table { return $table->columns([Tables\Columns\TextColumn::make('title')->searchable(),Tables\Columns\IconColumn::make('is_active')->boolean()])->actions([Tables\Actions\EditAction::make(),Tables\Actions\DeleteAction::make()]); }
    public static function getPages(): array { return ['index'=>BannerResource\Pages\ManageBanners::route('/')]; }
}
