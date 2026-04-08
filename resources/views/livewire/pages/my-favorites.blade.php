<?php

use Livewire\Volt\Component;
use Livewire\Attributes\{Computed, Layout, Title};
use Livewire\WithPagination;
use App\Models\Blog;
use Flux\Flux;

new
#[Title('My Favorites - IT Blog')]
#[Layout('layouts.web')]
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

<div class="max-w-5xl mx-auto px-4 py-24">
        <flux:heading size="xl" class="mb-6">
            អត្ថបទដែលអ្នកបានរក្សាទុក
        </flux:heading>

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

    {{-- Favorite Blogs Grid --}}
    @if($this->favoriteBlogs->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16">
            @foreach($this->favoriteBlogs as $blog)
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