# Chapter 11: បង្ហាញអត្ថបទជាសាធារណៈ (Public Blog Pages)

## 🎯 គោលដៅនៃជំពូកនេះ

នៅក្នុងជំពូកមុន យើងបានរៀនបន្ថែមរូបភាពបង្ហាញសម្រាប់អត្ថបទរួចហើយ។ ឥឡូវនេះយើងនឹងបង្កើតទំព័រសាធារណៈ ដើម្បីឱ្យអ្នកទស្សនា (visitors) អាចមើលអត្ថបទបាន។

នៅក្នុងជំពូកនេះ យើងនឹងរៀន:

- ការបង្កើត Volt component សម្រាប់ទំព័រ blogs listing
- ការទាញយកអត្ថបទពី database ដែលបានបោះផ្សាយ (published)
- ការបង្ហាញរូបភាពបង្ហាញ និង meta information
- ការបង្កើតទំព័រលម្អិត (detail page) សម្រាប់អត្ថបទ
- ការប្រើ Route Model Binding សម្រាប់ blog detail
- ការគណនា Reading Time (ពេលវេលាអាន)
- ការរាប់ចំនួន views (view counter)
- ការបន្ថែម SEO meta tags

---

## 📚 ការយល់ដឹងមូលដ្ឋាន

### ១. Public vs Admin Pages

**Admin Pages (ដែលយើងបានធ្វើរួច):**

- Route middleware: `auth`
- URL: `/blogs/manage`, `/blogs/create`, `/blogs/{blog}/edit`
- គោលបំណង: គ្រប់គ្រងអត្ថបទ (CRUD operations)

**Public Pages (ដែលយើងនឹងធ្វើឥឡូវ):**

- Route middleware: គ្មាន (accessible by everyone)
- URL: `/blogs`, `/blogs/{blog:slug}`
- គោលបំណង: បង្ហាញអត្ថបទទៅអ្នកទស្សនា

### ២. Published Blogs Only

នៅទំព័រសាធារណៈ យើងបង្ហាញតែអត្ថបទដែល:

- `status = 'published'`
- `published_at <= now()`

```php
$blogs = Blog::where('status', 'published')
    ->whereNotNull('published_at')
    ->where('published_at', '<=', now())
    ->latest('published_at')
    ->paginate(6);
```

### ៣. Slug-based URLs (SEO Friendly)

**❌ មិនល្អ:**

```
https://it-blog.test/blogs/5
```

**✅ ល្អ (SEO Friendly):**

```
https://it-blog.test/blogs/laravel-13-for-beginners
```

Laravel ផ្តល់ជូន Route Model Binding ជាមួយ custom key:

```php
Route::get('/blogs/{blog:slug}', ...);
```

Laravel នឹងស្វែងរក Blog ដោយ `slug` ជំនួស `id`។

### ៤. Reading Time Calculation

គណនាពេលវេលាអាន (average reading speed: 200 words/minute):

```php
public function getReadingTimeAttribute(): int
{
    $wordCount = str_word_count(strip_tags($this->content));
    $minutes = ceil($wordCount / 200);
    return max(1, $minutes); // យ៉ាងតិច 1 នាទី
}
```

### ៥. View Counter

រាប់ចំនួនដងដែលអត្ថបទត្រូវបានមើល:

```php
// Increment views count
$blog->increment('views_count');
```

ប៉ុន្តែត្រូវប្រយ័ត្នមិនឱ្យរាប់ម្តងៗពេលអ្នកប្រើ refresh page។ យើងនឹងប្រើ session ដើម្បី track។

### ៦. SEO Meta Tags

បន្ថែម meta tags ក្នុង `<head>` សម្រាប់ SEO:

```html
<title>{{ $blog->title }} - IT Blog</title>
<meta name="description" content="{{ $blog->excerpt }}" />
<meta
    name="keywords"
    content="{{ $blog->category->name }}, Laravel, Programming"
/>

<!-- Open Graph (Facebook) -->
<meta property="og:title" content="{{ $blog->title }}" />
<meta property="og:description" content="{{ $blog->excerpt }}" />
<meta
    property="og:image"
    content="{{ asset('storage/' . $blog->featured_image) }}"
/>

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="{{ $blog->title }}" />
<meta name="twitter:description" content="{{ $blog->excerpt }}" />
```

---

## 🛠️ ការអនុវត្តជាជំហាន

### ជំហានទី ១: បន្ថែម Accessor ទៅ Blog Model

បើកឯកសារ `app/Models/Blog.php` ហើយបន្ថែម accessor methods:

```php
<?php

namespace App\Models;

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
        'featured_image',
        'excerpt',
        'content',
        'status',
        'published_at',
        'views_count',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // ✨ Accessors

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
}
```

---

### ជំហានទី ២: បង្កើត Volt Component សម្រាប់ Blogs Listing

បង្កើត Volt component ថ្មីសម្រាប់ public blogs listing:

```bash
php artisan make:volt pages/blogs --class
```

**Output:**

```
  INFO  Volt component [resources/views/livewire/pages/blogs.blade.php] created successfully.
```

បើកឯកសារ `resources/views/livewire/pages/blogs.blade.php` ហើយសរសេរ:

```php
<?php

use Livewire\Volt\Component;
use Livewire\Attributes\{Computed, Title, Url, Layout};
use Livewire\WithPagination;
use App\Models\Blog;

new
#[Title('អត្ថបទទាំងអស់ - IT Blog')]
#[Layout('layouts.web')]
class extends Component {
    use WithPagination;

    #[Url(as: 'category')]
    public string $categoryFilter = '';

    #[Url(as: 'q')]
    public string $search = '';

    /**
     * ទាញយកអត្ថបទទាំងអស់ដែលបានបោះផ្សាយ
     */
    #[Computed]
    public function blogs()
    {
        $query = Blog::query()
            ->published()
            ->with(['category', 'user']);

        // Filter by category
        if ($this->categoryFilter) {
            $query->whereHas('category', function ($q) {
                $q->where('slug', $this->categoryFilter);
            });
        }

        // Search
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('excerpt', 'like', '%' . $this->search . '%')
                    ->orWhere('content', 'like', '%' . $this->search . '%');
            });
        }

        return $query->latest('published_at')->paginate(6);
    }

    /**
     * ទាញយក categories សម្រាប់ filter
     */
    #[Computed]
    public function categories()
    {
        return \App\Models\Category::orderBy('name')->get();
    }

    /**
     * Reset filters
     */
    public function resetFilters(): void
    {
        $this->categoryFilter = '';
        $this->search = '';
        $this->resetPage();
    }

    /**
     * Update page number when search changes
     */
    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter(): void
    {
        $this->resetPage();
    }
 }; ?>

<div>

    {{-- Hero Section --}}
    <section class="py-24 bg-zinc-50 border-b border-zinc-100 text-center">
        <div class="max-w-3xl mx-auto px-4">
            <h1 class="text-6xl font-black tracking-tight text-zinc-900 mb-6 leading-tight">
                អត្ថបទទាំងអស់
            </h1>
            <p class="text-xl text-zinc-500 leading-relaxed max-w-2xl mx-auto">
                ស្វែងយល់ពីបច្ចេកវិទ្យាថ្មីៗ ការអភិវឌ្ឍន៍កម្មវិធី
                និងគន្លឹះក្នុងការសរសេរកូដពីអ្នកជំនាញ។
            </p>

            {{-- Search Bar --}}
            <div class="mt-8 max-w-2xl mx-auto">
                <div class="relative">
                    <input
                        type="text"
                        wire:model.live.debounce.300ms="search"
                        placeholder="ស្វែងរកអត្ថបទ..."
                        class="w-full px-6 py-4 rounded-full border-2 border-zinc-200 focus:border-indigo-500 focus:outline-none text-lg"
                    >
                    <div class="absolute right-4 top-1/2 -translate-y-1/2">
                        @if ($search)
                            <button wire:click="$set('search', '')" class="text-zinc-400 hover:text-zinc-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        @else
                            <svg class="w-5 h-5 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Category Filter --}}
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <button
                    wire:click="$set('categoryFilter', '')"
                    class="px-4 py-2 rounded-full text-sm font-medium transition-colors
                        {{ $categoryFilter === '' ? 'bg-indigo-600 text-white' : 'bg-white text-zinc-600 hover:bg-zinc-100' }}"
                >
                    ទាំងអស់
                </button>

                @foreach($this->categories as $category)
                    <button
                        wire:click="$set('categoryFilter', '{{ $category->slug }}')"
                        class="px-4 py-2 rounded-full text-sm font-medium transition-colors
                            {{ $categoryFilter === $category->slug ? 'bg-indigo-600 text-white' : 'bg-white text-zinc-600 hover:bg-zinc-100' }}"
                    >
                        {{ $category->name }}
                    </button>
                @endforeach
            </div>

            {{-- Active Filters --}}
            @if ($search || $categoryFilter)
                <div class="mt-4">
                    <button
                        wire:click="resetFilters"
                        class="text-sm text-indigo-600 hover:text-indigo-700 font-medium"
                    >
                        សម្អាត Filter ទាំងអស់
                    </button>
                </div>
            @endif
        </div>
    </section>

    {{-- Blog Feed --}}
    <section class="max-w-5xl mx-auto px-4 py-24">

        @if($this->blogs->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-16">

                @foreach($this->blogs as $blog)
                    <article class="blog-card group cursor-pointer" wire:key="blog-{{ $blog->id }}">

                        {{-- Featured Image --}}
                        <a href="{{ route('blog.show', $blog->slug) }}" wire:navigate>
                            <div class="aspect-video bg-zinc-100 rounded-3xl mb-8 overflow-hidden border border-zinc-100">
                                @if($blog->featured_image)
                                    <img
                                        src="{{ asset('storage/' . $blog->featured_image) }}"
                                        alt="{{ $blog->title }}"
                                        class="blog-card-image w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="blog-card-image w-full h-full bg-gradient-to-br from-indigo-50 to-zinc-100 flex items-center justify-center">
                                        <span class="text-zinc-300 text-5xl font-black italic tracking-tighter opacity-50">
                                            {{ strtoupper(substr($blog->category->name, 0, 4)) }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </a>

                        {{-- Meta Info --}}
                        <div class="flex items-center space-x-3 text-zinc-400 text-[10px] font-bold uppercase tracking-[0.2em] mb-4">
                            <span class="text-indigo-600">{{ $blog->category->name }}</span>
                            <span class="text-zinc-200">&bull;</span>
                            <span>{{ $blog->published_date }}</span>
                            <span class="text-zinc-200">&bull;</span>
                            <span>{{ $blog->reading_time }} min read</span>
                        </div>

                        {{-- Title --}}
                        <h2 class="text-3xl font-bold text-zinc-900 mb-4 group-hover:text-indigo-600 transition-colors leading-tight">
                            <a href="{{ route('blog.show', $blog->slug) }}" class="no-underline" wire:navigate>
                                {{ $blog->title }}
                            </a>
                        </h2>

                        {{-- Excerpt --}}
                        <p class="text-zinc-500 text-lg leading-relaxed mb-6 line-clamp-2">
                            {{ $blog->excerpt_display }}
                        </p>

                        {{-- Read More Link --}}
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2 group/btn">
                                <a
                                    href="{{ route('blog.show', $blog->slug) }}"
                                    wire:navigate
                                    class="text-sm font-bold border-b-2 border-zinc-900 pb-1 no-underline hover:text-indigo-600 hover:border-indigo-600 transition-all uppercase tracking-widest"
                                >
                                    អានបន្ត
                                </a>
                                <span class="group-hover/btn:translate-x-1 transition-transform">
                                    &rarr;
                                </span>
                            </div>

                            {{-- View Count --}}
                            <div class="flex items-center space-x-1 text-zinc-400 text-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <span>{{ number_format($blog->views_count) }}</span>
                            </div>
                        </div>

                    </article>
                @endforeach

            </div>

            {{-- Pagination --}}
            @if($this->blogs->hasPages())
                <div class="mt-16">
                    {{ $this->blogs->links() }}
                </div>
            @endif

        @else
            {{-- Empty State --}}
            <div class="text-center py-20">
                <svg class="w-24 h-24 text-zinc-300 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="text-2xl font-bold text-zinc-900 mb-2">មិនឃើញអត្ថបទ</h3>
                <p class="text-zinc-500 mb-6">សូមសាកល្បងផ្លាស់ប្តូរ filter ឬ search term របស់អ្នក។</p>
                <button
                    wire:click="resetFilters"
                    class="px-6 py-3 bg-indigo-600 text-white rounded-full font-medium hover:bg-indigo-700 transition-colors"
                >
                    សម្អាត Filters
                </button>
            </div>
        @endif

    </section>

</div>
```

---

### ជំហានទី ៣: ធ្វើបច្ចុប្បន្នភាព Route សម្រាប់ Blogs Listing

បើកឯកសារ `routes/web.php` ហើយកែប្រែ blogs route:

```php
<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::view('/', 'welcome')->name('home');

// ✨ ផ្លាស់ប្តូរពី static view ទៅជា Volt component
Volt::route('/blogs', 'pages.blogs')->name('blogs');

// ... existing authenticated routes ...
```

---

### ជំហានទី ៤: លុបឯកសារ Static Blogs Page

លុបឯកសារចាស់ `resources/views/pages/blogs.blade.php`:

```bash
rm resources/views/pages/blogs.blade.php
```

---

### ជំហានទី ៥: បង្កើត Blog Detail Page (Show Component)

បង្កើត Volt component សម្រាប់បង្ហាញអត្ថបទពេញលេញ:

```bash
php artisan make:volt pages/blog-show --class
```

បើកឯកសារ `resources/views/livewire/pages/blog-show.blade.php` ហើយសរសេរ:

```php
<?php

use Livewire\Volt\Component;
use Livewire\Attributes\{Layout, Title};
use App\Models\Blog;
use Illuminate\Support\Facades\Session;

new
#[Title('អត្ថបទ - IT Blog')]
#[Layout('layouts.web')]
class extends Component {
    public Blog $blog;

    /**
     * Mount component ហើយរាប់ views
     */
    public function mount(Blog $blog): void
    {
        // ពិនិត្យថា blog ត្រូវបានបោះផ្សាយ
        if ($blog->status !== 'published' || !$blog->published_at) {
            abort(404);
        }

        $this->blog = $blog;

        // រាប់ views (ម្តងក្នុងមួយ session)
        $sessionKey = 'blog_viewed_' . $blog->id;

        if (!Session::has($sessionKey)) {
            $blog->increment('views_count');
            Session::put($sessionKey, true);
        }
    }

    /**
     * ទាញយកអត្ថបទដែលពាក់ព័ន្ធ (related posts)
     */
    public function getRelatedPostsProperty()
    {
        return Blog::published()
            ->where('id', '!=', $this->blog->id)
            ->where('category_id', $this->blog->category_id)
            ->latest('published_at')
            ->take(2)
            ->get();
    }

    /**
     * Dynamic page title
     */
    public function title(): string
    {
        return $this->blog->title . ' - IT Blog';
    }
}; ?>

@php
    // SEO Meta Tags
    $pageTitle = $blog->title . ' - IT Blog';
    $pageDescription = $blog->excerpt_display;
    $pageImage = $blog->featured_image ? asset('storage/' . $blog->featured_image) : null;
@endphp

<div>

    {{-- SEO Meta Tags --}}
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
        <meta property="og:url" content="{{ url()->current() }}">

        <!-- Twitter -->
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $blog->title }}">
        <meta name="twitter:description" content="{{ $pageDescription }}">
        @if($pageImage)
            <meta name="twitter:image" content="{{ $pageImage }}">
        @endif

        <!-- Article Meta -->
        <meta property="article:published_time" content="{{ $blog->published_at?->toIso8601String() }}">
        <meta property="article:author" content="{{ $blog->user->name }}">
        <meta property="article:section" content="{{ $blog->category->name }}">
    @endpush

    {{-- Article Header --}}
    <article class="max-w-4xl mx-auto px-4 py-12">

        {{-- Breadcrumb --}}
        <nav class="flex items-center space-x-2 text-sm text-zinc-500 mb-8">
            <a href="{{ route('home') }}" class="hover:text-indigo-600" wire:navigate>ទំព័រដើម</a>
            <span>/</span>
            <a href="{{ route('blogs') }}" class="hover:text-indigo-600" wire:navigate>អត្ថបទ</a>
            <span>/</span>
            <span class="text-zinc-900">{{ $blog->title }}</span>
        </nav>

        {{-- Category Badge --}}
        <div class="mb-6">
            <a
                href="{{ route('blogs', ['category' => $blog->category->slug]) }}"
                wire:navigate
                class="inline-block px-4 py-2 bg-indigo-100 text-indigo-700 rounded-full text-sm font-semibold hover:bg-indigo-200 transition-colors"
            >
                {{ $blog->category->name }}
            </a>
        </div>

        {{-- Title --}}
        <h1 class="text-5xl md:text-6xl font-black text-zinc-900 leading-tight mb-6">
            {{ $blog->title }}
        </h1>

        {{-- Excerpt --}}
        @if($blog->excerpt)
            <p class="text-xl text-zinc-600 leading-relaxed mb-8">
                {{ $blog->excerpt }}
            </p>
        @endif

        {{-- Meta Info --}}
        <div class="flex flex-wrap items-center gap-6 text-zinc-500 mb-12 pb-8 border-b border-zinc-200">
            {{-- Author --}}
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-gradient-to-br from-indigo-400 to-violet-500 rounded-full flex items-center justify-center text-white font-bold">
                    {{ strtoupper(substr($blog->user->name, 0, 2)) }}
                </div>
                <div>
                    <div class="text-sm font-semibold text-zinc-900">{{ $blog->user->name }}</div>
                    <div class="text-xs text-zinc-500">អ្នកនិពន្ធ</div>
                </div>
            </div>

            {{-- Published Date --}}
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span>{{ $blog->published_date }}</span>
            </div>

            {{-- Reading Time --}}
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ $blog->reading_time }} នាទី</span>
            </div>

            {{-- View Count --}}
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <span>{{ number_format($blog->views_count) }} views</span>
            </div>
        </div>

        {{-- Featured Image --}}
        @if($blog->featured_image)
            <div class="mb-12 rounded-3xl overflow-hidden">
                <img
                    src="{{ asset('storage/' . $blog->featured_image) }}"
                    alt="{{ $blog->title }}"
                    class="w-full h-auto"
                >
            </div>
        @endif

        {{-- Content --}}
        <div class="prose prose-lg prose-zinc max-w-none mb-16">
            {!! nl2br(e($blog->content)) !!}
        </div>

        {{-- Share Buttons --}}
        <div class="mb-16 pb-8 border-b border-zinc-200">
            <h3 class="text-lg font-bold text-zinc-900 mb-4">ចែករំលែក:</h3>
            <div class="flex flex-wrap gap-3">
                {{-- Facebook --}}
                <a
                    href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                    target="_blank"
                    class="px-6 py-3 bg-blue-600 text-white rounded-full font-medium hover:bg-blue-700 transition-colors flex items-center space-x-2"
                >
                    <span>Facebook</span>
                </a>

                {{-- Twitter --}}
                <a
                    href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($blog->title) }}"
                    target="_blank"
                    class="px-6 py-3 bg-sky-500 text-white rounded-full font-medium hover:bg-sky-600 transition-colors flex items-center space-x-2"
                >
                    <span>Twitter</span>
                </a>

                {{-- Copy Link --}}
                <button
                    onclick="navigator.clipboard.writeText('{{ url()->current() }}'); alert('Link បានចម្លង!')"
                    class="px-6 py-3 bg-zinc-200 text-zinc-700 rounded-full font-medium hover:bg-zinc-300 transition-colors flex items-center space-x-2"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                    </svg>
                    <span>ចម្លង Link</span>
                </button>
            </div>
        </div>

    </article>

    {{-- Related Posts --}}
    @if($this->relatedPosts->count() > 0)
        <section class="bg-zinc-50 py-20">
            <div class="max-w-5xl mx-auto px-4">
                <h2 class="text-3xl font-bold text-zinc-900 mb-12">អត្ថបទដែលពាក់ព័ន្ធ</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                    @foreach($this->relatedPosts as $relatedBlog)
                        <article class="group cursor-pointer" wire:key="related-{{ $relatedBlog->id }}">
                            <a href="{{ route('blog.show', $relatedBlog->slug) }}" wire:navigate>
                                <div class="aspect-video bg-zinc-100 rounded-2xl mb-6 overflow-hidden">
                                    @if($relatedBlog->featured_image)
                                        <img
                                            src="{{ asset('storage/' . $relatedBlog->featured_image) }}"
                                            alt="{{ $relatedBlog->title }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                            loading="lazy"
                                        >
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-indigo-50 to-zinc-100 flex items-center justify-center">
                                            <span class="text-zinc-300 text-3xl font-black">
                                                {{ strtoupper(substr($relatedBlog->category->name, 0, 4)) }}
                                            </span>
                                        </div>
                                    @endif
                                </div>

                                <div class="text-xs text-indigo-600 font-semibold uppercase mb-2">
                                    {{ $relatedBlog->category->name }}
                                </div>

                                <h3 class="text-2xl font-bold text-zinc-900 mb-3 group-hover:text-indigo-600 transition-colors">
                                    {{ $relatedBlog->title }}
                                </h3>

                                <p class="text-zinc-500 mb-4 line-clamp-2">
                                    {{ $relatedBlog->excerpt_display }}
                                </p>

                                <div class="text-sm text-zinc-400">
                                    {{ $relatedBlog->published_date }} &bull; {{ $relatedBlog->reading_time }} នាទី
                                </div>
                            </a>
                        </article>
                    @endforeach
                </div>

                <div class="text-center mt-12">
                    <a
                        href="{{ route('blogs') }}"
                        wire:navigate
                        class="inline-block px-8 py-4 bg-indigo-600 text-white rounded-full font-semibold hover:bg-indigo-700 transition-colors"
                    >
                        មើលអត្ថបទទាំងអស់
                    </a>
                </div>
            </div>
        </section>
    @endif

</div>
```

---

### ជំហានទី ៦: បន្ថែម Route សម្រាប់ Blog Detail

បើកឯកសារ `routes/web.php` ហើយបន្ថែម route:

```php
<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::view('/', 'welcome')->name('home');

// Blogs listing
Volt::route('/blogs', 'pages.blogs')->name('blogs');

// ✨ Blog detail page (ប្រើ slug-based routing)
Volt::route('/blogs/{blog:slug}', 'pages.blog-show')->name('blog.show');

// ... existing authenticated routes ...
```

**ចំណាំ:** `{blog:slug}` មានន័យថា Laravel នឹងស្វែងរក Blog ដោយ `slug` column ជំនួស `id`។

---

### ជំហានទី ៧: ធ្វើបច្ចុប្បន្នភាព Web Layout (បន្ថែម @stack('meta'))

បើកឯកសារ `resources/views/layouts/web.blade.php` ហើយបន្ថែម `@stack('meta')` ក្នុង `<head>`:

```blade
<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'IT Blog - ចំណេះដឹងបច្ចេកវិទ្យា' }}</title>

    {{-- ✨ Meta Tags Stack --}}
    @stack('meta')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <!-- existing content -->
</body>
</html>
```

---

## 🧪 ការធ្វើតេស្តគ្រប់ជ្រុងជ្រោយ

### តេស្តទី ១: Blogs Listing Page Load

**ជំហាន:**

1. ចូលទៅកាន់: `https://it-blog.test/blogs`
2. ពិនិត្យមើលទំព័រ

**សាកល្បងឱ្យឃើញ:**

- ✅ បង្ហាញតែអត្ថបទដែល published
- ✅ រូបភាពបង្ហាញត្រឹមត្រូវ (ឬ placeholder)
- ✅ Category, date, reading time បង្ហាញត្រឹមត្រូវ
- ✅ View count បង្ហាញត្រឹមត្រូវ
- ✅ Excerpt បង្ហាញត្រឹមត្រូវ
- ✅ មាន 6 blogs per page (pagination)
- ✅ Search bar និង category filters បង្ហាញ

---

### តេស្តទី ២: Search Functionality

**ជំហាន:**

1. បញ្ចូល keyword ក្នុង search bar
2. រង់ចាំ 300ms (debounce)
3. ពិនិត្យមើល results

**សាកល្បងឱ្យឃើញ:**

- ✅ Filter blogs តាម keyword
- ✅ Search ក្នុង title, excerpt, និង content
- ✅ បង្ហាញ "X" button ដើម្បីលុប search
- ✅ URL updated with `?q=keyword`
- ✅ ចុច "X" reset search

---

### តេស្តទី ៣: Category Filter

**ជំហាន:**

1. ចុចលើ category button មួយ
2. ពិនិត្យមើល results

**សាកល្បងឱ្យឃើញ:**

- ✅ បង្ហាញតែអត្ថបទពី category នោះ
- ✅ Button active (indigo background)
- ✅ URL updated with `?category=slug`
- ✅ ចុច "ទាំងអស់" reset filter

---

### តេស្តទី ៤: Pagination

**ជំហាន:**

1. ប្រសិនបើមានអត្ថបទច្រើនជាង 6
2. Scroll ទៅខាងក្រោម
3. ចុច "Next" page

**សាកល្បងឱ្យឃើញ:**

- ✅ បង្ហាញ pagination links
- ✅ Navigate ទៅ page 2 ដោយគ្មាន full reload (Livewire pagination)
- ✅ Scroll to top បន្ទាប់ពី navigate

---

### តេស្តទី ៥: Blog Detail Page Load

**ជំហាន:**

1. ចុច "អានបន្ត" លើ blog card
2. ពិនិត្យមើលទំព័រលម្អិត

**សាកល្បងឱ្យឃើញ:**

- ✅ URL ជា `/blogs/blog-slug` (slug-based)
- ✅ Page title ត្រឹមត្រូវ
- ✅ Breadcrumb បង្ហាញ
- ✅ Category badge បង្ហាញ
- ✅ Title, excerpt បង្ហាញ
- ✅ Author info បង្ហាញ
- ✅ Published date, reading time, view count បង្ហាញ
- ✅ Featured image បង្ហាញពេញ width
- ✅ Content បង្ហាញគ្រប់គ្រាន់
- ✅ Share buttons បង្ហាញ

---

### តេស្តទី ៦: View Counter

**ជំហាន:**

1. ចុចមើល blog ដែលមាន view count = 10
2. Refresh page ច្រើនដង
3. ពិនិត្យ view count

**សាកល្បងឱ្យឃើញ:**

- ✅ ដងទីមួយ: view count increment ទៅ 11
- ✅ Refresh page: view count នៅតែ 11 (មិន increment)
- ✅ បើកក្នុង incognito window: view count increment ទៅ 12
- ✅ Session tracking ដំណើរការត្រឹមត្រូវ

---

### តេស្តទី ៧: Related Posts

**ជំហាន:**

1. មើល blog ដែលមាន category = "Laravel"
2. Scroll ទៅ "អត្ថបទដែលពាក់ព័ន្ធ" section

**សាកល្បងឱ្យឃើញ:**

- ✅ បង្ហាញ blogs ពី category ដូចគ្នា (max 2)
- ✅ មិនបង្ហាញ blog បច្ចុប្បន្ន
- ✅ ចុចលើ related blog navigate ត្រឹមត្រូវ

---

### តេស្តទី ៨: SEO Meta Tags

**ជំហាន:**

1. បើក blog detail page
2. បើក browser inspector (F12)
3. ពិនិត្យ `<head>` section

**សាកល្បងឱ្យឃើញ:**

- ✅ `<title>` មាន blog title
- ✅ `<meta name="description">` មាន excerpt
- ✅ Open Graph tags បង្ហាញ (og:title, og:image, etc.)
- ✅ Twitter Card tags បង្ហាញ
- ✅ Article meta tags បង្ហាញ (published_time, author, section)

**សាកល្បង Facebook Share Preview:**

1. ទៅ [Facebook Sharing Debugger](https://developers.facebook.com/tools/debug/)
2. បញ្ចូល blog URL
3. ចុច "Debug"

**សាកល្បងឱ្យឃើញ:**

- ✅ Title, description, image បង្ហាញត្រឹមត្រូវ

---

### តេស្តទី ៩: Share Buttons

**ជំហាន:**

1. ចុច "Facebook" share button
2. ពិនិត្យថាបើក Facebook sharing dialog
3. ចុច "Copy Link" button

**សាកល្បងឱ្យឃើញ:**

- ✅ Facebook share opens new window with correct URL
- ✅ Twitter share opens new window with tweet pre-filled
- ✅ Copy Link shows alert and copies URL to clipboard

---

### តេស្តទី ១០: Draft Blogs Not Visible

**ជំហាន:**

1. បង្កើត blog ជាមួយ status = "draft"
2. ចូលទៅ `/blogs` page
3. សាកល្បងចូល direct URL: `/blogs/draft-blog-slug`

**សាកល្បងឱ្យឃើញ:**

- ✅ Draft blog មិនបង្ហាញក្នុង listing
- ✅ Direct URL បង្ហាញ 404 error

---

### តេស្តទី ១១: Empty State

**ជំហាន:**

1. Search keyword ដែលមិនមាន results
2. ឬ filter category ដែលមិនមាន published blogs

**សាកល្បងឱ្យឃើញ:**

- ✅ បង្ហាញ empty state message
- ✅ មាន "សម្អាត Filters" button
- ✅ ចុច button reset filters

---

## 🎨 បន្ថែមលក្ខណៈពិសេស (Optional)

### ១. Table of Contents (TOC)

បង្កើត TOC ដោយស្វ័យប្រវត្តិពី headings ក្នុង content:

```php
// ក្នុង Blog Model
public function getTableOfContentsAttribute(): array
{
    preg_match_all('/<h([2-3])>(.*?)<\/h\1>/', $this->content, $matches);

    $toc = [];
    foreach ($matches[2] as $index => $heading) {
        $toc[] = [
            'level' => $matches[1][$index],
            'text' => strip_tags($heading),
            'id' => Str::slug(strip_tags($heading)),
        ];
    }

    return $toc;
}
```

```blade
{{-- បង្ហាញ TOC --}}
@if(count($blog->table_of_contents) > 0)
    <aside class="sticky top-8">
        <h3 class="font-bold mb-4">មាតិកា</h3>
        <ul class="space-y-2">
            @foreach($blog->table_of_contents as $item)
                <li class="{{ $item['level'] == 3 ? 'ml-4' : '' }}">
                    <a href="#{{ $item['id'] }}" class="text-zinc-600 hover:text-indigo-600">
                        {{ $item['text'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </aside>
@endif
```

---

### ២. Reading Progress Bar

បង្ហាញ progress bar នៅ top នៃទំព័រ:

```blade
<div
    x-data="{
        progress: 0,
        updateProgress() {
            const scrollTop = window.pageYOffset;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            this.progress = (scrollTop / docHeight) * 100;
        }
    }"
    x-init="window.addEventListener('scroll', () => updateProgress())"
    class="fixed top-0 left-0 right-0 h-1 bg-zinc-200 z-50"
>
    <div
        class="h-full bg-indigo-600 transition-all duration-150"
        :style="`width: ${progress}%`"
    ></div>
</div>
```

---

### ៣. Comments System (Basic)

បន្ថែម comments table និង functionality:

**Migration:**

```bash
php artisan make:migration create_comments_table
```

```php
Schema::create('comments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('blog_id')->constrained()->cascadeOnDelete();
    $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
    $table->string('author_name')->nullable(); // សម្រាប់ anonymous comments
    $table->string('author_email')->nullable();
    $table->text('content');
    $table->boolean('is_approved')->default(false);
    $table->timestamps();
});
```

**Comment Form:**

```blade
<livewire:comment-form :blog="$blog" />
```

---

### ៤. Like/Reaction System

អនុញ្ញាតឱ្យអ្នកប្រើ "like" blogs:

```bash
php artisan make:migration add_likes_count_to_blogs_table
```

```php
Schema::table('blogs', function (Blueprint $table) {
    $table->unsignedInteger('likes_count')->default(0);
});
```

```blade
<button
    wire:click="toggleLike"
    class="flex items-center space-x-2"
>
    <svg class="w-6 h-6 {{ $liked ? 'fill-red-500 text-red-500' : 'text-zinc-400' }}">
        <!-- heart icon -->
    </svg>
    <span>{{ $blog->likes_count }}</span>
</button>
```

---

### ៥. Social Share Counter

រាប់ចំនួន shares នៅលើ social media:

```bash
php artisan make:migration add_shares_count_to_blogs_table
```

```php
Schema::table('blogs', function (Blueprint $table) {
    $table->unsignedInteger('facebook_shares')->default(0);
    $table->unsignedInteger('twitter_shares')->default(0);
});
```

---

### ៦. Print View

បន្ថែម print-friendly view:

```blade
<button onclick="window.print()" class="px-4 py-2 border rounded-lg">
    <svg class="w-5 h-5"><!-- printer icon --></svg>
    Print
</button>

<style>
@media print {
    /* លាក់ elements ដែលមិនចាំបាច់ */
    nav, footer, .share-buttons { display: none; }
}
</style>
```

---

### ៧. Estimated Read Time with Progress

បង្ហាញពេលវេលាអានដែលនៅសល់:

```blade
<div
    x-data="{
        totalWords: {{ str_word_count(strip_tags($blog->content)) }},
        wordsPerMinute: 200,
        calculateTimeLeft() {
            const scrollPercent = (window.pageYOffset / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
            const wordsRead = (this.totalWords * scrollPercent) / 100;
            const wordsLeft = this.totalWords - wordsRead;
            return Math.ceil(wordsLeft / this.wordsPerMinute);
        }
    }"
    class="sticky top-4 p-4 bg-zinc-100 rounded-lg"
>
    <div x-text="`នៅសល់: ${calculateTimeLeft()} នាទី`"></div>
</div>
```

---

## ✅ Best Practices និង Tips

### ១. ប្រើ Eager Loading

```php
// ✅ ល្អ - prevent N+1 queries
$blogs = Blog::with(['category', 'user'])->get();

// ❌ មិនល្អ - N+1 problem
$blogs = Blog::all(); // queries category & user ម្តងមួយ blog
```

### ២. Cache expensive queries

```php
// ✅ Cache category list (កម្រផ្លាស់ប្តូរ)
$categories = Cache::remember('categories', 3600, function () {
    return Category::orderBy('name')->get();
});
```

### ៣. Use Scopes for reusability

```php
// ✅ ល្អ - reusable scope
Blog::published()->latest('published_at')->get();

// ❌ កំហុស - duplicate code
Blog::where('status', 'published')
    ->whereNotNull('published_at')
    ->latest('published_at')
    ->get();
```

### ៤. SEO-friendly slugs

```php
// ✅ ល្អ
'slug' => 'laravel-13-for-beginners'

// ❌ មិនល្អ
'slug' => 'Laravel 13 for Beginners!!!' // មាន special characters
```

### ៥. Validate slug uniqueness

```php
'slug' => 'required|unique:blogs,slug|regex:/^[a-z0-9-]+$/'
```

### ៦. Handle missing featured image gracefully

```blade
{{-- ✅ ល្អ - fallback to placeholder --}}
@if($blog->featured_image)
    <img src="{{ asset('storage/' . $blog->featured_image) }}">
@else
    <div class="placeholder"><!-- gradient or icon --></div>
@endif
```

### ៧. Use lazy loading for images

```blade
<img src="..." loading="lazy" alt="...">
```

### ៨. Add structured data (JSON-LD)

```blade
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BlogPosting",
  "headline": "{{ $blog->title }}",
  "image": "{{ asset('storage/' . $blog->featured_image) }}",
  "datePublished": "{{ $blog->published_at->toIso8601String() }}",
  "author": {
    "@type": "Person",
    "name": "{{ $blog->user->name }}"
  }
}
</script>
```

---

## ⚠️ កំហុសញឹកញាប់

### ១. បង្ហាញ draft blogs ជា public

```php
// ❌ កំហុស - បង្ហាញទាំង draft
$blogs = Blog::all();

// ✅ ត្រឹមត្រូវ - តែ published
$blogs = Blog::published()->get();
```

### ២. N+1 Query Problem

```php
// ❌ កំហុស
@foreach($blogs as $blog)
    {{ $blog->category->name }} {{-- query per blog --}}
@endforeach

// ✅ ត្រឹមត្រូវ
$blogs = Blog::with('category')->get();
@foreach($blogs as $blog)
    {{ $blog->category->name }}
@endforeach
```

### ៣. មិន sanitize content

```blade
{{-- ❌ ចោទជា XSS vulnerability --}}
{!! $blog->content !!}

{{-- ✅ ត្រឹមត្រូវ - escape HTML ប៉ុន្តែរក្សា line breaks --}}
{!! nl2br(e($blog->content)) !!}
```

### ៤. ភ្លេច 404 for unpublished blogs

```php
// ❌ កំហុស
public function mount(Blog $blog) {
    $this->blog = $blog; // អាចមើល draft បាន
}

// ✅ ត្រឹមត្រូវ
public function mount(Blog $blog) {
    if ($blog->status !== 'published') {
        abort(404);
    }
    $this->blog = $blog;
}
```

### ៥. View counter រាប់ម្តងៗ

```php
// ❌ កំហុស - រាប់រាល់ពេល page load
$blog->increment('views_count');

// ✅ ត្រឹមត្រូវ - ម្តងក្នុង session
if (!Session::has('blog_viewed_' . $blog->id)) {
    $blog->increment('views_count');
    Session::put('blog_viewed_' . $blog->id, true);
}
```

### ៦. ភ្លេច meta tags

```blade
{{-- ❌ មិនល្អ សម្រាប់ SEO --}}
<title>IT Blog</title>

{{-- ✅ ល្អ - dynamic meta tags --}}
<title>{{ $blog->title }} - IT Blog</title>
<meta name="description" content="{{ $blog->excerpt }}">
```

### ៧. hardcode URLs

```blade
{{-- ❌ កំហុស --}}
<a href="/blogs/{{ $blog->slug }}">

{{-- ✅ ត្រឹមត្រូវ --}}
<a href="{{ route('blog.show', $blog->slug) }}">
```

---

## 🏠 លំហាត់ផ្ទះ

### ១. Blog Categories Page ⭐

បង្កើតទំព័របង្ហាញ categories ទាំងអស់:

- URL: `/categories`
- បង្ហាញ category cards ជាមួយ blog count
- ចុចលើ category filter blogs

### ២. Popular Posts Widget ⭐

បង្កើត sidebar widget បង្ហាញ top 5 popular posts (most views):

```php
public function getPopularPostsProperty() {
    return Blog::published()
        ->orderBy('views_count', 'desc')
        ->take(5)
        ->get();
}
```

### ៣. Author Profile Page ⭐⭐

បង្កើត author profile page:

- URL: `/authors/{user:name}`
- បង្ហាញ author info
- រាយ blogs របស់ author នោះ

### ៤. Full-text Search (Laravel Scout) ⭐⭐⭐

Implement full-text search ដោយ Laravel Scout:

```bash
composer require laravel/scout
php artisan vendor:publish --provider="Laravel\Scout\ScoutServiceProvider"
```

Configure Algolia/Meilisearch/Typesense។

### ៥. Newsletter Subscription ⭐⭐

បន្ថែម newsletter form:

- Email subscription form
- រក្សាទុកក្នុង database
- Send email confirmation

### ៦. Bookmark/Save for Later ⭐⭐

អនុញ្ញាតឱ្យ authenticated users bookmark blogs:

- Create `bookmarks` table (user_id, blog_id)
- "Save for Later" button
- "My Bookmarks" page

### ៧. RSS Feed ⭐⭐⭐

បង្កើត RSS feed សម្រាប់ blog:

```php
Route::get('/feed', function () {
    $blogs = Blog::published()->latest()->take(20)->get();

    return response()->view('feed.rss', compact('blogs'))
        ->header('Content-Type', 'application/xml');
});
```

---

## 📝 សង្ខេប

នៅក្នុងជំពូកនេះ យើងបានរៀន:

✅ **Public Blog Pages**

- បង្កើត Volt components សម្រាប់ public pages
- បង្ហាញតែ published blogs
- Slug-based URLs (SEO friendly)

✅ **Blogs Listing Page**

- ទាញយកអត្ថបទពី database
- Search និង category filtering
- Pagination (6 blogs per page)
- Empty state handling

✅ **Blog Detail Page**

- Route Model Binding ជាមួយ slug
- បង្ហាញ full content
- Author, meta info, reading time
- Featured image display
- Share buttons (Facebook, Twitter, Copy Link)
- Related posts section

✅ **Features Implemented**

- View counter (session-based)
- Reading time calculation
- SEO meta tags (Open Graph, Twitter Card)
- Breadcrumb navigation
- Responsive design

✅ **Best Practices**

- Eager loading (prevent N+1)
- Query scopes (reusability)
- Cache expensive queries
- SEO optimization
- Security (escape HTML, validate published status)

✅ **Optional Features**

- Table of Contents
- Reading progress bar
- Comments system
- Like/reaction system
- Print view

នៅជំពូកបន្ទាប់ យើងនឹងរៀនអំពី Advanced Features: Comments, Tags, Search Optimization, និង Analytics! 🎉

---

**ចំណាំចុងក្រោយ:**

បច្ចុប្បន្ន application របស់យើងមានមុខងារគ្រប់គ្រាន់សម្រាប់ប្រព័ន្ធ blog ពេញលេញទាំង Admin និង Public:

**មុខងារដែលមាន:**

✅ **Admin Features (Chapters 7-10):**

- Create, Read, Update, Delete blogs
- Featured image upload/manage
- Rich dashboard with statistics
- Filter, search, sort functionality

✅ **Public Features (Chapter 11):**

- Public blogs listing with search & filter
- Blog detail page with full content
- SEO optimization (meta tags, structured data)
- View counter និង reading time
- Share functionality
- Related posts

**មុខងារបន្ទាប់ (Chapter 12+):**

- 💬 Comments & Replies
- 🏷️ Tags system
- 🔍 Advanced search (full-text)
- 📊 Analytics dashboard
- 📧 Email notifications
- 🌐 Multi-language support
