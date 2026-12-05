<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'subcategory_id',
        'author_id',
        'created_by',
        'updated_by',
        'title',
        'slug',
        'excerpt',
        'content',
        'content_blocks',
        'quote_text',
        'quote_author',
        'featured_image',
        'featured_image_alt',
        'post_type',
        'status',
        'published_at',
        'is_featured',
        'is_trending',
        'is_active',
        'reading_time',
        'view_count',
        'seo_title',
        'seo_description',
        'seo_keywords',
        'canonical_url',
        'og_title',
        'og_description',
        'og_image',
        'twitter_title',
        'twitter_description',
        'twitter_image',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'content_blocks' => 'array',
        'is_featured' => 'boolean',
        'is_trending' => 'boolean',
        'is_active' => 'boolean',
        'reading_time' => 'integer',
        'view_count' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function images(): HasMany
    {
        return $this->hasMany(PostImage::class)
            ->orderBy('sort_order');
    }

     public function tags(): BelongsToMany
    {
        return $this->belongsToMany(
            Tag::class,
            'post_tag'
        )->withTimestamps();
    }

    public function getUrlAttribute(): string
    {
        if ($this->subcategory) return route('posts.nested', ['category'=>$this->category->slug,'subcategory'=>$this->subcategory->slug,'slug'=>$this->slug]);
        return route('posts.show', [
            'category' => $this->category->slug,
            'slug' => $this->slug,
        ]);
    }

    public function homepageSectionItems(): HasMany
    {
        return $this->hasMany(HomepageSectionItem::class);
    }
}