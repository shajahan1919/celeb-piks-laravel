<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HomepageSectionItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'homepage_section_id',
        'post_id',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function homepageSection(): BelongsTo
    {
        return $this->belongsTo(
            HomepageSection::class
        );
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}