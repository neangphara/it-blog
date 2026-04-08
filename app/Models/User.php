<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Blog;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    // ពិនិត្យថាជា Admin
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // ពិនិត្យថាជា User ធម្មតា
    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    // Relationship៖ Blogs ដែល User បង្កើត
    public function blogs()
    {
        return $this->hasMany(Blog::class);
    }

    // Relationship៖ Blogs ដែល User Favorite
    public function favoriteBlogs()
    {
        return $this->belongsToMany(Blog::class, 'blog_user')
            ->withTimestamps()
            ->orderBy('blog_user.created_at', 'desc');
    }

    // ពិនិត្យថា Blog មួយត្រូវបាន Favorite ឬនៅ
    public function hasFavorited(Blog $blog): bool
    {
        return $this->favoriteBlogs()->where('blog_id', $blog->id)->exists();
    }

    // Favorite Blog
    public function favoriteBlog(Blog $blog): void
    {
        if (!$this->hasFavorited($blog)) {
            $this->favoriteBlogs()->attach($blog->id);
        }
    }

    // Unfavorite Blog
    public function unfavoriteBlog(Blog $blog): void
    {
        $this->favoriteBlogs()->detach($blog->id);
    }

    // Toggle Favorite (ប្រើក្នុង Livewire)
    public function toggleFavorite(Blog $blog): bool
    {
        if ($this->hasFavorited($blog)) {
            $this->unfavoriteBlog($blog);
            return false; // Unfavorited
        } else {
            $this->favoriteBlog($blog);
            return true; // Favorited
        }
    }
}
