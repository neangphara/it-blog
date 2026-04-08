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
                <flux:icon.user class="size-4" />
                <div>
                    <div class="text-sm font-semibold text-zinc-900">{{ $blog->user->name }}</div>
                    <div class="text-xs text-zinc-500">អ្នកនិពន្ធ</div>
                </div>
            </div>

            {{-- Published Date --}}
            <div class="flex items-center space-x-2">
                <flux:icon.calendar class="size-4" />
                <span>{{ $blog->published_date }}</span>
            </div>

            {{-- Reading Time --}}
            <div class="flex items-center space-x-2">
                <flux:icon.clock class="size-4" />
                <span>{{ $blog->reading_time }} នាទី</span>
            </div>

            {{-- View Count --}}
            <div class="flex items-center space-x-2">
                <flux:icon.eye class="size-4" />
                <span>{{ number_format($blog->views_count) }} views</span>
            </div>
            {{-- Favorites Count --}}
                <div class="flex items-center gap-2">
                    <flux:icon.heart class="size-4" />
                    <span>{{ number_format($blog->favorites_count) }} favorites</span>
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
            {!! $blog->content !!}
        </div>

        {{-- Share Buttons --}}
        <div class="mb-16 pb-8 border-b border-zinc-200">
            <h3 class="text-lg font-bold text-zinc-900 mb-4">ចែករំលែក:</h3>
            <div class="flex flex-wrap items-center gap-3">
                {{-- Favorite Button (សម្រាប់ User ធម្មតាតែប៉ុណ្ណោះ) --}}
                @auth
                    @if(auth()->user()->isUser())
                        <button
                            wire:click="toggleFavorite"
                            class="px-6 py-3 bg-zinc-200 text-zinc-700 rounded-full font-medium hover:bg-zinc-300 transition-colors flex items-center gap-2"
                        >
                            <flux:icon.heart class="size-4" variant="{{ $this->isFavorited ? 'solid' : 'outline' }}" />
                            {{ $this->isFavorited ? 'Saved' : 'Save to Favorites' }}
                        </button>
                    @endif
                @else
                    <button
                        wire:click="toggleFavorite"
                        class="px-6 py-3 bg-zinc-200 text-zinc-700 rounded-full font-medium hover:bg-zinc-300 transition-colors flex items-center gap-2"
                    >
                        <flux:icon.heart class="size-4" />
                        Save to Favorites
                    </button>
                @endauth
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
                    <flux:icon.link class="size-4" />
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