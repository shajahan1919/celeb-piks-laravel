<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HomepageSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'section_type',
        'title',
        'description',
        'content_source',
        'category_id',
        'subcategory_id',
        'tag_id',
        'number_of_posts',
        'sort_order',
        'is_active',
        'background_style',
        'configuration',
    ];

    protected $casts = [
        'number_of_posts' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
        'configuration' => 'array',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function tag(): BelongsTo
    {
        return $this->belongsTo(Tag::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(
            HomepageSectionItem::class
        )->orderBy('sort_order');
    }

    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(
            Post::class,
            'homepage_section_items'
        )->withPivot('sort_order')
         ->orderBy('homepage_section_items.sort_order');
    }
}