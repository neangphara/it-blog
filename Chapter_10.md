# Chapter 10: បន្ថែមរូបភាពបង្ហាញ (Featured Image Upload)

## 🎯 គោលដៅនៃជំពូកនេះ

នៅក្នុងជំពូកមុន យើងបានរៀនបង្កើត កែប្រែ និងលុបអត្ថបទរួចហើយ។ ឥឡូវនេះយើងនឹងបន្ថែមមុខងារសំខាន់មួយទៀត គឺ **ការបញ្ចូលរូបភាពបង្ហាញ** (Featured Image) សម្រាប់អត្ថបទ។

នៅក្នុងជំពូកនេះ យើងនឹងរៀន:

- ការបង្កើត Migration សម្រាប់រក្សាទុក featured image
- ការប្រើ Livewire `WithFileUploads` trait
- ការ Upload រូបភាពនិងរក្សាទុកក្នុង Storage
- ការ Validate រូបភាព (type, size)
- ការបង្ហាញ Preview មុនពេលរក្សាទុក
- ការជំនួសរូបភាពចាស់ដោយរូបភាពថ្មី
- ការលុបរូបភាពចេញ
- ការប្រើ Symbolic Link សម្រាប់ public storage

---

## 📚 ការយល់ដឹងមូលដ្ឋាន

### ១. Laravel File Storage

Laravel ផ្តល់ជូន File Storage system ដែលអនុញ្ញាតឱ្យយើងរក្សាទុកឯកសារបានយ៉ាងងាយស្រួល។

**Storage Disks:**

- `local` - រក្សាទុកនៅ `storage/app`
- `public` - រក្សាទុកនៅ `storage/app/public` (accessible publicly)
- `s3` - រក្សាទុកនៅ Amazon S3 (cloud storage)

**សម្រាប់រូបភាពបង្ហាញ យើងនឹងប្រើ `public` disk:**

```php
use Illuminate\Support\Facades\Storage;

// រក្សាទុកឯកសារ
Storage::disk('public')->put('images/blog.jpg', $file);

// លុបឯកសារ
Storage::disk('public')->delete('images/blog.jpg');

// ពិនិត្យថាឯកសារមានឬអត់
Storage::disk('public')->exists('images/blog.jpg');
```

### ២. Symbolic Link

ឯកសារដែលរក្សាទុកនៅ `storage/app/public` មិនអាចចូលប្រើបានដោយផ្ទាល់ពី web។ យើងត្រូវបង្កើត **Symbolic Link** ពី `public/storage` ទៅ `storage/app/public`:

```bash
php artisan storage:link
```

បន្ទាប់ពីរត់ command នេះ URL របស់រូបភាពនឹងជា:

```
https://it-blog.test/storage/images/blog.jpg
```

### ៣. Livewire File Uploads

Livewire ផ្តល់ជូន `WithFileUploads` trait សម្រាប់ handle file uploads:

```php
use Livewire\WithFileUploads;

class BlogCreate extends Component
{
    use WithFileUploads;

    public $featuredImage; // property សម្រាប់រក្សាទុក file

    public function save()
    {
        // Validate
        $this->validate([
            'featuredImage' => 'image|max:2048', // 2MB max
        ]);

        // រក្សាទុក
        $path = $this->featuredImage->store('images/blogs', 'public');
        // $path = "images/blogs/abc123.jpg"
    }
}
```

**នៅក្នុង Blade:**

```blade
<input type="file" wire:model="featuredImage" accept="image/*">

{{-- Preview --}}
@if ($featuredImage)
    <img src="{{ $featuredImage->temporaryUrl() }}">
@endif
```

### ៤. Image Validation Rules

```php
'featuredImage' => [
    'required',           // ចាំបាច់
    'image',              // ត្រូវតែជារូបភាព (jpeg, png, bmp, gif, svg, webp)
    'mimes:jpeg,jpg,png,webp',  // file types អនុញ្ញាត
    'max:2048',           // 2MB អតិបរមា (គិតជា kilobytes)
    'dimensions:min_width=400,min_height=300', // ទំហំអប្បបរមា
]
```

### ៥. Replacing vs Removing Images

**Replace (ជំនួស):**

- លុបរូបភាពចាស់ពី storage
- Upload និងរក្សាទុករូបភាពថ្មី
- ធ្វើបច្ចុប្បន្នភាព database field

**Remove (លុប):**

- លុបរូបភាពពី storage
- Set database field ជា `null`

---

## 🛠️ ការអនុវត្តជាជំហាន

### ជំហានទី ១: បង្កើត Migration សម្រាប់ Featured Image

យើងត្រូវបន្ថែម column `featured_image` ទៅ `blogs` table:

```bash
php artisan make:migration add_featured_image_to_blogs_table
```

បើកឯកសារ `database/migrations/xxxx_add_featured_image_to_blogs_table.php` ហើយសរសេរ:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            // បន្ថែម column សម្រាប់រក្សាទុក image path
            $table->string('featured_image')->nullable()->after('slug');
        });
    }

    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->dropColumn('featured_image');
        });
    }
};
```

រត់ migration:

```bash
php artisan migrate
```

**Output:**

```
  INFO  Running migrations.

  2024_xx_xx_xxxxxx_add_featured_image_to_blogs_table ............... DONE
```

---

### ជំហានទី ២: ធ្វើបច្ចុប្បន្នភាព Blog Model

បើកឯកសារ `app/Models/Blog.php` ហើយបន្ថែម `featured_image` ទៅក្នុង `$fillable`:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Blog extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'featured_image', // ✨ បន្ថែមនេះ
        'excerpt',
        'content',
        'status',
        'published_at',
        'views_count',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
```

---

### ជំហានទី ៣: បង្កើត Symbolic Link

រត់ command នេះដើម្បីបង្កើត symbolic link:

```bash
php artisan storage:link
```

**Output:**

```
  INFO  The [public/storage] link has been connected to [storage/app/public].
```

ពិនិត្យមើលថា `public/storage` directory ត្រូវបានបង្កើត (វាជា symbolic link ទៅ `storage/app/public`):

```bash
ls -la public/
```

អ្នកគួរឃើញ:

```
storage -> ../storage/app/public
```

---

### ជំហានទី ៤: ធ្វើបច្ចុប្បន្នភាព Create Component

បើកឯកសារ `resources/views/livewire/blogs/create.blade.php` ហើយធ្វើការកែប្រែ:

**ផ្នែក PHP (ខាងលើ):**

```php
<?php

use Livewire\Volt\Component;
use Livewire\Attributes\{Computed, Title};
use Livewire\WithFileUploads; // ✨ Import
use App\Models\{Blog, Category};
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage; // ✨ Import
use Flux\Flux;

new class extends Component {
    use WithFileUploads; // ✨ បន្ថែម Trait

    // Form properties
    public string $title = '';
    public string $slug = '';
    public string $excerpt = '';
    public string $content = '';
    public int $category_id = 0;
    public string $status = 'draft';

    // ✨ Property សម្រាប់ featured image
    public $featuredImage = null;

    public function updatedTitle($value): void
    {
        $this->slug = Str::slug($value);
    }

    protected function rules(): array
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
            // ✨ Error messages សម្រាប់រូបភាព
            'featuredImage.image' => 'ឯកសារត្រូវតែជារូបភាព',
            'featuredImage.mimes' => 'រូបភាពត្រូវតែជា JPEG, JPG, PNG ឬ WebP',
            'featuredImage.max' => 'រូបភាពមិនអាចលើសពី 2MB',
        ];
    }

    public function save()
    {
        $validated = $this->validate();

        // កំណត់ published_at
        if ($validated['status'] === 'published') {
            $validated['published_at'] = now();
        }

        // ✨ Upload featured image (ប្រសិនបើមាន)
        if ($this->featuredImage) {
            // រក្សាទុករូបភាពនៅ storage/app/public/images/blogs
            $path = $this->featuredImage->store('images/blogs', 'public');
            $validated['featured_image'] = $path;
        }

        // កំណត់ user_id
        $validated['user_id'] = auth()->id();

        // បង្កើត blog
        Blog::create($validated);

        Flux::toast(
            text: 'អត្ថបទត្រូវបានបង្កើតរួចរាល់',
            variant: 'success'
        );

        return $this->redirect(route('blogs.manage'), navigate: true);
    }

    #[Computed]
    public function categories()
    {
        return Category::orderBy('name')->get();
    }
}; ?>
```

**ផ្នែក Blade (ខាងក្រោម) - ធ្វើបច្ចុប្បន្នភាព Featured Image Card:**

រកឃើញ `{{-- Featured Image Card --}}` section ហើយជំនួសដោយ:

```blade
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
```

---

### ជំហានទី ៥: ធ្វើបច្ចុប្បន្នភាព Edit Component

បើកឯកសារ `resources/views/livewire/blogs/edit.blade.php` ហើយធ្វើការកែប្រែ:

**ផ្នែក PHP (ខាងលើ):**

```php
<?php

use Livewire\Volt\Component;
use Livewire\Attributes\{Computed, Title};
use Livewire\WithFileUploads; // ✨ Import
use App\Models\{Blog, Category};
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage; // ✨ Import
use Flux\Flux;

new class extends Component {
    use WithFileUploads; // ✨ បន្ថែម Trait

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

    public function mount(Blog $blog): void
    {
        $this->blog = $blog;
        $this->title = $blog->title;
        $this->slug = $blog->slug;
        $this->excerpt = $blog->excerpt ?? '';
        $this->content = $blog->content;
        $this->category_id = $blog->category_id;
        $this->status = $blog->status;

        // ✨ រក្សាទុករូបភាពចាស់
        $this->currentFeaturedImage = $blog->featured_image;
    }

    public function updatedTitle($value): void
    {
        $originalSlug = Str::slug($this->blog->title);

        if ($this->slug === $originalSlug || empty($this->slug)) {
            $this->slug = Str::slug($value);
        }
    }

    protected function rules(): array
    {
        return [
            'title' => 'required|min:10|max:255',
            'slug' => 'required|unique:blogs,slug,' . $this->blog->id,
            'excerpt' => 'nullable|max:500',
            'content' => 'required|min:100',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:draft,published',
            // ✨ Validation rule សម្រាប់រូបភាព
            'featuredImage' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ];
    }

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

    public function update()
    {
        $validated = $this->validate();

        // គ្រប់គ្រង published_at field
        if ($validated['status'] === 'published' && !$this->blog->published_at) {
            $validated['published_at'] = now();
        } elseif ($validated['status'] === 'draft') {
            $validated['published_at'] = null;
        }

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

        Flux::toast(
            text: 'អត្ថបទត្រូវបានកែសម្រួលរួចរាល់',
            variant: 'success'
        );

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

    #[Computed]
    public function categories()
    {
        return Category::orderBy('name')->get();
    }

    public function getTitle(): string
    {
        return 'កែប្រែអត្ថបទ - ' . $this->blog->title;
    }
}; ?>
```

**ផ្នែក Blade (ខាងក្រោម) - ធ្វើបច្ចុប្បន្នភាព Featured Image Card:**

រកឃើញ `{{-- Featured Image Card (Placeholder) --}}` section ហើយជំនួសដោយ:

```blade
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
```

---

### ជំហានទី ៦: ធ្វើបច្ចុប្បន្នភាព Manage Component (បង្ហាញរូបភាពក្នុងតារាង)

បើកឯកសារ `resources/views/livewire/blogs/manage.blade.php` ហើយកែប្រែ table structure:

រកឃើញ `<flux:table.columns>` section ហើយបន្ថែម column សម្រាប់រូបភាព:

```blade
<flux:table.columns>
    <flux:table.column class="w-20">រូបភាព</flux:table.column> {{-- ✨ បន្ថែម --}}
    <flux:table.column>ចំណងជើង</flux:table.column>
    <flux:table.column>ប្រភេទ</flux:table.column>
    <flux:table.column>ស្ថានភាព</flux:table.column>
    <flux:table.column>ចំនួនមើល</flux:table.column>
    <flux:table.column>កាលបរិច្ឆេទ</flux:table.column>
    <flux:table.column class="w-24">សកម្មភាព</flux:table.column>
</flux:table.columns>
```

រកឃើញ `@forelse($this->blogs as $blog)` loop ហើយបន្ថែម cell សម្រាប់រូបភាព:

```blade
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

    {{-- Title Cell --}}
    <flux:table.cell>
        <!-- existing code -->
    </flux:table.cell>

    <!-- ... other cells ... -->
</flux:table.row>
```

---

## 🧪 ការធ្វើតេស្តគ្រប់ជ្រុងជ្រោយ

### តេស្តទី ១: Upload រូបភាពពេលបង្កើតអត្ថបទ

**ជំហាន:**

1. ចូលទៅកាន់: `https://it-blog.test/blogs/create`
2. បំពេញ form ទាំងអស់
3. ចុច "ជ្រើសរើសរូបភាព" button
4. ជ្រើសរើសរូបភាព (JPG, PNG, ឬ WebP)
5. រង់ចាំ upload (មើល loading indicator)
6. ចុច "រក្សាទុក"

**សាកល្បងឱ្យឃើញ:**

- ✅ File input dialog បើក
- ✅ បន្ទាប់ពីជ្រើសរើស បង្ហាញ "កំពុងផ្ទុករូបភាព..."
- ✅ រូបភាព preview បង្ហាញត្រឹមត្រូវ
- ✅ Button ប្តូរពី "ជ្រើសរើសរូបភាព" ទៅជា "ជំនួសរូបភាព"
- ✅ មាន "លុបរូបភាព" button បង្ហាញ
- ✅ បន្ទាប់ពីរក្សាទុក redirect ទៅ manage page
- ✅ រូបភាពបង្ហាញក្នុងតារាង

**ពិនិត្យមើល Storage:**

```bash
ls -la storage/app/public/images/blogs/
```

អ្នកគួរឃើញរូបភាពដែល upload រួចហើយ។

---

### តេស្តទី ២: Validation - File Type មិនត្រឹមត្រូវ

**ជំហាន:**

1. ចូលទៅកាន់ create page
2. សាកល្បង upload ឯកសារ PDF, DOCX, ឬ video
3. ចុច "រក្សាទុក"

**សាកល្បងឱ្យឃើញ:**

- ✅ បង្ហាញ error message: "រូបភាពត្រូវតែជា JPEG, JPG, PNG ឬ WebP"
- ✅ Form មិនត្រូវបាន submit

---

### តេស្តទី ៣: Validation - File Size លើសពី 2MB

**ជំហាន:**

1. រករូបភាពធំជាង 2MB
2. សាកល្បង upload
3. ចុច "រក្សាទុក"

**សាកល្បងឱ្យឃើញ:**

- ✅ បង្ហាញ error message: "រូបភាពមិនអាចលើសពី 2MB"
- ✅ Form មិនត្រូវបាន submit

---

### តេស្តទី ៤: បោះបង់ការ Upload

**ជំហាន:**

1. ជ្រើសរើសរូបភាពមួយ
2. មើល preview បង្ហាញ
3. ចុច "លុបរូបភាព" button

**សាកល្បងឱ្យឃើញ:**

- ✅ Preview បាត់
- ✅ Button ត្រឡប់ទៅជា "ជ្រើសរើសរូបភាព"
- ✅ "លុបរូបភាព" button បាត់

---

### តេស្តទី ៥: កែប្រែ - ជំនួសរូបភាពចាស់

**ជំហាន:**

1. បើកអត្ថបទដែលមានរូបភាពរួចហើយ
2. មើលរូបភាពចាស់បង្ហាញ
3. ចុច "ជំនួសរូបភាព"
4. ជ្រើសរើសរូបភាពថ្មី
5. មើល preview រូបភាពថ្មី
6. ចុច "រក្សាទុកការផ្លាស់ប្តូរ"

**សាកល្បងឱ្យឃើញ:**

- ✅ រូបភាពចាស់បង្ហាញត្រឹមត្រូវ
- ✅ បន្ទាប់ពីជ្រើសរើស preview រូបភាពថ្មីបង្ហាញ
- ✅ មាន "បោះបង់" button
- ✅ បន្ទាប់ពីរក្សាទុក:
    - រូបភាពថ្មីបង្ហាញក្នុង manage table
    - រូបភាពចាស់ត្រូវបានលុបពី storage

**ពិនិត្យមើល Storage:**

```bash
ls -la storage/app/public/images/blogs/
```

រូបភាពចាស់មិនគួរមានទៀតទេ។

---

### តេស្តទី ៦: លុបរូបភាពចាស់

**ជំហាន:**

1. បើកអត្ថបទដែលមានរូបភាពរួចហើយ
2. ចុច "លុបរូបភាព" button (danger button)
3. Confirm នៅក្នុង dialog

**សាកល្បងឱ្យឃើញ:**

- ✅ បង្ហាញ confirmation dialog: "តើអ្នកប្រាកដថាចង់លុបរូបភាពនេះមែនទេ?"
- ✅ បន្ទាប់ពី confirm:
    - រូបភាពបាត់
    - បង្ហាញ placeholder
    - បង្ហាញ toast message: "រូបភាពត្រូវបានលុបរួចរាល់"
    - "លុបរូបភាព" button បាត់
- ✅ រូបភាពត្រូវបានលុបពី storage

---

### តេស្តទី ៧: បោះបង់ការជំនួស (Cancel Replace)

**ជំហាន:**

1. បើកអត្ថបទដែលមានរូបភាពរួចហើយ
2. ចុច "ជំនួសរូបភាព"
3. ជ្រើសរើសរូបភាពថ្មី (preview បង្ហាញ)
4. ចុច "បោះបង់" button
5. មើលថារូបភាពចាស់ត្រឡប់មកវិញ

**សាកល្បងឱ្យឃើញ:**

- ✅ Preview រូបភាពថ្មីបង្ហាញ
- ✅ បន្ទាប់ពីចុចបោះបង់:
    - Preview រូបភាពថ្មីបាត់
    - រូបភាពចាស់បង្ហាញវិញ
    - "បោះបង់" button បាត់
    - "លុបរូបភាព" button បង្ហាញវិញ

---

### តេស្តទី ៨: រូបភាពនៅ Manage Page

**ជំហាន:**

1. ចូលទៅកាន់: `https://it-blog.test/blogs/manage`
2. មើល table columns
3. ពិនិត្យរូបភាពសម្រាប់អត្ថបទនីមួយៗ

**សាកល្បងឱ្យឃើញ:**

- ✅ Column "រូបភាព" បង្ហាញនៅខាងឆ្វេង
- ✅ អត្ថបទដែលមានរូបភាព → បង្ហាញ thumbnail (16x12)
- ✅ អត្ថបទដែលគ្មានរូបភាព → បង្ហាញ placeholder icon
- ✅ រូបភាព thumbnail បង្ហាញត្រឹមត្រូវ (មិនខូច)

---

### តេស្តទី ៩: Responsive Image Display

**ជំហាន:**

1. Upload រូបភាពធំ (landscape)
2. Upload រូបភាពវែង (portrait)
3. Upload រូបភាពការ៉េ
4. មើលថាទាំងអស់បង្ហាញត្រឹមត្រូវក្នុង aspect-video container

**សាកល្បងឱ្យឃើញ:**

- ✅ រូបភាពទាំងអស់ fit ក្នុង container (aspect-video)
- ✅ ប្រើ `object-cover` ដើម្បី maintain aspect ratio
- ✅ គ្មានរូបភាព distorted ឬខូច

---

### តេស្តទី ១០: Storage Link ដំណើរការ

**ជំហាន:**

1. បើក browser inspector (F12)
2. ទៅ Network tab
3. Upload និងរក្សាទុករូបភាព
4. ទៅ manage page
5. ពិនិត្យ URL របស់រូបភាព

**សាកល្បងឱ្យឃើញ:**

- ✅ រូបភាព URL: `https://it-blog.test/storage/images/blogs/xyz.jpg`
- ✅ រូបភាព load បានជោគជ័យ (HTTP 200)
- ✅ គ្មាន 404 error

**ប្រសិនបើមាន 404:**

```bash
# រត់ storage:link ម្តងទៀត
php artisan storage:link
```

---

## 🎨 បន្ថែមលក្ខណៈពិសេស (Optional)

### ១. Image Resize/Optimize (Laravel Intervention Image)

ដើម្បីកាត់បន្ថយទំហំរូបភាព និង optimize performance:

**ជំហានទី ១: Install Intervention Image**

```bash
composer require intervention/image-laravel
```

**ជំហានទី ២: បន្ថែម Logic ក្នុង Component**

```php
use Intervention\Image\Laravel\Facades\Image;

public function save()
{
    // ... validation ...

    if ($this->featuredImage) {
        // អាន image
        $image = Image::read($this->featuredImage);

        // Resize ទៅ max width 1200px (រក្សា aspect ratio)
        $image->scale(width: 1200);

        // បង្កើត filename
        $filename = Str::random(40) . '.jpg';
        $path = 'images/blogs/' . $filename;

        // រក្សាទុកជា JPEG quality 80%
        Storage::disk('public')->put(
            $path,
            (string) $image->toJpeg(80)
        );

        $validated['featured_image'] = $path;
    }

    // ... rest of code ...
}
```

**ផលប្រយោជន៍:**

- រូបភាពតូចជាង (load លឿនជាង)
- Fixed size (consistent UI)
- Convert ទាំងអស់ទៅជា JPEG (simple)

---

### ២. Multiple Image Variants (Thumbnail, Medium, Large)

បង្កើត sizes ច្រើនសម្រាប់ responsive images:

```php
public function save()
{
    if ($this->featuredImage) {
        $image = Image::read($this->featuredImage);
        $filename = Str::random(40);

        // Large (1200px)
        $large = $image->scale(width: 1200);
        Storage::disk('public')->put(
            "images/blogs/large/{$filename}.jpg",
            (string) $large->toJpeg(80)
        );

        // Medium (800px)
        $medium = $image->scale(width: 800);
        Storage::disk('public')->put(
            "images/blogs/medium/{$filename}.jpg",
            (string) $medium->toJpeg(80)
        );

        // Thumbnail (400px)
        $thumbnail = $image->scale(width: 400);
        Storage::disk('public')->put(
            "images/blogs/thumbnails/{$filename}.jpg",
            (string) $thumbnail->toJpeg(80)
        );

        $validated['featured_image'] = "images/blogs/large/{$filename}.jpg";
    }

    // ... rest of code ...
}
```

**ប្រើក្នុង Blade:**

```blade
{{-- Manage table - ប្រើ thumbnail --}}
<img src="{{ asset('storage/' . str_replace('large', 'thumbnails', $blog->featured_image)) }}">

{{-- Blog detail page - ប្រើ large --}}
<img src="{{ asset('storage/' . $blog->featured_image) }}">
```

---

### ៣. Cropping Tool (Client-side)

ប្រើ JavaScript library ដូចជា [Cropper.js](https://fengyuanchen.github.io/cropperjs/) ឬ [Croppie](https://foliotek.github.io/Croppie/):

**ជំហានទី ១: Install Croppie**

```bash
npm install croppie
```

**ជំហានទី ២: Add to Blade**

```blade
@assets
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/croppie/2.6.5/croppie.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/croppie/2.6.5/croppie.min.js"></script>
@endassets

<div id="image-crop-container"></div>

<script>
let croppie = new Croppie(document.getElementById('image-crop-container'), {
    viewport: { width: 400, height: 300 },
    boundary: { width: 500, height: 400 }
});

// Upload និង crop
croppie.bind({
    url: imageUrl
});

// ទទួល cropped image
croppie.result('blob').then(function(blob) {
    // Upload ទៅ Livewire
    @this.upload('featuredImage', blob);
});
</script>
```

---

### ៤. Drag & Drop Upload

ធ្វើឱ្យអ្នកប្រើអាច drag & drop រូបភាពចូលក្នុង zone:

```blade
<div
    x-data="{
        isDragging: false,
        handleDrop(e) {
            this.isDragging = false;
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                @this.upload('featuredImage', files[0]);
            }
        }
    }"
    @dragover.prevent="isDragging = true"
    @dragleave.prevent="isDragging = false"
    @drop.prevent="handleDrop"
    :class="isDragging ? 'border-indigo-500 bg-indigo-50' : 'border-zinc-200'"
    class="aspect-video bg-zinc-100 rounded-xl border-2 border-dashed flex items-center justify-center cursor-pointer transition-colors"
    onclick="document.getElementById('featured-image-input').click()"
>
    @if ($featuredImage)
        <img src="{{ $featuredImage->temporaryUrl() }}" class="w-full h-full object-cover">
    @else
        <div class="text-center">
            <flux:icon.arrow-up-tray class="size-12 text-zinc-400 mx-auto mb-2" />
            <p class="text-sm text-zinc-500">ចុច ឬ drag រូបភាពមកទីនេះ</p>
        </div>
    @endif
</div>
```

---

### ៥. Image URL (External Images)

អនុញ្ញាតឱ្យប្រើ URL ជំនួស upload:

**បន្ថែម Property:**

```php
public $featuredImageUrl = '';
```

**បន្ថែមក្នុង Form:**

```blade
<flux:tabs>
    <flux:tab name="upload">Upload</flux:tab>
    <flux:tab name="url">URL</flux:tab>
</flux:tabs>

<flux:tab-panel name="upload">
    {{-- existing upload UI --}}
</flux:tab-panel>

<flux:tab-panel name="url">
    <flux:input
        wire:model="featuredImageUrl"
        placeholder="https://example.com/image.jpg"
    />
</flux:tab-panel>
```

**ក្នុង save() method:**

```php
if ($this->featuredImage) {
    // Upload logic
} elseif ($this->featuredImageUrl) {
    $validated['featured_image'] = $this->featuredImageUrl;
}
```

---

### ៦. Image Gallery (Multiple Images)

ជំនួសឱ្យ single image ប្រើ gallery:

```php
public $images = [];

protected function rules(): array
{
    return [
        // ...
        'images.*' => 'image|mimes:jpeg,jpg,png,webp|max:2048',
    ];
}

public function save()
{
    $imagePaths = [];

    foreach ($this->images as $image) {
        $path = $image->store('images/blogs', 'public');
        $imagePaths[] = $path;
    }

    $validated['images'] = json_encode($imagePaths);

    // ...
}
```

```blade
<input type="file" wire:model="images" multiple accept="image/*">

@foreach ($images as $index => $image)
    <img src="{{ $image->temporaryUrl() }}">
@endforeach
```

---

## ✅ Best Practices និង Tips

### ១. ប្រើ unique filenames

```php
// ✅ ល្អ - generate random filename
$filename = Str::random(40) . '.' . $this->featuredImage->extension();
$path = $this->featuredImage->storeAs('images/blogs', $filename, 'public');

// ❌ មិនល្អ - ប្រើ original filename (អាចមាន conflict)
$path = $this->featuredImage->store('images/blogs', 'public');
```

### ២. លុបរូបភាពចាស់មុនពេលជំនួស

```php
// ✅ ល្អ
if ($this->currentFeaturedImage) {
    Storage::disk('public')->delete($this->currentFeaturedImage);
}

// ❌ មិនល្អ - រូបភាពចាស់នៅតែមានក្នុង storage (waste space)
```

### ៣. Validate image dimensions

```php
'featuredImage' => [
    'image',
    'max:2048',
    'dimensions:min_width=800,min_height=600', // ✅ ensure minimum quality
]
```

### ៤. ប្រើ `.gitignore` សម្រាប់ storage

ក្នុង `storage/app/public/.gitignore`:

```
*
!.gitignore
```

នេះធានាថារូបភាពដែល upload មិនត្រូវបាន commit ទៅ Git។

### ៥. Handle errors gracefully

```php
try {
    if ($this->currentFeaturedImage) {
        Storage::disk('public')->delete($this->currentFeaturedImage);
    }
} catch (\Exception $e) {
    // Log error but don't stop execution
    Log::error('Failed to delete old image: ' . $e->getMessage());
}
```

### ៦. Optimize image loading

```blade
{{-- ✅ ល្អ - lazy load images --}}
<img src="..." loading="lazy" alt="...">

{{-- ✅ ល្អ - specify dimensions --}}
<img src="..." width="400" height="300" alt="...">
```

### ៧. ប្រើ asset() helper

```php
// ✅ ត្រឹមត្រូវ
<img src="{{ asset('storage/' . $blog->featured_image) }}">

// ❌ កំហុស - hardcoded domain
<img src="https://it-blog.test/storage/{{ $blog->featured_image }}">
```

### ៨. Secure file uploads

```php
// ✅ Validate file type strictly
'featuredImage' => 'image|mimes:jpeg,jpg,png,webp|max:2048',

// ❌ មិនល្អ - accept all files
'featuredImage' => 'file|max:2048',
```

---

## ⚠️ កំហុសញឹកញាប់

### ១. ភ្លេច storage:link

```bash
# ❌ Error: រូបភាពមិនបង្ហាញ (404)

# ✅ Fix: រត់ command នេះ
php artisan storage:link
```

### ២. ភ្លេច WithFileUploads trait

```php
// ❌ Error: "Method Livewire\Volt\Component::temporaryUrl does not exist"
class BlogCreate extends Component {
    public $featuredImage;
}

// ✅ Fix
use Livewire\WithFileUploads;

class BlogCreate extends Component {
    use WithFileUploads;
    public $featuredImage;
}
```

### ៣. មិនលុបរូបភាពចាស់

```php
// ❌ កំហុស - waste storage space
if ($this->featuredImage) {
    $path = $this->featuredImage->store('images/blogs', 'public');
    $validated['featured_image'] = $path;
}

// ✅ ត្រឹមត្រូវ
if ($this->featuredImage) {
    if ($this->currentFeaturedImage) {
        Storage::disk('public')->delete($this->currentFeaturedImage); // លុបចាស់
    }
    $path = $this->featuredImage->store('images/blogs', 'public');
    $validated['featured_image'] = $path;
}
```

### ៤. hardcode disk path

```php
// ❌ កំហុស
<img src="/storage/{{ $blog->featured_image }}">

// ✅ ត្រឹមត្រូវ - ប្រើ asset() helper
<img src="{{ asset('storage/' . $blog->featured_image) }}">
```

### ៥. ភ្លេច accept attribute

```blade
{{-- ❌ មិនល្អ - អនុញ្ញាតគ្រប់ file types --}}
<input type="file" wire:model="featuredImage">

{{-- ✅ ល្អ - filter image files only --}}
<input type="file" wire:model="featuredImage" accept="image/*">
```

### ៦. ប្រើ storage path ជំនួស public path

```php
// ❌ កំហុស - full storage path មិនដំណើរការ
<img src="{{ $blog->featured_image }}">
// Result: <img src="images/blogs/abc.jpg"> (404)

// ✅ ត្រឹមត្រូវ
<img src="{{ asset('storage/' . $blog->featured_image) }}">
// Result: <img src="https://it-blog.test/storage/images/blogs/abc.jpg">
```

### ៧. ភ្លេចពិនិត្យ existence មុនពេលលុប

```php
// ❌ អាចមាន error
Storage::disk('public')->delete($this->currentFeaturedImage);

// ✅ ត្រឹមត្រូវ
if ($this->currentFeaturedImage && Storage::disk('public')->exists($this->currentFeaturedImage)) {
    Storage::disk('public')->delete($this->currentFeaturedImage);
}
```

---

## 🏠 លំហាត់ផ្ទះ

### ១. Add Image Alt Text Field ⭐

បន្ថែម field សម្រាប់ image alt text (SEO):

**Steps:**

1. បន្ថែម `featured_image_alt` column ទៅ migration
2. បន្ថែម input field ក្នុង form
3. រក្សាទុក និងបង្ហាញក្នុង `<img alt="...">`

### ២. Image Lazy Loading ⭐

Implement lazy loading សម្រាប់រូបភាពក្នុង manage table:

**Hint:**

```blade
<img src="..." loading="lazy" alt="...">
```

### ៣. Image Preview Modal ⭐⭐

បង្កើត modal សម្រាប់មើលរូបភាពពេញ:

**Steps:**

1. ចុចលើ thumbnail បើក modal
2. បង្ហាញរូបភាពពេញក្នុង modal
3. បន្ថែម zoom functionality

### ៤. Bulk Image Upload ⭐⭐

អនុញ្ញាត upload រូបភាពច្រើនក្នុងពេលតែមួយ:

**Hint:**

```blade
<input type="file" wire:model="images" multiple accept="image/*">
```

```php
public $images = [];

foreach ($this->images as $image) {
    $path = $image->store('images/blogs', 'public');
}
```

### ៥. Image Watermark ⭐⭐⭐

បន្ថែម watermark លើរូបភាពដែល upload:

**Hint:** ប្រើ Intervention Image

```php
$image = Image::read($this->featuredImage);
$watermark = Image::read(public_path('images/watermark.png'));
$image->place($watermark, 'bottom-right', 10, 10);
```

### ៦. AVIF/WebP Conversion ⭐⭐⭐

Convert រូបភាពទាំងអស់ទៅជា WebP format (smaller size):

**Hint:**

```php
Storage::disk('public')->put(
    $path,
    (string) $image->toWebp(80)
);
```

### ៧. Image Analytics ⭐⭐⭐

Track ថារូបភាពណាត្រូវបាន view ច្រើនបំផុត:

**Steps:**

1. បន្ថែម `image_views_count` column
2. Increment count នៅពេលរូបភាពត្រូវបាន load
3. បង្ហាញ statistics

---

## 📝 សង្ខេប

នៅក្នុងជំពូកនេះ យើងបានរៀន:

✅ **File Storage System**

- យល់ពី Laravel Storage disks (local, public, s3)
- បង្កើត symbolic link ដោយ `php artisan storage:link`
- ប្រើ Storage facade សម្រាប់ file operations

✅ **Image Upload**

- ប្រើ Livewire `WithFileUploads` trait
- Upload រូបភាពដោយ `wire:model`
- រក្សាទុកក្នុង storage ដោយ `store()` method

✅ **Image Validation**

- Validate file type: `image|mimes:jpeg,jpg,png,webp`
- Validate file size: `max:2048` (2MB)
- Validate dimensions: `dimensions:min_width=800`

✅ **Image Preview**

- បង្ហាញ preview ដោយ `temporaryUrl()`
- បង្ហាញរូបភាពពី storage ដោយ `asset('storage/...')`

✅ **Image Management**

- ជំនួសរូបភាព: លុបចាស់ + upload ថ្មី
- លុបរូបភាព: `Storage::delete()` + set field = null
- Cancel upload: `$set('featuredImage', null)`

✅ **Best Practices**

- លុបរូបភាពចាស់មុនពេលជំនួស
- ប្រើ unique filenames
- Validate strictly (file type, size, dimensions)
- ប្រើ asset() helper សម្រាប់ URLs
- Handle errors gracefully

✅ **Optional Features**

- Image resize/optimize (Intervention Image)
- Multiple variants (thumbnail, medium, large)
- Cropping tool (Cropper.js)
- Drag & drop upload
- External image URLs

នៅជំពូកបន្ទាប់ យើងនឹងរៀនអំពីការបង្ហាញអត្ថបទនៅ Frontend (Public Blog Page) ជាមួយ featured image, responsive design, និង SEO optimization! 🎉

---

**ចំណាំចុងក្រោយ:**

បច្ចុប្បន្ន application របស់យើងមានមុខងារគ្រប់គ្រាន់សម្រាប់ប្រព័ន្ធគ្រប់គ្រង blog ពេញលេញ:

**មុខងារដែលមាន:**

- ✅ Create blogs with featured image (Chapter 7, 10)
- ✅ Read/List blogs with image thumbnails (Chapter 8, 10)
- ✅ Update blogs and replace images (Chapter 9, 10)
- ✅ Delete blogs and remove images (Chapter 9, 10)
- ✅ Image upload, validation, preview (Chapter 10)

**មុខងារបន្ទាប់ (Chapter 11+):**

- 📝 Public blog page (មើលអត្ថបទជា visitor)
- 🎨 Responsive design និង SEO optimization
- 💬 Comments system
- 🏷️ Tags functionality
- 🔍 Advanced search with images
- 📊 Image analytics និង optimization
