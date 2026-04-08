# ជំពូកទី ៧៖ ការប្រើប្រាស់ Volt សម្រាប់ Interactive UI

ក្នុងជំពូកនេះ យើងនឹងសិក្សាអំពី **Volt** ដែលជា Single-File Component System សម្រាប់ Livewire ដែលអនុញ្ញាតឱ្យយើងបង្កើត Dynamic UI ដោយមិនចាំបាច់សរសេរ JavaScript។ យើងនឹងដំឡើង Volt បង្កើត Component ថ្មី និងកែប្រែទំព័របង្កើតអត្ថបទឱ្យអាចរក្សាទុកទៅ Database បានពិតប្រាកដ។

---

## ១. អ្វីទៅជា Volt?

**Volt** គឺជា Official Package របស់ Laravel ដែលផ្តល់នូវ Single-File Component Syntax សម្រាប់ Livewire។

### ១.១. ភាពខុសគ្នារវាង Livewire និង Volt

**Livewire** = Framework ដើម្បីបង្កើត Dynamic UI
**Volt** = Syntax/Pattern ដើម្បីសរសេរ Livewire Components ក្នុងឯកសារតែមួយ

```
Livewire (Class-Based - MFC)
├── app/Livewire/CreateBlog.php     ← PHP Class
└── resources/views/livewire/
    └── create-blog.blade.php        ← Blade Template

Volt (Functional API - SFC) ⭐
└── resources/views/livewire/blogs/
    └── create.blade.php             ← PHP + Blade នៅឯកសារតែមួយ
```

### ១.២. ហេតុអ្វីត្រូវប្រើ Volt?

**✅ អត្ថប្រយោជន៍:**

- Code នៅកន្លែងតែមួយ (PHP + Blade)
- ឯកសារតិច (1 file instead of 2)
- Syntax ងាយស្រួល និងសាមញ្ញ
- អាច Hot Reload បាន
- ល្អសម្រាប់ទំព័រធម្មតា (Simple pages)

**❌ ពេលណាមិនគួរប្រើ Volt:**

- Component ស្មុគស្មាញខ្លាំង
- ត្រូវការ Multiple Methods ច្រើន
- ត្រូវការ Share Logic រវាង Components

---

## ២. ដំឡើង Volt

### ជំហាន ២.១: ពិនិត្យមើល Livewire Version

```bash
composer show livewire/livewire
```

**ចាំបាច់:** Livewire 3.x ឬខ្ពស់ជាង

### ជំហាន ២.២: ដំឡើង Volt

```bash
composer require livewire/volt
```

### ជំហាន ២.៣: Publish Configuration (Optional)

```bash
php artisan volt:install
```

**Output:**

```
INFO  Volt scaffolding installed successfully.
```

**អ្វីដែល Command នេះធ្វើ:**

1. បង្កើត `config/volt.php` configuration file
2. Register Volt service provider
3. Setup default paths

### ជំហាន ២.៤: ពិនិត្យមើល Configuration

បើកឯកសារ `config/volt.php`:

```php
<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Mount Paths
    |--------------------------------------------------------------------------
    |
    | The "mount" determines the directories where Volt components will be
    | automatically discovered.
    |
    */
    'mount' => [
        resource_path('views/livewire'),
        resource_path('views/pages'),
    ],
];
```

**ពន្យល់:**

- Volt នឹងស្វែងរក Components នៅក្នុង Folder `resources/views/livewire/` និង `resources/views/pages/`

---

## ៣. Volt Component Structure

### ៣.១. រចនាសម្ព័ន្ធមូលដ្ឋាន

Volt Component មាន 2 ផ្នែក:

```php
<?php
// ផ្នែកទី ១: PHP Logic (Functional API)
use Livewire\Volt\Component;
use function Livewire\Volt\{state};

state(['name' => '']);

$save = function () {
    // Save logic
};
?>

<!-- ផ្នែកទី ២: Blade Template (HTML) -->
<div>
    <input wire:model="name">
    <button wire:click="save">រក្សាទុក</button>
</div>
```

### ៣.២. Volt Functional API

Volt ប្រើ **Functional API** ដែលមានមុខងារសំខាន់ៗ:

| Function     | ពន្យល់                     | ឧទាហរណ៍                               |
| ------------ | -------------------------- | ------------------------------------- |
| `state()`    | Define reactive properties | `state(['title' => ''])`              |
| `computed()` | Cached properties          | `computed(['total' => fn() => ...])`  |
| `mount()`    | Run on initialization      | `mount(function () { ... })`          |
| `rules()`    | Validation rules           | `rules(['title' => 'required'])`      |
| `on()`       | Listen to events           | `on(['saved' => function() { ... }])` |

---

## ៤. បង្កើត Volt Component

### ជំហាន ៤.១: បង្កើត Component ដោយ Artisan

```bash
php artisan make:volt blogs/create
```

**Output:**

```
COMPONENT  [resources/views/livewire/blogs/create.blade.php] created successfully.
```

**អ្វីដែល Command នេះធ្វើ:**

1. បង្កើត Folder `resources/views/livewire/blogs/` (ប្រសិនបើមិនទាន់មាន)
2. បង្កើត File `create.blade.php` ជាមួយ Boilerplate Code

### ជំហាន ៤.២: មើល Boilerplate Code

បើកឯកសារ `resources/views/livewire/blogs/create.blade.php`:

```php
<?php

use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>

<div>
    <!-- Your content here -->
</div>
```

**💡 សម្គាល់:** Volt ក៏អាចប្រើ Anonymous Class Pattern (`new class extends Component`) ឬ Functional API (`state()`, `computed()`, etc.) បានដែរ។

### ជំហាន ៤.៣: ជ្រើសរើស API Style

Volt មាន 2 Styles:

**Style 1: Class-Based (Anonymous Class)**

```php
<?php
use Livewire\Volt\Component;

new class extends Component {
    public $title = '';

    public function save() {
        // Logic
    }
}; ?>
```

**Style 2: Functional API** ⭐ (យើងនឹងប្រើនេះ)

```php
<?php
use function Livewire\Volt\{state};

state(['title' => '']);

$save = function () {
    // Logic
}; ?>
```

---

## ៥. លំហាត់អនុវត្ត៖ បង្កើតទំព័របង្កើត Blog

### 📝 លំហាត់ទី ១៖ ពិនិត្យមើលឯកសារបច្ចុប្បន្ន

ឯកសារ `resources/views/pages/blogs/create.blade.php` បច្ចុប្បន្នគឺជា Static HTML ប៉ុណ្ណោះ។ យើងនឹងប្តូរវាទៅជា Volt Component។

#### ជំហាន ១.១: បង្កើត Volt Component

```bash
php artisan make:volt blogs/create --test
```

**💡 Flag `--test`:** បង្កើត Test File ផងដែរ

### 📝 លំហាត់ទី ២៖ Copy HTML និងបន្ថែម Livewire Logic

#### ជំហាន ២.១: មើលឯកសារចាស់

```bash
cat resources/views/pages/blogs/create.blade.php
```

ចម្លង HTML ទាំងអស់ (ពី line 1 ដល់ចុងបញ្ចប់)។

#### ជំហាន ២.២: កែឯកសារ Volt Component

បើកឯកសារ `resources/views/livewire/blogs/create.blade.php` និងជំនួសខ្លឹមសារទាំងមូលដោយ:

```php
<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Computed;
use App\Models\{Blog, Category};
use Illuminate\Support\Str;
use Flux\Flux;

new class extends Component {
    // Reactive properties (Public)
    public $title = '';
    public $slug = '';
    public $excerpt = '';
    public $content = '';
    public $category_id = '';
    public $status = 'draft';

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
                            <flux:label>ខ្លឹមសារ</flux:label>
                            <flux:textarea
                                wire:model="content"
                                placeholder="សរសេរខ្លឹមសារអត្ថបទរបស់អ្នកនៅទីនេះ..."
                                rows="15"
                                required
                            />
                            <flux:error name="content" />
                            <flux:description>
                                ខ្លឹមសារត្រូវមានយ៉ាងហោចណាស់ 100 តួអក្សរ
                                @if($content)
                                    <span class="text-zinc-600">
                                        ({{ strlen($content) }} តួអក្សរ)
                                    </span>
                                @endif
                            </flux:description>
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
            </div>

        </div>
    </form>

</div>
```

**💡 ពន្យល់ Code សំខាន់ៗ:**

| Code                          | ពន្យល់                                            |
| ----------------------------- | ------------------------------------------------- |
| `new class extends Component` | Anonymous Class Pattern (Livewire 4 Style)        |
| `public $title = ''`          | Public property (accessible in Blade as `$title`) |
| `updatedTitle($value)`        | Lifecycle hook នៅពេល `title` ផ្លាស់ប្តូរ          |
| `rules()` និង `messages()`    | Protected methods សម្រាប់ validation              |
| `#[Computed]`                 | Attribute សម្រាប់ cached property                 |
| `$this->categories`           | Access computed property (ត្រូវប្រើ `$this->`)    |
| `wire:model.live.debounce`    | Real-time binding ជាមួយ debounce                  |
| `wire:submit="save"`          | Submit form → run save() method                   |
| `wire:loading`                | បង្ហាញ loading state                              |

---

### 📝 លំហាត់ទី ៣៖ កែ Route

#### ជំហាន ៣.១: បើកឯកសារ Routes

បើកឯកសារ `routes/web.php`:

```php
// កែពី
Route::get('/create', function () {
    return view('pages.blogs.create');
})->name('create');

// ទៅជា
Volt::route('/blogs/create', 'blogs.create')->name('create');
```

#### បន្ថែមកូដខាងក្រោមនៅខាងលើ route​ ទាំងអស់

```php
use Livewire\Volt\Volt;
```

---

### 📝 លំហាត់ទី ៤៖ លុបឯកសារចាស់

#### ជំហាន ៤.១: Backup (ប្រសិនបើត្រូវការ)

```bash
cp resources/views/pages/blogs/create.blade.php resources/views/pages/blogs/create.blade.php.bak
```

#### ជំហាន ៤.២: លុបឯកសារ

```bash
rm resources/views/pages/blogs/create.blade.php
```

---

### 📝 លំហាត់ទី ៥៖ ធ្វើតេស្ត

#### ជំហាន ៥.១: បើកទំព័រ

1. ត្រូវប្រាកដថា បាន Login: `http://it-blog.test/login`
2. ទៅកាន់: `http://it-blog.test/blogs/create`

#### ជំហាន ៥.២: សាកល្បងមុខងារ

**ធ្វើតេស្ត Real-time Features:**

1. វាយចំណងជើង → Slug ត្រូវបានបង្កើតស្វ័យប្រវត្តិ ✅
2. ពិនិត្យ Character Count បង្ហាញ Real-time ✅
3. សាកល្បង Validation (បន្សល់ Fields ទទេ) ✅
4. ជ្រើសរើសប្រភេទ ✅
5. ចុច "រក្សាទុក" ✅

**ធ្វើតេស្ត Validation:**

```
# វាយចំណងជើងខ្លី (តិចជាង 10 តួ)
→ កំហុសត្រូវបង្ហាញជាភាសាខ្មែរ

# បន្សល់ខ្លឹមសារទទេ
→ "សូមបញ្ចូលខ្លឹមសារ"

# ពុំជ្រើសរើសប្រភេទ
→ "សូមជ្រើសរើសប្រភេទ"
```

#### ជំហាន ៥.៣: ពិនិត្យមើលក្នុង Database

```bash
php artisan tinker
```

```php
// មើលអត្ថបទចុងក្រោយ
\App\Models\Blog::latest()->first();

// មើលជាមួយ Relations
\App\Models\Blog::with(['category', 'user'])->latest()->first();

// បង្ហាញទាំងអស់
\App\Models\Blog::all(['id', 'title', 'status', 'category_id']);
```

---

## ៦. Livewire Directives សំខាន់ៗ

### ៦.១. Data Binding

```html
{{-- Basic binding --}}
<input wire:model="title" />

{{-- Live binding (Real-time) --}}
<input wire:model.live="title" />

{{-- Debounced (ចាំ 300ms) --}}
<input wire:model.live.debounce.300ms="title" />

{{-- Blur (Update នៅពេល Blur) --}}
<input wire:model.blur="title" />
```

### ៦.២. Actions

```html
{{-- Click event --}}
<button wire:click="save">រក្សាទុក</button>

{{-- Form submit --}}
<form wire:submit="save">
    <button type="submit">រក្សាទុក</button>
</form>

{{-- With parameters --}}
<button wire:click="delete({{ $id }})">លុប</button>
```

### ៦.៣. Loading States

```html
{{-- Disable button while loading --}}
<button wire:loading.attr="disabled">រក្សាទុក</button>

{{-- Show/hide elements --}}
<span wire:loading wire:target="save">កំពុងរក្សាទុក...</span>
<span wire:loading.remove wire:target="save">រក្សាទុក</span>

{{-- Loading indicator --}}
<div wire:loading wire:target="save" class="spinner"></div>
```

### ៦.៤. Dirty States

```html
{{-- បង្ហាញនៅពេលទិន្នន័យផ្លាស់ប្តូរ --}}
<span wire:dirty class="text-amber-600">មិនទាន់រក្សាទុក *</span>

{{-- លាក់នៅពេលទិន្នន័យផ្លាស់ប្តូរ --}}
<span wire:dirty.remove class="text-green-600">បានរក្សាទុក ✓</span>
```

---

## ៧. Computed Properties

Computed Properties គឺជា Properties ដែល:

- Cache results
- គណនាតែម្តងក្នុង 1 Request
- Re-calculate នៅពេល Property ផ្សេងផ្លាស់ប្តូរ

### ៧.១. របៀបប្រើ

```php
use Livewire\Attributes\Computed;

#[Computed]
public function categories()
{
    return Category::orderBy('name')->get();
}
```

### ៧.២. Access ក្នុង Blade

```blade
{{-- ត្រូវប្រើ $this-> --}}
@foreach($this->categories as $category)
    <option value="{{ $category->id }}">{{ $category->name }}</option>
@endforeach
```

### ៧.៣. ពេលណាគួរប្រើ Computed?

**✅ គួរប្រើ:**

- Database queries
- Expensive calculations
- Data ដែលមិនផ្លាស់ប្តូរញឹកញាប់
- Lists សម្រាប់ Dropdowns

**❌ មិនគួរប្រើ:**

- Simple variables
- Data ដែលផ្លាស់ប្តូរញឹកញាប់
- One-time calculations

---

## ៨. Lifecycle Hooks

### ៨.១. Available Hooks

```php
// Run once when component loads
public function mount()
{
    $this->title = 'Default Title';
}

// Before property updates
public function updatingTitle($value)
{
    // Runs before $title changes
    // អាច Modify $value បាន
}

// After property updates
public function updatedTitle($value)
{
    // Runs after $title changed
    $this->slug = Str::slug($value);
}

// Before render
public function rendering()
{
    // Runs before every render
}

// After render
public function rendered()
{
    // Runs after every render
}
```

### ៨.២. ឧទាហរណ៍ Auto-generate Slug

```php
public function updatedTitle($value)
{
    // Auto-generate slug when title changes
    $this->slug = Str::slug($value);
}
```

**របៀបធ្វើការ:**

```
1. User វាយ "Hello World" ក្នុង Title field
   ↓
2. updatedTitle() ត្រូវ Called
   ↓
3. $this->slug = "hello-world"
   ↓
4. Slug field ត្រូវ Updated ស្វ័យប្រវត្តិ
```

---

## ៩. Validation

### ៩.១. Define Rules

```php
protected function rules()
{
    return [
        'title' => 'required|min:10|max:255',
        'slug' => 'required|unique:blogs,slug',
        'content' => 'required|min:100',
    ];
}
```

### ៩.២. Custom Messages

```php
protected function messages()
{
    return [
        'title.required' => 'សូមបញ្ចូលចំណងជើង',
        'title.min' => 'ចំណងជើងត្រូវមានយ៉ាងតិច 10 តួអក្សរ',
        'content.required' => 'សូមបញ្ចូលខ្លឹមសារ',
    ];
}
```

### ៩.៣. Validate ក្នុង Method

```php
public function save()
{
    $validated = $this->validate();

    Blog::create($validated);
}
```

### ៩.៤. Real-time Validation

```php
public function updatedTitle($value)
{
    $this->validateOnly('title');
}
```

```blade
<input wire:model.live="title" wire:change="updatedTitle">
<flux:error name="title" />
```

---

## ១០. ចំណាំសំខាន់ៗ

### ✅ សេចក្តីណែនាំល្អៗ (Best Practices)

1. **ប្រើ Debounce សម្រាប់ Live Updates:**

    ```html
    <!-- ល្អ -->
    <input wire:model.live.debounce.300ms="title" />

    <!-- មិនល្អ - Update រាល់ keystroke -->
    <input wire:model.live="title" />
    ```

2. **Validate មុនពេលរក្សាទុក:**

    ```php
    public function save()
    {
        $validated = $this->validate(); // ✅
        Blog::create($validated);
    }
    ```

3. **ប្រើ Computed Properties សម្រាប់ Queries:**

    ```php
    // ល្អ - Cache results
    #[Computed]
    public function categories() {
        return Category::all();
    }

    // មិនល្អ - Query រាល់ render
    {{ Category::all() }}
    ```

4. **ប្រើ Loading States:**

    ```html
    <button wire:loading.attr="disabled">
        <span wire:loading.remove>រក្សាទុក</span>
        <span wire:loading>កំពុងរក្សាទុក...</span>
    </button>
    ```

5. **Flash Messages & Redirect:**
    ```php
    session()->flash('success', 'រក្សាទុកបានជោគជ័យ!');
    return $this->redirect(route('blogs.manage'), navigate: true);
    ```

### ⚠️ កំហុសញឹកញាប់

1. **ភ្លេច wire:submit:**

    ```html
    <!-- ខុស -->
    <form>
        <button wire:click="save">រក្សាទុក</button>
    </form>

    <!-- ត្រូវ -->
    <form wire:submit="save">
        <button type="submit">រក្សាទុក</button>
    </form>
    ```

2. **Access Computed Property ខុស:**

    ```blade
    <!-- ខុស -->
    @foreach($categories as $category)

    <!-- ត្រូវ -->
    @foreach($this->categories as $category)
    ```

3. **ភ្លេច $this-> នៅក្នុង Methods:**

    ```php
    // ខុស
    public function save() {
        Blog::create(['title' => title]); // Error!
    }

    // ត្រូវ
    public function save() {
        Blog::create(['title' => $this->title]);
    }
    ```

---

## ១១. Commands Summary

```bash
# ដំឡើង Volt
composer require livewire/volt

# Install Configuration
php artisan volt:install

# បង្កើត Volt Component
php artisan make:volt blogs/create

# បង្កើត Component ជាមួយ Test
php artisan make:volt blogs/create --test

# មើលបញ្ជី Components
php artisan volt:list

# Clear Volt cache
php artisan volt:clear
```

---

## ១២. សង្ខេប (Summary)

🎯 **អ្វីដែលយើងបានរៀន:**

1. **Volt Installation** - ដំឡើង និង Configure Volt
2. **Component Creation** - បង្កើត Volt Components ដោយ Artisan
3. **Anonymous Class Pattern** - Livewire 4 Modern Syntax
4. **Data Binding** - wire:model, wire:submit, wire:click
5. **Validation** - rules(), messages(), validateOnly()
6. **Lifecycle Hooks** - mount(), updated(), rendering()
7. **Computed Properties** - #[Computed] attribute, Caching
8. **Real Application** - បង្កើត Blog ពិតប្រាកដទៅ Database

🎓 **អ្វីដែលយើងបានបង្កើត:**

```
✅ Volt Component ពេញលេញ (resources/views/livewire/blogs/create.blade.php)
   - Real-time slug generation
   - Character count
   - Validation ជាភាសាខ្មែរ
   - Loading states
   - Success messages
   - Save to database
   - Redirect after save
```

🚀 **ជំហានបន្ទាប់:**

នៅក្នុងជំពូកទី ៨ យើងនឹង:

- បង្ហាញទិន្នន័យពិតក្នុងទំព័រគ្រប់គ្រង (Real Data Display)
- បង្កើតការត្រង និងស្វែងរក (Search & Filter)
- Pagination ជាមួយ Livewire
- Statistics Cards

---

💪 **លំហាត់ការងារ (Homework):**

1. បន្ថែម "រក្សាទុកជាសេចក្តីព្រាង" button ដាច់ដោយឡែក (saveDraft() method)
2. បង្កើត Confirmation Modal មុនពេលបោះបង់
3. បន្ថែម Auto-save Draft រាល់ 30 វិនាទី
4. បង្កើត Character Limit Warning (នៅពេលនៅសល់ 10% ឬតិចជាង)
5. សាកល្បងបង្កើតអត្ថបទច្រើន និងពិនិត្យនៅ `/blogs/manage`
6. បន្ថែម Dirty State Indicator (នៅពេលមានការផ្លាស់ប្តូរ)
