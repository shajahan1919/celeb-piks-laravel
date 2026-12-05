<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MediaResource\Pages;
use App\Models\Media;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MediaResource extends Resource
{
    protected static ?string $model = Media::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?string $navigationLabel = 'Media Library';

    protected static ?string $navigationGroup = 'Content';

    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Upload Media')
                    ->schema([
                        Forms\Components\FileUpload::make('path')
                            ->label('File')
                            ->image()
                            ->imageEditor()
                            ->disk('r2')
                            ->directory('media')
                            ->maxSize(10240)
                            ->required()
                            ->live()
                            ->afterStateUpdated(
                                function (
                                    Forms\Set $set,
                                    $state
                                ): void {
                                    if (! $state) {
                                        return;
                                    }

                                    $file = is_array($state)
                                        ? reset($state)
                                        : $state;

                                    if (! is_object($file)) {
                                        return;
                                    }

                                    $set(
                                        'file_name',
                                        $file->getClientOriginalName()
                                    );

                                    $set(
                                        'name',
                                        pathinfo(
                                            $file->getClientOriginalName(),
                                            PATHINFO_FILENAME
                                        )
                                    );

                                    $set(
                                        'mime_type',
                                        $file->getMimeType()
                                    );

                                    $set(
                                        'size',
                                        $file->getSize()
                                    );

                                    if (
                                        str_starts_with(
                                            (string) $file->getMimeType(),
                                            'image/'
                                        )
                                    ) {
                                        $dimensions = @getimagesize(
                                            $file->getRealPath()
                                        );

                                        if ($dimensions) {
                                            $set('width', $dimensions[0]);
                                            $set('height', $dimensions[1]);
                                        }
                                    }

                                    $set('disk', 'r2');
                                }
                            )
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('name')
                            ->label('Media Name')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('folder')
                            ->label('Folder')
                            ->default('media')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('alt_text')
                            ->label('Alt Text')
                            ->maxLength(255),

                        Forms\Components\Textarea::make('caption')
                            ->label('Caption')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('File Information')
                    ->schema([
                        Forms\Components\TextInput::make('file_name')
                            ->label('File Name')
                            ->disabled()
                            ->dehydrated(),

                        Forms\Components\TextInput::make('mime_type')
                            ->label('MIME Type')
                            ->disabled()
                            ->dehydrated(),

                        Forms\Components\TextInput::make('size')
                            ->label('Size (Bytes)')
                            ->numeric()
                            ->disabled()
                            ->dehydrated(),

                        Forms\Components\TextInput::make('width')
                            ->label('Width')
                            ->numeric()
                            ->disabled()
                            ->dehydrated(),

                        Forms\Components\TextInput::make('height')
                            ->label('Height')
                            ->numeric()
                            ->disabled()
                            ->dehydrated(),

                        Forms\Components\TextInput::make('disk')
                            ->label('Storage Disk')
                            ->default('r2')
                            ->disabled()
                            ->dehydrated(),
                    ])
                    ->columns(3)
                    ->collapsed(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('path')
                    ->label('Preview')
                    ->disk('r2')
                    ->square()
                    ->size(60),

                Tables\Columns\TextColumn::make('name')
                    ->label('Name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('file_name')
                    ->label('File')
                    ->searchable()
                    ->copyable()
                    ->limit(35),

                Tables\Columns\TextColumn::make('mime_type')
                    ->label('Type')
                    ->badge()
                    ->searchable(),

                Tables\Columns\TextColumn::make('size')
                    ->label('Size')
                    ->formatStateUsing(
                        fn ($state) => self::formatFileSize($state)
                    )
                    ->sortable(),

                Tables\Columns\TextColumn::make('width')
                    ->label('Width')
                    ->suffix(' px')
                    ->sortable(),

                Tables\Columns\TextColumn::make('height')
                    ->label('Height')
                    ->suffix(' px')
                    ->sortable(),

                Tables\Columns\TextColumn::make('folder')
                    ->label('Folder')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('uploader.name')
                    ->label('Uploaded By')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Uploaded')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('mime_type')
                    ->label('File Type')
                    ->options([
                        'image/jpeg' => 'JPEG',
                        'image/png' => 'PNG',
                        'image/webp' => 'WebP',
                        'image/gif' => 'GIF',
                    ]),

                Tables\Filters\SelectFilter::make('folder')
                    ->label('Folder')
                    ->options(
                        fn () => Media::query()
                            ->whereNotNull('folder')
                            ->distinct()
                            ->orderBy('folder')
                            ->pluck('folder', 'folder')
                    ),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),

                Tables\Actions\Action::make('open')
                    ->label('Open')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(
                        fn (Media $record) => Storage::disk(
                            $record->disk ?: 'r2'
                        )->url($record->path)
                    )
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMedia::route('/'),
            'create' => Pages\CreateMedia::route('/create'),
            'edit' => Pages\EditMedia::route('/{record}/edit'),
        ];
    }

    protected static function formatFileSize(?int $bytes): string
    {
        if (! $bytes) {
            return '0 B';
        }

        $units = ['B', 'KB', 'MB', 'GB'];

        $index = 0;

        while ($bytes >= 1024 && $index < count($units) - 1) {
            $bytes /= 1024;
            $index++;
        }

        return round($bytes, 2) . ' ' . $units[$index];
    }
}