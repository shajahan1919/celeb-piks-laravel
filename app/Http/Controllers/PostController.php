<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{
    public function nested(string $category, string $subcategory, string $slug)
    {
        return $this->show($category, $slug, $subcategory);
    }

    public function show(string $category, string $slug, ?string $subcategory = null)
    {
        $post = Post::query()
            ->with([
                'category',
                'subcategory',
                'author',
                'images',
                'tags',
            ])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->where('is_active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->whereHas('category', function ($query) use ($category) {
                $query->where('slug', $category)->where('is_active', true);
            })
            ->firstOrFail();

        if ($subcategory !== null) {
            abort_unless($post->subcategory && $post->subcategory->is_active && $post->subcategory->slug === $subcategory && $post->subcategory->category_id === $post->category_id, 404);
        } elseif ($post->subcategory_id) {
            abort_unless($post->subcategory && $post->subcategory->is_active && $post->subcategory->category_id === $post->category_id, 404);
            return redirect()->to($post->url, 301);
        }

        DB::table('posts')
            ->where('id', $post->id)
            ->increment('view_count');

        $post->view_count++;

        $recentPosts = Post::query()
            ->with([
                'category',
                'subcategory',
                'author',
                'images',
            ])
            ->where('id', '!=', $post->id)
            ->where('status', 'published')
            ->where('is_active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->limit(4)
            ->get();

        $relatedPosts = Post::query()
            ->with([
                'category',
                'subcategory',
                'author',
                'images',
            ])
            ->where('id', '!=', $post->id)
            ->where('category_id', $post->category_id)
            ->where('status', 'published')
            ->where('is_active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->limit(6)
            ->get();

        $previousPost = Post::query()
            ->where('category_id', $post->category_id)
            ->where('status', 'published')
            ->where('is_active', true)
            ->where('published_at', '<', $post->published_at)
            ->latest('published_at')
            ->first();

        $nextPost = Post::query()
            ->where('category_id', $post->category_id)
            ->where('status', 'published')
            ->where('is_active', true)
            ->where('published_at', '>', $post->published_at)
            ->where('published_at', '<=', now())
            ->oldest('published_at')
            ->first();

        return view('posts.show', compact(
            'post',
            'relatedPosts',
            'previousPost',
            'nextPost',
            'recentPosts'
        ));
    }
}