<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Computed;
use App\Models\{Blog, Category};
use Illuminate\Support\Str;
use Flux\Flux;
use Livewire\WithFileUploads; // ✨ Import
use Illuminate\Support\Facades\Storage; // ✨ Import

new class extends Component {
    use WithFileUploads; // ✨ បន្ថែម Trait

    // Reactive properties (Public)
    public $title = '';
    public $slug = '';
    public $excerpt = '';
    public $content = '';
    public $category_id = '';
    public $status = 'draft';

    // ✨ Property សម្រាប់ featured image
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
            // ✨ Validation rule សម្រាប់រូបភាព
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
            // ✨ Error messages សម្រាប់រូបភាព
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

        // ✨ Upload featured image (ប្រសិនបើមាន)
        if ($this->featuredImage) {
            // រក្សាទុករូបភាពនៅ storage/app/public/images/blogs
            $path = $this->featuredImage->store('images/blogs', 'public');
            $validated['featured_image'] = $path;
        }

        // Create blog
        Blog::create($validated);

        // Flash success message
        Flux::toast(
            text: 'អត្ថបទត្រូវបានរក្សាទុកជោគជ័យ',
            variant: 'success'
        );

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