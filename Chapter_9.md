# Chapter 9: កែប្រែ និងលុបអត្ថបទ (Edit and Delete Blogs)

## 🎯 គោលដៅនៃជំពូកនេះ

នៅក្នុងជំពូកមុន យើងបានរៀនបង្កើតអត្ថបទថ្មី និងបង្ហាញទិន្នន័យពីមូលដ្ឋានទិន្នន័យជាមួយមុខងារ filter និង search រួចហើយ។ ឥឡូវនេះយើងនឹងបន្ថែមមុខងារសំខាន់ចុងក្រោយ គឺ **កែប្រែ** និង **លុប** អត្ថបទ។

នៅក្នុងជំពូកនេះ យើងនឹងរៀន:

- ការប្រើប្រាស់ `php artisan make:volt blogs/edit` ដើម្បីបង្កើត component កែប្រែ
- ការប្រើ Route Model Binding សម្រាប់ការចាប់យក Blog model ដោយស្វ័យប្រវត្តិ
- ការផ្ទុកទិន្នន័យចាស់ចូលក្នុងទម្រង់ (Form) ដោយប្រើ `mount()` method
- ការធ្វើបច្ចុប្បន្នភាព (Update) ទិន្នន័យក្នុងមូលដ្ឋានទិន្នន័យ
- ការ validate ដោយអនុញ្ញាតឱ្យប្រើ slug ចាស់បាន
- ការពិនិត្យមើលមុខងារលុបដែលបានធ្វើរួចហើយក្នុងជំពូកទី ៨
- ការធ្វើតេស្តគ្រប់មុខងារ

---

## 📚 ការយល់ដឹងមូលដ្ឋាន

### ១. Route Model Binding

Route Model Binding គឺជាមុខងារដ៏ល្អមួយរបស់ Laravel ដែលអនុញ្ញាតឱ្យ Laravel ស្វែងរក Model ដោយស្វ័យប្រវត្តិពី URL parameter:

```php
// routes/web.php
Route::get('/blogs/{blog}/edit', ...);
```

នៅពេលអ្នកប្រើចូលទៅ URL នេះ:

```
https://it-blog.test/blogs/5/edit
```

Laravel នឹង:

1. យក parameter `{blog}` ដែលមានតម្លៃ `5`
2. ដំណើរការ `Blog::findOrFail(5)` ដោយស្វ័យប្រវត្តិ
3. Inject Blog model ទៅក្នុង Component property `public Blog $blog`
4. បើមិនឃើញ Blog នោះ បង្ហាញ 404 error

**ផលប្រយោជន៍:**

- មិនចាំបាច់សរសេរ `Blog::findOrFail()` ដោយដៃ
- មិនចាំបាច់ពិនិត្យថា blog មានឬអត់
- Laravel ធ្វើរាល់ការពិនិត្យឱ្យយើងស្រេច

### ២. Update vs Create

មុនពេលចាប់ផ្តើម យើងត្រូវយល់ពីភាពខុសគ្នារវាង Create និង Update:

**Create (បង្កើតថ្មី):**

```php
Blog::create([
    'title' => 'ចំណងជើង',
    'content' => 'ខ្លឹមសារ',
    // ...
]);  // បង្កើត record ថ្មីក្នុងមូលដ្ឋានទិន្នន័យ
```

**Update (ធ្វើបច្ចុប្បន្នភាព):**

```php
$blog->update([
    'title' => 'ចំណងជើងថ្មី',
    'content' => 'ខ្លឹមសារថ្មី',
    // ...
]);  // ធ្វើបច្ចុប្បន្នភាព record ដែលមានស្រាប់
```

**ការខុសគ្នាសំខាន់:**

- `create()` បង្កើត record ថ្មី → INSERT INTO SQL
- `update()` កែប្រែ record ដែលមាន → UPDATE SQL

### ៣. mount() Method ក្នុង Livewire

នៅពេលកែប្រែ យើងត្រូវផ្ទុកទិន្នន័យចាស់ពីមូលដ្ឋានទិន្នន័យចូលក្នុង component properties។ Livewire ផ្តល់ជូន `mount()` method សម្រាប់គោលបំណងនេះ:

```php
public function mount(Blog $blog)
{
    // ផ្ទុកទិន្នន័យចាស់ពី database ចូលក្នុង properties
    $this->blog = $blog;
    $this->title = $blog->title;
    $this->slug = $blog->slug;
    $this->content = $blog->content;
    $this->category_id = $blog->category_id;
    $this->status = $blog->status;
}
```

`mount()` method ដំណើរការ:

- ដំណើរការតែម្តងពេល component ត្រូវបាន load
- ដូចទៅនឹង `constructor` ក្នុង PHP classes
- ត្រូវបានដំណើរការមុន `render()` method

### ៤. Unique Validation ពេលកែប្រែ

ចំណុចពិសេសមួយគឺ validation rule `unique`។ នៅពេលបង្កើតថ្មី យើងមិនអនុញ្ញាតឱ្យមាន slug ដូចគ្នា:

```php
// ពេលបង្កើតថ្មី
'slug' => 'required|unique:blogs,slug'
```

ប៉ុន្តែនៅពេលកែប្រែ យើងត្រូវអនុញ្ញាតឱ្យប្រើ slug ចាស់របស់ blog នោះបាន:

```php
// ពេលកែប្រែ - អនុញ្ញាត slug ចាស់
'slug' => 'required|unique:blogs,slug,' . $this->blog->id
//                                        ^^^^^^^^^^^^^^^^ លើកលែង blog ID នេះ
```

វាមានន័យថា: "slug ត្រូវតែ unique ទាំងអស់ លើកលែងតែ blog ដែលមាន ID នេះ"

### ៥. Delete Confirmation Modal

នៅក្នុងជំពូកទី ៨ យើងបានធ្វើមុខងារលុបជាមួយ confirmation modal រួចហើយ។ នៅជំពូកនេះ យើងនឹងពិនិត្យមើលវាម្តងទៀត និងធ្វើតេស្តឱ្យបានគ្រប់ជ្រុងជ្រោយ។

---

## 🛠️ ការអនុវត្តជាជំហាន

### ជំហានទី ១: បង្កើត Volt Component សម្រាប់កែប្រែ

ដូចជាជំពូក ៧ និង ៨ យើងនឹងប្រើ Artisan command ដើម្បីបង្កើត Volt component:

```bash
php artisan make:volt blogs/edit --class
```

ការប្រតិបត្តិ command នេះនឹងបង្កើតឯកសារថ្មី:

```
resources/views/livewire/blogs/edit.blade.php
```

Output ដែលអ្នកនឹងឃើញ:

```
  INFO  Volt component [resources/views/livewire/blogs/edit.blade.php] created successfully.
```

---

### ជំហានទី ២: ចម្លង HTML ពី Static File (ប្រសិនបើមាន)

**ចំណាំសំខាន់:** ប្រសិនបើអ្នកមានឯកសារ static `resources/views/pages/blogs/edit.blade.php` ពីមុន អ្នកអាចចម្លង HTML structure ពីវា។ ប្រសិនបើគ្មាន អ្នកអាចចម្លងពី `create.blade.php` ហើយកែសម្រួលវា។

យើងនឹងសរសេរ component ថ្មីទាំងស្រុង ដោយប្រើគំរូពីជំពូក ៧។

---

### ជំហានទី ៣: ធ្វើការអនុវត្ត Edit Component

បើកឯកសារ `resources/views/livewire/blogs/edit.blade.php` ហើយជំនួសខ្លឹមសារទាំងអស់ដោយ:

```blade
<?php

use Livewire\Volt\Component;
use Livewire\Attributes\{Computed, Title};
use App\Models\{Blog, Category};
use Illuminate\Support\Str;
use Flux\Flux;

new class extends Component {
    // Blog model ដែលយើងកំពុងកែប្រែ (មកពី Route Model Binding)
    public Blog $blog;

    // Form properties
    public string $title = '';
    public string $slug = '';
    public string $excerpt = '';
    public string $content = '';
    public int $category_id = 0;
    public string $status = 'draft';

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
                        <flux:textarea
                            wire:model="content"
                            name="content"
                            placeholder="សរសេរខ្លឹមសារអត្ថបទរបស់អ្នកនៅទីនេះ..."
                            rows="15"
                        />
                        <flux:error name="content" />
                        @if($content)
                            <flux:description>
                                {{ strlen($content) }} តួអក្សរ (យ៉ាងតិច 100) - ប្រើ Markdown ដើម្បីតុបតែង
                            </flux:description>
                        @endif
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

            {{-- Featured Image Card (Placeholder) --}}
            <flux:card>
                <flux:heading size="xl" class="mb-2">រូបភាពបង្ហាញ</flux:heading>
                <div class="space-y-4">

                    {{-- Image Preview --}}
                    <div class="aspect-video bg-zinc-100 rounded-xl border-2 border-dashed border-zinc-200 flex items-center justify-center">
                        <div class="text-center">
                            <flux:icon.photo class="size-12 text-zinc-400 mx-auto mb-2" />
                            <p class="text-sm text-zinc-500">គ្មានរូបភាព</p>
                        </div>
                    </div>

                    <flux:button variant="outline" class="w-full" disabled>
                        <flux:icon.arrow-up-tray class="size-4" />
                        ជ្រើសរើសរូបភាព
                    </flux:button>

                    <flux:description class="text-center">
                        JPG, PNG ឬ WebP (max 2MB)
                        <br>
                        <span class="text-xs text-zinc-400">(មុខងារនេះនឹងត្រូវបានបន្ថែមនៅជំពូកក្រោយ)</span>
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
```

**ចំណុចសំខាន់ៗនៅក្នុង Component នេះ:**

1. **Route Model Binding:** `public Blog $blog` - Laravel inject blog model ដោយស្វ័យប្រវត្តិ
2. **mount() Method:** ផ្ទុកទិន្នន័យចាស់ពី database ចូលក្នុង form properties
3. **updatedTitle():** Auto-generate slug ប៉ុន្តែតែបើវាជា slug ចាស់ ឬទទេ (ការពារមិនឱ្យលុប slug ដែលអ្នកប្រើកែផ្ទាល់ខ្លួន)
4. **Unique Validation:** `unique:blogs,slug,' . $this->blog->id` - អនុញ្ញាតឱ្យប្រើ slug ចាស់
5. **update() Method:** ប្រើ `$this->blog->update()` ជំនួស `Blog::create()`
6. **#[Computed] categories:** Cache category list
7. **published_at Logic:** កំណត់ published_at តែពេលបោះផ្សាយលើកទីមួយ

---

### ជំហានទី ៤: ធ្វើបច្ចុប្បន្នភាព Routes

បើកឯកសារ `routes/web.php` ហើយបន្ថែម route សម្រាប់ edit page:

**ចំណុចសំខាន់:** ប្រើ `Volt::route()` ដូចជាជំពូក ៧ និង ៨។

```php
<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::view('/', 'welcome')->name('home');

Route::get('/blogs', function () {
    return view('pages.blogs');
})->name('blogs');

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Blog Management
    Route::prefix('blogs')->name('blogs.')->group(function () {

        // គ្រប់គ្រងអត្ថបទទាំងអស់ (Manage - ពីជំពូកទី ៨)
        Volt::route('/manage', 'blogs.manage')->name('manage');

        // បង្កើតអត្ថបទថ្មី (Create - ពីជំពូកទី ៧)
        Volt::route('/create', 'blogs.create')->name('create');

        // ✨ កែប្រែអត្ថបទ (Edit - ជំពូកនេះ)
        Volt::route('/{blog}/edit', 'blogs.edit')->name('edit');

    });

});

require __DIR__.'/settings.php';
```

**ពន្យល់:**

- Route pattern `/{blog}/edit` - `{blog}` នឹងត្រូវបាន Route Model Binding inject ជា Blog model
- `Volt::route()` maps ទៅ `resources/views/livewire/blogs/edit.blade.php`
- Named route: `route('blogs.edit', $blog)` ឬ `route('blogs.edit', 5)`

---

### ជំហានទី ៥: លុបឯកសារចាស់ (ប្រសិនបើមាន)

ប្រសិនបើអ្នកមានឯកសារ static `resources/views/pages/blogs/edit.blade.php` ពីមុន អ្នកគួរលុបវាចោល:

```bash
rm resources/views/pages/blogs/edit.blade.php
```

ឬប្រើ command:

```bash
# នៅលើ macOS/Linux
rm -f resources/views/pages/blogs/edit.blade.php

# នៅលើ Windows (PowerShell)
Remove-Item resources/views/pages/blogs/edit.blade.php -ErrorAction SilentlyContinue
```

---

### ជំហានទី ៦: ពិនិត្យមើល Delete Functionality (ពីជំពូកទី ៨)

នៅក្នុង **ជំពូកទី ៨** យើងបានធ្វើមុខងារលុបជាមួយ confirmation modal រួចហើយ។ តោះយើងពិនិត្យមើលវាម្តងទៀត។

បើកឯកសារ `resources/views/livewire/blogs/manage.blade.php` ហើយធ្វើការត្រឹមតែបន្ថែម Edit button (ប្រសិនបើមិនទាន់មាន):

**ពិនិត្យមើលថាមាន properties ទាំងនេះនៅក្នុង PHP section:**

```php
<?php

use Livewire\Volt\Component;
use Livewire\Attributes\{Computed, Url};
use Livewire\WithPagination;
use App\Models\Blog;

new class extends Component {
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url]
    public string $status = '';

    #[Url]
    public string $sort = 'latest';

    // Property សម្រាប់ Delete Modal
    public ?int $blogToDelete = null;

    // ... computed properties ...

    /**
     * បើក modal សម្រាប់ confirm delete
     */
    public function confirmDelete(int $blogId): void
    {
        $this->blogToDelete = $blogId;
        $this->dispatch('open-modal', 'delete-blog-modal');
    }

    /**
     * លុប blog
     */
    public function delete(): void
    {
        if (!$this->blogToDelete) {
            return;
        }

        $blog = Blog::find($this->blogToDelete);

        if ($blog) {
            $title = $blog->title;
            $blog->delete();

            session()->flash('success', "អត្ថបទ \"{$title}\" ត្រូវបានលុបជោគជ័យ!");
        }

        $this->blogToDelete = null;
        $this->resetPage(); // ត្រឡប់ទៅទំព័រទី ១ នៃ pagination
    }

    // ... other methods ...
};
?>
```

**ពិនិត្យមើលថាមាន Delete Modal នៅចុង Blade template:**

```blade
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
```

**ពិនិត្យមើលថា Edit និង Delete buttons មាននៅក្នុង table action column:**

```blade
<flux:table.cell>
    <flux:dropdown>
        <flux:button icon:trailing="ellipsis-horizontal" size="sm" variant="ghost"></flux:button>
        <flux:menu>
            {{-- Edit Button --}}
            <flux:menu.item icon="pencil-square" :href="route('blogs.edit', $blog)" wire:navigate>
                កែប្រែ
            </flux:menu.item>

            {{-- Delete Button --}}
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
```

---

## 🧪 ការធ្វើតេស្តគ្រប់ជ្រុងជ្រោយ

### តេស្តទី ១: ពិនិត្យមើល Edit Page Loading

**ជំហាន:**

1. ចូលទៅកាន់: `https://it-blog.test/blogs/manage`
2. ចុច "កែប្រែ" (Edit button) នៅលើអត្ថបទណាមួយ
3. URL គួរផ្លាស់ប្តូរទៅជា: `https://it-blog.test/blogs/5/edit` (5 គឺ blog ID)

**សាកល្បងឱ្យឃើញ:**

- ✅ ទំព័រ load ដោយគ្មានបញ្ហា
- ✅ Header បង្ហាញ "កែប្រែអត្ថបទ"
- ✅ ទិន្នន័យចាស់ទាំងអស់បង្ហាញត្រឹមត្រូវ:
    - Title field មានចំណងជើងចាស់
    - Slug field មាន slug ចាស់
    - Excerpt field មានសង្ខេបចាស់ (ឬទទេ)
    - Content field មានខ្លឹមសារចាស់
    - Category dropdown selected ត្រឹមត្រូវ
    - Status dropdown selected ត្រឹមត្រូវ
- ✅ Publishing Info card បង្ហាញ:
    - កាលបរិច្ឆេទបង្កើត
    - កាលបរិច្ឆេទកែប្រែចុងក្រោយ
    - ចំនួនមើល
    - អ្នកនិពន្ធ
    - ស្ថានភាពបច្ចុប្បន្ន

---

### តេស្តទី ២: Auto-Generate Slug

**ជំហាន:**

1. នៅក្នុងទំព័រកែប្រែ ផ្លាស់ប្តូរចំណងជើង
2. រង់ចាំ 300ms (debounce time)

**សាកល្បងឱ្យឃើញ:**

- ✅ ប្រសិនបើ slug នៅតែជា slug ចាស់ → slug ត្រូវបានធ្វើបច្ចុប្បន្នភាព
- ✅ ប្រសិនបើអ្នកបានកែ slug ផ្ទាល់ខ្លួន → slug មិនត្រូវបានផ្លាស់ប្តូរ (ការពារ custom slug)
- ✅ Character counter ត្រូវបានធ្វើបច្ចុប្បន្នភាព

**ឧទាហរណ៍:**

```
Scenario 1:
- Original: title="Laravel Tutorial", slug="laravel-tutorial"
- Change title to: "PHP Tutorial"
- Result: slug auto-updates to "php-tutorial" ✅

Scenario 2:
- Original: title="Laravel Tutorial", slug="laravel-tutorial"
- User manually changes slug to: "awesome-laravel-guide"
- Change title to: "PHP Tutorial"
- Result: slug stays "awesome-laravel-guide" (doesn't auto-update) ✅
```

---

### តេស្តទី ៣: Validation

**ជំហានៈ ទទេចំណងជើង**

1. លុបចំណងជើងទាំងអស់
2. ចុច "រក្សាទុកការផ្លាស់ប្តូរ"

**សាកល្បងឱ្យឃើញ:**

- ✅ បង្ហាញ error message: "សូមបញ្ចូលចំណងជើង"
- ✅ Form មិនត្រូវបាន submit
- ✅ Validation error summary បង្ហាញនៅខាងលើ

**ជំហានៈ ចំណងជើងខ្លីពេក**

1. បញ្ចូលចំណងជើងត្រឹមតែ 5 តួអក្សរ
2. ចុច "រក្សាទុកការផ្លាស់ប្តូរ"

**សាកល្បងឱ្យឃើញ:**

- ✅ បង្ហាញ error: "ចំណងជើងត្រូវមានយ៉ាងតិច 10 តួអក្សរ"

**ជំហានៈ ខ្លឹមសារខ្លីពេក**

1. បញ្ចូលខ្លឹមសារត្រឹមតែ 50 តួអក្សរ
2. ចុច "រក្សាទុកការផ្លាស់ប្តូរ"

**សាកល្បងឱ្យឃើញ:**

- ✅ បង្ហាញ error: "ខ្លឹមសារត្រូវមានយ៉ាងតិច 100 តួអក្សរ"

**ជំហានៈ Slug Duplicate (ផ្សេងពី blog បច្ចុប្បន្ន)**

1. បើកទំព័រកែប្រែសម្រាប់ Blog A
2. ផ្លាស់ប្តូរ slug ទៅជា slug របស់ Blog B
3. ចុច "រក្សាទុកការផ្លាស់ប្តូរ"

**សាកល្បងឱ្យឃើញ:**

- ✅ បង្ហាញ error: "Slug នេះត្រូវបានប្រើរួចហើយ"

**ជំហានៈ Slug ដូចគ្នា (របស់ blog បច្ចុប្បន្ន)**

1. មិនផ្លាស់ប្តូរ slug
2. កែតែ title ឬ content
3. ចុច "រក្សាទុកការផ្លាស់ប្តូរ"

**សាកល្បងឱ្យឃើញ:**

- ✅ រក្សាទុកបានជោគជ័យ (មិនមាន slug error)

---

### តេស្តទី ៤: Update Successfully

**ជំហាន:**

1. កែប្រែ title ពី "Laravel Tutorial" ទៅជា "Advanced Laravel Guide"
2. កែប្រែ content បន្តិច
3. ផ្លាស់ប្តូរ category
4. ចុច "រក្សាទុកការផ្លាស់ប្តូរ"

**សាកល្បងឱ្យឃើញ:**

- ✅ បង្ហាញ loading overlay "កំពុងរក្សាទុក..."
- ✅ Redirect ទៅទំព័រ manage
- ✅ បង្ហាញ success banner: "អត្ថបទត្រូវបានកែប្រែជោគជ័យ!"
- ✅ ទិន្នន័យក្នុងតារាងធ្វើបច្ចុប្បន្នភាព:
    - Title ថ្មី: "Advanced Laravel Guide"
    - Category ថ្មី
    - "កែប្រែចុងក្រោយ" date ត្រូវបានធ្វើបច្ចុប្បន្នភាព

---

### តេស្តទី ៥: Status Changes

**Scenario A: Draft → Published**

1. បើក blog ដែលមាន status = draft
2. ផ្លាស់ប្តូរ status ទៅជា "បោះផ្សាយ"
3. រក្សាទុក

**សាកល្បងឱ្យឃើញ:**

- ✅ Blog status ក្លាយជា "published"
- ✅ Badge ក្នុង manage table ក្លាយជាពណ៌បៃតង
- ✅ `published_at` field កំណត់ជាពេលវេលាបច្ចុប្បន្ន

**Scenario B: Published → Draft**

1. បើក blog ដែលមាន status = published
2. ផ្លាស់ប្តូរ status ទៅជា "សេចក្តីព្រាង"
3. រក្សាទុក

**សាកល្បងឱ្យឃើញ:**

- ✅ Blog status ក្លាយជា "draft"
- ✅ Badge ក្លាយជាពណ៌លឿង
- ✅ `published_at` field ក្លាយជា null

**Scenario C: Published → Published (កែប្រែខ្លឹមសារ)**

1. បើក blog ដែលបានបោះផ្សាយរួចហើយ
2. កែខ្លឹមសារ ប៉ុន្តែមិនផ្លាស់ប្តូរ status
3. រក្សាទុក

**សាកល្បងឱ្យឃើញ:**

- ✅ ខ្លឹមសារត្រូវបានធ្វើបច្ចុប្បន្នភាព
- ✅ `published_at` នៅដដែល (មិនផ្លាស់ប្តូរ)

---

### តេស្តទី ៦: Delete Functionality

**ជំហានៈ បើក Modal**

1. នៅក្នុងទំព័រ manage ចុច "..." dropdown
2. ចុច "លុប" (Delete button ពណ៌ក្រហម)

**សាកល្បងឱ្យឃើញ:**

- ✅ Modal popup បង្ហាញ
- ✅ Modal មានចំណងជើង "លុបអត្ថបទ?"
- ✅ មានសារព្រមាន "តើអ្នកប្រាកដថាចង់លុបអត្ថបទនេះមែនទេ?"
- ✅ មាន icon ព្រមាន (exclamation-triangle) ពណ៌ក្រហម
- ✅ មាន button "បោះបង់" និង "លុបចោល"

**ជំហានៈ បោះបង់**

1. បើក Delete Modal
2. ចុច "បោះបង់"

**សាកល្បងឱ្យឃើញ:**

- ✅ Modal បិទ
- ✅ អត្ថបទនៅតែមាន (មិនត្រូវបានលុប)

**ជំហានៈ លុបចោល**

1. បើក Delete Modal
2. ចុច "លុបចោល"

**សាកល្បងឱ្យឃើញ:**

- ✅ Modal បិទដោយស្វ័យប្រវត្តិ
- ✅ បង្ហាញ success banner: "អត្ថបទ \"[title]\" ត្រូវបានលុបជោគជ័យ!"
- ✅ អត្ថបទបាត់ពីតារាង
- ✅ Pagination ធ្វើបច្ចុប្បន្នភាព
- ✅ Statistics cards ធ្វើបច្ចុប្បន្នភាព:
    - Total blogs decreases by 1
    - Published/Draft count ធ្វើបច្ចុប្បន្នភាព

---

### តេស្តទី ៧: Delete Last Item on Page

**ជំហាន:**

1. ទៅទំព័រចុងក្រោយនៃ pagination (ឧ. ទំព័រ 3 ដែលមានអត្ថបទត្រឹមតែ 1)
2. លុបអត្ថបទនោះ

**សាកល្បងឱ្យឃើញ:**

- ✅ បន្ទាប់ពីលុប ត្រូវបាន redirect ទៅទំព័រមុន (ទំព័រ 2) ដោយស្វ័យប្រវត្តិ
- ✅ មិនបង្ហាញទំព័រទទេ

---

### តេស្តទី ៨: Navigation Between Pages

**ជំហាន:**

1. ចាប់ផ្តើមពី manage page
2. ចុច Edit លើ blog មួយ
3. កែប្រែ និងរក្សាទុក
4. Redirect ត្រឡប់មក manage page
5. ចុច "បង្កើតអត្ថបទថ្មី"
6. បោះបង់ ត្រឡប់មក manage

**សាកល្បងឱ្យឃើញ:**

- ✅ គ្មានការ reload ទំព័រពេញលេញ (SPA navigation ដោយសារ `wire:navigate`)
- ✅ Transitions រលូន
- ✅ Filter state នៅ manage page preserved (ប្រសិនបើមាន URL parameters)

---

### តេស្តទី ៩: Direct URL Access

**ជំហាន:**

1. សាកល្បងបើក URL ដោយផ្ទាល់: `https://it-blog.test/blogs/5/edit`
2. សាកល្បងបើក URL មិនមាន: `https://it-blog.test/blogs/99999/edit`

**សាកល្បងឱ្យឃើញ:**

- ✅ URL ត្រឹមត្រូវ → បង្ហាញទំព័រកែប្រែជាមួយទិន្នន័យ
- ✅ URL មិនមាន → បង្ហាញ 404 error page

---

### តេស្តទី ១០: Permission & Authorization

**ជំហាន:**

1. បើកទំព័រ edit ក្នុង browser window មួយ (logged in)
2. បើក private/incognito window
3. សាកល្បងចូលទៅ URL edit ដូចគ្នា (មិនបាន login)

**សាកល្បងឱ្យឃើញ:**

- ✅ Redirect ទៅទំព័រ login ដោយស្វ័យប្រវត្តិ (ដោយសារ `auth` middleware)

---

## 🎨 បន្ថែមលក្ខណៈពិសេស (Optional)

### ១. Soft Deletes - ការលុបបណ្តោះអាសន្ន

Soft Delete គឺការ "សម្គាល់ថាបានលុប" ជំនួសឱ្យការលុបពិតប្រាកដពីមូលដ្ឋានទិន្នន័យ។

**ផលប្រយោជន៍:**

- អាច restore អត្ថបទវិញបាន
- រក្សាទុកប្រវត្តិ
- ការពារការលុបចៃដន្យ

**ជំហានទី ១: បង្កើត Migration**

```bash
php artisan make:migration add_soft_deletes_to_blogs_table
```

```php
// database/migrations/xxxx_add_soft_deletes_to_blogs_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->softDeletes(); // បន្ថែម deleted_at column
        });
    }

    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
```

រត់ migration:

```bash
php artisan migrate
```

**ជំហានទី ២: បន្ថែម SoftDeletes Trait ក្នុង Model**

```php
// app/Models/Blog.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // ✨ Import

class Blog extends Model
{
    use SoftDeletes; // ✨ បន្ថែម Trait

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'status',
        'published_at',
        'views_count',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    // ... relationships ...
}
```

**ឥឡូវ Soft Delete ដំណើរការ!**

```php
// ពេលលុប
$blog->delete();
// ➜ មិនលុបពីតប់ ប៉ុន្តែ set deleted_at = now()

// ទាញយកតែអត្ថបទដែលមិនបានលុប (default behavior)
Blog::all();
Blog::where('status', 'published')->get();

// ទាញយកទាំងអ្នកដែលបានលុប
Blog::withTrashed()->get();

// ទាញយកតែអ្នកដែលបានលុប
Blog::onlyTrashed()->get();

// ស្តារអត្ថបទវិញ
$blog->restore();

// លុបពិតប្រាកដ (លុបពីតប់)
$blog->forceDelete();
```

---

### ២. បង្កើតទំព័រ Trash (Recycle Bin)

បង្កើតទំព័រមួយដើម្បីមើល និង restore អត្ថបទដែលបានលុប។

**ជំហានទី ១: បង្កើត Volt Component**

```bash
php artisan make:volt blogs/trash --class
```

**ជំហានទី ២: បន្ថែម Route**

```php
// routes/web.php

Route::prefix('blogs')->name('blogs.')->group(function () {
    Volt::route('/manage', 'blogs.manage')->name('manage');
    Volt::route('/create', 'blogs.create')->name('create');
    Volt::route('/{blog}/edit', 'blogs.edit')->name('edit');

    // ✨ Trash page
    Volt::route('/trash', 'blogs.trash')->name('trash');
});
```

**ជំហានទី ៣: អនុវត្ត Trash Component**

```php
<?php
// resources/views/livewire/blogs/trash.blade.php

use Livewire\Volt\Component;
use Livewire\Attributes\{Computed, Title};
use Livewire\WithPagination;
use App\Models\Blog;

new #[Title('ធុងសំរាម')] class extends Component {
    use WithPagination;

    public ?int $blogToRestore = null;
    public ?int $blogToForceDelete = null;

    #[Computed]
    public function trashedBlogs()
    {
        return Blog::onlyTrashed()
            ->with(['category', 'user'])
            ->latest('deleted_at')
            ->paginate(10);
    }

    public function restore(int $blogId): void
    {
        $blog = Blog::onlyTrashed()->find($blogId);

        if ($blog) {
            $title = $blog->title;
            $blog->restore();
            session()->flash('success', "អត្ថបទ \"{$title}\" ត្រូវបានស្តារជោគជ័យ!");
        }

        $this->resetPage();
    }

    public function forceDelete(int $blogId): void
    {
        $blog = Blog::onlyTrashed()->find($blogId);

        if ($blog) {
            $title = $blog->title;
            $blog->forceDelete();
            session()->flash('success', "អត្ថបទ \"{$title}\" ត្រូវបានលុបជាអចិន្ត្រៃយ៍!");
        }

        $this->resetPage();
    }

    public function emptyTrash(): void
    {
        $count = Blog::onlyTrashed()->count();
        Blog::onlyTrashed()->forceDelete();

        session()->flash('success', "បានលុបអត្ថបទ {$count} ចេញពីធុងសំរាម!");
        $this->resetPage();
    }
}; ?>

<x-layouts::app>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <flux:heading size="xl">ធុងសំរាម</flux:heading>
            <flux:text class="mt-2">អត្ថបទដែលបានលុប</flux:text>
        </div>

        <div class="flex gap-3">
            <flux:button href="{{ route('blogs.manage') }}" wire:navigate variant="ghost">
                ត្រឡប់ក្រោយ
            </flux:button>

            @if($this->trashedBlogs->count() > 0)
                <flux:button variant="danger" wire:click="emptyTrash" wire:confirm="តើអ្នកប្រាកដថាចង់ទទេធុងសំរាមមែនទេ? អត្ថបទទាំងអស់នឹងត្រូវបានលុបជាអចិន្ត្រៃយ៍!">
                    ទទេធុងសំរាម
                </flux:button>
            @endif
        </div>
    </div>

    @if (session('success'))
        <flux:banner variant="success" class="mb-6" dismissible>
            {{ session('success') }}
        </flux:banner>
    @endif

    <flux:card>
        <flux:table>
            <flux:table.columns>
                <flux:table.column>ចំណងជើង</flux:table.column>
                <flux:table.column>ប្រភេទ</flux:table.column>
                <flux:table.column>លុបនៅ</flux:table.column>
                <flux:table.column class="w-32">សកម្មភាព</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse($this->trashedBlogs as $blog)
                    <flux:table.row wire:key="trashed-blog-{{ $blog->id }}">
                        <flux:table.cell>
                            <div>
                                <div class="font-medium text-zinc-900">{{ $blog->title }}</div>
                                <div class="text-sm text-zinc-500">{{ Str::limit($blog->excerpt, 60) }}</div>
                            </div>
                        </flux:table.cell>

                        <flux:table.cell>
                            <flux:badge color="zinc" size="sm">{{ $blog->category->name }}</flux:badge>
                        </flux:table.cell>

                        <flux:table.cell>
                            <div class="text-sm">
                                <div class="text-zinc-900">{{ $blog->deleted_at->format('M d, Y') }}</div>
                                <div class="text-zinc-500">{{ $blog->deleted_at->diffForHumans() }}</div>
                            </div>
                        </flux:table.cell>

                        <flux:table.cell>
                            <div class="flex gap-2">
                                <flux:button size="sm" variant="primary" wire:click="restore({{ $blog->id }})">
                                    ស្តារវិញ
                                </flux:button>

                                <flux:button
                                    size="sm"
                                    variant="danger"
                                    wire:click="forceDelete({{ $blog->id }})"
                                    wire:confirm="តើអ្នកប្រាកដថាចង់លុបជាអចិន្ត្រៃយ៍មែនទេ?"
                                >
                                    លុបជាអចិន្ត្រៃយ៍
                                </flux:button>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="4">
                            <div class="text-center py-12">
                                <flux:icon.trash class="size-12 text-zinc-300 mx-auto mb-3" />
                                <flux:heading size="lg">ធុងសំរាមទទេ</flux:heading>
                                <flux:text class="mt-2">គ្មានអត្ថបទដែលបានលុបទេ</flux:text>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>

        @if($this->trashedBlogs->hasPages())
            <div class="mt-6">
                {{ $this->trashedBlogs->links() }}
            </div>
        @endif
    </flux:card>
</x-layouts::app>
```

**ជំហានទី ៤: បន្ថែម Link ទៅ Trash នៅក្នុង Manage Page**

នៅក្នុង `resources/views/livewire/blogs/manage.blade.php`:

```blade
<div class="mb-6 flex items-center justify-between">
    <div>
        <flux:heading size="xl">គ្រប់គ្រងអត្ថបទ</flux:heading>
        <flux:text class="mt-2">មើល កែប្រែ និងលុបអត្ថបទរបស់អ្នក</flux:text>
    </div>

    <div class="flex gap-3">
        {{-- ✨ Link ទៅ Trash --}}
        <flux:button variant="ghost" href="{{ route('blogs.trash') }}" wire:navigate>
            <flux:icon.trash class="size-4" />
            ធុងសំរាម
        </flux:button>

        <flux:button variant="primary" href="{{ route('blogs.create') }}" wire:navigate>
            <flux:icon.plus class="size-4" />
            បង្កើតអត្ថបទថ្មី
        </flux:button>
    </div>
</div>
```

---

### ៣. Bulk Delete (លុបច្រើនក្នុងពេលតែមួយ)

អនុញ្ញាតឱ្យអ្នកប្រើជ្រើសរើសអត្ថបទច្រើននិងលុបក្នុងពេលតែមួយ។

**បន្ថែមនៅក្នុង manage.blade.php:**

```php
<?php
// នៅក្នុង component class

public array $selected = [];
public bool $selectAll = false;

public function updatedSelectAll($value): void
{
    if ($value) {
        // ជ្រើសរើសទាំងអស់នៅក្នុងទំព័របច្ចុប្បន្ន
        $this->selected = $this->blogs->pluck('id')->toArray();
    } else {
        $this->selected = [];
    }
}

public function deleteSelected(): void
{
    if (count($this->selected) === 0) {
        return;
    }

    $count = count($this->selected);
    Blog::whereIn('id', $this->selected)->delete();

    session()->flash('success', "បានលុបអត្ថបទ {$count} ជោគជ័យ!");

    $this->selected = [];
    $this->selectAll = false;
    $this->resetPage();
}
?>
```

**បន្ថែមនៅក្នុង Blade template:**

```blade
{{-- Add checkbox column to table header --}}
<flux:table.column class="w-12">
    <flux:checkbox wire:model.live="selectAll" />
</flux:table.column>

{{-- Add checkbox to each row --}}
<flux:table.cell>
    <flux:checkbox wire:model.live="selected" value="{{ $blog->id }}" />
</flux:table.cell>

{{-- Bulk actions floating bar --}}
@if(count($selected) > 0)
    <div class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50">
        <flux:card class="flex items-center gap-4 px-6 py-3 shadow-lg">
            <flux:text class="font-medium">{{ count($selected) }} ជ្រើសរើស</flux:text>

            <div class="flex gap-2">
                <flux:button size="sm" variant="ghost" wire:click="selected = []; selectAll = false">
                    បោះបង់
                </flux:button>

                <flux:button
                    size="sm"
                    variant="danger"
                    wire:click="deleteSelected"
                    wire:confirm="តើអ្នកប្រាកដថាចង់លុបអត្ថបទ {{ count($selected) }} នេះមែនទេ?"
                >
                    <flux:icon.trash class="size-4" />
                    លុបទាំងអស់
                </flux:button>
            </div>
        </flux:card>
    </div>
@endif
```

---

## ✅ Best Practices និង Tips

### ១. ប្រើ Route Model Binding

```php
// ✅ ល្អ - Laravel ស្វែងរកដោយស្វ័យប្រវត្តិ និងបង្ហាញ 404 ប្រសិនបើមិនមាន
Route::get('/{blog}/edit', ...);
public Blog $blog;

// ❌ មិនល្អ - ត្រូវសរសេរច្រើន និងត្រូវពិនិត្យដោយដៃ
Route::get('/{id}/edit', ...);
public function mount($id) {
    $this->blog = Blog::findOrFail($id);
}
```

### ២. អនុញ្ញាត Unique Validation លើកលែងតែ Record បច្ចុប្បន្ន

```php
// ✅ ត្រឹមត្រូវ - អនុញ្ញាតឱ្យរក្សា slug ចាស់
'slug' => 'required|unique:blogs,slug,' . $this->blog->id

// ❌ កំហុស - មិនអាចរក្សា slug ចាស់បាន
'slug' => 'required|unique:blogs,slug'
```

### ៣. ប្រើ mount() សម្រាប់ Form Hydration

```php
// ✅ ត្រឹមត្រូវ
public function mount(Blog $blog): void {
    $this->title = $blog->title;
    $this->content = $blog->content;
    // ...
}

// ❌ កំហុស - form នឹងទទេ
public Blog $blog; // without mount()
```

### ៤. ប្រើ update() សម្រាប់ Update, មិនមែន create()

```php
// ✅ ត្រឹមត្រូវ
$this->blog->update($validated);

// ❌ កំហុស - នឹងបង្កើត record ថ្មី
Blog::create($validated);
```

### ៥. Confirmation Modal មុនពេលលុប

```php
// ✅ ល្អបំផុត - Custom modal ជាមួយ Flux
<flux:button wire:click="confirmDelete({{ $blog->id }})">លុប</flux:button>

// ⚠️ អាចប្រើបាន - Browser confirm (UX មិនសូវល្អ)
<flux:button wire:click="delete" wire:confirm="តើអ្នកប្រាកដទេ?">លុប</flux:button>

// ❌ មិនល្អ - គ្មាន confirmation
<flux:button wire:click="delete">លុប</flux:button>
```

### ៦. Flash Messages បន្ទាប់ពី Actions

```php
// ✅ ល្អ
session()->flash('success', 'សកម្មភាពបានជោគជ័យ!');

// ❌ មិនល្អ - អ្នកប្រើមិនដឹងថាកើតអ្វីឡើង
// (no flash message)
```

### ៧. Reset Pagination បន្ទាប់ពីលុប

```php
public function delete(): void
{
    // ... delete logic ...
    $this->resetPage(); // ✅ សំខាន់ណាស់!
}
```

### ៨. ប្រើ #[Computed] សម្រាប់ Cached Queries

```php
// ✅ ល្អ - Query ត្រឹមតែម្តង per request
#[Computed]
public function categories() {
    return Category::orderBy('name')->get();
}

// ❌ មិនប្រសើរ - Query រៀងរាល់ពេលចូលប្រើ $this->categories
public function categories() {
    return Category::orderBy('name')->get();
}
```

---

## ⚠️ កំហុសញឹកញាប់

### ១. ភ្លេចធ្វើ mount() Method

```php
// ❌ កំហុស - Form properties នឹងទទេ
public Blog $blog;
// (no mount method)

// ✅ ត្រឹមត្រូវ
public function mount(Blog $blog): void {
    $this->title = $blog->title;
    $this->slug = $blog->slug;
    // ...
}
```

### ២. ភ្លេច Import Model ក្នុង Routes

```php
// ❌ កំហុស - Error: Class "Blog" not found
Route::get('/{blog}/edit', function (Blog $blog) {
    return view('livewire.blogs.edit');
});

// ✅ ត្រឹមត្រូវ
use App\Models\Blog; // ✨ Import model

Route::get('/{blog}/edit', function (Blog $blog) {
    return view('livewire.blogs.edit');
});
```

### ៣. ប្រើ create() ជំនួស update()

```php
// ❌ កំហុស - បង្កើត record ថ្មីជំនួសឱ្យកែប្រែ
Blog::create($validated);

// ✅ ត្រឹមត្រូវ - កែប្រែ record ដែលមាន
$this->blog->update($validated);
```

### ៤. Unique Validation មិនត្រឹមត្រូវ

```php
// ❌ កំហុស - មិនអាចរក្សាទុកបាន (slug conflict)
'slug' => 'unique:blogs'

// ✅ ត្រឹមត្រូវ - អនុញ្ញាត slug របស់ blog បច្ចុប្បន្ន
'slug' => 'unique:blogs,slug,' . $this->blog->id
```

### ៥. ភ្លេចបិទ Modal បន្ទាប់ពី Action

```blade
{{-- ❌ មិនល្អ - Modal នៅតែបើក --}}
<flux:button wire:click="delete">លុប</flux:button>

{{-- ✅ ល្អ - Modal បិទដោយស្វ័យប្រវត្តិ --}}
<flux:button wire:click="delete" flux:close>លុប</flux:button>
```

### ៦. ភ្លេច Import Livewire Attributes

```php
// ❌ កំហុស - Error: Class "Computed" not found
use Livewire\Volt\Component;

#[Computed] // ❌ មិនបាន import
public function categories() { }

// ✅ ត្រឹមត្រូវ
use Livewire\Volt\Component;
use Livewire\Attributes\Computed; // ✨ Import

#[Computed]
public function categories() { }
```

### ៧. ប្រើ Volt::route() ខុស

```php
// ❌ កំហុស - ចង់បាន view path ពេញលេញ
Volt::route('/{blog}/edit', 'resources/views/livewire/blogs/edit.blade.php');

// ✅ ត្រឹមត្រូវ - dot notation relative to livewire folder
Volt::route('/{blog}/edit', 'blogs.edit');
// ➜ maps to resources/views/livewire/blogs/edit.blade.php
```

---

## 🏠 លំហាត់ផ្ទះ

### ១. Duplicate Blog Feature ⭐

បន្ថែម button "ចម្លង" ដែលបង្កើតអត្ថបទថ្មីដូចគ្នា ប៉ុន្តែមាន "(Copy)" នៅចុងចំណងជើង។

**Hint:**

```php
public function duplicate(int $blogId): void
{
    $original = Blog::findOrFail($blogId);

    $newBlog = $original->replicate(); // ចម្លង attributes
    $newBlog->title = $original->title . ' (Copy)';
    $newBlog->slug = Str::slug($newBlog->title);
    $newBlog->status = 'draft';
    $newBlog->views_count = 0;
    $newBlog->published_at = null;
    $newBlog->save();

    session()->flash('success', 'អត្ថបទត្រូវបានចម្លងជោគជ័យ!');
    $this->redirect(route('blogs.edit', $newBlog));
}
```

### ២. Edit History / Audit Log ⭐⭐

រក្សាទុកប្រវត្តិនៃការកែប្រែ (ថាអ្នកណាកែអ្វីនៅពេលណា)។

**Steps:**

1. បង្កើតតារាង `blog_revisions`:
    - `blog_id`
    - `user_id` (អ្នកដែលធ្វើការកែប្រែ)
    - `changes` (JSON - old vs new values)
    - `created_at`

2. នៅក្នុង `update()` method សរសេរ revision មុនពេល update

3. បង្កើតទំព័រមើលប្រវត្តិនៃ blog

**Advanced:** បន្ថែម "Revert to this version" button

### ៣. Prevent Concurrent Edits (Optimistic Locking) ⭐⭐

បង្ការកុំឱ្យអ្នកប្រើ ២ នាក់កែអត្ថបទដូចគ្នាក្នុងពេលតែមួយ។

**Hint:**

1. បន្ថែម `version` column (integer) ទៅ blogs table
2. នៅក្នុង mount(), រក្សាទុក version number
3. នៅក្នុង update(), ពិនិត្យថា version នៅដដែលទេ
4. បើមិនដដែល → បង្ហាញ error "អ្នកផ្សេងបានកែប្រែអត្ថបទនេះរួចហើយ"

### ៤. Schedule Delete (Auto-delete after X days) ⭐⭐⭐

អនុញ្ញាតឱ្យអ្នកប្រើកំណត់ "លុបក្នុងរយៈពេល 30 ថ្ងៃ"។

**Steps:**

1. បន្ថែម `scheduled_delete_at` (datetime nullable) column
2. បន្ថែម date picker នៅក្នុង edit form
3. បង្កើត Scheduled Command:
    ```bash
    php artisan make:command DeleteScheduledBlogs
    ```
4. Schedule command ឱ្យរត់ប្រចាំថ្ងៃ
5. Command ស្វែងរក និងលុប blogs ដែល `scheduled_delete_at <= now()`

### ៥. Rich Text Editor ⭐⭐⭐

ជំនួស textarea សាមញ្ញដោយ Rich Text Editor (TinyMCE, Quill, Tiptap)។

**ជម្រើស:**

- **TinyMCE** - Feature-rich, មាន cloud version
- **Quill** - Light-weight, modern
- **Tiptap** - Modern, extensible, Vue-based

**Steps:**

1. Install via npm: `npm install tinymce`
2. Initialize នៅក្នុង Blade template
3. Sync data ជាមួយ Livewire property
4. Configure toolbar, plugins

### ៦. Auto-save Draft ⭐⭐

រក្សាទុក draft ដោយស្វ័យប្រវត្តិរៀងរាល់ 30 វិនាទី។

**Hint:**

```blade
<div wire:poll.30s="saveDraft">
    {{-- Form content --}}
</div>
```

```php
public function saveDraft(): void
{
    $validated = $this->validate([
        'title' => 'nullable|min:1|max:255',
        'content' => 'nullable',
        // ... flexible rules for draft
    ]);

    $this->blog->update($validated);

    // បង្ហាញ notification តូចៗ
    $this->dispatch('toast', message: 'រក្សាទុកដោយស្វ័យប្រវត្តិ');
}
```

### ៧. Version Comparison ⭐⭐⭐

បង្ហាញការប្រៀបធៀបរវាង 2 versions (diff view)។

**ពិបាក:** ត្រូវការ diff algorithm (ប្រើ package `sebastian/diff`)

---

## 📝 សង្ខេប

នៅក្នុងជំពូកនេះ យើងបានរៀន:

✅ **ការបង្កើត Edit Volt Component**

- ប្រើ `php artisan make:volt blogs/edit --class`
- អនុវត្ត Component ជាមួយ Route Model Binding
- ប្រើ `mount()` method ដើម្បីផ្ទុកទិន្នន័យចាស់

✅ **ការធ្វើបច្ចុប្បន្នភាពទិន្នន័យ**

- ប្រើ `$this->blog->update($validated)`
- គ្រប់គ្រង `published_at` field តាមស្ថានភាព
- Validation ត្រឹមត្រូវជាមួយ unique rule

✅ **ការលុបជាមួយ Confirmation Modal**

- បង្កើត Modal ព្រមានមុនពេលលុប
- ប្រើ Livewire methods ដើម្បីគ្រប់គ្រងការលុប
- បង្ហាញ Success messages

✅ **Route Configuration**

- បន្ថែម edit route: `Volt::route('/{blog}/edit', 'blogs.edit')`
- ប្រើ Route Model Binding សម្រាប់ការចាប់យក blog ដោយស្វ័យប្រវត្តិ

✅ **Testing**

- ធ្វើតេស្ត edit functionality គ្រប់សេណារីយ៉ូ
- ធ្វើតេស្ត validation rules
- ធ្វើតេស្ត delete functionality
- ធ្វើតេស្ត navigation និង UX flows

✅ **Optional Features**

- Soft Deletes សម្រាប់ការលុបបណ្តោះអាសន្ន
- Trash page សម្រាប់ restore អត្ថបទ
- Bulk delete សម្រាប់លុបច្រើនក្នុងពេលតែមួយ

✅ **Best Practices**

- ប្រើ Route Model Binding
- Validation ត្រឹមត្រូវសម្រាប់ unique fields
- Confirmation modals មុនពេល destructive actions
- Flash messages សម្រាប់ user feedback

នៅជំពូកបន្ទាប់ យើងនឹងរៀនអំពីការបង្ហាញអត្ថបទនៅ Frontend (Public Blog Page), SEO optimization, និងការ implement Reading Time, Table of Contents, និង Related Posts! 🎉

---

**ចំណាំចុងក្រោយ:**

បច្ចុប្បន្ន application របស់យើងមានមុខងារ CRUD (Create, Read, Update, Delete) ពេញលេញសម្រាប់ blog management ហើយ!

**មុខងារដែលមាន:**

- ✅ Create blogs (Chapter 7)
- ✅ Read/List blogs with filters (Chapter 8)
- ✅ Update blogs (Chapter 9)
- ✅ Delete blogs with confirmation (Chapter 9)

**មុខងារបន្ទាប់ (Chapter 10+):**

- 📝 Public blog page (មើលអត្ថបទជា visitor)
- 🖼️ Image upload សម្រាប់រូបភាពបង្ហាញ
- 💬 Comments system
- 🏷️ Tags functionality
- 🔍 Advanced search
- 📊 Analytics និង statistics
- 🎨 SEO optimization
