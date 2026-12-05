<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;

class NewsGossipController extends Controller
{
    public function index(Request $request)
    {
        $category = Category::query()
            ->where('is_active', true)
            ->where(function ($query) {
                $query->where('slug', 'news-and-gossip')
                    ->orWhere('slug', 'news-gossip')
                    ->orWhere('name', 'News & Gossip');
            })
            ->first();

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

        if ($category) {
            $query->where('category_id', $category->id);
        } else {
            $query->whereHas('category', function ($query) {
                $query->where('name', 'News & Gossip');
            });
        }

        if ($request->filled('tag')) {
            $query->whereHas('tags', function ($tagQuery) use ($request) {
                $tagQuery->where('slug', $request->string('tag'));
            });
        }

        if ($request->filled('q')) {
            $search = trim($request->string('q'));

            $query->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $posts = $query
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::query()
            ->where('is_active', true)
            ->withCount([
                'posts' => fn ($query) =>
                    $query->where('status', 'published')
                        ->where('is_active', true)
            ])
            ->orderBy('menu_order')
            ->get();

        $tags = Tag::query()
            ->orderBy('name')
            ->limit(20)
            ->get();

        return view('news.index', compact(
            'posts',
            'category',
            'categories',
            'tags'
        ));
    }
}