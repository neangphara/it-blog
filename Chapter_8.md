# ជំពូកទី ៨៖ បង្ហាញទិន្នន័យពិតជាមួយ Livewire Filters

ក្នុងជំពូកមុន យើងបានបង្កើត Volt Component សម្រាប់បង្កើតអត្ថបទថ្មី ហើយអាចរក្សាទុកទៅ Database បានហើយ។ ប៉ុន្តែទំព័រគ្រប់គ្រងអត្ថបទ (`/blogs/manage`) នៅតែបង្ហាញទិន្នន័យ Static (ទិន្នន័យជាក់លាក់) ប៉ុណ្ណោះ។

ក្នុងជំពូកនេះ យើងនឹង:

- បង្កើត Volt Component សម្រាប់ទំព័រគ្រប់គ្រង
- បង្ហាញទិន្នន័យពិតពី Database
- បង្កើតការស្វែងរក (Search)
- បង្កើតការត្រងតាមស្ថានភាព (Status Filter)
- បង្កើតការតម្រៀប (Sorting)
- បង្កើត Pagination
- បង្ហាញស្ថិតិពិតប្រាកដ

---

## ១. ការយល់ដឹងមូលដ្ឋាន

### ១.១. Static vs Dynamic Data

**❌ Static Data (បច្ចុប្បន្ន):**

```blade
<flux:heading>24</flux:heading>  {{-- លេខ 24 ជាក់លាក់ --}}
```

**✅ Dynamic Data (ដែលយើងនឹងធ្វើ):**

```blade
<flux:heading>{{ $this->totalBlogs }}</flux:heading>  {{-- លេខពី Database --}}
```

### ១.២. Livewire Features ដែលយើងនឹងប្រើ

| Feature           | ពន្យល់                   | ប្រើសម្រាប់               |
| ----------------- | ------------------------ | ------------------------- |
| `WithPagination`  | Trait សម្រាប់ Pagination | បែងចែកទិន្នន័យជាទំព័រ     |
| `#[Computed]`     | Cache query results      | ស្ថិតិ និងបញ្ជីអត្ថបទ     |
| `#[Url]`          | រក្សា filters ក្នុង URL  | Share links & Back button |
| `wire:model.live` | Real-time binding        | Search & Filter           |
| `resetPage()`     | Reset to page 1          | ពេលត្រងទិន្នន័យ           |

### ១.៣. Query Building Pattern

```php
$query = Blog::with(['category', 'user']);

// ត្រងតាមការស្វែងរក
if ($this->search) {
    $query->where('title', 'like', '%' . $this->search . '%');
}

// ត្រងតាមស្ថានភាព
if ($this->status) {
    $query->where('status', $this->status);
}

// តម្រៀប
$query->orderBy('created_at', 'desc');

return $query->paginate(10);
```

---

## ២. បង្កើតទិន្នន័យសម្រាប់ Testing

មុនពេលចាប់ផ្តើម យើងត្រូវការអត្ថបទច្រើនៗក្នុង Database សម្រាប់ធ្វើតេស្ត Pagination និង Filters។

### ជំហាន ២.១: បើក Tinker

```bash
php artisan tinker
```

### ជំហាន ២.២: បង្កើតទិន្នន័យចៃដន្យ

```php
use App\Models\{Blog, Category, User};
use Illuminate\Support\Str;

$user = User::first();
$categories = Category::all();

// បង្កើតអត្ថបទ 20
for ($i = 1; $i <= 20; $i++) {
    $title = "អត្ថបទទី {$i} - " . fake()->sentence(4);
    Blog::create([
        'user_id' => $user->id,
        'category_id' => $categories->random()->id,
        'title' => $title,
        'slug' => Str::slug($title),
        'excerpt' => fake()->paragraph(2),
        'content' => fake()->paragraphs(5, true),
        'status' => fake()->randomElement(['draft', 'published', 'published', 'published']),
        'views_count' => fake()->numberBetween(50, 1000),
        'published_at' => fake()->randomElement([null, now()->subDays(rand(1, 30))]),
    ]);
}

exit
```

**💡 ពន្យល់:**

- `fake()` - Helper function ដើម្បីបង្កើតទិន្នន័យ fake
- `randomElement()` - ជ្រើសរើសចៃដន្យ (75% published, 25% draft)
- `numberBetween()` - លេខចៃដន្យរវាង 50-1000

### ជំហាន ២.៣: ពិនិត្យមើលទិន្នន័យ

```bash
php artisan tinker
```

```php
// ពិនិត្យចំនួនអត្ថបទ
Blog::count();

// ពិនិត្យតាមស្ថានភាព
Blog::where('status', 'published')->count();
Blog::where('status', 'draft')->count();

// ពិនិត្យចំនួនមើលសរុប
Blog::sum('views_count');
```

---

## ៣. បង្កើត Volt Component សម្រាប់ Manage Page

### ជំហាន ៣.១: បង្កើត Component

```bash
php artisan make:volt blogs/manage
```

**Output:**

```
COMPONENT  [resources/views/livewire/blogs/manage.blade.php] created successfully.
```

### ជំហាន ៣.២: Copy HTML ពី Static File

មុនពេលយើងកែ Volt Component សូមមើល HTML ពី Static file:

```bash
cat resources/views/pages/blogs/manage.blade.php
```

**អ្វីដែលយើងនឹង Copy:**

- Stats Cards (4 cards)
- Filters section (search, status, sort)
- Table structure
- Pagination

---

## ៤. កែឯកសារ Volt Component

បើកឯកសារ `resources/views/livewire/blogs/manage.blade.php` ហើយជំនួសខ្លឹមសារទាំងមូលដោយ:

```php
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
```

---

## ៥. យល់ពី Code ដែលយើងបានសរសេរ

### ៥.១. WithPagination Trait

```php
use WithPagination;
```

**ពន្យល់:**

- Trait របស់ Livewire សម្រាប់ធ្វើ Pagination
- ផ្តល់ Methods: `resetPage()`, `setPage()`, `getPage()`
- ធ្វើការជាមួយ `paginate()` method ដោយស្វ័យប្រវត្តិ

### ៥.២. URL Attributes

```php
#[Url(as: 'q')]
public string $search = '';

#[Url]
public string $status = '';
```

**ពន្យល់:**

- `#[Url]` - រក្សា Property value ក្នុង URL Query String
- `as: 'q'` - ប្រើឈ្មោះខ្លីក្នុង URL (`?q=laravel` instead of `?search=laravel`)

**អត្ថប្រយោជន៍:**

- អាច Copy URL ហើយចែករំលែក
- Back/Forward buttons ធ្វើការបាន
- Refresh ទំព័រ filters នៅតែដដែល

**ឧទាហរណ៍ URL:**

```
https://it-blog.test/blogs/manage?q=laravel&status=published&sort=popular
```

### ៥.៣. Computed Properties

```php
#[Computed]
public function totalBlogs()
{
    return Blog::count();
}
```

**ពន្យល់:**

- Cache result សម្រាប់ Request បច្ចុប្បន្ន
- Re-calculate នៅពេល Component Re-render
- Access ក្នុង Blade ជាមួយ `$this->totalBlogs`

**ហេតុអ្វីត្រូវប្រើ Computed:**

- ជៀសវាង Query ច្រើនដង
- Code ងាយអាន
- Performance ល្អ

### ៥.៤. Query Building with Filters

```php
$query = Blog::with(['category', 'user']);

// Search filter
if ($this->search) {
    $query->where(function($q) {
        $q->where('title', 'like', '%' . $this->search . '%')
          ->orWhere('excerpt', 'like', '%' . $this->search . '%');
    });
}

// Status filter
if ($this->status) {
    $query->where('status', $this->status);
}

// Sorting
switch ($this->sort) {
    case 'oldest':
        $query->oldest();
        break;
    case 'popular':
        $query->orderBy('views_count', 'desc');
        break;
    default:
        $query->latest();
        break;
}

return $query->paginate(10);
```

**ពន្យល់:**

- `with(['category', 'user'])` - Eager Loading ដើម្បីជៀសវាង N+1 Problem
- Nested `where()` - ត្រងលើច្រើន columns ដោយប្រើ OR
- `paginate(10)` - បែងចែកជា 10 rows ក្នុង 1 ទំព័រ

### ៥.៥. Reset Pagination ពេលត្រង

```php
public function updatingSearch()
{
    $this->resetPage();
}
```

**ពន្យល់:**

- `updatingSearch()` - Lifecycle hook ដែល run មុនពេល `$search` ផ្លាស់ប្តូរ
- `resetPage()` - ត្រឡប់ទៅទំព័រទី ១ វិញ

**ហេតុអ្វីត្រូវការ:**
បើមិន reset អ្នកប្រើអាចឃើញទំព័រទទេ។ ឧទាហរណ៍:

- អ្នកប្រើនៅទំព័រ 3 (rows 21-30)
- ត្រងទិន្នន័យ → results មានតែ 5 rows (1 ទំព័រ)
- ប្រសិនបើមិន reset → នៅតែទំព័រ 3 → បង្ហាញទទេ!

### ៥.៦. Blade Loop with Empty State

```blade
@forelse($this->blogs as $blog)
    {{-- បង្ហាញទិន្នន័យ --}}
@empty
    {{-- បង្ហាញពេលគ្មានទិន្នន័យ --}}
@endforelse
```

**ពន្យល់:**

- `@forelse` - Loop ដែលមាន Empty State built-in
- `@empty` - បង្ហាញនៅពេល Collection ទទេ

---

## ៦. កែ Route

### ជំហាន ៦.១: បើកឯកសារ Routes

បើកឯកសារ `routes/web.php`:

```php
// រកបន្ទាត់នេះ
Route::get('/manage', function () {
    return view('pages.blogs.manage');
})->name('manage');

// កែទៅជា
Volt::route('/blogs/manage', 'blogs.manage')->name('manage');
```

---

## ៧. លុបឯកសារចាស់

### ជំហាន ៧.១: Backup (ប្រសិនបើត្រូវការ)

```bash
cp resources/views/pages/blogs/manage.blade.php resources/views/pages/blogs/manage.blade.php.bak
```

### ជំហាន ៧.២: លុបឯកសារ

```bash
rm resources/views/pages/blogs/manage.blade.php
```

---

## ៨. ធ្វើតេស្ត

### ជំហាន ៨.១: បើកទំព័រ

```
https://it-blog.test/blogs/manage
```

### ជំហាន ៨.២: ពិនិត្យស្ថិតិ

**ពិនិត្យមើលទាំង 4 Cards:**

- សរុប - តើបង្ហាញចំនួនអត្ថបទត្រឹមត្រូវទេ?
- បានបោះផ្សាយ - តើប្រមូលផ្តុំ published ត្រឹមត្រូវទេ?
- សេចក្តីព្រាង - តើប្រមូលផ្តុំ drafts ត្រឹមត្រូវទេ?
- ចំនួនមើល - តើចំនួនសរុបត្រឹមត្រូវទេ?

**ពិនិត្យក្នុង Tinker:**

```bash
php artisan tinker
```

```php
Blog::count();  // ត្រៀបនឹងលេខ "សរុប"
Blog::where('status', 'published')->count();  // ត្រៀបនឹង "បានបោះផ្សាយ"
Blog::sum('views_count');  // ត្រៀបនឹង "ចំនួនមើល"
```

### ជំហាន ៨.៣: សាកល្បងការស្វែងរក

1. វាយអក្សរក្នុង Search Box: "Laravel"
2. រង់ចាំ 300ms → ទិន្នន័យ Update ដោយស្វ័យប្រវត្តិ
3. តើលទ្ធផលបង្ហាញតែអត្ថបទដែលមាន "Laravel" ក្នុងចំណងជើងឬសង្ខេបទេ?

**ធ្វើតេស្ត:**

- វាយ "ទី 1" → គួរបានអត្ថបទទាំងឡាយដែលមាន "ទី 1"
- សម្អាត Search → គួរបង្ហាញទាំងអស់

### ជំហាន ៨.៤: សាកល្បងការត្រងតាមស្ថានភាព

1. ជ្រើសរើស "បានបោះផ្សាយ" → បង្ហាញតែ published
2. ជ្រើសរើស "សេចក្តីព្រាង" → បង្ហាញតែ drafts
3. ជ្រើសរើស "ទាំងអស់" → បង្ហាញទាំងអស់

### ជំហាន ៨.៥: សាកល្បងការតម្រៀប

1. **ថ្មីបំផុត (Latest):**
    - អត្ថបទដែលបង្កើតថ្មីបំផុតលេចមុន

2. **ចាស់បំផុត (Oldest):**
    - អត្ថបទដែលបង្កើតចាស់បំផុតលេចមុន

3. **ពេញនិយម (Popular):**
    - អត្ថបទដែលមានចំនួនមើលច្រើនបំផុតលេចមុន

### ជំហាន ៨.៦: សាកល្បងការរួមបញ្ចូលគ្នា

រួមបញ្ចូល Filters ច្រើន:

- ស្វែងរក "Laravel" + ត្រង "បានបោះផ្សាយ"
- ត្រង "សេចក្តីព្រាង" + តម្រៀប "ពេញនិយម"

### ជំហាន ៨.៧: សាកល្បង URL Sharing

1. ត្រងទិន្នន័យណាមួយ
2. Copy URL ពី Browser Address Bar
3. បើក Tab ថ្មី Paste URL
4. តើ Filters នៅតែដដែលទេ? ✅

**ឧទាហរណ៍ URL:**

```
https://it-blog.test/blogs/manage?q=laravel&status=published&sort=popular
```

### ជំហាន ៨.៨: សាកល្បង Pagination

1. បើមានអត្ថបទលើសពី 10 → មាន Pagination links
2. ចុចទៅទំព័រទី 2
3. តើ URL ផ្លាស់ប្តូរទេ? (`?page=2`) ✅
4. ត្រងទិន្នន័យ → តើវាត្រឡប់ទៅទំព័រទី 1 វិញទេ? ✅

### ជំហាន ៨.៩: សាកល្បងការលុប

1. ចុច Menu (•••) នៅអត្ថបទណាមួយ
2. ជ្រើសរើស "លុប"
3. តើ Modal បង្ហាញទេ? ✅
4. ចុច "លុបចោល"
5. តើអត្ថបទត្រូវបានលុបទេ? ✅
6. តើស្ថិតិ Update ទេ? ✅

---

## ៩. បន្ថែមលក្ខណៈពិសេស (Optional)

### ៩.១. Loading States

បន្ថែម Loading indicator ពេលត្រងទិន្នន័យ:

```blade
{{-- Loading overlay សម្រាប់ Table --}}
<flux:card class="relative">
    <div wire:loading.delay wire:target="search,status,sort"
         class="absolute inset-0 bg-white/50 backdrop-blur-sm flex items-center justify-center z-10">
        <flux:text class="text-zinc-600">
            <flux:icon.arrow-path class="size-5 inline animate-spin" />
            កំពុងផ្ទុក...
        </flux:text>
    </div>

    <flux:table>
        {{-- ... --}}
    </flux:table>
</flux:card>
```

### ៩.២. Clear Filters Button

បន្ថែម Method និង Button ដើម្បីសម្អាតការត្រងទាំងអស់:

```php
public function clearFilters()
{
    $this->reset(['search', 'status', 'sort']);
    $this->resetPage();
}
```

```blade
<div class="flex flex-col md:flex-row gap-4 mb-6">
    {{-- ... filters ... --}}

    @if($search || $status || $sort !== 'latest')
        <flux:button
            wire:click="clearFilters"
            variant="ghost"
            icon="x-mark"
            class="md:w-auto"
        >
            សម្អាត
        </flux:button>
    @endif
</div>
```

### ៩.៣. Result Count

បង្ហាញចំនួនលទ្ធផល:

```blade
<div class="flex items-center justify-between mb-4">
    <flux:text class="text-sm text-zinc-600">
        បង្ហាញ {{ $this->blogs->firstItem() ?? 0 }} - {{ $this->blogs->lastItem() ?? 0 }}
        ពី {{ $this->blogs->total() }} អត្ថបទ
        @if($search)
            សម្រាប់ "{{ $search }}"
        @endif
    </flux:text>
</div>
```

---

## ១០. Best Practices & Common Mistakes

### ✅ Best Practices

**១. ប្រើ Debounce សម្រាប់ Search:**

```blade
wire:model.live.debounce.300ms="search"  {{-- ល្អ --}}
wire:model.live="search"                 {{-- មិនល្អ - Query រាល់ keystroke --}}
```

**២. Reset Page ពេលត្រងទិន្នន័យ:**

```php
public function updatingSearch()
{
    $this->resetPage(); // ចាំបាច់!
}
```

**៣. ប្រើ Eager Loading:**

```php
// ល្អ - 2 queries
Blog::with(['category', 'user'])->paginate(10);

// មិនល្អ - N+1 queries
Blog::paginate(10); // + N queries សម្រាប់ category & user
```

**៤. បន្ថែម wire:key សម្រាប់ Loops:**

```blade
@foreach($this->blogs as $blog)
    <flux:table.row wire:key="blog-{{ $blog->id }}">
        {{-- ... --}}
    </flux:table.row>
@endforeach
```

**៥. ប្រើ Computed Properties:**

```php
// ល្អ - Cache results
#[Computed]
public function blogs() { ... }

// មិនល្អ - Query រាល់ដង
public function getBlogs() { ... }
```

### ⚠️ Common Mistakes

**១. ភ្លេច Reset Page:**

```php
// ❌ កំហុស
public string $search = '';

// ✅ ត្រឹមត្រូវ
public string $search = '';

public function updatingSearch()
{
    $this->resetPage();
}
```

**២. Query ច្រើនពេក (N+1 Problem):**

```php
// ❌ កំហុស - 1 + N queries
$blogs = Blog::paginate(10);
// ក្នុង Blade: {{ $blog->category->name }} ← Query បន្ថែម N ដង!

// ✅ ត្រឹមត្រូវ - 2 queries ប៉ុណ្ណោះ
$blogs = Blog::with('category')->paginate(10);
```

**៣. ភ្លេច Debounce:**

```blade
{{-- ❌ កំហុស --}}
<flux:input wire:model.live="search" />

{{-- ✅ ត្រឹមត្រូវ --}}
<flux:input wire:model.live.debounce.300ms="search" />
```

**៤. Access Property ខុស:**

```blade
{{-- ❌ កំហុស --}}
{{ $blogs }}

{{-- ✅ ត្រឹមត្រូវ --}}
{{ $this->blogs }}
```

---

## ១១. លំហាត់ការងារ (Homework)

### លំហាត់ទី ១: បន្ថែមការត្រងតាមប្រភេទ

បន្ថែម dropdown ដើម្បីត្រងតាមប្រភេទអត្ថបទ។

**Hints:**

```php
#[Url]
public string $category = '';

#[Computed]
public function categories()
{
    return Category::orderBy('name')->get();
}

// ក្នុង blogs() method
if ($this->category) {
    $query->where('category_id', $this->category);
}
```

### លំហាត់ទី ២: បង្ហាញពេលវេលាជា Relative Time

ជំនួសឱ្យ "Apr 06, 2026" បង្ហាញជា "២ ថ្ងៃមុន" ឬ "៣ សប្តាហ៍មុន"

**Hint:**

```blade
{{ $blog->created_at->diffForHumans() }}
```

### លំហាត់ទី ៣: Export to CSV

បន្ថែម button ដើម្បី Export អត្ថបទទៅជា CSV file។

**Hints:**

```php
public function exportCsv()
{
    $blogs = $this->blogs->items();
    $filename = 'blogs-' . date('Y-m-d') . '.csv';

    return response()->streamDownload(function() use ($blogs) {
        $file = fopen('php://output', 'w');
        fputcsv($file, ['ID', 'Title', 'Status', 'Views', 'Created']);

        foreach ($blogs as $blog) {
            fputcsv($file, [
                $blog->id,
                $blog->title,
                $blog->status,
                $blog->views_count,
                $blog->created_at->format('Y-m-d'),
            ]);
        }

        fclose($file);
    }, $filename);
}
```

### លំហាត់ទី ៤: Bulk Delete

បន្ថែម checkbox ដើម្បីជ្រើសរើសច្រើន និង button លុបចោល។

**Hints:**

```php
public array $selected = [];

public function deleteSelected()
{
    Blog::whereIn('id', $this->selected)->delete();
    $this->selected = [];
    $this->resetPage();

    session()->flash('success', 'បានលុប ' . count($this->selected) . ' អត្ថបទ');
}
```

```blade
<flux:table.column>
    <input type="checkbox" wire:model="selectAll">
</flux:table.column>

{{-- ក្នុង Row --}}
<flux:table.cell>
    <input type="checkbox" wire:model="selected" value="{{ $blog->id }}">
</flux:table.cell>
```

---

## ១២. សង្ខេប (Summary)

🎯 **អ្វីដែលយើងបានរៀន:**

1. **បង្កើត Volt Component ដោយ Artisan**
    - `php artisan make:volt blogs/manage`

2. **បង្ហាញទិន្នន័យពិតពី Database**
    - ប្រើ Computed Properties
    - Eager Loading ជាមួយ `with()`

3. **ការត្រងទិន្នន័យ**
    - Search (title + excerpt)
    - Status Filter (published/draft)
    - Sorting (latest/oldest/popular)

4. **Pagination**
    - ប្រើ `WithPagination` trait
    - Reset page ពេលត្រង

5. **URL State Management**
    - ប្រើ `#[Url]` attribute
    - URL shareable

6. **User Experience**
    - Loading states
    - Empty states
    - Delete confirmation modal

7. **Query Optimization**
    - Eager Loading
    - Debounce
    - Computed Properties

🚀 **ជំហានបន្ទាប់:**

នៅជំពូកទី ៩ យើងនឹងរៀនអំពី:

- ការកែប្រែអត្ថបទ (Edit Blog)
- Route Model Binding
- Update vs Create operations
- Soft Deletes (Optional)

អបអរសាទរ! អ្នកឥឡូវនេះអាចបង្ហាញទិន្នន័យពិត និងត្រងទិន្នន័យជាមួយ Livewire បានហើយ! 🎉
