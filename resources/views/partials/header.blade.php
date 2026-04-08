<header class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-zinc-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            {{-- Logo --}}
            <div class="flex items-center">
                <a wire:navigate
                    href="/"
                    class="text-xl font-bold tracking-tight text-zinc-900 no-underline hover:opacity-80 transition-opacity"
                >
                    IT<span class="text-indigo-600">BLOG</span>
                </a>
            </div>

            {{-- Navigation --}}
            <nav class="hidden md:flex items-center space-x-8">
                <a wire:navigate
                    href="/"
                    class="{{ request()->routeIs('home') ? 'border-zinc-900 ' : 'border-transparent'  }} text-sm font-medium text-zinc-600 no-underline pb-1 border-b-2 hover:text-zinc-900 hover:border-zinc-900 transition-all"
                >
                    ទំព័រដើម
                </a>
                <a wire:navigate
                    href="/blogs"
                    class="{{ request()->routeIs('blogs') ? 'border-zinc-900 ' : 'border-transparent'  }} text-sm font-medium text-zinc-900 no-underline pb-1 border-b-2 transition-all"
                >
                    អត្ថបទ
                </a>
                <a wire:navigate
                    href="#"
                    class="text-sm font-medium text-zinc-600 no-underline pb-1 border-b-2 border-transparent hover:text-zinc-900 hover:border-zinc-900 transition-all"
                >
                    អំពីយើង
                </a>
            </nav>

            {{-- Login Button (Mobile + Desktop) --}}
            <div class="flex items-center">
                @auth
                <flux:dropdown position="bottom" align="end">
                    <flux:profile circle avatar="https://placehold.net/avatar.svg" name="{{ auth()->user()->name }}" />
                    <flux:navmenu>
                        @if (auth()->user()->isAdmin())
                        <flux:navmenu.item href="/dashboard" icon="chart-bar">Dashboard</flux:navmenu.item>
                        @else
                        <flux:navmenu.item href="/my-favorites" icon="heart">My Favorite</flux:navmenu.item>
                        @endif
                        
                        <flux:navmenu.item href="#" icon="user">Profile</flux:navmenu.item>         
                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <flux:navmenu.item
                                as="button"
                                type="submit"
                                icon="arrow-right-start-on-rectangle"
                                data-test="logout-button"
                                variant="danger"
                            >
                                {{ __('Log out') }}
                            </flux:navmenu.item>
                        </form>
                       
                    </flux:navmenu>
                </flux:dropdown>
                @else
                <a
                    href="/login"
                    class="inline-flex items-center px-6 py-2 text-sm font-bold rounded-full text-white bg-zinc-900 hover:bg-zinc-800 transition-all no-underline shadow-sm hover:shadow-md"
                >
                    ចូលប្រើប្រាស់
                </a>
                @endauth
            </div>

        </div>
    </div>
</header>