# ជំពូកទី១៣ – ការគ្រប់គ្រងតួនាទីអ្នកប្រើប្រាស់ និងមុខងារ Favorite

នៅក្នុងជំពូកនេះ យើងនឹងរៀនអំពីការបង្កើតប្រព័ន្ធតួនាទី (Role-based System) ដែលអនុញ្ញាតឱ្យមានអ្នកប្រើប្រាស់ពីរប្រភេទ៖

1. **Admin** – អាចគ្រប់គ្រងអត្ថបទ (បង្កើត កែសម្រួល លុប)
2. **Normal User** – អាចមើល អានអត្ថបទ និងរក្សាទុកអត្ថបទចូលចិត្ត (Favorites)

យើងក៏នឹងរៀនអំពី Authorization, Middleware, Policies និង Many-to-Many Relationship សម្រាប់ការរក្សាទុក Favorites ផងដែរ។

---

## 📚 គំនិតមូលដ្ឋាន

### 1️⃣ Authorization vs Authentication

**Authentication (ការផ្ទៀងផ្ទាត់អត្តសញ្ញាណ)**
- ការបញ្ជាក់ថាអ្នកប្រើប្រាស់ជានរណា
- ឧទាហរណ៍៖ ការ Login ជោគជ័យ

**Authorization (ការផ្តល់សិទ្ធិ)**
- ការបញ្ជាក់ថាអ្នកប្រើប្រាស់អាចធ្វើអ្វីបាន
- ឧទាហរណ៍៖ តើអ្នកប្រើប្រាស់នេះអាចលុបអត្ថបទបានទេ?

```php
// Authentication
if (Auth::check()) {
    // អ្នកប្រើប្រាស់បាន Login ហើយ
}

// Authorization
if (Auth::user()->isAdmin()) {
    // អ្នកប្រើប្រាស់នេះជា Admin
}
```

### 2️⃣ Laravel Roles & Permissions

**Roles (តួនាទី)**
- ក្រុមនៃសិទ្ធិដែលប្រើសម្រាប់អ្នកប្រើប្រាស់
- ឧទាហរណ៍៖ Admin, User, Editor, Moderator

**Simple Role System**
- សាមញ្ញបំផុត៖ column `role` នៅក្នុង `users` table
- ល្អសម្រាប់ប្រព័ន្ធតូច មានតួនាទីពីរបីប៉ុណ្ណោះ

**Advanced Role System**
- ប្រើ package ដូចជា Spatie Laravel Permission
- ល្អសម្រាប់ប្រព័ន្ធធំ មានតួនាទីច្រើន និងសិទ្ធិស្មុគស្មាញ

### 3️⃣ Middleware for Authorization

Middleware ត្រូវបានប្រើដើម្បីពិនិត្យតួនាទីមុនពេលចូលទៅកាន់ routes៖

```php
// Middleware ពិនិត្យថាជា Admin
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/blogs/manage', ...);
    Route::get('/blogs/create', ...);
});

// ឬប្រើ can middleware
Route::middleware('can:manage-blogs')->group(function () {
    // ...
});
```

### 4️⃣ Laravel Policies

Policies គឺជា class ដែលរៀបចំ authorization logic សម្រាប់ model មួយ៖

```php
// BlogPolicy.php
public function update(User $user, Blog $blog): bool
{
    // Admin អាចកែសម្រួលបានទាំងអស់
    if ($user->isAdmin()) {
        return true;
    }

    // User ធម្មតាអាចកែសម្រួលតែអត្ថបទរបស់ខ្លួន
    return $user->id === $blog->user_id;
}
```

### 5️⃣ Many-to-Many Relationship (Favorites)

ទំនាក់ទំនងពហុ-ទៅ-ពហុ សម្រាប់ការរក្សាទុក Favorites៖

```
users          blog_user (pivot)       blogs
  id     <--->   user_id               id
  name            blog_id     <--->    title
  role            created_at            content
```

- User ម្នាក់អាចមាន Favorites ច្រើន
- Blog មួយអាចត្រូវបាន Favorite ដោយ Users ច្រើន

```php
// User Model
public function favoriteBlogs()
{
    return $this->belongsToMany(Blog::class, 'blog_user')
        ->withTimestamps();
}

// Blog Model
public function favoritedBy()
{
    return $this->belongsToMany(User::class, 'blog_user')
        ->withTimestamps();
}
```

---

## 🛠️ ការអនុវត្តជាជំហាន

### ជំហានទី១៖ បន្ថែម Role Column ទៅក្នុង Users Table

បង្កើត Migration សម្រាប់បន្ថែម column `role`៖

```bash
php artisan make:migration add_role_to_users_table
```

**database/migrations/xxxx_xx_xx_add_role_to_users_table.php**

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->after('email');
            // តម្លៃដែលអនុញ្ញាត៖ 'admin', 'user'
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
```

រត់ Migration៖

```bash
php artisan migrate
```

### ជំហានទី២៖ បន្ថែម Methods សម្រាប់ Role ទៅក្នុង User Model

**app/Models/User.php**

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // បន្ថែម
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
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
```

### ជំហានទី៣៖ បង្កើត Admin Middleware

បង្កើត Middleware សម្រាប់ពិនិត្យថាជា Admin៖

```bash
php artisan make:middleware EnsureUserIsAdmin
```

**app/Http/Middleware/EnsureUserIsAdmin.php**

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // ពិនិត្យថាបាន Login ហើយ និងជា Admin
        if (!$request->user() || !$request->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
```

ចុះឈ្មោះ Middleware នៅក្នុង **bootstrap/app.php**៖

```php
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\EnsureUserIsAdmin;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // ចុះឈ្មោះ middleware alias
        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
```

### ជំហានទី៤៖ ការពារ Admin Routes

កែសម្រួល **routes/web.php** ដើម្បីការពារ routes សម្រាប់តែ Admin៖

```php
<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

// Public routes
Route::view('/', 'welcome')->name('home');
Volt::route('/blogs', 'pages.blogs')->name('blogs');
Volt::route('/blogs/{blog:slug}', 'pages.blog-show')->name('blog.show');

// Routes សម្រាប់អ្នកប្រើប្រាស់ដែល Login (Admin និង User)
Route::middleware('auth')->group(function () {

    // Dashboard (ទាំង Admin និង User អាចមើលបាន)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // My Favorites (សម្រាប់ User ធម្មតា)
    Volt::route('/my-favorites', 'pages.my-favorites')->name('my-favorites');

    // Blog Management (សម្រាប់តែ Admin ប៉ុណ្ណោះ)
    Route::middleware('admin')->prefix('blogs')->name('blogs.')->group(function () {

        // រាយអត្ថបទទាំងអស់
        Volt::route('/manage', 'blogs.manage')->name('manage');

        // បង្កើតអត្ថបទថ្មី
        Volt::route('/create', 'blogs.create')->name('create');

        // កែសម្រួលអត្ថបទ
        Volt::route('/{blog}/edit', 'blogs.edit')->name('edit');

    });

});

require __DIR__.'/settings.php';
```

### ជំហានទី៥៖ បង្កើត Pivot Table សម្រាប់ Favorites

បង្កើត Migration សម្រាប់ `blog_user` pivot table៖

```bash
php artisan make:migration create_blog_user_table
```

**database/migrations/xxxx_xx_xx_create_blog_user_table.php**

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('blog_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            // ការពារ duplicate favorites
            $table->unique(['user_id', 'blog_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_user');
    }
};
```

រត់ Migration៖

```bash
php artisan migrate
```

### ជំហានទី៦៖ បន្ថែម Relationship ទៅក្នុង Blog Model

**app/Models/Blog.php**

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'featured_image',
        'excerpt',
        'content',
        'status',
        'published_at',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    // Relationship៖ Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relationship៖ Author (User)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship៖ Users ដែល Favorite Blog នេះ
    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'blog_user')
            ->withTimestamps();
    }

    // Accessor៖ Reading Time
    public function getReadingTimeAttribute(): int
    {
        $wordCount = str_word_count(strip_tags($this->content));
        $minutes = ceil($wordCount / 200);
        return max(1, $minutes);
    }

    // Accessor៖ Excerpt Display
    public function getExcerptDisplayAttribute(): string
    {
        if ($this->excerpt) {
            return $this->excerpt;
        }
        return Str::words(strip_tags($this->content), 30, '...');
    }

    // Accessor៖ Published Date
    public function getPublishedDateAttribute(): string
    {
        return $this->published_at?->format('M d, Y') ?? '';
    }

    // Accessor៖ Favorites Count
    public function getFavoritesCountAttribute(): int
    {
        return $this->favoritedBy()->count();
    }

    // Scope៖ Published Blogs
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    // Scope៖ Latest Published
    public function scopeLatestPublished($query)
    {
        return $query->published()->latest('published_at');
    }
}
```

### ជំហានទី៧៖ បន្ថែម Favorite Button ទៅក្នុង Blog Detail Page

កែសម្រួល **resources/views/livewire/pages/blog-show.blade.php**៖

```php
<?php

use Livewire\Volt\Component;
use Livewire\Attributes\{Layout, Title, Computed};
use App\Models\Blog;
use Illuminate\Support\Facades\Session;
use Flux\Flux;

new
#[Title('អត្ថបទ - IT Blog')]
#[Layout('layouts.web')]
class extends Component {
    public Blog $blog;

    public function mount(Blog $blog): void
    {
        // ពិនិត្យថាត្រូវបាន Publish ឬនៅ
        if ($blog->status !== 'published' || !$blog->published_at) {
            abort(404);
        }

        $this->blog = $blog;

        // ចុះបញ្ជី View (ម្តងក្នុងមួយ Session)
        $sessionKey = 'blog_viewed_' . $blog->id;
        if (!Session::has($sessionKey)) {
            $blog->increment('views_count');
            Session::put($sessionKey, true);
        }
    }

    // Toggle Favorite
    public function toggleFavorite(): void
    {
        // ពិនិត្យថាបាន Login ឬនៅ
        if (!auth()->check()) {
            Flux::toast(text: 'សូម Login ដើម្បីរក្សាទុក Favorite', variant: 'warning');
            $this->redirect(route('login'), navigate: true);
            return;
        }

        // ពិនិត្យថាជា User ធម្មតា (Admin មិនចាំបាច់ Favorite)
        if (auth()->user()->isAdmin()) {
            Flux::toast(text: 'Admin មិនអាច Favorite បានទេ', variant: 'info');
            return;
        }

        // Toggle Favorite
        $isFavorited = auth()->user()->toggleFavorite($this->blog);

        if ($isFavorited) {
            Flux::toast(text: 'បានរក្សាទុកទៅ Favorites', variant: 'success');
        } else {
            Flux::toast(text: 'បានដក Favorite ចេញ', variant: 'success');
        }

        // Refresh component
        $this->blog->refresh();
    }

    // ពិនិត្យថាត្រូវបាន Favorite ឬនៅ
    #[Computed]
    public function isFavorited(): bool
    {
        if (!auth()->check()) {
            return false;
        }

        return auth()->user()->hasFavorited($this->blog);
    }

    // Related Posts
    #[Computed]
    public function relatedPosts()
    {
        return Blog::published()
            ->where('id', '!=', $this->blog->id)
            ->where('category_id', $this->blog->category_id)
            ->latest('published_at')
            ->take(2)
            ->get();
    }
};

?>

<div>
    {{-- SEO Meta Tags --}}
    @php
        $pageTitle = $blog->title . ' - IT Blog';
        $pageDescription = $blog->excerpt_display;
        $pageImage = $blog->featured_image ? asset('storage/' . $blog->featured_image) : null;
    @endphp

    @push('meta')
        <meta name="description" content="{{ $pageDescription }}">
        <meta name="keywords" content="{{ $blog->category->name }}, Laravel, Programming, IT">

        <!-- Open Graph / Facebook -->
        <meta property="og:type" content="article">
        <meta property="og:title" content="{{ $blog->title }}">
        <meta property="og:description" content="{{ $pageDescription }}">
        @if($pageImage)
            <meta property="og:image" content="{{ $pageImage }}">
        @endif

        <!-- Twitter Card -->
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $blog->title }}">
        <meta name="twitter:description" content="{{ $pageDescription }}">
        @if($pageImage)
            <meta name="twitter:image" content="{{ $pageImage }}">
        @endif
    @endpush

    {{-- Header Section --}}
    <div class="bg-gradient-to-br from-indigo-50 via-white to-purple-50 py-12 mb-12 border-b">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Category Badge --}}
            <div class="mb-4">
                <flux:badge color="indigo" size="sm" class="font-semibold">
                    {{ $blog->category->name }}
                </flux:badge>
            </div>

            {{-- Title --}}
            <h1 class="text-4xl sm:text-5xl font-extrabold text-zinc-900 mb-6 leading-tight">
                {{ $blog->title }}
            </h1>

            {{-- Meta Info --}}
            <div class="flex flex-wrap items-center gap-4 text-sm text-zinc-600 mb-6">
                {{-- Author --}}
                <div class="flex items-center gap-2">
                    <flux:icon.user class="size-4" />
                    <span class="font-medium text-zinc-700">{{ $blog->user->name }}</span>
                </div>

                {{-- Published Date --}}
                <div class="flex items-center gap-2">
                    <flux:icon.calendar class="size-4" />
                    <time datetime="{{ $blog->published_at->toIso8601String() }}">
                        {{ $blog->published_date }}
                    </time>
                </div>

                {{-- Reading Time --}}
                <div class="flex items-center gap-2">
                    <flux:icon.clock class="size-4" />
                    <span>{{ $blog->reading_time }} នាទី</span>
                </div>

                {{-- Views --}}
                <div class="flex items-center gap-2">
                    <flux:icon.eye class="size-4" />
                    <span>{{ number_format($blog->views_count) }} views</span>
                </div>

                {{-- Favorites Count --}}
                <div class="flex items-center gap-2">
                    <flux:icon.heart class="size-4" />
                    <span>{{ number_format($blog->favorites_count) }} favorites</span>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex flex-wrap items-center gap-3">
                {{-- Favorite Button (សម្រាប់ User ធម្មតាតែប៉ុណ្ណោះ) --}}
                @auth
                    @if(auth()->user()->isUser())
                        <flux:button
                            wire:click="toggleFavorite"
                            variant="{{ $this->isFavorited ? 'filled' : 'outline' }}"
                            size="sm"
                        >
                            <flux:icon.heart class="size-4" variant="{{ $this->isFavorited ? 'solid' : 'outline' }}" />
                            {{ $this->isFavorited ? 'Saved' : 'Save to Favorites' }}
                        </flux:button>
                    @endif
                @else
                    <flux:button
                        wire:click="toggleFavorite"
                        variant="outline"
                        size="sm"
                    >
                        <flux:icon.heart class="size-4" />
                        Save to Favorites
                    </flux:button>
                @endauth

                {{-- Share Buttons --}}
                <flux:button
                    href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('blog.show', $blog->slug)) }}"
                    target="_blank"
                    variant="outline"
                    size="sm"
                >
                    <svg class="size-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                    Share
                </flux:button>

                <flux:button
                    href="https://twitter.com/intent/tweet?url={{ urlencode(route('blog.show', $blog->slug)) }}&text={{ urlencode($blog->title) }}"
                    target="_blank"
                    variant="outline"
                    size="sm"
                >
                    <svg class="size-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                    </svg>
                    Tweet
                </flux:button>

                <flux:button
                    wire:click="$clipboard('{{ route('blog.show', $blog->slug) }}')"
                    variant="outline"
                    size="sm"
                >
                    <flux:icon.link class="size-4" />
                    Copy Link
                </flux:button>
            </div>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
        {{-- Featured Image --}}
        @if($blog->featured_image)
            <div class="mb-12 rounded-2xl overflow-hidden shadow-xl">
                <img
                    src="{{ asset('storage/' . $blog->featured_image) }}"
                    alt="{{ $blog->title }}"
                    class="w-full h-auto"
                    loading="lazy"
                >
            </div>
        @endif

        {{-- Content --}}
        <div class="prose prose-lg prose-zinc max-w-none mb-16">
            {!! Purify::clean($blog->content) !!}
        </div>

        {{-- Related Posts --}}
        @if($this->relatedPosts->isNotEmpty())
            <div class="mt-16 pt-12 border-t">
                <h2 class="text-2xl font-bold text-zinc-900 mb-6">អត្ថបទពាក់ព័ន្ធ</h2>

                <div class="grid sm:grid-cols-2 gap-6">
                    @foreach($this->relatedPosts as $related)
                        <a
                            href="{{ route('blog.show', $related->slug) }}"
                            wire:navigate
                            class="group block bg-white rounded-xl border border-zinc-200 overflow-hidden hover:shadow-lg transition-all duration-300"
                        >
                            @if($related->featured_image)
                                <div class="aspect-video overflow-hidden bg-zinc-100">
                                    <img
                                        src="{{ asset('storage/' . $related->featured_image) }}"
                                        alt="{{ $related->title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                        loading="lazy"
                                    >
                                </div>
                            @endif

                            <div class="p-5">
                                <h3 class="font-bold text-zinc-900 group-hover:text-indigo-600 transition-colors mb-2 line-clamp-2">
                                    {{ $related->title }}
                                </h3>

                                <p class="text-sm text-zinc-600 line-clamp-2 mb-3">
                                    {{ $related->excerpt_display }}
                                </p>

                                <div class="flex items-center gap-3 text-xs text-zinc-500">
                                    <span>{{ $related->published_date }}</span>
                                    <span>•</span>
                                    <span>{{ $related->reading_time }} នាទី</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    @persist('toast')
        <flux:toast />
    @endpersist
</div>
```

### ជំហានទី៨៖ បង្កើតទំព័រ My Favorites

បង្កើត Volt Component សម្រាប់ទំព័រ Favorites៖

```bash
php artisan make:volt pages/my-favorites --class
```

**resources/views/livewire/pages/my-favorites.blade.php**

```php
<?php

use Livewire\Volt\Component;
use Livewire\Attributes\{Computed, Layout, Title};
use Livewire\WithPagination;
use App\Models\Blog;
use Flux\Flux;

new
#[Title('My Favorites - IT Blog')]
#[Layout('layouts.app')]
class extends Component {
    use WithPagination;

    // Remove from Favorites
    public function removeFavorite(int $blogId): void
    {
        $blog = Blog::findOrFail($blogId);
        auth()->user()->unfavoriteBlog($blog);

        Flux::toast(text: 'បានដក Favorite ចេញ', variant: 'success');
    }

    // Get Favorite Blogs with Pagination
    #[Computed]
    public function favoriteBlogs()
    {
        return auth()->user()
            ->favoriteBlogs()
            ->with(['category', 'user'])
            ->paginate(12);
    }

    // Statistics
    #[Computed]
    public function totalFavorites(): int
    {
        return auth()->user()->favoriteBlogs()->count();
    }

    #[Computed]
    public function categoriesCount(): int
    {
        return auth()->user()
            ->favoriteBlogs()
            ->distinct('category_id')
            ->count('category_id');
    }
};

?>

<div>
    <flux:header class="mb-8">
        <flux:heading size="xl" class="mb-2">
            <flux:icon.heart variant="solid" class="text-red-500" />
            My Favorites
        </flux:heading>

        <flux:subheading>
            អត្ថបទដែលអ្នកបានរក្សាទុក
        </flux:subheading>

        <flux:separator class="my-6" />

        {{-- Statistics --}}
        <div class="grid sm:grid-cols-2 gap-4 mb-6">
            <div class="bg-gradient-to-br from-red-50 to-pink-50 rounded-lg p-4 border border-red-100">
                <div class="flex items-center gap-3">
                    <div class="bg-red-500 text-white rounded-full p-3">
                        <flux:icon.heart variant="solid" class="size-6" />
                    </div>
                    <div>
                        <p class="text-sm text-zinc-600 font-medium">សរុបអត្ថបទ</p>
                        <p class="text-2xl font-bold text-zinc-900">{{ number_format($this->totalFavorites) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-indigo-50 to-purple-50 rounded-lg p-4 border border-indigo-100">
                <div class="flex items-center gap-3">
                    <div class="bg-indigo-500 text-white rounded-full p-3">
                        <flux:icon.folder class="size-6" />
                    </div>
                    <div>
                        <p class="text-sm text-zinc-600 font-medium">ប្រភេទផ្សេងៗ</p>
                        <p class="text-2xl font-bold text-zinc-900">{{ $this->categoriesCount }}</p>
                    </div>
                </div>
            </div>
        </div>
    </flux:header>

    {{-- Favorite Blogs Grid --}}
    @if($this->favoriteBlogs->isNotEmpty())
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            @foreach($this->favoriteBlogs as $blog)
                <div class="group bg-white rounded-xl border border-zinc-200 overflow-hidden hover:shadow-xl transition-all duration-300">
                    {{-- Featured Image --}}
                    <a
                        href="{{ route('blog.show', $blog->slug) }}"
                        wire:navigate
                        class="block aspect-video overflow-hidden bg-gradient-to-br from-indigo-100 via-purple-50 to-pink-100"
                    >
                        @if($blog->featured_image)
                            <img
                                src="{{ asset('storage/' . $blog->featured_image) }}"
                                alt="{{ $blog->title }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                loading="lazy"
                            >
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <flux:icon.photo class="size-16 text-zinc-300" />
                            </div>
                        @endif
                    </a>

                    {{-- Content --}}
                    <div class="p-5">
                        {{-- Category Badge --}}
                        <div class="mb-3">
                            <flux:badge color="indigo" size="sm">
                                {{ $blog->category->name }}
                            </flux:badge>
                        </div>

                        {{-- Title --}}
                        <a
                            href="{{ route('blog.show', $blog->slug) }}"
                            wire:navigate
                            class="block"
                        >
                            <h3 class="font-bold text-lg text-zinc-900 group-hover:text-indigo-600 transition-colors mb-2 line-clamp-2">
                                {{ $blog->title }}
                            </h3>
                        </a>

                        {{-- Excerpt --}}
                        <p class="text-sm text-zinc-600 line-clamp-2 mb-4">
                            {{ $blog->excerpt_display }}
                        </p>

                        {{-- Meta Info --}}
                        <div class="flex flex-wrap items-center gap-3 text-xs text-zinc-500 mb-4">
                            <div class="flex items-center gap-1">
                                <flux:icon.user class="size-3" />
                                <span>{{ $blog->user->name }}</span>
                            </div>

                            <div class="flex items-center gap-1">
                                <flux:icon.calendar class="size-3" />
                                <span>{{ $blog->published_date }}</span>
                            </div>

                            <div class="flex items-center gap-1">
                                <flux:icon.clock class="size-3" />
                                <span>{{ $blog->reading_time }} នាទី</span>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center gap-2 pt-4 border-t">
                            <flux:button
                                href="{{ route('blog.show', $blog->slug) }}"
                                wire:navigate
                                variant="outline"
                                size="sm"
                                class="flex-1"
                            >
                                អានបន្ត
                            </flux:button>

                            <flux:button
                                wire:click="removeFavorite({{ $blog->id }})"
                                wire:confirm="តើអ្នកចង់ដក Favorite ចេញពីអត្ថបទនេះមែនទេ?"
                                variant="ghost"
                                size="sm"
                                class="text-red-600 hover:text-red-700 hover:bg-red-50"
                            >
                                <flux:icon.heart variant="solid" class="size-4" />
                            </flux:button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $this->favoriteBlogs->links() }}
        </div>
    @else
        {{-- Empty State --}}
        <div class="text-center py-16">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-zinc-100 rounded-full mb-4">
                <flux:icon.heart class="size-8 text-zinc-400" />
            </div>

            <h3 class="text-xl font-bold text-zinc-900 mb-2">
                គ្មានអត្ថបទដែលបានរក្សាទុក
            </h3>

            <p class="text-zinc-600 mb-6 max-w-md mx-auto">
                អ្នកមិនទាន់បានរក្សាទុកអត្ថបទណាមួយនៅឡើយទេ។ ចូលទៅកាន់ទំព័រ Blogs ហើយចុចប៊ូតុង "Save to Favorites" ដើម្បីរក្សាទុកអត្ថបទដែលអ្នកចូលចិត្ត។
            </p>

            <flux:button
                href="{{ route('blogs') }}"
                wire:navigate
                variant="primary"
            >
                <flux:icon.magnifying-glass class="size-4" />
                រកមើលអត្ថបទ
            </flux:button>
        </div>
    @endif

    @persist('toast')
        <flux:toast />
    @endpersist
</div>
```

### ជំហានទី៩៖ បន្ថែមតំណទៅកាន់ My Favorites នៅក្នុង Navigation

កែសម្រួល **resources/views/layouts/app/sidebar.blade.php** (ឬ navigation file របស់អ្នក)៖

```blade
{{-- ឧទាហរណ៍ Sidebar Navigation --}}
<flux:navlist>
    <flux:navlist.item
        href="{{ route('dashboard') }}"
        wire:navigate
        :current="request()->routeIs('dashboard')"
    >
        <flux:icon.home variant="outline" />
        Dashboard
    </flux:navlist.item>

    {{-- សម្រាប់ User ធម្មតា --}}
    @if(auth()->user()->isUser())
        <flux:navlist.item
            href="{{ route('blogs') }}"
            wire:navigate
            :current="request()->routeIs('blogs')"
        >
            <flux:icon.book-open variant="outline" />
            រកមើលអត្ថបទ
        </flux:navlist.item>

        <flux:navlist.item
            href="{{ route('my-favorites') }}"
            wire:navigate
            :current="request()->routeIs('my-favorites')"
        >
            <flux:icon.heart variant="outline" />
            My Favorites
            @if(auth()->user()->favoriteBlogs()->count() > 0)
                <flux:badge size="sm" color="red">
                    {{ auth()->user()->favoriteBlogs()->count() }}
                </flux:badge>
            @endif
        </flux:navlist.item>
    @endif

    {{-- សម្រាប់ Admin --}}
    @if(auth()->user()->isAdmin())
        <flux:navlist.item
            href="{{ route('blogs.manage') }}"
            wire:navigate
            :current="request()->routeIs('blogs.manage')"
        >
            <flux:icon.newspaper variant="outline" />
            គ្រប់គ្រងអត្ថបទ
        </flux:navlist.item>

        <flux:navlist.item
            href="{{ route('blogs.create') }}"
            wire:navigate
            :current="request()->routeIs('blogs.create')"
        >
            <flux:icon.plus-circle variant="outline" />
            បង្កើតអត្ថបទថ្មី
        </flux:navlist.item>
    @endif
</flux:navlist>
```

### ជំហានទី១០៖ កំណត់តួនាទី Admin នៅពេល Register

កែសម្រួល **app/Actions/Fortify/CreateNewUser.php** ដើម្បីកំណត់តួនាទីលំនាំដើមជា `user`៖

```php
<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => $this->passwordRules(),
        ])->validate();

        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
            'role' => 'user', // លំនាំដើម៖ User ធម្មតា
        ]);
    }
}
```

### ជំហានទី១១៖ បង្កើត Admin User ដោយផ្ទាល់

ប្រើ Tinker ដើម្បីបង្កើត Admin User៖

```bash
php artisan tinker
```

```php
// បង្កើត Admin User
User::create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => Hash::make('password'),
    'role' => 'admin',
]);

// ឬផ្លាស់ប្តូរតួនាទីរបស់ User ដែលមានស្រាប់
$user = User::where('email', 'your@email.com')->first();
$user->update(['role' => 'admin']);
```

---

## 🧪 ការធ្វើតេស្ត

### ១. ពិនិត្យ User Roles

```php
// tests/Feature/UserRoleTest.php
it('can check if user is admin', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $user = User::factory()->create(['role' => 'user']);

    expect($admin->isAdmin())->toBeTrue();
    expect($user->isAdmin())->toBeFalse();
});

it('can check if user is normal user', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $user = User::factory()->create(['role' => 'user']);

    expect($admin->isUser())->toBeFalse();
    expect($user->isUser())->toBeTrue();
});

it('creates new users with default role as user', function () {
    $user = User::factory()->create();

    expect($user->role)->toBe('user');
});
```

### ២. ពិនិត្យ Admin Middleware

```php
// tests/Feature/AdminMiddlewareTest.php
it('allows admin to access blog management', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->get(route('blogs.manage'))
        ->assertOk();
});

it('denies normal user access to blog management', function () {
    $user = User::factory()->create(['role' => 'user']);

    $this->actingAs($user)
        ->get(route('blogs.manage'))
        ->assertForbidden();
});

it('redirects guest to login when accessing blog management', function () {
    $this->get(route('blogs.manage'))
        ->assertRedirect(route('login'));
});
```

### ៣. ពិនិត្យ Favorite Functionality

```php
// tests/Feature/FavoriteTest.php
use App\Models\{User, Blog, Category};

it('user can favorite a blog', function () {
    $user = User::factory()->create(['role' => 'user']);
    $category = Category::factory()->create();
    $blog = Blog::factory()->create([
        'category_id' => $category->id,
        'status' => 'published',
        'published_at' => now(),
    ]);

    $user->favoriteBlog($blog);

    expect($user->hasFavorited($blog))->toBeTrue();
    expect($user->favoriteBlogs)->toHaveCount(1);
});

it('user can unfavorite a blog', function () {
    $user = User::factory()->create(['role' => 'user']);
    $category = Category::factory()->create();
    $blog = Blog::factory()->create([
        'category_id' => $category->id,
        'status' => 'published',
        'published_at' => now(),
    ]);

    $user->favoriteBlog($blog);
    expect($user->hasFavorited($blog))->toBeTrue();

    $user->unfavoriteBlog($blog);
    expect($user->hasFavorited($blog))->toBeFalse();
});

it('prevents duplicate favorites', function () {
    $user = User::factory()->create(['role' => 'user']);
    $category = Category::factory()->create();
    $blog = Blog::factory()->create([
        'category_id' => $category->id,
        'status' => 'published',
        'published_at' => now(),
    ]);

    $user->favoriteBlog($blog);
    $user->favoriteBlog($blog); // Try to favorite again

    expect($user->favoriteBlogs)->toHaveCount(1); // Still only 1
});

it('can toggle favorite status', function () {
    $user = User::factory()->create(['role' => 'user']);
    $category = Category::factory()->create();
    $blog = Blog::factory()->create([
        'category_id' => $category->id,
        'status' => 'published',
        'published_at' => now(),
    ]);

    // First toggle: Favorite
    $result = $user->toggleFavorite($blog);
    expect($result)->toBeTrue();
    expect($user->hasFavorited($blog))->toBeTrue();

    // Second toggle: Unfavorite
    $result = $user->toggleFavorite($blog);
    expect($result)->toBeFalse();
    expect($user->hasFavorited($blog))->toBeFalse();
});
```

### ៤. ពិនិត្យ Blog Detail Page Favorite Button

```php
it('shows favorite button for authenticated users', function () {
    $user = User::factory()->create(['role' => 'user']);
    $category = Category::factory()->create();
    $blog = Blog::factory()->create([
        'category_id' => $category->id,
        'status' => 'published',
        'published_at' => now(),
    ]);

    $this->actingAs($user)
        ->get(route('blog.show', $blog->slug))
        ->assertSee('Save to Favorites');
});

it('allows user to toggle favorite via livewire', function () {
    $user = User::factory()->create(['role' => 'user']);
    $category = Category::factory()->create();
    $blog = Blog::factory()->create([
        'category_id' => $category->id,
        'status' => 'published',
        'published_at' => now(),
    ]);

    Livewire::actingAs($user)
        ->test('pages.blog-show', ['blog' => $blog])
        ->call('toggleFavorite')
        ->assertDispatched('$refresh');

    expect($user->fresh()->hasFavorited($blog))->toBeTrue();
});

it('redirects guest to login when trying to favorite', function () {
    $category = Category::factory()->create();
    $blog = Blog::factory()->create([
        'category_id' => $category->id,
        'status' => 'published',
        'published_at' => now(),
    ]);

    Livewire::test('pages.blog-show', ['blog' => $blog])
        ->call('toggleFavorite')
        ->assertRedirect(route('login'));
});
```

### ៥. ពិនិត្យ My Favorites Page

```php
it('shows user favorites correctly', function () {
    $user = User::factory()->create(['role' => 'user']);
    $category = Category::factory()->create();
    $blogs = Blog::factory(3)->create([
        'category_id' => $category->id,
        'status' => 'published',
        'published_at' => now(),
    ]);

    foreach ($blogs as $blog) {
        $user->favoriteBlog($blog);
    }

    Livewire::actingAs($user)
        ->test('pages.my-favorites')
        ->assertSee($blogs[0]->title)
        ->assertSee($blogs[1]->title)
        ->assertSee($blogs[2]->title);
});

it('can remove favorite from my favorites page', function () {
    $user = User::factory()->create(['role' => 'user']);
    $category = Category::factory()->create();
    $blog = Blog::factory()->create([
        'category_id' => $category->id,
        'status' => 'published',
        'published_at' => now(),
    ]);

    $user->favoriteBlog($blog);

    Livewire::actingAs($user)
        ->test('pages.my-favorites')
        ->call('removeFavorite', $blog->id);

    expect($user->fresh()->hasFavorited($blog))->toBeFalse();
});

it('shows empty state when no favorites', function () {
    $user = User::factory()->create(['role' => 'user']);

    Livewire::actingAs($user)
        ->test('pages.my-favorites')
        ->assertSee('គ្មានអត្ថបទដែលបានរក្សាទុក');
});
```

### ៦. ពិនិត្យ Favorites Count

```php
it('shows correct favorites count on blog', function () {
    $users = User::factory(5)->create(['role' => 'user']);
    $category = Category::factory()->create();
    $blog = Blog::factory()->create([
        'category_id' => $category->id,
        'status' => 'published',
        'published_at' => now(),
    ]);

    foreach ($users as $user) {
        $user->favoriteBlog($blog);
    }

    expect($blog->fresh()->favorites_count)->toBe(5);
});
```

### ៧. ពិនិត្យ Cascade Delete

```php
it('deletes favorites when blog is deleted', function () {
    $user = User::factory()->create(['role' => 'user']);
    $category = Category::factory()->create();
    $blog = Blog::factory()->create([
        'category_id' => $category->id,
        'status' => 'published',
        'published_at' => now(),
    ]);

    $user->favoriteBlog($blog);
    expect($user->favoriteBlogs)->toHaveCount(1);

    $blog->delete();

    expect($user->fresh()->favoriteBlogs)->toHaveCount(0);
});

it('deletes favorites when user is deleted', function () {
    $user = User::factory()->create(['role' => 'user']);
    $category = Category::factory()->create();
    $blog = Blog::factory()->create([
        'category_id' => $category->id,
        'status' => 'published',
        'published_at' => now(),
    ]);

    $user->favoriteBlog($blog);
    expect($blog->favoritedBy)->toHaveCount(1);

    $user->delete();

    expect($blog->fresh()->favoritedBy)->toHaveCount(0);
});
```

### ៨. ពិនិត្យ Authorization Logic

```php
it('admin cannot favorite blogs', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $category = Category::factory()->create();
    $blog = Blog::factory()->create([
        'category_id' => $category->id,
        'status' => 'published',
        'published_at' => now(),
    ]);

    Livewire::actingAs($admin)
        ->test('pages.blog-show', ['blog' => $blog])
        ->call('toggleFavorite')
        ->assertDispatched('toast');

    expect($admin->fresh()->hasFavorited($blog))->toBeFalse();
});
```

### ៩. ពិនិត្យ My Favorites Statistics

```php
it('shows correct total favorites count', function () {
    $user = User::factory()->create(['role' => 'user']);
    $category = Category::factory()->create();
    $blogs = Blog::factory(10)->create([
        'category_id' => $category->id,
        'status' => 'published',
        'published_at' => now(),
    ]);

    foreach ($blogs as $blog) {
        $user->favoriteBlog($blog);
    }

    Livewire::actingAs($user)
        ->test('pages.my-favorites')
        ->assertSee('10'); // Total favorites
});

it('shows correct categories count in favorites', function () {
    $user = User::factory()->create(['role' => 'user']);
    $categories = Category::factory(3)->create();

    foreach ($categories as $category) {
        $blogs = Blog::factory(2)->create([
            'category_id' => $category->id,
            'status' => 'published',
            'published_at' => now(),
        ]);

        foreach ($blogs as $blog) {
            $user->favoriteBlog($blog);
        }
    }

    Livewire::actingAs($user)
        ->test('pages.my-favorites')
        ->assertSee('3'); // 3 different categories
});
```

### ១០. ពិនិត្យ Pagination

```php
it('paginates favorites correctly', function () {
    $user = User::factory()->create(['role' => 'user']);
    $category = Category::factory()->create();
    $blogs = Blog::factory(15)->create([
        'category_id' => $category->id,
        'status' => 'published',
        'published_at' => now(),
    ]);

    foreach ($blogs as $blog) {
        $user->favoriteBlog($blog);
    }

    Livewire::actingAs($user)
        ->test('pages.my-favorites')
        ->assertViewHas('favoriteBlogs', function ($favoriteBlogs) {
            return $favoriteBlogs->count() === 12; // First page
        });
});
```

---

## 🌟 មុខងារបន្ថែម (Optional Features)

### 1️⃣ ប្រព័ន្ធតួនាទីច្រើន (Multiple Roles)

បន្ថែមតួនាទីបន្ថែម ដូចជា Editor, Moderator៖

```php
// Migration
$table->enum('role', ['admin', 'editor', 'moderator', 'user'])->default('user');

// User Model
public function isEditor(): bool
{
    return $this->role === 'editor';
}

public function isModerator(): bool
{
    return $this->role === 'moderator';
}

public function hasRole(string $role): bool
{
    return $this->role === $role;
}

public function hasAnyRole(array $roles): bool
{
    return in_array($this->role, $roles);
}
```

### 2️⃣ Spatie Laravel Permission Package

ប្រើ package ពេញលេញសម្រាប់ការគ្រប់គ្រងតួនាទី និងសិទ្ធិ៖

```bash
composer require spatie/laravel-permission
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan migrate
```

```php
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasRoles;
}

// ការប្រើប្រាស់
$user->assignRole('admin');
$user->givePermissionTo('edit blog');

if ($user->hasRole('admin')) {
    // ...
}

if ($user->can('edit blog')) {
    // ...
}
```

### 3️⃣ Favorite Collections/Lists

អនុញ្ញាតឱ្យ Users បង្កើត Lists ផ្សេងៗគ្នា៖

```php
// Migration
Schema::create('favorite_lists', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->string('name');
    $table->text('description')->nullable();
    $table->timestamps();
});

Schema::table('blog_user', function (Blueprint $table) {
    $table->foreignId('favorite_list_id')->nullable()->constrained()->cascadeOnDelete();
});

// Models
class FavoriteList extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function blogs()
    {
        return $this->belongsToMany(Blog::class, 'blog_user');
    }
}
```

### 4️⃣ Reading History/Progress

តាមដានអត្ថបទដែល User បានអាន៖

```php
// Migration
Schema::create('blog_reads', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->foreignId('blog_id')->constrained()->cascadeOnDelete();
    $table->integer('progress')->default(0); // 0-100%
    $table->timestamp('last_read_at');
    $table->timestamps();

    $table->unique(['user_id', 'blog_id']);
});
```

### 5️⃣ Favorite Notes/Highlights

អនុញ្ញាតឱ្យ Users សរសេរកំណត់ចំណាំលើ Favorites៖

```php
// Migration
Schema::table('blog_user', function (Blueprint $table) {
    $table->text('notes')->nullable()->after('blog_id');
    $table->json('highlights')->nullable()->after('notes');
});

// User Model
public function favoriteBlogWithNotes(Blog $blog, ?string $notes = null): void
{
    if (!$this->hasFavorited($blog)) {
        $this->favoriteBlogs()->attach($blog->id, ['notes' => $notes]);
    }
}

public function updateFavoriteNotes(Blog $blog, string $notes): void
{
    $this->favoriteBlogs()->updateExistingPivot($blog->id, ['notes' => $notes]);
}
```

### 6️⃣ Public Favorite Lists

អនុញ្ញាតឱ្យ Users ចែករំលែក Favorite Lists ជាសាធារណៈ៖

```php
// Migration
Schema::table('favorite_lists', function (Blueprint $table) {
    $table->boolean('is_public')->default(false);
    $table->string('slug')->unique()->nullable();
});

// Route
Route::get('/favorites/{user:username}', 'PublicFavoritesController@show')
    ->name('favorites.public');
```

### 7️⃣ Favorite Notifications

ផ្ញើការជូនដំណឹងនៅពេលអត្ថបទថ្មីត្រូវបានបង្ហោះពី Authors ដែលអ្នក Favorite៖

```php
// Migration
Schema::create('author_followers', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->foreignId('author_id')->constrained('users')->cascadeOnDelete();
    $table->timestamps();

    $table->unique(['user_id', 'author_id']);
});

// Notification
class NewBlogFromFavoriteAuthor extends Notification
{
    public function __construct(public Blog $blog) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }
}
```

### 8️⃣ Export Favorites

អនុញ្ញាតឱ្យ Users នាំចេញ Favorites ជា PDF ឬ Markdown៖

```php
public function exportFavorites(string $format = 'pdf')
{
    $favorites = auth()->user()->favoriteBlogs;

    if ($format === 'pdf') {
        return Pdf::loadView('exports.favorites', compact('favorites'))
            ->download('my-favorites.pdf');
    }

    if ($format === 'markdown') {
        $markdown = "# My Favorite Blogs\n\n";
        foreach ($favorites as $blog) {
            $markdown .= "## {$blog->title}\n";
            $markdown .= "{$blog->excerpt_display}\n\n";
            $markdown .= "Read more: " . route('blog.show', $blog->slug) . "\n\n";
        }
        return response($markdown)
            ->header('Content-Type', 'text/markdown')
            ->header('Content-Disposition', 'attachment; filename="favorites.md"');
    }
}
```

---

## 💡 ការអនុវត្តល្អបំផុត (Best Practices)

### 1️⃣ ប្រើ Middleware សម្រាប់ Authorization

```php
// ល្អ ✅
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/blogs/manage', ...);
});

// មិនល្អ ❌
Route::get('/blogs/manage', function () {
    if (!auth()->user()->isAdmin()) {
        abort(403);
    }
    // ...
});
```

### 2️⃣ ប្រើ Policies សម្រាប់ Model-Level Authorization

```bash
php artisan make:policy BlogPolicy --model=Blog
```

```php
// app/Policies/BlogPolicy.php
public function update(User $user, Blog $blog): bool
{
    return $user->isAdmin() || $user->id === $blog->user_id;
}

public function delete(User $user, Blog $blog): bool
{
    return $user->isAdmin();
}

// ប្រើក្នុង Controller/Component
$this->authorize('update', $blog);
$this->authorize('delete', $blog);

// ប្រើក្នុង Blade
@can('update', $blog)
    <button>Edit</button>
@endcan
```

### 3️⃣ ការពារ Routes ត្រឹមត្រូវ

```php
// routes/web.php
Route::middleware('auth')->group(function () {
    // Routes សម្រាប់អ្នកប្រើប្រាស់ទាំងអស់
    Route::get('/dashboard', ...);
    Route::get('/my-favorites', ...);

    // Routes សម្រាប់តែ Admin
    Route::middleware('admin')->group(function () {
        Route::resource('blogs', BlogController::class);
    });
});
```

### 4️⃣ Validate Role នៅពេល Registration

```php
// CreateNewUser.php
Validator::make($input, [
    'name' => ['required', 'string', 'max:255'],
    'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
    'password' => $this->passwordRules(),
    'role' => ['sometimes', 'in:user'], // អនុញ្ញាតតែ 'user' ប៉ុណ្ណោះ
])->validate();
```

### 5️⃣ ប្រើ Accessors សម្រាប់ Favorites Count

```php
// Blog Model
public function getFavoritesCountAttribute(): int
{
    return $this->favoritedBy()->count();
}

// ប្រើក្នុង Blade
{{ $blog->favorites_count }}
```

### 6️⃣ Eager Loading ដើម្បីជៀសវាង N+1 Queries

```php
// មិនល្អ ❌
$favorites = auth()->user()->favoriteBlogs;
foreach ($favorites as $blog) {
    echo $blog->category->name; // N+1 problem
}

// ល្អ ✅
$favorites = auth()->user()->favoriteBlogs()->with('category')->get();
foreach ($favorites as $blog) {
    echo $blog->category->name; // No N+1
}
```

### 7️⃣ ប្រើ Unique Constraint សម្រាប់ Pivot Table

```php
// Migration
$table->unique(['user_id', 'blog_id']); // ការពារ duplicate favorites
```

### 8️⃣ Cache Favorites Count

```php
// Blog Model
public function getFavoritesCountAttribute(): int
{
    return Cache::remember(
        "blog.{$this->id}.favorites_count",
        now()->addMinutes(10),
        fn () => $this->favoritedBy()->count()
    );
}

// Clear cache នៅពេល Favorite/Unfavorite
public function toggleFavorite(Blog $blog): bool
{
    $result = // ... toggle logic

    Cache::forget("blog.{$blog->id}.favorites_count");

    return $result;
}
```

---

## ⚠️ កំហុសទូទៅ (Common Mistakes)

### 1️⃣ ពិនិត្យតួនាទីនៅក្នុង View ប៉ុណ្ណោះ

```blade
{{-- មិនល្អ ❌ --}}
@if(auth()->user()->isAdmin())
    <a href="/blogs/manage">Manage Blogs</a>
@endif

{{-- User អាចចូលដំណើរការ /blogs/manage ដោយផ្ទាល់តាម URL --}}
```

**ដំណោះស្រាយ**: ត្រូវការពារ Routes ជាមួយ Middleware៖

```php
// ល្អ ✅
Route::middleware('admin')->get('/blogs/manage', ...);
```

### 2️⃣ មិនការពារ API Routes

```php
// មិនល្អ ❌
Route::post('/api/blogs', [BlogController::class, 'store']);

// ល្អ ✅
Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::post('/api/blogs', [BlogController::class, 'store']);
});
```

### 3️⃣ Hard-code Role Names

```php
// មិនល្អ ❌
if ($user->role === 'admin') {
    // ...
}

// ល្អ ✅
if ($user->isAdmin()) {
    // ...
}

// ឬប្រើ Constants
class UserRole
{
    const ADMIN = 'admin';
    const USER = 'user';
}

if ($user->role === UserRole::ADMIN) {
    // ...
}
```

### 4️⃣ មិនប្រើ Policies

```php
// មិនល្អ ❌ (logic ស្មុគស្មាញនៅក្នុង Controller)
public function update(Request $request, Blog $blog)
{
    if (!auth()->user()->isAdmin() && auth()->id() !== $blog->user_id) {
        abort(403);
    }
    // ...
}

// ល្អ ✅ (ប្រើ Policy)
public function update(Request $request, Blog $blog)
{
    $this->authorize('update', $blog);
    // ...
}
```

### 5️⃣ បំភ្លេច Cascade Delete

```php
// មិនល្អ ❌
$table->foreignId('user_id')->constrained();
$table->foreignId('blog_id')->constrained();

// ល្អ ✅
$table->foreignId('user_id')->constrained()->cascadeOnDelete();
$table->foreignId('blog_id')->constrained()->cascadeOnDelete();
```

### 6️⃣ មិនពិនិត្យ Authentication មុនពេល Toggle Favorite

```php
// មិនល្អ ❌
public function toggleFavorite(Blog $blog)
{
    auth()->user()->toggleFavorite($blog); // Error if not logged in
}

// ល្អ ✅
public function toggleFavorite(Blog $blog)
{
    if (!auth()->check()) {
        $this->redirect(route('login'));
        return;
    }

    auth()->user()->toggleFavorite($blog);
}
```

### 7️⃣ មិនប្រើ withTimestamps() សម្រាប់ Pivot Table

```php
// មិនល្អ ❌
public function favoriteBlogs()
{
    return $this->belongsToMany(Blog::class, 'blog_user');
}

// ល្អ ✅
public function favoriteBlogs()
{
    return $this->belongsToMany(Blog::class, 'blog_user')
        ->withTimestamps(); // បន្ថែម created_at និង updated_at
}
```

---

## 📝 លំហាត់ (Homework)

### ⭐ ងាយ (Easy)

1. **បន្ថែម "Editor" Role**
   - បង្កើតតួនាទី Editor ដែលអាចបង្កើត និងកែសម្រួលអត្ថបទផ្ទាល់ខ្លួន តែមិនអាចលុបបាន
   - បង្កើត Middleware `EnsureUserIsEditor`
   - ធ្វើតេស្តជាមួយ Pest

2. **បន្ថែមប៊ូតុង "Share Favorites"**
   - បង្កើតប៊ូតុង Share នៅលើទំព័រ My Favorites
   - Copy Link to Clipboard ដោយប្រើ `wire:click="$clipboard(...)"`
   - បង្ហាញ Toast notification នៅពេលចម្លង

### ⭐⭐ មធ្យម (Medium)

3. **Reading List**
   - បង្កើតមុខងារ "Reading List" (ខុសពី Favorites)
   - អ្នកប្រើប្រាស់អាចមាន Blogs នៅក្នុង Reading List ដើម្បីអានពេលក្រោយ
   - បង្កើតទំព័រ "My Reading List" ដោយប្រើ Volt
   - Mark as Read functionality

4. **Favorite Categories**
   - អនុញ្ញាតឱ្យអ្នកប្រើប្រាស់ Favorite Categories
   - បង្ហាញ Blogs ពី Favorite Categories នៅលើ Dashboard
   - បង្កើត Many-to-Many relationship រវាង Users និង Categories

5. **Public Profile with Favorites**
   - បង្កើតទំព័រ Public Profile សម្រាប់ User
   - បង្ហាញ Public Favorites (ប្រសិនបើ User កំណត់ជា public)
   - ប្រើ Slug-based URLs៖ `/profile/{user:username}`

### ⭐⭐⭐ ពិបាក (Hard)

6. **Export Favorites to PDF**
   - ប្រើ `barryvdh/laravel-dompdf` package
   - បង្កើតប៊ូតុង "Export to PDF" នៅលើទំព័រ My Favorites
   - បង្កើត PDF template ជាមួយ Blade
   - រួមបញ្ចូល Featured Images និង Excerpt

7. **Favorite Statistics Dashboard**
   - បង្កើត Dashboard widget សម្រាប់ Favorite statistics
   - បង្ហាញ៖ Total Favorites, Most Favorited Category, Favorite Authors
   - ប្រើ Chart.js ដើម្បីបង្ហាញ graphs
   - បន្ថែម Filters (Last 7 days, Last 30 days, All time)

---

## 🎯 សង្ខេប

នៅក្នុងជំពូកនេះ យើងបានរៀន៖

### 📌 Authorization & Roles
✅ ភាពខុសគ្នារវាង Authentication និង Authorization
✅ ការបង្កើត Role System ដោយប្រើ column `role`
✅ ការបង្កើត Admin Middleware
✅ ការការពារ Routes ជាមួយ Middleware
✅ Laravel Policies សម្រាប់ Model-level authorization

### 📌 Favorites System
✅ Many-to-Many Relationship (User ↔ Blog)
✅ Pivot Table ជាមួយ `blog_user`
✅ Methods៖ `favoriteBlog()`, `unfavoriteBlog()`, `toggleFavorite()`, `hasFavorited()`
✅ Favorite Button នៅលើ Blog Detail Page
✅ ទំព័រ My Favorites ជាមួយ Pagination
✅ Favorite Statistics (Total, Categories Count)

### 📌 Testing
✅ ការធ្វើតេស្ត User Roles
✅ ការធ្វើតេស្ត Admin Middleware
✅ ការធ្វើតេស្ត Favorite Functionality
✅ ការធ្វើតេស្ត Cascade Delete
✅ ការធ្វើតេស្ត Pagination

### 📌 Best Practices
✅ ប្រើ Middleware សម្រាប់ Authorization
✅ ប្រើ Policies សម្រាប់ Model-level Authorization
✅ Eager Loading ដើម្បីជៀសវាង N+1 Queries
✅ Unique Constraint សម្រាប់ Pivot Table
✅ Cache Favorites Count

---

## 🚀 មុខងារបន្ទាប់ (Next Steps)

នៅក្នុងជំពូកបន្ទាប់ យើងអាចរៀនអំពី៖

- 💬 **Comments & Replies System** – អនុញ្ញាតឱ្យ Users បញ្ចេញមតិលើអត្ថបទ
- 🏷️ **Tags System** – បន្ថែម Tags សម្រាប់អត្ថបទ ជាមួយ Autocomplete
- 🔔 **Email Notifications** – ផ្ញើ Email នៅពេលអត្ថបទថ្មីត្រូវបានបង្ហោះ
- 📊 **Analytics Dashboard** – បង្ហាញ Statistics សម្រាប់ Admin
- 🔍 **Full-Text Search** – ប្រើ Laravel Scout ជាមួយ Algolia/Meilisearch
- 📧 **Newsletter Subscription** – អនុញ្ញាតឱ្យ Visitors Subscribe

---

**សំណួរ ឬបញ្ហា?** សូមសាកល្បងអនុវត្តជំហានទាំងអស់ខាងលើ ហើយធ្វើតេស្តឱ្យបានគ្រប់ជ្រុងជ្រោយ។ សូមអបអរសាទរ! 🎉 អ្នកបានបង្កើត Role-based Authorization System និង Favorites System រួចរាល់ហើយ! 🚀
