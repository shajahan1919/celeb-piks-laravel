<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HomepageSectionResource\Pages;
use App\Models\Banner;
use App\Models\Category;
use App\Models\HomepageSection;
use App\Models\Post;
use App\Models\Subcategory;
use App\Models\Tag;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HomepageSectionResource extends Resource
{
    protected static ?string $model =
        HomepageSection::class;

    protected static ?string $navigationIcon =
        'heroicon-o-squares-2x2';

    protected static ?string $navigationLabel =
        'Homepage Sections';

    protected static ?string $navigationGroup =
        'Homepage';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([

            /*
            |--------------------------------------------------------------------------
            | BASIC INFORMATION
            |--------------------------------------------------------------------------
            */

            Forms\Components\Section::make(
                'Section Information'
            )
                ->schema([

                    Forms\Components\TextInput::make(
                        'name'
                    )
                        ->label('Internal Name')
                        ->required()
                        ->maxLength(255)
                        ->helperText(
                            'Admin name used to identify this section.'
                        ),

                    Forms\Components\Select::make(
                        'section_type'
                    )
                        ->label('Section Type')
                        ->required()
                        ->options([
                            'trending' =>
                                'Trending Topics',

                            'hero_featured' =>
                                'Hero Featured',

                            'standard_post_grid' =>
                                'Standard Post Grid',

                            'celebrity_gallery' =>
                                'Celebrity Gallery',

                            'lifestyle' =>
                                'Fashion & Lifestyle',

                            'technology' =>
                                'Technology News',

                            'banner' =>
                                'Banner',

                            'newsletter' =>
                                'Newsletter',

                            'instagram' =>
                                'Instagram',
                        ])
                        ->searchable()
                        ->live(),

                    Forms\Components\TextInput::make(
                        'title'
                    )
                        ->label('Frontend Section Title')
                        ->maxLength(255)
                        ->placeholder(
                            'Example: News & Gossip'
                        ),

                    Forms\Components\Textarea::make(
                        'description'
                    )
                        ->label('Section Description')
                        ->rows(3)
                        ->columnSpanFull(),

                ])
                ->columns(2),

            /*
            |--------------------------------------------------------------------------
            | CONTENT SOURCE
            |--------------------------------------------------------------------------
            */

            Forms\Components\Section::make(
                'Content Source'
            )
                ->schema([

                    Forms\Components\Select::make(
                        'content_source'
                    )
                        ->label('Content Source')
                        ->required()
                        ->default('latest')
                        ->options([
                            'manual' =>
                                'Manual Selection',

                            'latest' =>
                                'Latest Posts',

                            'featured' =>
                                'Featured Posts',

                            'trending' =>
                                'Trending Posts',

                            'category' =>
                                'Category',

                            'subcategory' =>
                                'Subcategory',

                            'tag' =>
                                'Tag',
                        ])
                        ->live()
                        ->required(),

                    Forms\Components\Select::make(
                        'category_id'
                    )
                        ->label('Category')
                        ->options(
                            fn () => Category::query()
                                ->where('is_active', true)
                                ->orderBy('name')
                                ->pluck(
                                    'name',
                                    'id'
                                )
                        )
                        ->searchable()
                        ->preload()
                        ->live()
                        ->visible(
                            fn (
                                Forms\Get $get
                            ) =>
                                in_array(
                                    $get('content_source'),
                                    [
                                        'category',
                                        'subcategory',
                                    ],
                                    true
                                )
                        )
                        ->required(
                            fn (
                                Forms\Get $get
                            ) =>
                                in_array(
                                    $get('content_source'),
                                    [
                                        'category',
                                        'subcategory',
                                    ],
                                    true
                                )
                        ),

                    Forms\Components\Select::make(
                        'subcategory_id'
                    )
                        ->label('Subcategory')
                        ->options(
                            function (
                                Forms\Get $get
                            ) {

                                $categoryId =
                                    $get('category_id');

                                if (! $categoryId) {
                                    return [];
                                }

                                return Subcategory::query()
                                    ->where(
                                        'category_id',
                                        $categoryId
                                    )
                                    ->where(
                                        'is_active',
                                        true
                                    )
                                    ->orderBy('name')
                                    ->pluck(
                                        'name',
                                        'id'
                                    );
                            }
                        )
                        ->searchable()
                        ->preload()
                        ->visible(
                            fn (
                                Forms\Get $get
                            ) =>
                                $get('content_source')
                                === 'subcategory'
                        )
                        ->required(
                            fn (
                                Forms\Get $get
                            ) =>
                                $get('content_source')
                                === 'subcategory'
                        ),

                    Forms\Components\Select::make(
                        'tag_id'
                    )
                        ->label('Tag')
                        ->options(
                            fn () =>
                                Tag::query()
                                    ->orderBy('name')
                                    ->pluck(
                                        'name',
                                        'id'
                                    )
                        )
                        ->searchable()
                        ->preload()
                        ->visible(
                            fn (
                                Forms\Get $get
                            ) =>
                                $get('content_source')
                                === 'tag'
                        )
                        ->required(
                            fn (
                                Forms\Get $get
                            ) =>
                                $get('content_source')
                                === 'tag'
                        ),

                    Forms\Components\TextInput::make(
                        'number_of_posts'
                    )
                        ->label('Number of Posts')
                        ->numeric()
                        ->minValue(1)
                        ->maxValue(50)
                        ->default(5)
                        ->required(),

                ])
                ->columns(2),

            /*
            |--------------------------------------------------------------------------
            | MANUAL POSTS
            |--------------------------------------------------------------------------
            */

            Forms\Components\Section::make(
                'Manual Post Selection'
            )
                ->description(
                    'Select posts and drag them into the exact order required on the homepage.'
                )
                ->schema([

                    Forms\Components\Repeater::make(
                        'manual_posts'
                    )
                        ->label('Homepage Posts')
                        ->schema([

                            Forms\Components\Select::make(
                                'post_id'
                            )
                                ->label('Post')
                                ->options(
                                    fn () =>
                                        Post::query()
                                            ->where(
                                                'is_active',
                                                true
                                            )
                                            ->orderByDesc(
                                                'published_at'
                                            )
                                            ->pluck(
                                                'title',
                                                'id'
                                            )
                                )
                                ->searchable()
                                ->preload()
                                ->required(),

                            Forms\Components\TextInput::make(
                                'sort_order'
                            )
                                ->label('Order')
                                ->numeric()
                                ->default(0)
                                ->required(),

                        ])
                        ->columns(2)
                        ->reorderable()
                        ->collapsible()
                        ->cloneable(false)
                        ->itemLabel(
                            function (
                                array $state
                            ) {

                                if (
                                    empty(
                                        $state['post_id']
                                    )
                                ) {
                                    return 'Select Post';
                                }

                                return Post::find(
                                    $state['post_id']
                                )?->title
                                    ?? 'Select Post';
                            }
                        )
                        ->visible(
                            fn (
                                Forms\Get $get
                            ) =>
                                $get('content_source')
                                === 'manual'
                        )
                        ->columnSpanFull(),

                ]),

            /*
            |--------------------------------------------------------------------------
            | DISPLAY SETTINGS
            |--------------------------------------------------------------------------
            */

            Forms\Components\Section::make(
                'Display Settings'
            )
                ->schema([

                    Forms\Components\Select::make(
                        'background_style'
                    )
                        ->label('Background Style')
                        ->options([
                            'scandal' =>
                                'Scandal Green',

                            'mimosa' =>
                                'Mimosa Yellow',

                            'selago' =>
                                'Selago Purple',

                            'old-lace' =>
                                'Old Lace',

                            'perano' =>
                                'Perano Purple',

                            'light' =>
                                'Light',

                            'dark' =>
                                'Dark',
                        ])
                        ->default('light'),

                    Forms\Components\Toggle::make(
                        'configuration.show_meta'
                    )
                        ->label('Show Post Metadata')
                        ->default(true),

                    Forms\Components\Toggle::make(
                        'configuration.show_description'
                    )
                        ->label('Show Post Description')
                        ->default(true),

                    Forms\Components\Toggle::make(
                        'configuration.show_view_all'
                    )
                        ->label('Show View All Link')
                        ->default(true),

                    Forms\Components\Toggle::make(
                        'configuration.autoplay'
                    )
                        ->label('Slider Autoplay')
                        ->default(false),

                    Forms\Components\TextInput::make(
                        'configuration.slides_to_show'
                    )
                        ->label('Slides To Show')
                        ->numeric()
                        ->minValue(1)
                        ->maxValue(6)
                        ->default(4),

                    Forms\Components\TextInput::make(
                        'configuration.slides_to_scroll'
                    )
                        ->label('Slides To Scroll')
                        ->numeric()
                        ->minValue(1)
                        ->maxValue(6)
                        ->default(1),

                    Forms\Components\TextInput::make(
                        'configuration.autoplay_speed'
                    )
                        ->label('Autoplay Speed')
                        ->numeric()
                        ->minValue(1000)
                        ->maxValue(15000)
                        ->default(3000)
                        ->suffix('ms'),

                    Forms\Components\TextInput::make(
                        'configuration.link_text'
                    )
                        ->label('View All Text')
                        ->default('Go to Stories'),

                    Forms\Components\TextInput::make(
                        'configuration.link_url'
                    )
                        ->label('View All URL')
                        ->url(),

                ])
                ->columns(2),

            /*
            |--------------------------------------------------------------------------
            | HERO SETTINGS
            |--------------------------------------------------------------------------
            */

            Forms\Components\Section::make(
                'Hero Settings'
            )
                ->schema([

                    Forms\Components\Select::make(
                        'configuration.hero_layout'
                    )
                        ->label('Hero Layout')
                        ->options([
                            'featured_split' =>
                                'Large Featured + Side Featured',

                            'single_featured' =>
                                'Single Featured',

                            'slider' =>
                                'Hero Slider',
                        ])
                        ->default('featured_split'),

                    Forms\Components\TextInput::make(
                        'configuration.hero_posts'
                    )
                        ->label('Hero Posts')
                        ->numeric()
                        ->minValue(1)
                        ->maxValue(10)
                        ->default(4),

                    Forms\Components\Toggle::make(
                        'configuration.hero_show_category'
                    )
                        ->label('Show Category')
                        ->default(true),

                    Forms\Components\Toggle::make(
                        'configuration.hero_show_meta'
                    )
                        ->label('Show Metadata')
                        ->default(true),

                ])
                ->columns(2)
                ->visible(
                    fn (
                        Forms\Get $get
                    ) =>
                        $get('section_type')
                        === 'hero_featured'
                ),

            /*
            |--------------------------------------------------------------------------
            | TRENDING SETTINGS
            |--------------------------------------------------------------------------
            */

            Forms\Components\Section::make(
                'Trending Settings'
            )
                ->schema([

                    Forms\Components\TextInput::make(
                        'configuration.trending_title'
                    )
                        ->label('Trending Title')
                        ->default('Trending Topic'),

                    Forms\Components\Toggle::make(
                        'configuration.trending_arrows'
                    )
                        ->label('Show Navigation Arrows')
                        ->default(true),

                    Forms\Components\Toggle::make(
                        'configuration.trending_autoplay'
                    )
                        ->label('Autoplay')
                        ->default(true),

                ])
                ->columns(2)
                ->visible(
                    fn (
                        Forms\Get $get
                    ) =>
                        $get('section_type')
                        === 'trending'
                ),

            /*
            |--------------------------------------------------------------------------
            | BANNER SETTINGS
            |--------------------------------------------------------------------------
            */

            Forms\Components\Section::make(
                'Banner Settings'
            )
                ->schema([

                    Forms\Components\Select::make(
                        'configuration.banner_id'
                    )
                        ->label('Banner')
                        ->options(
                            fn () =>
                                Banner::query()
                                    ->where(
                                        'is_active',
                                        true
                                    )
                                    ->orderBy(
                                        'sort_order'
                                    )
                                    ->pluck(
                                        'title',
                                        'id'
                                    )
                        )
                        ->searchable()
                        ->preload()
                        ->required(),

                    Forms\Components\Toggle::make(
                        'configuration.banner_full_width'
                    )
                        ->label('Full Width')
                        ->default(true),

                ])
                ->columns(2)
                ->visible(
                    fn (
                        Forms\Get $get
                    ) =>
                        $get('section_type')
                        === 'banner'
                ),

            /*
            |--------------------------------------------------------------------------
            | NEWSLETTER SETTINGS
            |--------------------------------------------------------------------------
            */

            Forms\Components\Section::make(
                'Newsletter Settings'
            )
                ->schema([

                    Forms\Components\TextInput::make(
                        'configuration.newsletter_title'
                    )
                        ->label('Title')
                        ->default(
                            'SUBSCRIBE TO OUR NEWSLETTER'
                        ),

                    Forms\Components\Textarea::make(
                        'configuration.newsletter_description'
                    )
                        ->label('Description')
                        ->rows(3)
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make(
                        'configuration.newsletter_button'
                    )
                        ->label('Button Text')
                        ->default('Subscribe'),

                ])
                ->columns(2)
                ->visible(
                    fn (
                        Forms\Get $get
                    ) =>
                        $get('section_type')
                        === 'newsletter'
                ),

            /*
            |--------------------------------------------------------------------------
            | INSTAGRAM SETTINGS
            |--------------------------------------------------------------------------
            */

            Forms\Components\Section::make(
                'Instagram Settings'
            )
                ->schema([

                    Forms\Components\TextInput::make(
                        'configuration.instagram_title'
                    )
                        ->label('Title')
                        ->default(
                            'Follow Me On Instagram'
                        ),

                    Forms\Components\TextInput::make(
                        'configuration.instagram_url'
                    )
                        ->label('Instagram URL')
                        ->url(),

                    Forms\Components\TextInput::make(
                        'configuration.instagram_button'
                    )
                        ->label('Button Text')
                        ->default('Follow Me'),

                    Forms\Components\TextInput::make(
                        'configuration.instagram_items'
                    )
                        ->label('Number of Images')
                        ->numeric()
                        ->minValue(1)
                        ->maxValue(12)
                        ->default(4),

                ])
                ->columns(2)
                ->visible(
                    fn (
                        Forms\Get $get
                    ) =>
                        $get('section_type')
                        === 'instagram'
                ),

            /*
            |--------------------------------------------------------------------------
            | ORDER / STATUS
            |--------------------------------------------------------------------------
            */

            Forms\Components\Section::make(
                'Homepage Position & Status'
            )
                ->schema([

                    Forms\Components\TextInput::make(
                        'sort_order'
                    )
                        ->label('Display Order')
                        ->numeric()
                        ->required()
                        ->default(0)
                        ->helperText(
                            'Lower number appears earlier on the homepage.'
                        ),

                    Forms\Components\Toggle::make(
                        'is_active'
                    )
                        ->label('Active')
                        ->default(true)
                        ->helperText(
                            'Inactive sections will not be rendered.'
                        ),

                ])
                ->columns(2),

        ]);
    }

    public static function table(
        Table $table
    ): Table {
        return $table

            ->reorderable('sort_order')

            ->defaultSort(
                'sort_order',
                'asc'
            )

            ->columns([

                Tables\Columns\TextColumn::make(
                    'sort_order'
                )
                    ->label('#')
                    ->sortable(),

                Tables\Columns\TextColumn::make(
                    'name'
                )
                    ->label('Section')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make(
                    'section_type'
                )
                    ->label('Type')
                    ->badge(),

                Tables\Columns\TextColumn::make(
                    'content_source'
                )
                    ->label('Source')
                    ->badge(),

                Tables\Columns\TextColumn::make(
                    'title'
                )
                    ->label('Frontend Title')
                    ->limit(35),

                Tables\Columns\TextColumn::make(
                    'number_of_posts'
                )
                    ->label('Posts')
                    ->numeric(),

                Tables\Columns\IconColumn::make(
                    'is_active'
                )
                    ->label('Active')
                    ->boolean(),

                Tables\Columns\TextColumn::make(
                    'updated_at'
                )
                    ->label('Updated')
                    ->dateTime(
                        'd M Y, h:i A'
                    )
                    ->sortable(),

            ])

            ->filters([

                Tables\Filters\SelectFilter::make(
                    'section_type'
                )
                    ->options([
                        'trending' =>
                            'Trending Topics',

                        'hero_featured' =>
                            'Hero Featured',

                        'standard_post_grid' =>
                            'Standard Post Grid',

                        'celebrity_gallery' =>
                            'Celebrity Gallery',

                        'lifestyle' =>
                            'Fashion & Lifestyle',

                        'technology' =>
                            'Technology',

                        'banner' =>
                            'Banner',

                        'newsletter' =>
                            'Newsletter',

                        'instagram' =>
                            'Instagram',
                    ]),

                Tables\Filters\SelectFilter::make(
                    'content_source'
                )
                    ->options([
                        'manual' =>
                            'Manual',

                        'latest' =>
                            'Latest',

                        'featured' =>
                            'Featured',

                        'trending' =>
                            'Trending',

                        'category' =>
                            'Category',

                        'subcategory' =>
                            'Subcategory',

                        'tag' =>
                            'Tag',
                    ]),

                Tables\Filters\TernaryFilter::make(
                    'is_active'
                )
                    ->label('Active'),

            ])

            ->actions([

                Tables\Actions\EditAction::make(),

                Tables\Actions\DeleteAction::make(),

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

            'index' =>
                Pages\ListHomepageSections::route('/'),

            'create' =>
                Pages\CreateHomepageSection::route(
                    '/create'
                ),

            'edit' =>
                Pages\EditHomepageSection::route(
                    '/{record}/edit'
                ),

        ];
    }

    public static function syncManualPosts(
        HomepageSection $record,
        array $items
    ): void {
        $record->items()->delete();

        foreach (
            array_values($items)
            as $index => $item
        ) {
            if (
                empty(
                    $item['post_id']
                )
            ) {
                continue;
            }

            $record->items()->create([
                'post_id' =>
                    $item['post_id'],

                'sort_order' =>
                    $item['sort_order']
                    ?? $index,
            ]);
        }
    }
}