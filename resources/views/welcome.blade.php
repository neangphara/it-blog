<x-layouts.web title="ស្វាគមន៍មកកាន់ IT Blog">
    {{-- Hero Section --}}
    <section class="py-24 bg-white text-center overflow-hidden">
        <div class="max-w-5xl mx-auto px-4 relative">
            <flux:badge color="purple">ស្វាគមន៍មកកាន់ IT BLOG</flux:badge>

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
            <flux:button wire:navigate href="/blogs" variant="primary" icon:trailing="arrow-right">អានអត្ថបទទាំងអស់</flux:button>

        </div>
    </section>

    {{-- Features Section --}}
    <section class="py-24 bg-zinc-50 border-y border-zinc-100">
        <div class="max-w-6xl mx-auto px-4">
            <h2 class="text-4xl font-black text-center text-zinc-900 mb-16">
                អ្វីដែលអ្នកនឹងរៀន
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <flux:card class="border-none shadow-xs">
                    <flux:button variant="filled" class="text-xl mb-4">🚀</flux:button>
                    <flux:heading size="xl">Laravel Framework</flux:heading>
                    <flux:text class="mt-2 mb-4">
                        រៀនពីរបៀបបង្កើតគេហទំព័រដោយប្រើ Laravel Framework ដ៏ល្បីល្បាញបំផុត
                    </flux:text>
                </flux:card>

                <flux:card class="border-none shadow-xs">
                    <flux:button variant="filled" class="text-xl mb-4">🎨</flux:button>
                    <flux:heading size="xl">Tailwind CSS</flux:heading>
                    <flux:text class="mt-2 mb-4">
                        ស្វែងយល់អំពី Utility-First CSS Framework ដែលកំពុងពេញនិយម
                    </flux:text>
                </flux:card>

                <flux:card class="border-none shadow-xs">
                    <flux:button variant="filled" class="text-xl mb-4">💾</flux:button>
                    <flux:heading size="xl">Database & ORM</flux:heading>
                    <flux:text class="mt-2 mb-4">
                        គ្រប់គ្រងមូលដ្ឋានទិន្នន័យដោយប្រើ Eloquent ORM ដ៏មានអានុភាព
                    </flux:text>
                </flux:card>
            </div>
        </div>

        
    </section>
</x-layouts.web>