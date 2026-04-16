<header class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-zinc-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            {{-- Logo --}}
            <div class="flex items-center">
                <a wire:navigate
                    href="/"
                    class="text-xl font-bold tracking-tight text-zinc-900 no-underline hover:opacity-80 transition-opacity">
                    IT<span class="text-indigo-600">BLOG</span>
                </a>
            </div>

            {{-- Navigation --}}
            <nav class="hidden md:flex items-center space-x-8">
                <a wire:navigate href="/" class="{{ request()->routeIs('home') ? 'border-zinc-900 ' : 'border-transparent'  }} nav-link">
                    ទំព័រដើម
                </a>
                <a wire:navigate href="/blogs" class="{{ request()->routeIs('blogs') ? 'border-zinc-900 ' : 'border-transparent'  }} nav-link"
                >
                    អត្ថបទ
                </a>
                <a wire:navigate href="#" class="nav-link border-transparent">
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
                <flux:button wire:navigate variant="primary" href="/login">ចូលប្រើប្រាស់</flux:button>
                @endauth
            </div>
        </div>
    </div>
</header>