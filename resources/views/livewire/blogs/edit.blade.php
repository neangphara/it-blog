<?php

use Livewire\Volt\Component;
use Livewire\Attributes\{Computed, Title};
use App\Models\{Blog, Category};
use Illuminate\Support\Str;
use Flux\Flux;
use Livewire\WithFileUploads; // ✨ Import
use Illuminate\Support\Facades\Storage; // ✨ Import

new class extends Component {
    use WithFileUploads; // ✨ បន្ថែម Trait
    // Blog model ដែលយើងកំពុងកែប្រែ (មកពី Route Model Binding)
    public Blog $blog;

    // Form properties
    public string $title = '';
    public string $slug = '';
    public string $excerpt = '';
    public string $content = '';
    public int $category_id = 0;
    public string $status = 'draft';

    // ✨ Properties សម្រាប់ featured image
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
            // ✨ Validation rule សម្រាប់រូបភាព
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
            // ✨ Error messages សម្រាប់រូបភាព
            'featuredImage.image' => 'ឯកសារត្រូវតែជារូបភាព',
            'featuredImage.mimes' => 'រូបភាពត្រូវតែជា JPEG, JPG, PNG ឬ WebP',
            'featuredImage.max' => 'រូបភាពមិនអាចលើសពី 2MB',
        ];
    }

    /**
     * រក្សាទុកការកែប្រែ
     */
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

        // ✨ គ្រប់គ្រង featured image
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
        Flux::toast(
            text: 'អត្ថបទត្រូវបានកែសម្រួលរួចរាល់',
            variant: 'success'
        );
        

        // Redirect ទៅទំព័រគ្រប់គ្រង
        return $this->redirect(route('blogs.manage'), navigate: true);
    }

    // ✨ Method សម្រាប់លុបរូបភាព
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

        Flux::toast(
            text: 'រូបភាពត្រូវបានលុបរួចរាល់',
            variant: 'success'
        );
    }

    /**
     * ផ្តល់ជូន categories សម្រាប់ dropdown
     * ប្រើ #[Computed] ដើម្បី cache results
     */
    #[Computed]
    public function categories()
    {
        return Category::orderBy('name')->get();
    }

    /**
     * ផ្តល់ជូន page title ថាមវន្ត
     */
    public function getTitle(): string
    {
        return 'កែប្រែអត្ថបទ - ' . $this->blog->title;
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
                        <flux:label>
                            ខ្លឹមសារ
                            <span class="text-red-500">*</span>
                        </flux:label>

                        {{-- Tiptap Toolbar --}}
                        <div id="tiptap-toolbar" class="border border-zinc-300 rounded-t-lg bg-zinc-50 p-2 flex flex-wrap gap-1">
                            {{-- Headings --}}
                            <div class="flex gap-1 border-r border-zinc-300 pr-2">
                                <button type="button" data-action="heading-1" class="p-2 rounded hover:bg-zinc-100 text-zinc-600 text-sm font-bold" title="Heading 1">
                                    H1
                                </button>
                                <button type="button" data-action="heading-2" class="p-2 rounded hover:bg-zinc-100 text-zinc-600 text-sm font-bold" title="Heading 2">
                                    H2
                                </button>
                                <button type="button" data-action="heading-3" class="p-2 rounded hover:bg-zinc-100 text-zinc-600 text-sm font-bold" title="Heading 3">
                                    H3
                                </button>
                                <button type="button" data-action="paragraph" class="p-2 rounded hover:bg-zinc-100 text-zinc-600 text-sm" title="Paragraph">
                                    P
                                </button>
                            </div>

                            {{-- Text Formatting --}}
                            <div class="flex gap-1 border-r border-zinc-300 pr-2">
                                <button type="button" data-action="bold" class="p-2 rounded hover:bg-zinc-100 text-zinc-600 font-bold" title="Bold">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M6 4v12h4.5a3.5 3.5 0 001.838-6.486A3.5 3.5 0 0010.5 4H6zm2 2h2.5a1.5 1.5 0 010 3H8V6zm0 5h2.5a1.5 1.5 0 010 3H8v-3z"/>
                                    </svg>
                                </button>
                                <button type="button" data-action="italic" class="p-2 rounded hover:bg-zinc-100 text-zinc-600 italic" title="Italic">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M8 2h8v2h-3l-2 12h3v2H6v-2h3l2-12H8V2z"/>
                                    </svg>
                                </button>
                                <button type="button" data-action="strike" class="p-2 rounded hover:bg-zinc-100 text-zinc-600" title="Strikethrough">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z"/>
                                    </svg>
                                </button>
                                <button type="button" data-action="code" class="p-2 rounded hover:bg-zinc-100 text-zinc-600 font-mono text-sm" title="Inline Code">
                                    </>
                                </button>
                            </div>

                            {{-- Lists --}}
                            <div class="flex gap-1 border-r border-zinc-300 pr-2">
                                <button type="button" data-action="bullet-list" class="p-2 rounded hover:bg-zinc-100 text-zinc-600" title="Bullet List">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5 4a1 1 0 011-1h8a1 1 0 011 1v12a1 1 0 01-1 1H6a1 1 0 01-1-1V4zm2 0v12h6V4H7z"/>
                                        <circle cx="7" cy="6" r="1"/>
                                        <circle cx="7" cy="10" r="1"/>
                                        <circle cx="7" cy="14" r="1"/>
                                    </svg>
                                </button>
                                <button type="button" data-action="ordered-list" class="p-2 rounded hover:bg-zinc-100 text-zinc-600" title="Numbered List">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M4 4a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zm0 6a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zm0 6a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1z"/>
                                    </svg>
                                </button>
                                <button type="button" data-action="blockquote" class="p-2 rounded hover:bg-zinc-100 text-zinc-600" title="Blockquote">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5 4a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V6a2 2 0 00-2-2H5zm0 2h10v10H5V6z"/>
                                    </svg>
                                </button>
                                <button type="button" data-action="code-block" class="p-2 rounded hover:bg-zinc-100 text-zinc-600 font-mono text-sm" title="Code Block">
                                    {}
                                </button>
                            </div>

                            {{-- Link --}}
                            <div class="flex gap-1 border-r border-zinc-300 pr-2">
                                <button type="button" data-action="link" class="p-2 rounded hover:bg-zinc-100 text-zinc-600" title="Insert Link">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M12.586 4.586a2 2 0 112.828 2.828l-3 3a2 2 0 01-2.828 0 1 1 0 00-1.414 1.414 4 4 0 005.656 0l3-3a4 4 0 00-5.656-5.656l-1.5 1.5a1 1 0 101.414 1.414l1.5-1.5zm-5 5a2 2 0 012.828 0 1 1 0 101.414-1.414 4 4 0 00-5.656 0l-3 3a4 4 0 105.656 5.656l1.5-1.5a1 1 0 10-1.414-1.414l-1.5 1.5a2 2 0 11-2.828-2.828l3-3z"/>
                                    </svg>
                                </button>
                            </div>

                            {{-- Misc --}}
                            <div class="flex gap-1 border-r border-zinc-300 pr-2">
                                <button type="button" data-action="horizontal-rule" class="p-2 rounded hover:bg-zinc-100 text-zinc-600" title="Horizontal Rule">
                                    ―
                                </button>
                            </div>

                            {{-- Undo/Redo --}}
                            <div class="flex gap-1">
                                <button type="button" data-action="undo" class="p-2 rounded hover:bg-zinc-100 text-zinc-600" title="Undo">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M9.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 1.414L7.414 9H15a1 1 0 110 2H7.414l2.293 2.293a1 1 0 010 1.414z"/>
                                    </svg>
                                </button>
                                <button type="button" data-action="redo" class="p-2 rounded hover:bg-zinc-100 text-zinc-600" title="Redo">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10.293 14.707a1 1 0 001.414 0l4-4a1 1 0 000-1.414l-4-4a1 1 0 10-1.414 1.414L12.586 9H5a1 1 0 100 2h7.586l-2.293 2.293a1 1 0 000 1.414z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- Tiptap Editor --}}
                        <div
                            id="tiptap-editor"
                            class="border border-t-0 border-zinc-300 rounded-b-lg bg-white"
                            wire:ignore
                        ></div>

                        <flux:error name="content" />

                        @if($content)
                            <flux:description>
                                {{ strlen(strip_tags($content)) }} តួអក្សរ (យ៉ាងតិច 100)
                            </flux:description>
                        @endif

                        {{-- Initialize Tiptap --}}
                        @script
                        <script>
                            let editor = null;

                            // Initialize editor when component loads
                            if (typeof initTiptapEditor !== 'undefined') {
                                const editorElement = document.getElementById('tiptap-editor');
                                const toolbarElement = document.getElementById('tiptap-toolbar');

                                if (editorElement && toolbarElement) {
                                    editor = initTiptapEditor(
                                        editorElement,
                                        $wire,
                                        'content',
                                        'សរសេរខ្លឹមសារអត្ថបទរបស់អ្នកនៅទីនេះ...'
                                    );

                                    if (editor) {
                                        setupTiptapToolbar(editor, toolbarElement);
                                    }
                                }
                            }

                            // Cleanup on component destroy
                            Livewire.hook('element.removed', (el) => {
                                if (editor) {
                                    editor.destroy();
                                    editor = null;
                                }
                            });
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

            {{-- Publishing Info --}}
            <flux:card>
                <flux:heading size="xl" class="mb-2">ព័ត៌មានបោះផ្សាយ</flux:heading>
                <flux:separator class="mb-2" />
                <div class="space-y-4 text-sm">

                    <div class="flex items-center justify-between py-2 border-b border-zinc-100">
                        <span class="text-zinc-600">បង្កើតនៅ:</span>
                        <span class="font-semibold text-zinc-900">{{ $blog->created_at->format('M d, Y') }}</span>
                    </div>

                    <div class="flex items-center justify-between py-2 border-b border-zinc-100">
                        <span class="text-zinc-600">កែប្រែចុងក្រោយ:</span>
                        <span class="font-semibold text-zinc-900">{{ $blog->updated_at->format('M d, Y') }}</span>
                    </div>

                    <div class="flex items-center justify-between py-2 border-b border-zinc-100">
                        <span class="text-zinc-600">ចំនួនមើល:</span>
                        <span class="font-semibold text-zinc-900">{{ number_format($blog->views_count) }}</span>
                    </div>

                    <div class="flex items-center justify-between py-2 border-b border-zinc-100">
                        <span class="text-zinc-600">អ្នកនិពន្ធ:</span>
                        <span class="font-semibold text-zinc-900">{{ $blog->user->name }}</span>
                    </div>

                    <div class="flex items-center justify-between py-2">
                        <span class="text-zinc-600">ស្ថានភាពបច្ចុប្បន្ន:</span>
                        @if($blog->status === 'published')
                            <flux:badge color="green" size="sm">បានបោះផ្សាយ</flux:badge>
                        @else
                            <flux:badge color="amber" size="sm">សេចក្តីព្រាង</flux:badge>
                        @endif
                    </div>

                </div>
            </flux:card>
        </div>
    </div>
</div>