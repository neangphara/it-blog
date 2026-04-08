<?php

use Livewire\Volt\Component;
use Livewire\Attributes\{Computed, Url};
use Livewire\WithPagination;
use App\Models\Blog;
use Illuminate\Support\Str;
use Flux\Flux;

new class extends Component {
    use WithPagination;

    // Properties សម្រាប់ត្រង (រក្សាក្នុង URL)
    #[Url(as: 'q')]
    public string $search = '';

    #[Url]
    public string $status = '';

    #[Url]
    public string $sort = 'latest';

    // Delete state
    public $blogToDelete = null;

    // Statistics - ទិន្នន័យស្ថិតិពិតប្រាកដ
    #[Computed]
    public function totalBlogs()
    {
        return Blog::count();
    }

    #[Computed]
    public function publishedBlogs()
    {
        return Blog::where('status', 'published')->count();
    }

    #[Computed]
    public function draftBlogs()
    {
        return Blog::where('status', 'draft')->count();
    }

    #[Computed]
    public function totalViews()
    {
        return Blog::sum('views_count');
    }

    // Filtered Blogs - អត្ថបទដែលបានត្រងរួច
    #[Computed]
    public function blogs()
    {
        $query = Blog::with(['category', 'user']);

        // ត្រងតាមការស្វែងរក (ស្វែងរកក្នុង title និង excerpt)
        if ($this->search) {
            $query->where(function($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('excerpt', 'like', '%' . $this->search . '%');
            });
        }

        // ត្រងតាមស្ថានភាព
        if ($this->status) {
            $query->where('status', $this->status);
        }

        // តម្រៀប
        switch ($this->sort) {
            case 'oldest':
                $query->oldest();
                break;
            case 'popular':
                $query->orderBy('views_count', 'desc');
                break;
            default: // latest
                $query->latest();
                break;
        }

        return $query->paginate(10);
    }

    // Delete blog
    public function delete()
    {
        if (!$this->blogToDelete) {
            return;
        }

        $blog = Blog::find($this->blogToDelete);

        if ($blog) {
            $title = $blog->title;
            $blog->delete();

            session()->flash('success', "អត្ថបទ \"{$title}\" ត្រូវបានលុបជោគជ័យ!");
            Flux::toast(
                text: "អត្ថបទ \"{$title}\" ត្រូវបានលុបជោគជ័យ!",
                variant: 'success'
            );
        }

        $this->blogToDelete = null;
        $this->resetPage();
        $this->modal('delete-blog-modal')->close();
    }

    // Confirm delete
    public function confirmDelete(int $blogId)
    {
        $this->blogToDelete = $blogId;
        $this->modal('delete-blog-modal')->show();
    }

    // Reset pagination ពេលត្រងទិន្នន័យ
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function updatingSort()
    {
        $this->resetPage();
    }
}; ?>

<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <flux:heading size="xl">គ្រប់គ្រងអត្ថបទ</flux:heading>
        </div>
        <flux:button variant="primary" href="{{ route('blogs.create') }}" icon="plus">
            បង្កើតអត្ថបទថ្មី
        </flux:button>
    </div>

    {{-- Message --}}
    @persist('toast')
        <flux:toast />
    @endpersist

    {{-- Stats Cards - បង្ហាញទិន្នន័យពិតពី Database --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

        {{-- Total Posts --}}
        <flux:card>
            <div class="flex items-center justify-between">
                <div>
                    <flux:text>សរុប</flux:text>
                    <flux:heading size="xl" class="mt-2 font-semibold">{{ $this->totalBlogs }}</flux:heading>
                </div>
                <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <flux:icon.document-text class="size-6 text-indigo-600" />
                </div>
            </div>
        </flux:card>

        {{-- Published --}}
        <flux:card>
            <div class="flex items-center justify-between">
                <div>
                    <flux:text>បានបោះផ្សាយ</flux:text>
                    <flux:heading size="xl" class="mt-2 font-semibold">{{ $this->publishedBlogs }}</flux:heading>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <flux:icon.check-circle class="size-6 text-green-600" />
                </div>
            </div>
        </flux:card>

        {{-- Draft --}}
        <flux:card>
            <div class="flex items-center justify-between">
                <div>
                    <flux:text>សេចក្តីព្រាង</flux:text>
                    <flux:heading size="xl" class="mt-2 font-semibold">{{ $this->draftBlogs }}</flux:heading>
                </div>
                <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center">
                    <flux:icon.pencil class="size-6 text-amber-600" />
                </div>
            </div>
        </flux:card>

        {{-- Views --}}
        <flux:card>
            <div class="flex items-center justify-between">
                <div>
                    <flux:text>ចំនួនមើល</flux:text>
                    <flux:heading size="xl" class="mt-2 font-semibold">{{ number_format($this->totalViews) }}</flux:heading>
                </div>
                <div class="w-12 h-12 bg-zinc-100 rounded-xl flex items-center justify-center">
                    <flux:icon.eye class="size-6 text-zinc-600" />
                </div>
            </div>
        </flux:card>

    </div>

    {{-- Filters - ត្រងទិន្នន័យ --}}
    <div class="flex flex-col md:flex-row gap-4 mb-6">

        <div class="flex-1">
            <flux:input
                wire:model.live.debounce.300ms="search"
                icon="magnifying-glass"
                placeholder="ស្វែងរកអត្ថបទ..."
            />
        </div>

        <flux:select wire:model.live="status" placeholder="ស្ថានភាព" class="md:w-48">
            <option value="">ទាំងអស់</option>
            <option value="published">បានបោះផ្សាយ</option>
            <option value="draft">សេចក្តីព្រាង</option>
        </flux:select>

        <flux:select wire:model.live="sort" placeholder="តម្រៀប" class="md:w-48">
            <option value="latest">ថ្មីបំផុត</option>
            <option value="oldest">ចាស់បំផុត</option>
            <option value="popular">ពេញនិយម</option>
        </flux:select>

    </div>

    {{-- Table - បង្ហាញទិន្នន័យពិត --}}
    <flux:card>
        <flux:table>
            <flux:table.columns>
                <flux:table.column class="w-20">រូបភាព</flux:table.column> {{-- ✨ បន្ថែម --}}
                <flux:table.column>ចំណងជើង</flux:table.column>
                <flux:table.column>ប្រភេទ</flux:table.column>
                <flux:table.column>ស្ថានភាព</flux:table.column>
                <flux:table.column>ចំនួនមើល</flux:table.column>
                <flux:table.column>កាលបរិច្ឆេទ</flux:table.column>
                <flux:table.column class="w-24">សកម្មភាព</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse($this->blogs as $blog)
                    <flux:table.row wire:key="blog-{{ $blog->id }}">
                        {{-- ✨ Image Cell --}}
                        <flux:table.cell>
                            @if ($blog->featured_image)
                                <img
                                    src="{{ asset('storage/' . $blog->featured_image) }}"
                                    alt="{{ $blog->title }}"
                                    class="w-16 h-12 object-cover rounded"
                                >
                            @else
                                <div class="w-16 h-12 bg-zinc-100 rounded flex items-center justify-center">
                                    <flux:icon.photo class="size-6 text-zinc-400" />
                                </div>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell>
                            <div>
                                <p class="font-semibold text-zinc-900">{{ $blog->title }}</p>
                                <p class="text-sm text-zinc-500">{{ Str::limit($blog->excerpt, 50) }}</p>
                            </div>
                        </flux:table.cell>
                        <flux:table.cell>
                            <flux:badge
                                color="{{ $blog->category->name === 'Laravel' ? 'indigo' : ($blog->category->name === 'Blade Engine' ? 'purple' : 'cyan') }}"
                                size="sm"
                            >
                                {{ $blog->category->name }}
                            </flux:badge>
                        </flux:table.cell>
                        <flux:table.cell>
                            @if($blog->status === 'published')
                                <flux:badge color="green" size="sm" icon="check-circle">បានបោះផ្សាយ</flux:badge>
                            @else
                                <flux:badge color="amber" size="sm" icon="pencil">សេចក្តីព្រាង</flux:badge>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell>
                            <div class="flex items-center gap-2 text-sm text-zinc-600">
                                <flux:icon.eye class="size-4" />
                                {{ number_format($blog->views_count) }}
                            </div>
                        </flux:table.cell>
                        <flux:table.cell>
                            <p class="text-sm text-zinc-600">{{ $blog->created_at->format('M d, Y') }}</p>
                        </flux:table.cell>
                        <flux:table.cell>
                            <flux:dropdown>
                                <flux:button icon:trailing="ellipsis-horizontal"></flux:button>
                                <flux:menu>
                                    <flux:menu.item icon="pencil-square" href="{{ route('blogs.edit', $blog) }}" wire:navigate>
                                        កែប្រែ
                                    </flux:menu.item>
                                    <flux:menu.item
                                        variant="danger"
                                        icon="trash"
                                        wire:click="confirmDelete({{ $blog->id }})"
                                    >
                                        លុប
                                    </flux:menu.item>
                                </flux:menu>
                            </flux:dropdown>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="6" class="text-center py-8">
                            <div class="text-zinc-400">
                                <flux:icon.document-text class="size-12 mx-auto mb-3 opacity-50" />
                                <p class="text-sm">មិនមានអត្ថបទត្រូវបង្ហាញទេ</p>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>

        </flux:table>

        {{-- Pagination - ទំព័រទិន្នន័យ --}}
        @if($this->blogs->hasPages())
            <div class="mt-6">
                {{ $this->blogs->links() }}
            </div>
        @endif

    </flux:card>

    {{-- Delete Confirmation Modal --}}
    <flux:modal name="delete-blog-modal" class="md:w-96">
        <div class="space-y-6">
            <div>
                <div class="flex items-center justify-center w-12 h-12 mx-auto bg-red-100 rounded-full mb-4">
                    <flux:icon.exclamation-triangle class="size-6 text-red-600" />
                </div>

                <flux:heading size="lg" class="text-center">លុបអត្ថបទ?</flux:heading>
                <flux:text class="text-center mt-2">
                    តើអ្នកប្រាកដថាចង់លុបអត្ថបទនេះមែនទេ? សកម្មភាពនេះមិនអាចត្រឡប់វិញបានទេ។
                </flux:text>
            </div>

            <div class="flex gap-3">
                <flux:button class="flex-1" variant="ghost" flux:close>
                    បោះបង់
                </flux:button>

                <flux:button
                    class="flex-1"
                    variant="danger"
                    wire:click="delete"
                    flux:close
                >
                    លុបចោល
                </flux:button>
            </div>
        </div>
    </flux:modal>

</div>