<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Models\Author;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Posts';

    protected static ?string $navigationGroup = 'Content';

    protected static ?int $navigationSort = 7;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Post Information')
                    ->schema([
                        Forms\Components\Select::make('category_id')
                            ->label('Category')
                            ->options(
                                fn () => Category::query()
                                    ->orderBy('name')
                                    ->pluck('name', 'id')
                            )
                            ->searchable()
                            ->preload()
                            ->required(),

                        Forms\Components\Select::make('subcategory_id')
                            ->label('Subcategory')
                            ->options(function (Forms\Get $get) {
                                $categoryId = $get('category_id');

                                if (! $categoryId) {
                                    return [];
                                }

                                return \App\Models\Subcategory::query()
                                    ->where('category_id', $categoryId)
                                    ->orderBy('name')
                                    ->pluck('name', 'id');
                            })
                            ->searchable()
                            ->preload()
                            ->live()
                            ->nullable(),

                        Forms\Components\Select::make('author_id')
                            ->label('Author')
                            ->options(
                                fn () => Author::query()
                                    ->where('is_active', true)
                                    ->orderBy('name')
                                    ->pluck('name', 'id')
                            )
                            ->searchable()
                            ->preload()
                            ->nullable(),

                        Forms\Components\Select::make('post_type')
                            ->label('Post Type')
                            ->options([
                                'article' => 'Article',
                                'gallery' => 'Gallery',
                                'video' => 'Video',
                                'news' => 'News',
                                'external' => 'External',
                            ])
                            ->required()
                            ->default('article'),

                        Forms\Components\TextInput::make('title')
                            ->label('Title')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(
                                fn (
                                    Forms\Set $set,
                                    ?string $state
                                ) => $set(
                                    'slug',
                                    Str::slug($state ?? '')
                                )
                            )
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(
                                table: 'posts',
                                column: 'slug',
                                ignoreRecord: true
                            ),

                        Forms\Components\Textarea::make('excerpt')
                            ->label('Excerpt')
                            ->rows(4)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Featured Image')
                    ->schema([
                        Forms\Components\FileUpload::make('featured_image')
                            ->label('Featured Image')
                            ->image()
                            ->imageEditor()
                            ->disk('r2')
                            ->directory('posts/featured')
                            ->maxSize(10240)
                            ->required()
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('featured_image_alt')
                            ->label('Featured Image Alt Text')
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Content')
                    ->schema([
                        Forms\Components\RichEditor::make('content')
                            ->label('Post Content')
                            ->toolbarButtons([
                                'blockquote',
                                'bold',
                                'bulletList',
                                'codeBlock',
                                'h2',
                                'h3',
                                'italic',
                                'link',
                                'orderedList',
                                'redo',
                                'strike',
                                'underline',
                                'undo',
                            ])
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Ordered Article Content')
                    ->description('Optional. When blocks are present, they replace the legacy body, slider and quote on the public page. Copy existing content into blocks before enabling this.')
                    ->schema([
                        Forms\Components\Builder::make('content_blocks')->blocks([
                            Forms\Components\Builder\Block::make('text')->schema([
                                Forms\Components\RichEditor::make('html')->required(),
                            ]),
                            Forms\Components\Builder\Block::make('heading')->schema([
                                Forms\Components\Select::make('level')->options(['h2'=>'H2','h3'=>'H3','h4'=>'H4'])->default('h3')->required(),
                                Forms\Components\TextInput::make('text')->required(),
                            ]),
                            Forms\Components\Builder\Block::make('images')->schema([
                                Forms\Components\Select::make('layout')->options(['single'=>'Full width','pair'=>'Two columns','slider'=>'Slider','gallery'=>'Gallery'])->default('single')->required(),
                                Forms\Components\Repeater::make('items')->schema([
                                    Forms\Components\FileUpload::make('image')->disk('r2')->directory('posts/blocks')->image()->required()->maxSize(10240),
                                    Forms\Components\TextInput::make('alt_text')->maxLength(255),
                                    Forms\Components\TextInput::make('caption')->maxLength(255),
                                ])->minItems(1)->required(),
                            ]),
                            Forms\Components\Builder\Block::make('quote')->schema([
                                Forms\Components\Textarea::make('text')->required(),
                                Forms\Components\TextInput::make('author'),
                            ]),
                        ])->columnSpanFull()->collapsible(),
                    ])->collapsible(),

                Forms\Components\Section::make('Quote / Highlight')
                    ->schema([
                        Forms\Components\Textarea::make('quote_text')
                            ->label('Quote Text')
                            ->rows(4)
                            ->maxLength(1000)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('quote_author')
                            ->label('Quote Author')
                            ->maxLength(255),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Forms\Components\Section::make('Article Slider')
                    ->schema([
                        Forms\Components\Repeater::make('images')
                            ->relationship('images')
                            ->label('Slider Images')
                            ->schema([
                                Forms\Components\FileUpload::make('image')
                                    ->label('Image')
                                    ->image()
                                    ->imageEditor()
                                    ->disk('r2')
                                    ->directory('posts/sliders')
                                    ->required()
                                    ->maxSize(10240)
                                    ->columnSpanFull(),

                                Forms\Components\Select::make('image_type')
                                    ->label('Image Type')
                                    ->options([
                                        'slider' => 'Slider',
                                        'content' => 'Content Image',
                                        'gallery' => 'Gallery',
                                    ])
                                    ->default('slider')
                                    ->required(),

                                Forms\Components\TextInput::make('alt_text')
                                    ->label('Alt Text')
                                    ->maxLength(255),

                                Forms\Components\TextInput::make('caption')
                                    ->label('Caption')
                                    ->maxLength(255),

                                Forms\Components\TextInput::make('sort_order')
                                    ->label('Sort Order')
                                    ->numeric()
                                    ->integer()
                                    ->default(0),

                                Forms\Components\Toggle::make('is_active')
                                    ->label('Active')
                                    ->default(true),
                            ])
                            ->columns(2)
                            ->reorderable()
                            ->orderColumn('sort_order')
                            ->collapsible()
                            ->cloneable()
                            ->itemLabel(
                                fn (array $state): ?string =>
                                    $state['caption'] ?? 'Slider Image'
                            )
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),

                Forms\Components\Section::make('Tags')
                    ->schema([
                        Forms\Components\Select::make('tags')
                            ->label('Tags')
                            ->multiple()
                            ->relationship('tags', 'name')
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                Forms\Components\TextInput::make('name')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(
                                        fn (
                                            Forms\Set $set,
                                            ?string $state
                                        ) => $set(
                                            'slug',
                                            Str::slug($state ?? '')
                                        )
                                    ),

                                Forms\Components\TextInput::make('slug')
                                    ->required()
                                    ->maxLength(255)
                                    ->default(
                                        fn (
                                            Forms\Get $get
                                        ) => Str::slug(
                                            $get('name') ?? ''
                                        )
                                    ),
                            ]),
                    ]),

                Forms\Components\Section::make('Publishing')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'draft' => 'Draft',
                                'scheduled' => 'Scheduled',
                                'published' => 'Published',
                                'archived' => 'Archived',
                            ])
                            ->required()
                            ->default('draft')
                            ->live(),

                        Forms\Components\DateTimePicker::make('published_at')
                            ->label('Published At')
                            ->seconds(false)
                            ->nullable(),

                        Forms\Components\Toggle::make('is_featured')
                            ->label('Featured')
                            ->default(false),

                        Forms\Components\Toggle::make('is_trending')
                            ->label('Trending')
                            ->default(false),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),

                        Forms\Components\TextInput::make('reading_time')
                            ->label('Reading Time')
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->default(1)
                            ->suffix(' min'),
                    ])
                    ->columns(3),

                Forms\Components\Section::make('SEO')
                    ->schema([
                        Forms\Components\TextInput::make('seo_title')
                            ->label('SEO Title')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('seo_keywords')
                            ->label('SEO Keywords')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('canonical_url')
                            ->label('Canonical URL')
                            ->url()
                            ->maxLength(255),

                        Forms\Components\Textarea::make('seo_description')
                            ->label('SEO Description')
                            ->rows(4)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Forms\Components\Section::make('Open Graph')
                    ->schema([
                        Forms\Components\TextInput::make('og_title')
                            ->label('OG Title')
                            ->maxLength(255),

                        Forms\Components\Textarea::make('og_description')
                            ->label('OG Description')
                            ->rows(3),

                        Forms\Components\FileUpload::make('og_image')
                            ->label('OG Image')
                            ->image()
                            ->disk('r2')
                            ->directory('posts/og')
                            ->maxSize(10240),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Forms\Components\Section::make('Twitter Card')
                    ->schema([
                        Forms\Components\TextInput::make('twitter_title')
                            ->label('Twitter Title')
                            ->maxLength(255),

                        Forms\Components\Textarea::make('twitter_description')
                            ->label('Twitter Description')
                            ->rows(3),

                        Forms\Components\FileUpload::make('twitter_image')
                            ->label('Twitter Image')
                            ->image()
                            ->disk('r2')
                            ->directory('posts/twitter')
                            ->maxSize(10240),
                    ])
                    ->columns(2)
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('featured_image')
                    ->label('Image')
                    ->disk('r2')
                    ->square()
                    ->size(55),

                Tables\Columns\TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->sortable()
                    ->limit(50)
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('category.name')
                    ->label('Category')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('author.name')
                    ->label('Author')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('post_type')
                    ->label('Type')
                    ->badge()
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_featured')
                    ->label('Featured')
                    ->boolean(),

                Tables\Columns\IconColumn::make('is_trending')
                    ->label('Trending')
                    ->boolean(),

                Tables\Columns\TextColumn::make('view_count')
                    ->label('Views')
                    ->numeric()
                    ->sortable(),

                Tables\Columns\TextColumn::make('published_at')
                    ->label('Published')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(
                        isToggledHiddenByDefault: true
                    ),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('category_id')
                    ->label('Category')
                    ->options(
                        fn () => Category::query()
                            ->orderBy('name')
                            ->pluck('name', 'id')
                    )
                    ->searchable(),

                Tables\Filters\SelectFilter::make('author_id')
                    ->label('Author')
                    ->options(
                        fn () => Author::query()
                            ->orderBy('name')
                            ->pluck('name', 'id')
                    )
                    ->searchable(),

                Tables\Filters\SelectFilter::make('post_type')
                    ->label('Post Type')
                    ->options([
                        'article' => 'Article',
                        'gallery' => 'Gallery',
                        'video' => 'Video',
                        'news' => 'News',
                        'external' => 'External',
                    ]),

                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draft',
                        'scheduled' => 'Scheduled',
                        'published' => 'Published',
                        'archived' => 'Archived',
                    ]),

                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('Featured'),

                Tables\Filters\TernaryFilter::make('is_trending')
                    ->label('Trending'),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}