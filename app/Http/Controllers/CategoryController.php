<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display posts for a category.
     *
     * Supports:
     * - Category pages
     * - Subcategory filtering
     * - Tag filtering
     * - Search filtering
     * - Pagination
     */
    public function resolve(Request $request, string $category, string $slug)
    {
        $parent = Category::where('slug', $category)->where('is_active', true)->firstOrFail();
        if ($parent->subcategories()->where('slug', $slug)->where('is_active', true)->exists()) {
            return $this->show($request, $category, $slug);
        }
        return app(PostController::class)->show($category, $slug);
    }

    public function tag(Request $request, string $tag)
    {
        $tagModel = Tag::where('slug', $tag)->firstOrFail();
        $posts = Post::with(['category','subcategory','author','images','tags'])
            ->whereHas('category', fn($q) => $q->where('is_active', true))
            ->whereHas('tags', fn($q) => $q->where('tags.id', $tagModel->id))
            ->where('status','published')->where('is_active',true)
            ->where('published_at','<=',now())->latest('published_at')->paginate(12)->withQueryString();
        return view('news.index', ['category'=>null,'posts'=>$posts,'archiveTitle'=>$tagModel->name,'categories'=>Category::where('is_active',true)->get(),'tags'=>Tag::all()]);
    }

    public function show(Request $request, string $category, ?string $subcategory = null)
    {
        /*
         * Find the requested category.
         *
         * Categories have an is_active column, so this filter
         * is valid for the categories table.
         */
        $categoryModel = Category::query()
            ->where('slug', $category)
            ->where('is_active', true)
            ->with([
                'subcategories' => function ($query) {
                    $query
                        ->where('is_active', true)
                        ->orderBy('menu_order')
                        ->orderBy('name');
                },
            ])
            ->firstOrFail();


        if ($request->filled('tag')) {
            $tag = Tag::where('slug', $request->input('tag'))->firstOrFail();
            return redirect()->route('tags.show', ['tag'=>$tag->slug], 301);
        }
        if ($request->filled('subcategory') && !$subcategory) {
            $sub = $categoryModel->subcategories()->where('slug',$request->input('subcategory'))->where('is_active',true)->firstOrFail();
            return redirect()->route('posts.show', array_merge($request->except('subcategory'), ['category'=>$category,'slug'=>$sub->slug]), 301);
        }
        $sub = $subcategory ? $categoryModel->subcategories()->where('slug',$subcategory)->where('is_active',true)->firstOrFail() : null;
        /*
         * Start building the post query.
         */
        $postsQuery = Post::query()
            ->with([
                'category',
                'subcategory',
                'author',
                'images',
                'tags',
            ])
            ->where('category_id', $categoryModel->id)
            ->where('status', 'published')
            ->where('is_active', true)
            ->where(function ($query) {
                $query
                    ->whereNotNull('published_at')
                    ->where('published_at', '<=', now());
            });


        if ($sub) $postsQuery->where('subcategory_id', $sub->id);
        /*
         * Subcategory filter.
         *
         * Example:
         *
         * /celebrities?subcategory=bollywood
         */
        if ($request->filled('subcategory')) {

            $subcategorySlug = trim(
                (string) $request->input('subcategory')
            );

            if ($subcategorySlug !== '') {

                $postsQuery->whereHas('subcategory', function ($query) use ($subcategorySlug) {
                    $query
                        ->where('slug', $subcategorySlug)
                        ->where('is_active', true);
                });

            }
        }


        /*
         * Tag filter.
         *
         * IMPORTANT:
         * The tags table does not have an is_active column.
         *
         * Therefore, do NOT add:
         *
         * ->where('is_active', true)
         *
         * to the tag query.
         */
        if ($request->filled('tag')) {

            $tagSlug = trim(
                (string) $request->input('tag')
            );

            if ($tagSlug !== '') {

                $postsQuery->whereHas('tags', function ($query) use ($tagSlug) {
                    $query->where('slug', $tagSlug);
                });

            }
        }


        /*
         * Search filter.
         *
         * This allows URLs such as:
         *
         * /celebrities?q=actor
         */
        if ($request->filled('q')) {

            $search = trim(
                (string) $request->input('q')
            );

            if ($search !== '') {

                $postsQuery->where(function ($query) use ($search) {

                    $query
                        ->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");

                });
            }
        }


        /*
         * Latest published posts first.
         */
        $posts = $postsQuery
            ->orderByDesc('published_at')
            ->paginate(12)
            ->withQueryString();


        /*
         * Sidebar categories.
         *
         * Categories have is_active, so this condition is valid.
         */
        $categories = Category::query()
            ->where('is_active', true)
            ->withCount([
                'posts' => function ($query) {
                    $query
                        ->where('status', 'published')
                        ->where('is_active', true)
                        ->where(function ($query) {
                            $query
                                ->whereNotNull('published_at')
                                ->where('published_at', '<=', now());
                        });
                },
            ])
            ->orderBy('menu_order')
            ->orderBy('name')
            ->get();


        /*
         * Sidebar tags.
         *
         * IMPORTANT:
         * Do not use is_active here because the tags table
         * does not contain that column.
         */
        $tags = Tag::query()
            ->orderBy('name')
            ->get();


        /*
         * Return the same archive view used by:
         *
         * - Category pages
         * - News & Gossip pages
         * - Search results
         */
        return view('news.index', [
            'category' => $categoryModel,
            'archiveTitle' => $sub?->name ?? $categoryModel->name,
            'seoTitle' => $sub ? $sub->seo_title : $categoryModel->seo_title,
            'posts' => $posts,
            'categories' => $categories,
            'tags' => $tags,
        ]);
    }
}