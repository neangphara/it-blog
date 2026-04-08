<x-layouts.web title="ស្វាគមន៍មកកាន់ IT Blog">

    {{-- Hero Section --}}
    <section class="py-24 bg-white text-center overflow-hidden">
        <div class="max-w-5xl mx-auto px-4 relative">
            {{-- Badge --}}
            <span class="inline-block py-1 px-3 rounded-full bg-indigo-50 text-indigo-600 font-bold tracking-widest uppercase text-[10px] mb-8">
                ស្វាគមន៍មកកាន់ IT BLOG ថ្មី
            </span>

            {{-- Main Heading --}}
            <h1 class="text-7xl md:text-8xl font-black tracking-tighter text-zinc-900 mb-8 leading-[0.9]">
                រចនា <span class="text-zinc-400">និង</span>
                <br />
                <span class="text-indigo-600 underline decoration-zinc-100 underline-offset-8">
                    អភិវឌ្ឍន៍
                </span>
            </h1>

            {{-- Description --}}
            <p class="text-xl text-zinc-500 leading-relaxed max-w-2xl mx-auto mb-12">
                ចែករំលែកចំណេះដឹងផ្នែកបច្ចេកវិទ្យា ការណែនាំអំពីការសរសេរកូដ
                និងគន្លឹះល្អៗសម្រាប់អ្នកអភិវឌ្ឍន៍កម្មវិធីកម្ពុជា។
            </p>

            {{-- CTA Button --}}
            <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-6">
                <a
                    href="/blogs"
                    class="px-10 py-5 bg-zinc-900 text-white font-bold rounded-full hover:bg-zinc-800 transition-all no-underline shadow-xl shadow-zinc-200"
                >
                    អានអត្ថបទទាំងអស់
                </a>
            </div>

        </div>
    </section>

    {{-- Features Section --}}
    <section class="py-24 bg-zinc-50 border-y border-zinc-100">
        <div class="max-w-6xl mx-auto px-4">

            <h2 class="text-4xl font-black text-center text-zinc-900 mb-16">
                អ្វីដែលអ្នកនឹងរៀន
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                {{-- Feature 1 --}}
                <div class="bg-white p-8 rounded-2xl border border-zinc-100 hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center mb-6">
                        <span class="text-2xl">🚀</span>
                    </div>
                    <h3 class="text-xl font-bold text-zinc-900 mb-3">
                        Laravel Framework
                    </h3>
                    <p class="text-zinc-600 leading-relaxed">
                        រៀនពីរបៀបបង្កើតគេហទំព័រដោយប្រើ Laravel Framework ដ៏ល្បីល្បាញបំផុត
                    </p>
                </div>

                {{-- Feature 2 --}}
                <div class="bg-white p-8 rounded-2xl border border-zinc-100 hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center mb-6">
                        <span class="text-2xl">🎨</span>
                    </div>
                    <h3 class="text-xl font-bold text-zinc-900 mb-3">
                        Tailwind CSS
                    </h3>
                    <p class="text-zinc-600 leading-relaxed">
                        ស្វែងយល់អំពី Utility-First CSS Framework ដែលកំពុងពេញនិយម
                    </p>
                </div>

                {{-- Feature 3 --}}
                <div class="bg-white p-8 rounded-2xl border border-zinc-100 hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center mb-6">
                        <span class="text-2xl">💾</span>
                    </div>
                    <h3 class="text-xl font-bold text-zinc-900 mb-3">
                        Database & ORM
                    </h3>
                    <p class="text-zinc-600 leading-relaxed">
                        គ្រប់គ្រងមូលដ្ឋានទិន្នន័យដោយប្រើ Eloquent ORM ដ៏មានអានុភាព
                    </p>
                </div>

            </div>
        </div>
    </section>

</x-layouts.web>