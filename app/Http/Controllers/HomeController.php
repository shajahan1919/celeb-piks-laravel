<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\HomepageSection;
use App\Models\Post;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        $navigationCategories = $this->getNavigationCategories();
        $settings = \App\Models\SiteSetting::class;
        abort_unless($settings::getValue('homepage_enabled', true), 503);
        $flags = ['trending'=>'trending','trending_topics'=>'trending','hero_featured'=>'hero','standard_post_grid'=>'news_gossip','banner'=>'banner','celebrity_gallery'=>'celebrity_gallery','lifestyle'=>'lifestyle','lifestyle_grid'=>'lifestyle','technology'=>'technology','tech_multi_column'=>'technology','newsletter'=>'newsletter','instagram'=>'instagram'];

        $sections = HomepageSection::query()
            ->where('is_active', true)
            ->with([
                'category',
                'subcategory',
                'tag',
                'items.post.category',
                'items.post.subcategory',
                'items.post.author',
                'items.post.images',
                'items.post.tags',
            ])
            ->orderBy('sort_order')
            ->get();

        $sections = $sections->filter(fn ($section) => !isset($flags[strtolower($section->section_type)]) || $settings::getValue('homepage_show_'.$flags[strtolower($section->section_type)], true))->values();
        foreach ($sections as $section) {
            $section->resolved_posts = $this->resolvePosts($section);
        }

        return view('home', [
            'navigationCategories' => $navigationCategories,
            'sections' => $sections,
            'homepageHasSections' => HomepageSection::query()->exists(),
        ]);
    }

    /**
     * Get categories for the website header menu.
     */
    private function getNavigationCategories()
    {
        return Cache::remember(
            'frontend.navigation.categories',
            now()->addMinutes(30),
            function () {
                return Category::query()
                    ->where('is_active', true)
                    ->with([
                        'subcategories' => function ($query) {
                            $query
                                ->where('is_active', true)
                                ->orderBy('menu_order')
                                ->orderBy('name');
                        }
                    ])
                    ->orderBy('menu_order')
                    ->orderBy('name')
                    ->get();
            }
        );
    }

    /**
     * Resolve posts for a homepage section.
     */
    private function resolvePosts(HomepageSection $section)
    {
        $limit = max(1, (int) $section->number_of_posts);

        if ($section->content_source === 'manual') {
            return $section->items
                ->pluck('post')
                ->filter()
                ->filter(function ($post) {
                    return $post->status === 'published'
                        && $post->is_active
                        && $post->published_at
                        && $post->published_at->isPast();
                })
                ->take($limit)
                ->values();
        }

        $query = Post::query()
            ->with([
                'category',
                'subcategory',
                'author',
                'images',
                'tags',
            ])
            ->where('status', 'published')
            ->where('is_active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());

        switch ($section->content_source) {

            case 'featured':

                $query->where('is_featured', true);

                break;

            case 'trending':

                $query->where('is_trending', true);

                break;

            case 'category':

                if (!$section->category_id) return collect();
                if ($section->category_id) {
                    $query->where(
                        'category_id',
                        $section->category_id
                    );
                }

                break;

            case 'subcategory':

                if (!$section->subcategory_id) return collect();
                if ($section->subcategory_id) {
                    $query->where(
                        'subcategory_id',
                        $section->subcategory_id
                    );
                }

                break;

            case 'tag':

                if (!$section->tag_id) return collect();
                if ($section->tag_id) {
                    $query->whereHas(
                        'tags',
                        function ($tagQuery) use ($section) {
                            $tagQuery->where(
                                'tags.id',
                                $section->tag_id
                            );
                        }
                    );
                }

                break;

            case 'latest':
            default:

                break;
        }

        return $query
            ->latest('published_at')
            ->limit($limit)
            ->get();
    }
}