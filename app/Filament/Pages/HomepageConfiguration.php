<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class HomepageConfiguration extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon =
        'heroicon-o-home';

    protected static ?string $navigationLabel =
        'Homepage Configuration';

    protected static ?string $navigationGroup =
        'Homepage';

    protected static ?int $navigationSort = 1;

    protected static string $view =
        'filament.pages.homepage-configuration';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'sidebar_banner_id' => $this->setting('sidebar_banner_id'),
            'instagram_images' => $this->setting('instagram_images', []),
            'homepage_enabled' => $this->setting(
                'homepage_enabled',
                true
            ),

            'homepage_meta_title' => $this->setting(
                'homepage_meta_title',
                'CELEBPIKS - Celebrity News, Photos & Entertainment'
            ),

            'homepage_meta_description' => $this->setting(
                'homepage_meta_description',
                'Latest celebrity news, gossip, photos, entertainment, fashion and technology updates.'
            ),

            'homepage_meta_keywords' => $this->setting(
                'homepage_meta_keywords',
                'celebrity news, celebrity gossip, celebrity photos, entertainment, fashion, technology'
            ),

            'homepage_canonical_url' => $this->setting(
                'homepage_canonical_url'
            ),

            'show_trending' => $this->setting(
                'homepage_show_trending',
                true
            ),

            'show_hero' => $this->setting(
                'homepage_show_hero',
                true
            ),

            'show_news_gossip' => $this->setting(
                'homepage_show_news_gossip',
                true
            ),

            'show_banner' => $this->setting(
                'homepage_show_banner',
                true
            ),

            'show_celebrity_gallery' => $this->setting(
                'homepage_show_celebrity_gallery',
                true
            ),

            'show_lifestyle' => $this->setting(
                'homepage_show_lifestyle',
                true
            ),

            'show_technology' => $this->setting(
                'homepage_show_technology',
                true
            ),

            'show_newsletter' => $this->setting(
                'homepage_show_newsletter',
                true
            ),

            'show_instagram' => $this->setting(
                'homepage_show_instagram',
                true
            ),

            'newsletter_title' => $this->setting(
                'newsletter_title',
                'SUBSCRIBE TO OUR NEWSLETTER'
            ),

            'newsletter_description' => $this->setting(
                'newsletter_description',
                'Get the latest celebrity news, gossip and entertainment updates directly in your inbox.'
            ),

            'newsletter_button_text' => $this->setting(
                'newsletter_button_text',
                'Subscribe'
            ),

            'instagram_title' => $this->setting(
                'instagram_title',
                'Follow Me On Instagram'
            ),

            'instagram_button_text' => $this->setting(
                'instagram_button_text',
                'Follow Me'
            ),


            'default_section_posts' => $this->setting(
                'homepage_default_section_posts',
                5
            ),

            'default_view_all_text' => $this->setting(
                'homepage_default_view_all_text',
                'Go to Stories'
            ),

            'lazy_loading' => $this->setting(
                'homepage_lazy_loading',
                true
            ),

            'show_post_meta' => $this->setting(
                'homepage_show_post_meta',
                true
            ),

            'show_view_all_links' => $this->setting(
                'homepage_show_view_all_links',
                true
            ),

            'enable_slider_autoplay' => $this->setting(
                'homepage_slider_autoplay',
                false
            ),

            'slider_autoplay_speed' => $this->setting(
                'homepage_slider_autoplay_speed',
                3000
            ),
        ]);
    }

    protected function setting(
        string $key,
        mixed $default = null
    ): mixed {
        return SiteSetting::getValue($key, $default);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('sidebar_banner_id')->label('Article sidebar advertisement')->options(fn () => \App\Models\Banner::query()->orderBy('title')->pluck('title','id'))->searchable(),

                Forms\Components\Section::make(
                    'Homepage Status'
                )
                    ->description(
                        'Control whether the public homepage is enabled.'
                    )
                    ->schema([

                        Forms\Components\Toggle::make(
                            'homepage_enabled'
                        )
                            ->label('Enable Homepage')
                            ->helperText(
                                'Disable this only if you want to temporarily take the homepage offline.'
                            )
                            ->default(true)
                            ->live(),

                    ]),

                Forms\Components\Section::make(
                    'Homepage SEO'
                )
                    ->description(
                        'SEO information used by the homepage.'
                    )
                    ->schema([

                        Forms\Components\TextInput::make(
                            'homepage_meta_title'
                        )
                            ->label('Meta Title')
                            ->maxLength(255)
                            ->helperText(
                                'Recommended: around 50-60 characters.'
                            ),

                        Forms\Components\TextInput::make(
                            'homepage_canonical_url'
                        )
                            ->label('Canonical URL')
                            ->url()
                            ->maxLength(500),

                        Forms\Components\Textarea::make(
                            'homepage_meta_description'
                        )
                            ->label('Meta Description')
                            ->rows(3)
                            ->maxLength(500)
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make(
                            'homepage_meta_keywords'
                        )
                            ->label('Meta Keywords')
                            ->rows(2)
                            ->columnSpanFull(),

                    ])
                    ->columns(2),

                Forms\Components\Section::make(
                    'Homepage Sections Visibility'
                )
                    ->description(
                        'These switches provide a global visibility control. Individual section settings are managed from Homepage Sections.'
                    )
                    ->schema([

                        Forms\Components\Toggle::make(
                            'show_trending'
                        )
                            ->label('Trending Topics')
                            ->default(true),

                        Forms\Components\Toggle::make(
                            'show_hero'
                        )
                            ->label('Hero Featured')
                            ->default(true),

                        Forms\Components\Toggle::make(
                            'show_news_gossip'
                        )
                            ->label('News & Gossip')
                            ->default(true),

                        Forms\Components\Toggle::make(
                            'show_banner'
                        )
                            ->label('Homepage Banner')
                            ->default(true),

                        Forms\Components\Toggle::make(
                            'show_celebrity_gallery'
                        )
                            ->label('Celebrity Gallery')
                            ->default(true),

                        Forms\Components\Toggle::make(
                            'show_lifestyle'
                        )
                            ->label('Fashion & Lifestyle')
                            ->default(true),

                        Forms\Components\Toggle::make(
                            'show_technology'
                        )
                            ->label('Technology News')
                            ->default(true),

                        Forms\Components\Toggle::make(
                            'show_newsletter'
                        )
                            ->label('Newsletter')
                            ->default(true),

                        Forms\Components\Toggle::make(
                            'show_instagram'
                        )
                            ->label('Instagram')
                            ->default(true),

                    ])
                    ->columns(3),

                Forms\Components\Section::make(
                    'Default Homepage Behaviour'
                )
                    ->description(
                        'Default values used when creating new homepage sections.'
                    )
                    ->schema([

                        Forms\Components\TextInput::make(
                            'default_section_posts'
                        )
                            ->label('Default Posts Per Section')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(50)
                            ->default(5),

                        Forms\Components\TextInput::make(
                            'default_view_all_text'
                        )
                            ->label('Default View All Text')
                            ->default('Go to Stories'),

                        Forms\Components\Toggle::make(
                            'show_post_meta'
                        )
                            ->label('Show Post Metadata')
                            ->default(true),

                        Forms\Components\Toggle::make(
                            'show_view_all_links'
                        )
                            ->label('Show View All Links')
                            ->default(true),

                        Forms\Components\Toggle::make(
                            'lazy_loading'
                        )
                            ->label('Enable Lazy Loading')
                            ->default(true),

                    ])
                    ->columns(2),

                Forms\Components\Section::make(
                    'Slider Settings'
                )
                    ->description(
                        'Default behaviour for homepage sliders.'
                    )
                    ->schema([

                        Forms\Components\Toggle::make(
                            'enable_slider_autoplay'
                        )
                            ->label('Enable Autoplay')
                            ->default(false),

                        Forms\Components\TextInput::make(
                            'slider_autoplay_speed'
                        )
                            ->label('Autoplay Speed')
                            ->numeric()
                            ->minValue(1000)
                            ->maxValue(15000)
                            ->suffix('ms')
                            ->default(3000),

                    ])
                    ->columns(2),

                Forms\Components\Section::make(
                    'Newsletter'
                )
                    ->description(
                        'Homepage newsletter block configuration.'
                    )
                    ->schema([

                        Forms\Components\TextInput::make(
                            'newsletter_title'
                        )
                            ->label('Title')
                            ->default(
                                'SUBSCRIBE TO OUR NEWSLETTER'
                            ),

                        Forms\Components\TextInput::make(
                            'newsletter_button_text'
                        )
                            ->label('Button Text')
                            ->default('Subscribe'),

                        Forms\Components\Textarea::make(
                            'newsletter_description'
                        )
                            ->label('Description')
                            ->rows(3)
                            ->columnSpanFull(),

                    ])
                    ->columns(2),

                Forms\Components\Section::make(
                    'Instagram'
                )
                    ->description(
                        'Homepage Instagram footer block.'
                    )
                    ->schema([

                        Forms\Components\TextInput::make(
                            'instagram_title'
                        )
                            ->label('Title')
                            ->default(
                                'Follow Me On Instagram'
                            ),

                        Forms\Components\TextInput::make(
                            'instagram_button_text'
                        )
                            ->label('Button Text')
                            ->default('Follow Me'),

                        Forms\Components\Placeholder::make('instagram_profile')
                            ->label('Follow Me profile URL')
                            ->content(fn () => config('social.instagram') ?: 'Set SOCIAL_INSTAGRAM_URL in .env'),

                        Forms\Components\Repeater::make('instagram_images')
                            ->label('Instagram posts')
                            ->schema([
                                Forms\Components\FileUpload::make('image')
                                    ->disk('r2')->directory('instagram')->image()->required(),
                                Forms\Components\TextInput::make('url')
                                    ->label('Instagram post URL')->url()->required()->maxLength(500)
                                    ->helperText('Paste the link to the individual Instagram post or reel.'),
                                Forms\Components\TextInput::make('alt')->label('Image description')->maxLength(255),
                            ])
                            ->reorderable()->maxItems(4)->addActionLabel('Add Instagram post')
                            ->columnSpanFull(),

                    ])
                    ->columns(2),

            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $booleanKeys = [
            'homepage_enabled',
            'show_trending',
            'show_hero',
            'show_news_gossip',
            'show_banner',
            'show_celebrity_gallery',
            'show_lifestyle',
            'show_technology',
            'show_newsletter',
            'show_instagram',
            'lazy_loading',
            'show_post_meta',
            'show_view_all_links',
            'enable_slider_autoplay',
        ];

        foreach ($data as $key => $value) {

            $settingKey = match ($key) {

                'homepage_enabled' =>
                    'homepage_enabled',

                'show_trending' =>
                    'homepage_show_trending',

                'show_hero' =>
                    'homepage_show_hero',

                'show_news_gossip' =>
                    'homepage_show_news_gossip',

                'show_banner' =>
                    'homepage_show_banner',

                'show_celebrity_gallery' =>
                    'homepage_show_celebrity_gallery',

                'show_lifestyle' =>
                    'homepage_show_lifestyle',

                'show_technology' =>
                    'homepage_show_technology',

                'show_newsletter' =>
                    'homepage_show_newsletter',

                'show_instagram' =>
                    'homepage_show_instagram',

                'default_section_posts' =>
                    'homepage_default_section_posts',

                'default_view_all_text' =>
                    'homepage_default_view_all_text',

                'lazy_loading' =>
                    'homepage_lazy_loading',

                'show_post_meta' =>
                    'homepage_show_post_meta',

                'show_view_all_links' =>
                    'homepage_show_view_all_links',

                'enable_slider_autoplay' =>
                    'homepage_slider_autoplay',

                'slider_autoplay_speed' =>
                    'homepage_slider_autoplay_speed',

                default => $key,
            };

            $integerKeys = [
                'default_section_posts',
                'slider_autoplay_speed',
            ];

            if ($key === 'instagram_images') {
                $type = 'json';
            } elseif (in_array($key, $booleanKeys, true)) {
                $type = 'boolean';
            } elseif (in_array($key, $integerKeys, true)) {
                $type = 'integer';
            } else {
                $type = 'text';
            }

            SiteSetting::setValue(
                $settingKey,
                $value,
                $type
            );
        }

        cache()->forget('site_settings');

        Notification::make()
            ->title('Homepage configuration saved')
            ->body(
                'Your homepage settings have been updated successfully.'
            )
            ->success()
            ->send();
    }
}