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
    public function show(Request $request, string $category)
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
                    ->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });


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
                                ->whereNull('published_at')
                                ->orWhere('published_at', '<=', now());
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
            'posts' => $posts,
            'categories' => $categories,
            'tags' => $tags,
        ]);
    }
}