<article {{ $attributes->merge(['class' => 'blog-card group cursor-pointer']) }}>

    {{-- Featured Image --}}
    <div class="aspect-video bg-zinc-100 rounded-3xl mb-8 overflow-hidden border border-zinc-100">
        @if ($image)
            <img src="{{ $image }}" alt="{{ $title }}" class="w-full h-full object-cover">
        @else
            <div class="blog-card-image w-full h-full bg-gradient-to-br from-indigo-50 to-zinc-100 flex items-center justify-center">
                <span class="text-zinc-300 text-5xl font-black italic tracking-tighter opacity-50">
                    BLOG POST
                </span>
            </div>
        @endif
    </div>

    {{-- Meta Info --}}
    <div class="flex items-center space-x-3 text-zinc-400 text-[10px] font-bold uppercase tracking-[0.2em] mb-4">
        <span class="text-indigo-600">{{ $category }}</span>
        <span class="text-zinc-200">&bull;</span>
        <span>{{ $date }}</span>
    </div>

    {{-- Title --}}
    <h2 class="text-3xl font-bold text-zinc-900 mb-4 group-hover:text-indigo-600 transition-colors leading-tight">
        <a href="{{ $url }}" class="no-underline">
            {{ $title }}
        </a>
    </h2>

    {{-- Excerpt --}}
    <p class="text-zinc-500 text-lg leading-relaxed mb-6 line-clamp-2">
        {{ $excerpt }}
    </p>

    {{-- Read More --}}
    <div class="flex items-center space-x-2 group/btn">
        <a
            href="{{ $url }}"
            class="text-sm font-bold border-b-2 border-zinc-900 pb-1 no-underline hover:text-indigo-600 hover:border-indigo-600 transition-all uppercase tracking-widest"
        >
            អានបន្ត
        </a>
        <span class="group-hover/btn:translate-x-1 transition-transform">
            &rarr;
        </span>
    </div>

</article>