# ជំពូកទី ៦៖ Eloquent Models និង Relationships

ក្នុងជំពូកនេះ យើងនឹងសិក្សាអំពី **Eloquent ORM** និងរបៀបបង្កើត **Models** ដើម្បីធ្វើការជាមួយ Database។ យើងនឹងបង្កើត Models សម្រាប់ `Category` និង `Blog` ហើយរៀនពីរបៀប Query ទិន្នន័យ។

---

## ១. អ្វីទៅជា Model?

**Model** គឺជា Class ដែលតំណាងឱ្យតារាងមួយក្នុង Database។ វាជាស្រទាប់កណ្តាលរវាង Application និង Database។

### ១.១. ហេតុអ្វីត្រូវប្រើ Models?

**❌ ដោយមិនប្រើ Model (Raw SQL):**
```php
$blogs = DB::select('SELECT * FROM blogs WHERE status = ?', ['published']);

DB::insert('INSERT INTO blogs (title, content) VALUES (?, ?)', [$title, $content]);

DB::update('UPDATE blogs SET views_count = views_count + 1 WHERE id = ?', [$id]);
```

**បញ្ហា:**
- សរសេរ SQL ដោយដៃ
- ងាយមានកំហុស
- ពិបាកគ្រប់គ្រង
- គ្មាន Type Safety

**✅ ប្រើ Model (Eloquent ORM):**
```php
$blogs = Blog::where('status', 'published')->get();

Blog::create(['title' => $title, 'content' => $content]);

$blog->increment('views_count');
```

**អត្ថប្រយោជន៍:**
- កូដងាយអាន
- មានសុវត្ថិភាព
- មាន Helper methods ច្រើន
- Relationship ងាយស្រួល

### ១.២. ភាពខុសគ្នារវាង Model និង Migration

| លក្ខណៈ | Migration | Model |
|---------|-----------|-------|
| **គោលបំណង** | កំណត់រចនាសម្ព័ន្ធ Database | ធ្វើការជាមួយទិន្នន័យ |
| **ឯកសារ** | `database/migrations/` | `app/Models/` |
| **ប្រើសម្រាប់** | បង្កើត/កែតារាង | Query, Insert, Update, Delete |
| **ឧទាហរណ៍** | `create_blogs_table.php` | `Blog.php` |

---

## ២. អ្វីទៅជា Eloquent ORM?

**ORM** (Object-Relational Mapping) = ភ្ជាប់ Objects (PHP) ជាមួយ Database Tables។

**Eloquent** គឺជា ORM របស់ Laravel ដែលងាយប្រើ និងមានអានុភាព។

### ២.១. Eloquent Conventions (ច្បាប់លំនាំដើម)

Eloquent ប្រើ "Convention over Configuration" - មានច្បាប់លំនាំដើម ដើម្បីកាត់បន្ថយ Configuration។

| Convention | ឧទាហរណ៍ |
|------------|----------|
| **Model name** | Singular, PascalCase → `Blog`, `Category` |
| **Table name** | Plural, snake_case → `blogs`, `categories` |
| **Primary Key** | `id` |
| **Timestamps** | `created_at`, `updated_at` |
| **Foreign Key** | `{model}_id` → `user_id`, `category_id` |

**ឧទាហរណ៍:**
```php
// Model: Blog
// Table: blogs (ដោយស្វ័យប្រវត្តិ)
// Primary Key: id (ដោយស្វ័យប្រវត្តិ)
```

### ២.២. Model ↔ Table Mapping

```
PHP (Object-Oriented)          Database (Relational)
┌─────────────────┐           ┌──────────────────┐
│  Blog Model     │  ←─────→  │  blogs table     │
├─────────────────┤           ├──────────────────┤
│ $blog->title    │  ←─────→  │  title column    │
│ $blog->content  │  ←─────→  │  content column  │
│ $blog->save()   │  ─────→   │  INSERT/UPDATE   │
└─────────────────┘           └──────────────────┘
```

---

## ៣. Model Structure (រចនាសម្ព័ន្ធ)

### ៣.១. Model មូលដ្ឋាន

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    // Model code here...
}
```

### ៣.២. Properties សំខាន់ៗ

#### ក. `$table` - ឈ្មោះតារាង

```php
// ប្រើតារាង 'blogs' ដោយស្វ័យប្រវត្តិ
class Blog extends Model {}

// ប្រើតារាងផ្សេង
class Blog extends Model
{
    protected $table = 'my_blogs';
}
```

#### ខ. `$fillable` - Columns ដែលអាច Mass Assign

```php
class Blog extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'category_id',
    ];
}
```

**ប្រើសម្រាប់:**
```php
Blog::create([
    'title' => 'ចំណងជើង',
    'content' => 'ខ្លឹមសារ',
]);
```

#### គ. `$guarded` - Columns ដែល**មិន**អាច Mass Assign

```php
class Blog extends Model
{
    protected $guarded = ['id', 'views_count'];
}
```

**ឬអនុញ្ញាតទាំងអស់:**
```php
protected $guarded = [];
```

#### ឃ. `$casts` - Cast Data Types

```php
class Blog extends Model
{
    protected $casts = [
        'published_at' => 'datetime',
        'status' => 'string',
        'views_count' => 'integer',
    ];
}
```

#### ង. `$timestamps`

```php
// ប្រើ timestamps (លំនាំដើម)
class Blog extends Model {}

// មិនប្រើ timestamps
class Blog extends Model
{
    public $timestamps = false;
}
```

---

## ៤. លំហាត់អនុវត្ត៖ បង្កើត Models

### 📝 លំហាត់ទី ១៖ បង្កើត Category Model

#### ជំហាន ១.១: បង្កើត Model File

```bash
php artisan make:model Category
```

**Output:**
```
INFO  Model [app/Models/Category.php] created successfully.
```

#### ជំហាន ១.២: កែឯកសារ Model

បើកឯកសារ `app/Models/Category.php`:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    /**
     * Get all blogs in this category.
     */
    public function blogs(): HasMany
    {
        return $this->hasMany(Blog::class);
    }
}
```

**💡 ពន្យល់:**

| Code | ពន្យល់ |
|------|--------|
| `extends Model` | Category ជា Eloquent Model |
| `$fillable` | Columns ដែលអាចបញ្ចូលដោយ `create()` |
| `blogs()` | Relationship - Category មានអត្ថបទច្រើន |
| `hasMany(Blog::class)` | One-to-Many relationship |

---

### 📝 លំហាត់ទី ២៖ បង្កើត Blog Model

#### ជំហាន ២.១: បង្កើត Model File

```bash
php artisan make:model Blog
```

#### ជំហាន ២.២: កែឯកសារ Model

បើកឯកសារ `app/Models/Blog.php`:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Blog extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'status',
        'published_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'published_at' => 'datetime',
        'views_count' => 'integer',
    ];

    /**
     * Get the category that owns the blog.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the user that owns the blog.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope a query to only include published blogs.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Increment views count.
     */
    public function incrementViews(): void
    {
        $this->increment('views_count');
    }
}
```

**💡 ពន្យល់:**

| Code | ពន្យល់ |
|------|--------|
| `$casts` | បម្លែង Data Types ដោយស្វ័យប្រវត្តិ |
| `category()` | Relationship - Blog មានប្រភេទមួយ |
| `belongsTo()` | Many-to-One (ច្រើនទៅមួយ) |
| `scopePublished()` | Query Scope (ច្រោះតែអត្ថបទដែលបានបោះផ្សាយ) |
| `incrementViews()` | Helper method |

---

### 📝 លំហាត់ទី ៣៖ ធ្វើតេស្ត Models ក្នុង Tinker

#### ជំហាន ៣.១: បើក Tinker

```bash
php artisan tinker
```

#### ជំហាន ៣.២: បង្កើត Category

```php
use App\Models\Category;

// បង្កើត Category ថ្មី
$laravel = Category::create([
    'name' => 'Laravel',
    'slug' => 'laravel',
    'description' => 'អត្ថបទអំពី Laravel Framework',
]);

// បង្ហាញ
$laravel->id;           // => 1
$laravel->name;         // => "Laravel"
$laravel->created_at;   // => Carbon instance
```

#### ជំហាន ៣.៣: បង្កើត Blog

```php
use App\Models\Blog;
use App\Models\User;

// យក User ដំបូង
$user = User::first();

// បង្កើត Blog ថ្មី
$blog = Blog::create([
    'user_id' => $user->id,
    'category_id' => 1,
    'title' => 'មូលដ្ឋានគ្រឹះនៃ Laravel 13',
    'slug' => 'laravel-13-basics',
    'excerpt' => 'រៀនពីរបៀបរៀបចំគម្រោងដំបូង',
    'content' => 'ខ្លឹមសារពេញលេញនៅទីនេះ...',
    'status' => 'published',
    'published_at' => now(),
]);

// បង្ហាញ
$blog->title;           // => "មូលដ្ឋានគ្រឹះនៃ Laravel 13"
$blog->status;          // => "published"
```

#### ជំហាន ៣.៤: ធ្វើតេស្ត Relationships

```php
// យក Blog ដំបូង
$blog = Blog::first();

// យក Category របស់ Blog
$blog->category->name;      // => "Laravel"

// យក User របស់ Blog
$blog->user->name;          // => "Test User"

// យក Category ដំបូង
$category = Category::first();

// យកអត្ថបទទាំងអស់ក្នុងប្រភេទនេះ
$category->blogs;           // => Collection of blogs
$category->blogs->count();  // => 1
```

---

## ៥. Eloquent Query Builder

### ៥.១. Retrieving Models (យកទិន្នន័យ)

```php
// យកទាំងអស់
$blogs = Blog::all();

// យកតាម ID
$blog = Blog::find(1);

// រកតាម Condition
$blog = Blog::where('slug', 'laravel-13-basics')->first();

// រកឬបរាជ័យ (404)
$blog = Blog::findOrFail(999); // throw 404 error

// យកច្រើន
$blogs = Blog::where('status', 'published')->get();

// យកតែមួយ
$blog = Blog::where('status', 'published')->first();
```

### ៥.២. Filtering (ច្រោះ)

```php
// WHERE clause
$blogs = Blog::where('status', 'published')->get();

// Multiple WHERE
$blogs = Blog::where('status', 'published')
             ->where('category_id', 1)
             ->get();

// OR WHERE
$blogs = Blog::where('status', 'published')
             ->orWhere('status', 'draft')
             ->get();

// WHERE IN
$blogs = Blog::whereIn('category_id', [1, 2, 3])->get();

// WHERE BETWEEN
$blogs = Blog::whereBetween('views_count', [100, 1000])->get();

// WHERE NULL
$blogs = Blog::whereNull('published_at')->get();

// WHERE NOT NULL
$blogs = Blog::whereNotNull('published_at')->get();

// WHERE Date
$blogs = Blog::whereDate('created_at', today())->get();
```

### ៥.៣. Ordering (តម្រៀប)

```php
// តម្រៀបតាមកាលបរិច្ឆេទថ្មីបំផុត
$blogs = Blog::orderBy('created_at', 'desc')->get();

// តម្រៀបតាមចំណងជើង
$blogs = Blog::orderBy('title', 'asc')->get();

// តម្រៀបច្រើន columns
$blogs = Blog::orderBy('category_id')
             ->orderBy('created_at', 'desc')
             ->get();

// latest() = orderBy('created_at', 'desc')
$blogs = Blog::latest()->get();

// oldest() = orderBy('created_at', 'asc')
$blogs = Blog::oldest()->get();
```

### ៥.៤. Limiting (កំណត់ចំនួន)

```php
// យកតែ 10 ដំបូង
$blogs = Blog::take(10)->get();

// Skip 5 រួចយក 10
$blogs = Blog::skip(5)->take(10)->get();

// Pagination
$blogs = Blog::paginate(10); // 10 per page
$blogs = Blog::simplePaginate(10); // Simple pagination
```

### ៥.៥. Aggregates (គណនា)

```php
// Count
$count = Blog::count();
$publishedCount = Blog::where('status', 'published')->count();

// Sum
$totalViews = Blog::sum('views_count');

// Average
$avgViews = Blog::avg('views_count');

// Min/Max
$minViews = Blog::min('views_count');
$maxViews = Blog::max('views_count');

// Check existence
$exists = Blog::where('slug', 'test')->exists(); // true/false
```

### ៥.៦. Query Scopes

```php
// ប្រើ Scope ដែលយើងបានបង្កើត
$blogs = Blog::published()->get();

// ភ្ជាប់ជាមួយ Query ផ្សេង
$blogs = Blog::published()
             ->where('category_id', 1)
             ->latest()
             ->take(5)
             ->get();
```

---

## ៦. Creating, Updating, Deleting

### ៦.១. Creating (បង្កើត)

```php
// Method 1: create()
$blog = Blog::create([
    'title' => 'ចំណងជើង',
    'content' => 'ខ្លឹមសារ',
    'status' => 'draft',
]);

// Method 2: new + save()
$blog = new Blog();
$blog->title = 'ចំណងជើង';
$blog->content = 'ខ្លឹមសារ';
$blog->status = 'draft';
$blog->save();

// Method 3: firstOrCreate()
$blog = Blog::firstOrCreate(
    ['slug' => 'test'],  // Find by
    ['title' => 'Test']  // Create with
);
```

### ៦.២. Updating (កែប្រែ)

```php
// Method 1: update()
Blog::where('id', 1)->update([
    'title' => 'ចំណងជើងថ្មី',
]);

// Method 2: find + save()
$blog = Blog::find(1);
$blog->title = 'ចំណងជើងថ្មី';
$blog->save();

// Method 3: fill + save()
$blog = Blog::find(1);
$blog->fill(['title' => 'ចំណងជើងថ្មី'])->save();

// Increment/Decrement
$blog->increment('views_count');
$blog->increment('views_count', 5); // +5
$blog->decrement('views_count', 2); // -2
```

### ៦.៣. Deleting (លុប)

```php
// Method 1: delete()
$blog = Blog::find(1);
$blog->delete();

// Method 2: destroy()
Blog::destroy(1);           // លុបតែមួយ
Blog::destroy([1, 2, 3]);   // លុបច្រើន

// Method 3: where + delete()
Blog::where('status', 'draft')->delete();

// Soft Delete (លុបទន់)
// ត្រូវ use SoftDeletes trait មុន
use Illuminate\Database\Eloquent\SoftDeletes;

class Blog extends Model
{
    use SoftDeletes;
}

$blog->delete();        // Soft delete
$blog->forceDelete();   // លុបពិតប្រាកដ
$blog->restore();       // យកមកវិញ
```

---

## ៧. Eager Loading (ការផ្ទុកទិន្នន័យជាមុន)

### ៧.១. N+1 Problem

**❌ បញ្ហា N+1 Query:**
```php
$blogs = Blog::all(); // 1 query

foreach ($blogs as $blog) {
    echo $blog->category->name; // N queries (1 per blog)
}
// Total: 1 + N queries
```

**✅ ដំណោះស្រាយ: Eager Loading:**
```php
$blogs = Blog::with('category')->get(); // 2 queries

foreach ($blogs as $blog) {
    echo $blog->category->name; // គ្មាន query បន្ថែម
}
// Total: 2 queries only
```

### ៧.២. Eager Loading Syntax

```php
// Load 1 relationship
$blogs = Blog::with('category')->get();

// Load multiple relationships
$blogs = Blog::with(['category', 'user'])->get();

// Nested relationships
$blogs = Blog::with('category.parent')->get();

// Load តែ Columns ជាក់លាក់
$blogs = Blog::with('category:id,name')->get();

// Lazy Eager Loading (ផ្ទុកក្រោយ)
$blogs = Blog::all();
$blogs->load('category');
```

---

## ៨. Accessors & Mutators

### ៨.១. Accessors (Get Attributes)

```php
class Blog extends Model
{
    /**
     * Get the blog's full URL.
     */
    public function getUrlAttribute(): string
    {
        return url('/blogs/' . $this->slug);
    }

    /**
     * Get excerpt or generate from content.
     */
    public function getExcerptAttribute($value): string
    {
        return $value ?? substr($this->content, 0, 200);
    }
}

// ប្រើ
$blog->url;      // => "http://it-blog.test/blogs/laravel-13-basics"
$blog->excerpt;  // => excerpt ឬ 200 តួអក្សរដំបូង
```

### ៨.២. Mutators (Set Attributes)

```php
class Blog extends Model
{
    /**
     * Set the blog's title (auto-generate slug).
     */
    public function setTitleAttribute($value): void
    {
        $this->attributes['title'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    /**
     * Set published_at when status changed to published.
     */
    public function setStatusAttribute($value): void
    {
        $this->attributes['status'] = $value;

        if ($value === 'published' && is_null($this->published_at)) {
            $this->attributes['published_at'] = now();
        }
    }
}

// ប្រើ
$blog->title = 'មូលដ្ឋានគ្រឹះនៃ Laravel';
// slug ត្រូវបានបង្កើតដោយស្វ័យប្រវត្តិ

$blog->status = 'published';
// published_at ត្រូវបានដាក់ដោយស្វ័យប្រវត្តិ
```

---

## ៩. Model Events

```php
class Blog extends Model
{
    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        // នៅពេលបង្កើត
        static::creating(function ($blog) {
            if (empty($blog->slug)) {
                $blog->slug = Str::slug($blog->title);
            }
        });

        // នៅពេលកែប្រែ
        static::updating(function ($blog) {
            // Do something
        });

        // នៅពេលលុប
        static::deleting(function ($blog) {
            // លុបរូបភាពជាមុន
            if ($blog->featured_image) {
                Storage::delete($blog->featured_image);
            }
        });
    }
}
```

**Events ដែលមាន:**
- `creating`, `created`
- `updating`, `updated`
- `saving`, `saved`
- `deleting`, `deleted`
- `restoring`, `restored`

---

## ១០. ឧទាហរណ៍ពិតប្រាកដ

### ១០.១. បង្ហាញអត្ថបទនៅទំព័រ Blogs

```php
// routes/web.php
Route::get('/blogs', function () {
    $blogs = Blog::with(['category', 'user'])
        ->published()
        ->latest()
        ->paginate(10);

    return view('pages.blogs', compact('blogs'));
});
```

```html
<!-- resources/views/pages/blogs.blade.php -->
<x-layouts.web title="អត្ថបទទាំងអស់">
    @foreach($blogs as $blog)
        <article>
            <h2>{{ $blog->title }}</h2>
            <p>{{ $blog->excerpt }}</p>

            <div>
                <span>ប្រភេទ: {{ $blog->category->name }}</span>
                <span>អ្នកនិពន្ធ: {{ $blog->user->name }}</span>
                <span>មើល: {{ $blog->views_count }}</span>
            </div>

            <a href="/blogs/{{ $blog->slug }}">អានបន្ត</a>
        </article>
    @endforeach

    {{ $blogs->links() }}
</x-layouts.web>
```

### ១០.២. បង្ហាញអត្ថបទតាម Category

```php
// routes/web.php
Route::get('/category/{category:slug}', function (Category $category) {
    $blogs = $category->blogs()
        ->with('user')
        ->published()
        ->latest()
        ->paginate(10);

    return view('pages.category', compact('category', 'blogs'));
});
```

### ១០.៣. បង្កើន Views Count

```php
// routes/web.php
Route::get('/blogs/{blog:slug}', function (Blog $blog) {
    // Increment views
    $blog->incrementViews();

    return view('pages.blog-detail', compact('blog'));
});
```

---

## ១១. ចំណាំសំខាន់ៗ

### ✅ សេចក្តីណែនាំល្អៗ (Best Practices)

1. **តែងតែប្រើ Eager Loading:**
   ```php
   // ល្អ
   $blogs = Blog::with('category')->get();

   // មិនល្អ (N+1 problem)
   $blogs = Blog::all();
   ```

2. **ប្រើ Query Scopes:**
   ```php
   // ល្អ - Reusable
   $blogs = Blog::published()->latest()->get();

   // មិនល្អ - Duplicate code
   $blogs = Blog::where('status', 'published')
                ->orderBy('created_at', 'desc')
                ->get();
   ```

3. **ប្រើ Mass Assignment Protection:**
   ```php
   // កំណត់ $fillable ឬ $guarded
   protected $fillable = ['title', 'content'];
   ```

4. **ប្រើ Route Model Binding:**
   ```php
   // ល្អ
   Route::get('/blogs/{blog:slug}', function (Blog $blog) {
       return view('blog', compact('blog'));
   });

   // មិនល្អ
   Route::get('/blogs/{slug}', function ($slug) {
       $blog = Blog::where('slug', $slug)->firstOrFail();
       return view('blog', compact('blog'));
   });
   ```

5. **ប្រើ Casts:**
   ```php
   protected $casts = [
       'published_at' => 'datetime',
       'views_count' => 'integer',
   ];
   ```

### ⚠️ កំហុសញឹកញាប់

1. **ភ្លេចកំណត់ `$fillable`:**
   ```php
   // ខុស - Error: Add [title] to fillable property
   Blog::create(['title' => 'Test']);

   // ត្រូវ
   protected $fillable = ['title'];
   ```

2. **N+1 Query Problem:**
   ```php
   // ខុស - 1 + N queries
   foreach (Blog::all() as $blog) {
       echo $blog->category->name;
   }

   // ត្រូវ - 2 queries
   foreach (Blog::with('category')->get() as $blog) {
       echo $blog->category->name;
   }
   ```

3. **ប្រើ `get()` ជំនួស `first()`:**
   ```php
   // ខុស - Return collection
   $blog = Blog::where('slug', 'test')->get();
   $blog->title; // Error!

   // ត្រូវ - Return single model
   $blog = Blog::where('slug', 'test')->first();
   $blog->title; // Works!
   ```

4. **ភ្លេច `save()` បន្ទាប់ពីកែប្រែ:**
   ```php
   // ខុស - មិនត្រូវ save
   $blog = Blog::find(1);
   $blog->title = 'New Title';
   // ការផ្លាស់ប្តូរមិនត្រូវបានរក្សាទុក!

   // ត្រូវ
   $blog->save();
   ```

---

## ១២. សង្ខេប (Summary)

🎯 **អ្វីដែលយើងបានរៀន:**

1. **Models** - Class តំណាងឱ្យតារាង Database
2. **Eloquent ORM** - Object-Relational Mapping សម្រាប់ Laravel
3. **Relationships** - hasMany, belongsTo
4. **Query Builder** - where, orderBy, get, first, paginate
5. **CRUD Operations** - Create, Read, Update, Delete
6. **Eager Loading** - ដោះស្រាយ N+1 problem
7. **Accessors & Mutators** - កែប្រែទិន្នន័យនៅពេល get/set
8. **Model Events** - Hook into model lifecycle

🎓 **Models ដែលយើងបានបង្កើត:**

```
app/Models/
├── User.php          (Laravel default)
├── Category.php      (NEW)
│   ├── $fillable
│   └── blogs() relationship
└── Blog.php          (NEW)
    ├── $fillable
    ├── $casts
    ├── category() relationship
    ├── user() relationship
    ├── scopePublished()
    └── incrementViews()
```

🚀 **ជំហានបន្ទាប់:**

នៅក្នុងជំពូកទី ៧ យើងនឹង៖
- រៀន Livewire Components
- បង្កើតទម្រង់បញ្ចូលអត្ថបទដែលមានប្រសិទ្ធភាព
- Real-time Validation
- Auto-save Drafts
- Image Upload

---

💪 **លំហាត់ការងារ (Homework):**

1. បង្កើត Model `Tag` (id, name, slug)
2. បង្កើត Pivot Model `BlogTag` (blog_id, tag_id)
3. បន្ថែម `tags()` relationship នៅ Blog Model (Many-to-Many)
4. សាកល្បងបង្កើត Blog ជាមួយ Tags ក្នុង Tinker
5. Query អត្ថបទទាំងអស់ដែលមាន Tag "Laravel"
6. បង្កើត Scope `popular()` (views_count > 1000)
