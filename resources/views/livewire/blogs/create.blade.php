<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Computed;
use App\Models\{Blog, Category};
use Illuminate\Support\Str;
use Flux\Flux;
use Livewire\WithFileUploads; 
use Illuminate\Support\Facades\Storage; 
new class extends Component {
    use WithFileUploads; 
    // Reactive properties (Public)
    public $title = '';
    public $slug = '';
    public $excerpt = '';
    public $content = '';
    public $category_id = '';
    public $status = 'draft';
    public $featuredImage = null;

    // Auto-generate slug when title changes
    public function updatedTitle($value)
    {
        $this->slug = Str::slug($value);
    }

    // Validation rules
    protected function rules()
    {
        return [
            'title' => 'required|min:10|max:255',
            'slug' => 'required|unique:blogs,slug',
            'excerpt' => 'nullable|max:500',
            'content' => 'required|min:100',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:draft,published',
            'featuredImage' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ];
    }

    // Custom validation messages
    protected function messages()
    {
        return [
            'title.required' => 'សូមបញ្ចូលចំណងជើង',
            'title.min' => 'ចំណងជើងត្រូវមានយ៉ាងហោចណាស់ 10 តួអក្សរ',
            'content.required' => 'សូមបញ្ចូលខ្លឹមសារ',
            'content.min' => 'ខ្លឹមសារត្រូវមានយ៉ាងហោចណាស់ 100 តួអក្សរ',
            'category_id.required' => 'សូមជ្រើសរើសប្រភេទ',
            'featuredImage.image' => 'ឯកសារត្រូវតែជារូបភាព',
            'featuredImage.mimes' => 'រូបភាពត្រូវតែជា JPEG, JPG, PNG ឬ WebP',
            'featuredImage.max' => 'រូបភាពមិនអាចលើសពី 2MB',
        ];
    }

    // Save blog to database
    public function save()
    {
        $validated = $this->validate();
        // Add user_id
        $validated['user_id'] = auth()->id();

        // Set published_at if status is published
        if ($validated['status'] === 'published') {
            $validated['published_at'] = now();
        }

        if ($this->featuredImage) {
            // រក្សាទុករូបភាពនៅ storage/app/public/images/blogs
            $path = $this->featuredImage->store('images/blogs', 'public');
            $validated['featured_image'] = $path;
        }

        // Create blog
        Blog::create($validated);
        // Flash success message
        Flux::toast(text: 'អត្ថបទត្រូវបានរក្សាទុកជោគជ័យ', variant: 'success');

        // Redirect to manage page
        return $this->redirect(route('blogs.manage'), navigate: true);
    }

    // Computed property for categories (Cached)
    #[Computed]
    public function categories()
    {
        return Category::orderBy('name')->get();
    }
}; ?>

<div>
    {{-- Header --}}
    <div class="mb-6 flex items-center justify-between">
        <div>
            <flux:heading size="xl">បង្កើតអត្ថបទថ្មី</flux:heading>
            <flux:text class="mt-2">បំពេញចំណងជើង ខ្លឹមសារ និងព័ត៌មានផ្សេងៗខាងក្រោម</flux:text>
        </div>

        <div class="flex gap-3">
            <flux:button variant="ghost" href="{{ route('blogs.manage') }}">
                បោះបង់
            </flux:button>

            <flux:button
                variant="primary"
                type="submit"
                form="blog-form"
                wire:loading.attr="disabled"
            >
                <span wire:loading.remove wire:target="save">រក្សាទុក</span>
                <span wire:loading wire:target="save">កំពុងរក្សាទុក...</span>
            </flux:button>
        </div>
    </div>

    {{-- Success Message --}}
    @persist('toast')
        <flux:toast />
    @endpersist

    <form id="blog-form" wire:submit="save">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Main Form (2/3 width) --}}
            <div class="lg:col-span-2 space-y-6">
                <flux:card>
                    <flux:heading size="xl" class="mb-2">ព័ត៌មានទូទៅ</flux:heading>
                    <flux:separator class="mb-2" />
                    <div class="space-y-6">
                        {{-- Title --}}
                        <flux:field>
                            <flux:label>ចំណងជើង</flux:label>
                            <flux:input
                                wire:model.live.debounce.300ms="title"
                                placeholder="បញ្ចូលចំណងជើងអត្ថបទ"
                                required
                            />
                            <flux:error name="title" />
                            <flux:description>
                                ចំណងជើងគួរតែមានចន្លោះ 10-60 តួអក្សរ
                                @if($title)
                                    <span class="text-zinc-600">({{ strlen($title) }} តួអក្សរ)</span>
                                @endif
                            </flux:description>
                        </flux:field>

                        {{-- Slug --}}
                        <flux:field>
                            <flux:label>Slug (URL)</flux:label>
                            <flux:input
                                wire:model="slug"
                                placeholder="my-blog-post-title"
                                required
                            />
                            <flux:error name="slug" />
                            <flux:description>
                                នឹងត្រូវបង្កើតដោយស្វ័យប្រវត្តិពីចំណងជើង
                                @if($slug)
                                    <span class="text-indigo-600 font-semibold">{{ $slug }}</span>
                                @endif
                            </flux:description>
                        </flux:field>

                        {{-- Excerpt --}}
                        <flux:field>
                            <flux:label>សង្ខេប</flux:label>
                            <flux:textarea
                                wire:model="excerpt"
                                placeholder="សង្ខេបខ្លឹមសារអត្ថបទ (150-300 តួអក្សរ)"
                                rows="3"
                            />
                            <flux:error name="excerpt" />
                            <flux:description>
                                សង្ខេបនេះនឹងបង្ហាញនៅក្នុងទំព័រអត្ថបទទាំងអស់
                                @if($excerpt)
                                    <span class="text-zinc-600">
                                        ({{ strlen($excerpt) }} តួអក្សរ)
                                    </span>
                                @endif
                            </flux:description>
                        </flux:field>
                        
                        {{-- Content --}}
                    <flux:field>
                        <flux:label>ខ្លឹមសារ <span class="text-red-500">*</span></flux:label>

                        {{-- Simple Toolbar --}}
                        <div id="toolbar" class="border border-zinc-300 rounded-t-lg bg-zinc-50 p-2 flex gap-2">
                            <button type="button" data-action="bold" class="px-3 py-1 rounded hover:bg-zinc-200 font-bold">Bold</button>
                            <button type="button" data-action="italic" class="px-3 py-1 rounded hover:bg-zinc-200 italic">Italic</button>
                            <button type="button" data-action="heading" class="px-3 py-1 rounded hover:bg-zinc-200">Heading</button>
                            <button type="button" data-action="bullet-list" class="px-3 py-1 rounded hover:bg-zinc-200">• List</button>
                        </div>

                        {{-- Editor --}}
                        <div id="editor" class="border border-t-0 border-zinc-300 rounded-b-lg bg-white" wire:ignore></div>

                        <flux:error name="content" />

                        @script
                        <script>
                            let editor = null;

                            if (typeof initTiptapEditor !== 'undefined') {
                                editor = initTiptapEditor(document.getElementById('editor'), $wire);
                                setupToolbar(editor, document.getElementById('toolbar'));
                            }

                            Livewire.hook('element.removed', () => editor?.destroy());
                        </script>
                        @endscript
                    </flux:field>

                    </div>
                </flux:card>

            </div>

            {{-- Sidebar (1/3 width) --}}
            <div class="space-y-6">

                {{-- Status Card --}}
                <flux:card>
                    <flux:heading size="xl" class="mb-2">ស្ថានភាព</flux:heading>
                    <flux:separator class="mb-2" />
                    <div class="space-y-6">

                        <flux:field>
                            <flux:label>ស្ថានភាពបោះផ្សាយ</flux:label>
                            <flux:select wire:model="status">
                                <option value="draft">សេចក្តីព្រាង</option>
                                <option value="published">បោះផ្សាយភ្លាម</option>
                            </flux:select>
                            <flux:error name="status" />
                        </flux:field>

                        <flux:field>
                            <flux:label>ប្រភេទអត្ថបទ</flux:label>
                            <flux:select wire:model="category_id" required>
                                <option value="">ជ្រើសរើសប្រភេទ</option>
                                @foreach($this->categories as $category)
                                    <option value="{{ $category->id }}">
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </flux:select>
                            <flux:error name="category_id" />
                        </flux:field>

                    </div>
                </flux:card>

                {{-- Featured Image Card --}}
                <flux:card>
                    <flux:heading size="xl" class="mb-2">រូបភាពបង្ហាញ</flux:heading>
                    <flux:separator class="mb-2" />
                    <div class="space-y-4">

                        {{-- Image Preview --}}
                        <div class="aspect-video bg-zinc-100 rounded-xl border-2 border-dashed border-zinc-200 flex items-center justify-center overflow-hidden">
                            @if ($featuredImage)
                                {{-- បង្ហាញ Preview នៃរូបភាពដែលបានជ្រើសរើស --}}
                                <img
                                    src="{{ $featuredImage->temporaryUrl() }}"
                                    alt="Preview"
                                    class="w-full h-full object-cover"
                                >
                            @else
                                {{-- បង្ហាញ Placeholder --}}
                                <div class="text-center">
                                    <flux:icon.photo class="size-12 text-zinc-400 mx-auto mb-2" />
                                    <p class="text-sm text-zinc-500">គ្មានរូបភាព</p>
                                </div>
                            @endif
                        </div>

                        {{-- Upload Button --}}
                        <div>
                            <input
                                type="file"
                                wire:model="featuredImage"
                                accept="image/*"
                                class="hidden"
                                id="featured-image-input"
                            >

                            <flux:button
                                variant="outline"
                                class="w-full"
                                type="button"
                                onclick="document.getElementById('featured-image-input').click()"
                            >
                                <flux:icon.arrow-up-tray class="size-4" />
                                @if ($featuredImage)
                                    ជំនួសរូបភាព
                                @else
                                    ជ្រើសរើសរូបភាព
                                @endif
                            </flux:button>
                        </div>

                        {{-- Remove Button (បើមានរូបភាព) --}}
                        @if ($featuredImage)
                            <flux:button
                                variant="ghost"
                                class="w-full"
                                wire:click="$set('featuredImage', null)"
                            >
                                <flux:icon.trash class="size-4" />
                                លុបរូបភាព
                            </flux:button>
                        @endif

                        {{-- Validation Error --}}
                        <flux:error name="featuredImage" />

                        {{-- Loading Indicator --}}
                        <div wire:loading wire:target="featuredImage" class="text-center">
                            <flux:text class="text-sm text-zinc-600">
                                <flux:icon.arrow-path class="size-4 inline animate-spin" />
                                កំពុងផ្ទុករូបភាព...
                            </flux:text>
                        </div>

                        <flux:description class="text-center">
                            JPG, PNG ឬ WebP (max 2MB)
                        </flux:description>

                    </div>
                </flux:card>
            </div>

        </div>
    </form>

</div>