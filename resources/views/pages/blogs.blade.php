<x-layouts.web title="អត្ថបទទាំងអស់">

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
        </div>
    </section>

    {{-- Blog Feed --}}
    <section class="max-w-5xl mx-auto px-4 py-24">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16">

            {{-- Blog Card 1 --}}
            <article class="blog-card group cursor-pointer">

                {{-- Featured Image --}}
                <div class="aspect-video bg-zinc-100 rounded-3xl mb-8 overflow-hidden border border-zinc-100">
                    <div class="blog-card-image w-full h-full bg-gradient-to-br from-indigo-50 to-zinc-100 flex items-center justify-center">
                        <span class="text-zinc-300 text-5xl font-black italic tracking-tighter opacity-50">
                            BLOG POST
                        </span>
                    </div>
                </div>

                {{-- Meta Info --}}
                <div class="flex items-center space-x-3 text-zinc-400 text-[10px] font-bold uppercase tracking-[0.2em] mb-4">
                    <span class="text-indigo-600">Laravel 13</span>
                    <span class="text-zinc-200">&bull;</span>
                    <span>{{ date('M d, Y') }}</span>
                </div>

                {{-- Title --}}
                <h2 class="text-3xl font-bold text-zinc-900 mb-4 group-hover:text-indigo-600 transition-colors leading-tight">
                    <a href="#" class="no-underline">
                        មូលដ្ឋានគ្រឹះនៃ Laravel 13 សម្រាប់អ្នកចាប់ផ្តើម
                    </a>
                </h2>

                {{-- Excerpt --}}
                <p class="text-zinc-500 text-lg leading-relaxed mb-6 line-clamp-2">
                    ស្វែងយល់ពីរបៀបរៀបចំគម្រោងដំបូងរបស់អ្នកជាមួយ Laravel
                    និងស្ថាបត្យកម្ម MVC ដែលជាបេះដូងនៃ Framework នេះ...
                </p>

                {{-- Read More Link --}}
                <div class="flex items-center space-x-2 group/btn">
                    <a
                        href="#"
                        class="text-sm font-bold border-b-2 border-zinc-900 pb-1 no-underline hover:text-indigo-600 hover:border-indigo-600 transition-all uppercase tracking-widest"
                    >
                        អានបន្ត
                    </a>
                    <span class="group-hover/btn:translate-x-1 transition-transform">
                        &rarr;
                    </span>
                </div>

            </article>

            {{-- Blog Card 2 --}}
            <article class="blog-card group cursor-pointer">

                <div class="aspect-video bg-zinc-100 rounded-3xl mb-8 overflow-hidden border border-zinc-100">
                    <div class="blog-card-image w-full h-full bg-gradient-to-br from-zinc-100 to-indigo-50 flex items-center justify-center">
                        <span class="text-zinc-300 text-5xl font-black italic tracking-tighter opacity-50">
                            DESIGN
                        </span>
                    </div>
                </div>

                <div class="flex items-center space-x-3 text-zinc-400 text-[10px] font-bold uppercase tracking-[0.2em] mb-4">
                    <span class="text-indigo-600">Blade Engine</span>
                    <span class="text-zinc-200">&bull;</span>
                    <span>{{ date('M d, Y', strtotime('-2 days')) }}</span>
                </div>

                <h2 class="text-3xl font-bold text-zinc-900 mb-4 group-hover:text-indigo-600 transition-colors leading-tight">
                    <a href="#" class="no-underline">
                        របៀបប្រើ Blade Layouts ឱ្យមានប្រសិទ្ធភាព
                    </a>
                </h2>

                <p class="text-zinc-500 text-lg leading-relaxed mb-6 line-clamp-2">
                    បច្ចេកទេសបែងចែកកូដឱ្យបានល្អដោយប្រើប្រាស់ Blade Components
                    និង Layout ដែលអាចប្រើឡើងវិញបាន...
                </p>

                <div class="flex items-center space-x-2 group/btn">
                    <a
                        href="#"
                        class="text-sm font-bold border-b-2 border-zinc-900 pb-1 no-underline hover:text-indigo-600 hover:border-indigo-600 transition-all uppercase tracking-widest"
                    >
                        អានបន្ត
                    </a>
                    <span class="group-hover/btn:translate-x-1 transition-transform">
                        &rarr;
                    </span>
                </div>

            </article>

            {{-- Blog Card 3 --}}
            <article class="blog-card group cursor-pointer">

                <div class="aspect-video bg-zinc-100 rounded-3xl mb-8 overflow-hidden border border-zinc-100">
                    <div class="blog-card-image w-full h-full bg-gradient-to-br from-violet-50 to-zinc-100 flex items-center justify-center">
                        <span class="text-zinc-300 text-5xl font-black italic tracking-tighter opacity-50">
                            CODE
                        </span>
                    </div>
                </div>

                <div class="flex items-center space-x-3 text-zinc-400 text-[10px] font-bold uppercase tracking-[0.2em] mb-4">
                    <span class="text-indigo-600">Tailwind CSS</span>
                    <span class="text-zinc-200">&bull;</span>
                    <span>{{ date('M d, Y', strtotime('-5 days')) }}</span>
                </div>

                <h2 class="text-3xl font-bold text-zinc-900 mb-4 group-hover:text-indigo-600 transition-colors leading-tight">
                    <a href="#" class="no-underline">
                        ការតុបតែង UI ជាមួយ Tailwind CSS
                    </a>
                </h2>

                <p class="text-zinc-500 text-lg leading-relaxed mb-6 line-clamp-2">
                    Tailwind CSS ជា Utility-First Framework ដែលជួយឱ្យយើងសរសេរ
                    CSS បានលឿន និងមានភាពទាន់សម័យ។ រៀនពីរបៀបប្រើវាជាមួយ Laravel...
                </p>

                <div class="flex items-center space-x-2 group/btn">
                    <a
                        href="#"
                        class="text-sm font-bold border-b-2 border-zinc-900 pb-1 no-underline hover:text-indigo-600 hover:border-indigo-600 transition-all uppercase tracking-widest"
                    >
                        អានបន្ត
                    </a>
                    <span class="group-hover/btn:translate-x-1 transition-transform">
                        &rarr;
                    </span>
                </div>

            </article>

        </div>
    </section>

</x-layouts.web>