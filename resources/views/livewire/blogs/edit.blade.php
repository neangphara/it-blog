<?php
use Livewire\Volt\Component;
use Livewire\Attributes\{Computed};
use App\Models\{Blog, Category};
use Illuminate\Support\Str;
use Flux\Flux;
use Livewire\WithFileUploads; 
use Illuminate\Support\Facades\Storage; 
new class extends Component {
    use WithFileUploads; 
    // Blog model ដែលយើងកំពុងកែប្រែ (មកពី Route Model Binding)
    public Blog $blog;
    public $title = '';
    public $slug = '';
    public $excerpt = '';
    public $content = '';
    public $category_id = 0;
    public $status = 'draft';
    public $featuredImage = null; // រូបភាពថ្មី (uploaded file)
    public $currentFeaturedImage = null; // រូបភាពចាស់ពី database

    /**
     * ផ្ទុកទិន្នន័យចាស់ពី database ចូលក្នុង component properties
     * Method នេះដំណើរការម្តងពេល component ត្រូវបាន load
     */
    public function mount(Blog $blog): void
    {
        // រក្សាទុក blog model
        $this->blog = $blog;

        // ផ្ទុកទិន្នន័យចាស់ចូលក្នុង form properties
        $this->title = $blog->title;
        $this->slug = $blog->slug;
        $this->excerpt = $blog->excerpt ?? '';
        $this->content = $blog->content;
        $this->category_id = $blog->category_id;
        $this->status = $blog->status;

        // ✨ រក្សាទុករូបភាពចាស់
        $this->currentFeaturedImage = $blog->featured_image;
    }

    /**
     * ប្តូរ slug ដោយស្វ័យប្រវត្តិពេល title ផ្លាស់ប្តូរ
     * ប៉ុន្តែតែបើវាជា slug ចាស់ ឬទទេប៉ុណ្ណោះ
     */
    public function updatedTitle($value): void
    {
        // ប្តូរ slug តែបើ:
        // 1. slug បច្ចុប្បន្នគឺ slug ចាស់ពី database ឬ
        // 2. slug ទទេ
        $originalSlug = Str::slug($this->blog->title);

        if ($this->slug === $originalSlug || empty($this->slug)) {
            $this->slug = Str::slug($value);
        }
    }

    /**
     * Validation rules
     */
    protected function rules(): array
    {
        return [
            'title' => 'required|min:10|max:255',
            // អនុញ្ញាតឱ្យប្រើ slug ចាស់របស់ blog នេះ
            'slug' => 'required|unique:blogs,slug,' . $this->blog->id,
            'excerpt' => 'nullable|max:500',
            'content' => 'required|min:100',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:draft,published',
            'featuredImage' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ];
    }

    /**
     * Custom error messages ជាភាសាខ្មែរ
     */
    protected function messages(): array
    {
        return [
            'title.required' => 'សូមបញ្ចូលចំណងជើង',
            'title.min' => 'ចំណងជើងត្រូវមានយ៉ាងតិច 10 តួអក្សរ',
            'title.max' => 'ចំណងជើងមិនអាចលើសពី 255 តួអក្សរ',
            'slug.required' => 'សូមបញ្ចូល Slug',
            'slug.unique' => 'Slug នេះត្រូវបានប្រើរួចហើយ',
            'excerpt.max' => 'សង្ខេបមិនអាចលើសពី 500 តួអក្សរ',
            'content.required' => 'សូមបញ្ចូលខ្លឹមសារ',
            'content.min' => 'ខ្លឹមសារត្រូវមានយ៉ាងតិច 100 តួអក្សរ',
            'category_id.required' => 'សូមជ្រើសរើសប្រភេទ',
            'category_id.exists' => 'ប្រភេទដែលបានជ្រើសរើសមិនត្រឹមត្រូវ',
            'status.required' => 'សូមជ្រើសរើសស្ថានភាព',
            'status.in' => 'ស្ថានភាពត្រូវតែជា draft ឬ published',
            'featuredImage.image' => 'ឯកសារត្រូវតែជារូបភាព',
            'featuredImage.mimes' => 'រូបភាពត្រូវតែជា JPEG, JPG, PNG ឬ WebP',
            'featuredImage.max' => 'រូបភាពមិនអាចលើសពី 2MB',
        ];
    }

    public function update()
    {
        // Validate input
        $validated = $this->validate();

        // គ្រប់គ្រង published_at field
        if ($validated['status'] === 'published' && !$this->blog->published_at) {
            // ប្រសិនបើកំពុងបោះផ្សាយលើកទីមួយ
            $validated['published_at'] = now();
        } elseif ($validated['status'] === 'draft') {
            // ប្រសិនបើប្តូរមកជា draft វិញ
            $validated['published_at'] = null;
        }
        // បើមិនដូច្នេះទេ (បោះផ្សាយរួចហើយ) រក្សា published_at ចាស់

        if ($this->featuredImage) {
            // លុបរូបភាពចាស់ (ប្រសិនបើមាន)
            if ($this->currentFeaturedImage) {
                Storage::disk('public')->delete($this->currentFeaturedImage);
            }

            // រក្សាទុករូបភាពថ្មី
            $path = $this->featuredImage->store('images/blogs', 'public');
            $validated['featured_image'] = $path;
        }

        // ធ្វើបច្ចុប្បន្នភាព blog
        $this->blog->update($validated);

        // បង្ហាញសារជោគជ័យ
        Flux::toast(text: 'អត្ថបទត្រូវបានកែសម្រួលរួចរាល់',variant: 'success');
        
        // Redirect ទៅទំព័រគ្រប់គ្រង
        return $this->redirect(route('blogs.manage'), navigate: true);
    }

    public function removeFeaturedImage(): void
    {
        // លុបពី storage
        if ($this->currentFeaturedImage) {
            Storage::disk('public')->delete($this->currentFeaturedImage);
        }

        // ធ្វើបច្ចុប្បន្នភាព database
        $this->blog->update(['featured_image' => null]);

        // ធ្វើបច្ចុប្បន្នភាព local state
        $this->currentFeaturedImage = null;
        $this->featuredImage = null;

        Flux::toast(text: 'រូបភាពត្រូវបានលុបរួចរាល់',variant: 'success');
    }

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
            <flux:heading size="xl">កែប្រែអត្ថបទ</flux:heading>
            <flux:text class="mt-2">កែប្រែពត៌មានរបស់អត្ថបទរបស់អ្នក</flux:text>
        </div>

        <div class="flex gap-3">
            <flux:button variant="ghost" href="{{ route('blogs.manage') }}" wire:navigate>
                បោះបង់
            </flux:button>

            <flux:button variant="primary" type="submit" form="blog-form">
                រក្សាទុកការផ្លាស់ប្តូរ
            </flux:button>
        </div>
    </div>

    @persist('toast')
        <flux:toast />
    @endpersist

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Main Form (2/3 width) --}}
        <div class="lg:col-span-2 space-y-6">

            <flux:card>
                <flux:heading size="xl" class="mb-2">ព័ត៌មានទូទៅ</flux:heading>
                <flux:separator class="mb-2" />
                <form id="blog-form" wire:submit="update" class="space-y-6">

                    {{-- Title --}}
                    <flux:field>
                        <flux:label>
                            ចំណងជើង
                            <span class="text-red-500">*</span>
                        </flux:label>
                        <flux:input
                            wire:model.live.debounce.300ms="title"
                            name="title"
                            placeholder="បញ្ចូលចំណងជើងអត្ថបទ"
                        />
                        <flux:error name="title" />
                        @if($title)
                            <flux:description>
                                {{ strlen($title) }} តួអក្សរ (10-255)
                            </flux:description>
                        @endif
                    </flux:field>

                    {{-- Slug --}}
                    <flux:field>
                        <flux:label>
                            Slug (URL)
                            <span class="text-red-500">*</span>
                        </flux:label>
                        <flux:input
                            wire:model.blur="slug"
                            name="slug"
                            placeholder="my-blog-post-title"
                        />
                        <flux:error name="slug" />
                        @if($slug)
                            <flux:description>
                                Preview: <span class="font-mono text-zinc-600">{{ config('app.url') }}/blogs/{{ $slug }}</span>
                            </flux:description>
                        @endif
                    </flux:field>

                    {{-- Excerpt --}}
                    <flux:field>
                        <flux:label>សង្ខេប</flux:label>
                        <flux:textarea
                            wire:model="excerpt"
                            name="excerpt"
                            placeholder="សង្ខេបខ្លឹមសារអត្ថបទ (150-300 តួអក្សរ)"
                            rows="3"
                        />
                        <flux:error name="excerpt" />
                        @if($excerpt)
                            <flux:description>
                                {{ strlen($excerpt) }} តួអក្សរ (អតិបរមា 500)
                            </flux:description>
                        @endif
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
                </form>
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
                        <flux:label>
                            ស្ថានភាពបោះផ្សាយ
                            <span class="text-red-500">*</span>
                        </flux:label>
                        <flux:select wire:model="status" name="status">
                            <option value="draft">សេចក្តីព្រាង</option>
                            <option value="published">បោះផ្សាយ</option>
                        </flux:select>
                        <flux:error name="status" />
                    </flux:field>

                    <flux:field>
                        <flux:label>
                            ប្រភេទអត្ថបទ
                            <span class="text-red-500">*</span>
                        </flux:label>
                        <flux:select wire:model="category_id" name="category">
                            <option value="">ជ្រើសរើសប្រភេទ</option>
                            @foreach($this->categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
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
                            {{-- បង្ហាញ Preview នៃរូបភាពថ្មីដែលបានជ្រើសរើស --}}
                            <img
                                src="{{ $featuredImage->temporaryUrl() }}"
                                alt="Preview"
                                class="w-full h-full object-cover"
                            >
                        @elseif ($currentFeaturedImage)
                            {{-- បង្ហាញរូបភាពចាស់ពី database --}}
                            <img
                                src="{{ asset('storage/' . $currentFeaturedImage) }}"
                                alt="{{ $blog->title }}"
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
                            @if ($currentFeaturedImage || $featuredImage)
                                ជំនួសរូបភាព
                            @else
                                ជ្រើសរើសរូបភាព
                            @endif
                        </flux:button>
                    </div>

                    {{-- Cancel Upload Button (បើកំពុង upload រូបភាពថ្មី) --}}
                    @if ($featuredImage)
                        <flux:button
                            variant="ghost"
                            class="w-full"
                            wire:click="$set('featuredImage', null)"
                        >
                            <flux:icon.x-mark class="size-4" />
                            បោះបង់
                        </flux:button>
                    @endif

                    {{-- Remove Button (បើមានរូបភាពចាស់ និងមិនកំពុង upload ថ្មី) --}}
                    @if ($currentFeaturedImage && !$featuredImage)
                        <flux:button
                            variant="danger"
                            class="w-full"
                            wire:click="removeFeaturedImage"
                            wire:confirm="តើអ្នកប្រាកដថាចង់លុបរូបភាពនេះមែនទេ?"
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
</div>