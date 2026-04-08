<?php

namespace App\Models;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Blog extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'status',
        'published_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'published_at' => 'datetime',
        'views_count' => 'integer',
    ];

    /**
     * Get the category that owns the blog.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the user that owns the blog.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Accessors

    /**
     * គណនាពេលវេលាអាន (នាទី)
     */
    public function getReadingTimeAttribute(): int
    {
        $wordCount = str_word_count(strip_tags($this->content));
        $minutes = ceil($wordCount / 200);
        return max(1, $minutes);
    }

    /**
     * ទទួលបាន excerpt សម្រាប់បង្ហាញ
     * ប្រើ excerpt field ឬ auto-generate ពី content
     */
    public function getExcerptDisplayAttribute(): string
    {
        if ($this->excerpt) {
            return $this->excerpt;
        }

        // Auto-generate excerpt ពី content (150 words)
        return Str::words(strip_tags($this->content), 30, '...');
    }

    /**
     * Format published date សម្រាប់បង្ហាញ
     */
    public function getPublishedDateAttribute(): string
    {
        return $this->published_at?->format('M d, Y') ?? '';
    }

    /**
     * Human readable published date
     */
    public function getPublishedDateHumanAttribute(): string
    {
        return $this->published_at?->diffForHumans() ?? '';
    }

    // ✨ Scopes

    /**
     * Scope តែអត្ថបទដែលបានបោះផ្សាយ
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    /**
     * Scope សម្រាប់ recent posts
     */
    public function scopeLatestPublished($query)
    {
        return $query->published()->latest('published_at');
    }

    // Relationship៖ Users ដែល Favorite Blog នេះ
    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'blog_user')
            ->withTimestamps();
    }

    // Accessor៖ Favorites Count
    public function getFavoritesCountAttribute(): int
    {
        return $this->favoritedBy()->count();
    }
}
