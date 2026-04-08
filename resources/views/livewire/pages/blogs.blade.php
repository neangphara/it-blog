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