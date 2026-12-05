<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->get('q', ''));

        $posts = Post::query()
            ->with([
                'category',
                'subcategory',
                'author',
                'images',
                'tags',
            ])
            ->where('status', 'published')
            ->where('is_active', true)
            ->where(function ($query) {
                $query
                    ->whereNotNull('published_at')
                    ->where('published_at', '<=', now());
            });

        if ($search !== '') {
            $posts->where(function ($query) use ($search) {
                $query
                    ->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $posts = $posts
            ->orderByDesc('published_at')
            ->paginate(12)
            ->withQueryString();

        return view('news.index', [
            'category' => null,
            'posts' => $posts,

            'categories' => Category::query()
                ->where('is_active', true)
                ->withCount([
                    'posts' => function ($query) {
                        $query
                            ->where('status', 'published')
                            ->where('is_active', true);
                    }
                ])
                ->orderBy('menu_order')
                ->orderBy('name')
                ->get(),

            'tags' => Tag::query()
                ->orderBy('name')
                ->get(),

            'searchQuery' => $search,
        ]);
    }
}