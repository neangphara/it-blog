# ជំពូកទី ៤៖ ការប្រើប្រាស់ Flux UI និងការគ្រប់គ្រងអត្ថបទ

ក្នុងជំពូកនេះ យើងនឹងសិក្សាអំពី **Flux UI** ដែលជា Component Library ដ៏មានអានុភាពសម្រាប់ Livewire។ យើងនឹងបង្កើតផ្នែក Backend ដើម្បីគ្រប់គ្រងអត្ថបទ (Blog Management) ដែលតែអ្នកប្រើប្រាស់ដែលបានចូលប្រើប្រាស់ប៉ុណ្ណោះដែលអាចចូលមើលបាន។

---

## ១. អ្វីទៅជា Flux UI?

**Flux UI** គឺជា Component Library សម្រាប់ Livewire ដែលផ្តល់នូវ UI Components ដែលបានរចនារួចស្រេច និងមានភាពទាន់សម័យ។

### ១.១. ភាពខុសគ្នារវាង Flux UI និង Tailwind CSS

| លក្ខណៈ        | Tailwind CSS                         | Flux UI                          |
| ------------- | ------------------------------------ | -------------------------------- |
| **ប្រភេទ**    | Utility Classes                      | Pre-built Components             |
| **គោលបំណង**   | រចនា UI ផ្ទាល់ខ្លួន                  | ប្រើ Components ស្រាប់           |
| **ឧទាហរណ៍**   | `<div class="p-4 bg-white rounded">` | `<flux:card>Content</flux:card>` |
| **ប្រើជាមួយ** | HTML ទាំងអស់                         | Livewire Components              |
| **សមសម**      | Bootstrap, Bulma                     | Blade UI Kit, Filament           |

**ចំណាំ:** Flux UI **មិនជំនួស** Tailwind CSS ទេ។ វាបង្កើតលើ Tailwind ដើម្បីផ្តល់ Components ដែលអាចប្រើបានភ្លាមៗ។

### ១.២. Flux UI Components ដែលនិយមប្រើ

#### ក. Form Components

```html
{{-- Input --}}
<flux:input label="ចំណងជើង" placeholder="បញ្ចូលចំណងជើង" />

{{-- Textarea --}}
<flux:textarea label="ខ្លឹមសារ" rows="5" />

{{-- Select --}}
<flux:select label="ប្រភេទ" placeholder="ជ្រើសរើសប្រភេទ">
    <option value="tech">បច្ចេកវិទ្យា</option>
    <option value="news">ព័ត៌មាន</option>
</flux:select>

{{-- Checkbox --}}
<flux:checkbox label="បោះផ្សាយ" />

{{-- Radio --}}
<flux:radio label="ជម្រើស ១" name="choice" value="1" />
```

#### ខ. Button Components

```html
{{-- Primary Button --}}
<flux:button variant="primary">រក្សាទុក</flux:button>

{{-- Danger Button --}}
<flux:button variant="danger">លុប</flux:button>

{{-- Ghost Button --}}
<flux:button variant="ghost">បោះបង់</flux:button>
```

#### គ. Layout Components

```html
{{-- Card --}}
<flux:card>
    <flux:card.header>ចំណងជើង</flux:card.header>
    <flux:card.body>ខ្លឹមសារ</flux:card.body>
</flux:card>

{{-- Modal --}}
<flux:modal name="confirm-delete">
    <flux:modal.header>បញ្ជាក់</flux:modal.header>
    <flux:modal.body>តើអ្នកពិតជាចង់លុបមែនទេ?</flux:modal.body>
</flux:modal>

{{-- Table --}}
<flux:table>
    <flux:table.columns>
        <flux:table.column>Customer</flux:table.column>
        <flux:table.column>Date</flux:table.column>
        <flux:table.column>Status</flux:table.column>
        <flux:table.column>Amount</flux:table.column>
    </flux:table.columns>

    <flux:table.rows>
        <flux:table.row>
            <flux:table.cell>Lindsey Aminoff</flux:table.cell>
            <flux:table.cell>Jul 29, 10:45 AM</flux:table.cell>
            <flux:table.cell
                ><flux:badge color="green" size="sm" inset="top bottom"
                    >Paid</flux:badge
                ></flux:table.cell
            >
            <flux:table.cell variant="strong">$49.00</flux:table.cell>
        </flux:table.row>

        <flux:table.row>
            <flux:table.cell>Hanna Lubin</flux:table.cell>
            <flux:table.cell>Jul 28, 2:15 PM</flux:table.cell>
            <flux:table.cell
                ><flux:badge color="green" size="sm" inset="top bottom"
                    >Paid</flux:badge
                ></flux:table.cell
            >
            <flux:table.cell variant="strong">$312.00</flux:table.cell>
        </flux:table.row>
    </flux:table.rows>
</flux:table>
```

#### ឃ. Feedback Components

```html
{{-- Alert --}}
<flux:alert variant="success">រក្សាទុកបានជោគជ័យ!</flux:alert>

{{-- Badge --}}
<flux:badge color="green">បានបោះផ្សាយ</flux:badge>

{{-- Separator --}}
<flux:separator />
```

---

## ២. ការយល់ដឹងអំពី Authentication (ការផ្ទៀងផ្ទាត់អត្តសញ្ញាណ)

### ២.១. Middleware គឺជាអ្វី?

**Middleware** គឺដូចជា "ឆែកចំណុច" មុនពេលអ្នកប្រើប្រាស់ចូលមើលទំព័រ។

```
អ្នកប្រើ → Middleware (ឆែក) → ទំព័រ
                ↓
           បើមិនបានចូល → ទំព័រ Login
```

### ២.២. Middleware ក្នុង Laravel

| Middleware | គោលបំណង                                    |
| ---------- | ------------------------------------------ |
| `auth`     | ត្រូវចូលប្រើប្រាស់មុន                      |
| `guest`    | សម្រាប់អ្នកដែលមិនទាន់ចូល (Login, Register) |
| `verified` | ត្រូវផ្ទៀងផ្ទាត់អ៊ីមែលមុន                  |

**ឧទាហរណ៍:**

```php
// ទំព័រនេះត្រូវចូលប្រើប្រាស់មុន
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');

// ទំព័រនេះសម្រាប់អ្នកដែលមិនទាន់ចូលប៉ុណ្ណោះ
Route::get('/login', function () {
    return view('auth.login');
})->middleware('guest');
```

### ២.៣. Route Groups (ក្រុម Route)

ជំនួសឱ្យការដាក់ `->middleware('auth')` នៅគ្រប់ Route យើងអាចប្រើ **Route Group**:

```php
// ទាំងអស់នៅក្នុងនេះត្រូវចូលប្រើប្រាស់មុន
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', ...);
    Route::get('/blogs/manage', ...);
    Route::get('/blogs/create', ...);
});
```

---

## ៣. រចនាសម្ព័ន្ធនៃ App Layout

យើងនឹងប្រើ Layout ដូចគ្នានឹងទំព័រ Dashboard ដែលមាន:

- **Sidebar** (ផ្នែកខាងឆ្វេង): Menu ណែនាំ
- **Header** (ផ្នែកខាងលើ): Logo, Search, User Menu
- **Main Content** (ផ្នែកកណ្តាល): ខ្លឹមសារទំព័រ

```
┌────────────────────────────────────────┐
│ Header (Logo, Search, User)           │
├──────────┬─────────────────────────────┤
│          │                             │
│ Sidebar  │  Main Content               │
│ (Menu)   │  (ទំព័រផ្សេងៗ)              │
│          │                             │
└──────────┴─────────────────────────────┘
```

---

## ៤. លំហាត់អនុវត្ត៖ បង្កើតផ្នែកគ្រប់គ្រងអត្ថបទ

### 📝 លំហាត់ទី ១៖ បង្កើត Routes សម្រាប់ Blog Management

#### ជំហាន ១.១: កែឯកសារ `routes/web.php`

យើងនឹងបន្ថែម Route Group សម្រាប់ Blog Management ដែលត្រូវចូលប្រើប្រាស់មុន។

```php
<?php

use Illuminate\Support\Facades\Route;

// ទំព័រសាធារណៈ (មិនចាំបាច់ចូលប្រើប្រាស់)
Route::get('/', function () {
    return view('welcome');
});

Route::get('/blogs', function () {
    return view('pages.blogs');
});

// ទំព័រដែលត្រូវចូលប្រើប្រាស់មុន
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Blog Management
    Route::prefix('blogs')->name('blogs.')->group(function () {

        // រាយអត្ថបទទាំងអស់
        Route::get('/manage', function () {
            return view('pages.blogs.manage');
        })->name('manage');

        // បង្កើតអត្ថបទថ្មី
        Route::get('/create', function () {
            return view('pages.blogs.create');
        })->name('create');

    });

});

// ទាញយក routes/auth.php (Login, Register, etc.)
require __DIR__.'/auth.php';
```

**💡 ពន្យល់:**

- `Route::middleware('auth')->group(...)` - Route ទាំងអស់នៅក្នុងត្រូវចូលប្រើប្រាស់មុន
- `Route::prefix('blogs')` - URL ទាំងអស់នឹងចាប់ផ្តើមដោយ `/blogs`
- `->name('blogs.manage')` - ឈ្មោះ Route សម្រាប់ប្រើជាមួយ `route('blogs.manage')`

---

### 📝 លំហាត់ទី ២៖ បង្កើតទំព័រគ្រប់គ្រងអត្ថបទ (Blog Manage)

#### ជំហាន ២.១: បង្កើត Folder និងឯកសារ

```bash
mkdir -p resources/views/pages/blogs
```

#### ជំហាន ២.២: បង្កើតឯកសារ `resources/views/pages/blogs/manage.blade.php`

```html
<x-layouts::app :title="__('Manage Blogs')">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <flux:heading size="xl">គ្រប់គ្រងអត្ថបទ</flux:heading>
        </div>
        <flux:button
            variant="primary"
            href="{{ route('blogs.create') }}"
            icon="plus"
        >
            បង្កើតអត្ថបទថ្មី
        </flux:button>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        {{-- Total Posts --}}
        <flux:card>
            <div class="flex items-center justify-between">
                <div>
                    <flux:text>សរុប</flux:text>
                    <flux:heading size="xl" class="mt-2 font-semibold"
                        >24</flux:heading
                    >
                </div>
                <div
                    class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center"
                >
                    <flux:icon.document-text class="size-6 text-indigo-600" />
                </div>
            </div>
        </flux:card>

        {{-- Published --}}
        <flux:card>
            <div class="flex items-center justify-between">
                <div>
                    <flux:text>បានបោះផ្សាយ</flux:text>
                    <flux:heading size="xl" class="mt-2 font-semibold"
                        >18</flux:heading
                    >
                </div>
                <div
                    class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center"
                >
                    <flux:icon.check-circle class="size-6 text-green-600" />
                </div>
            </div>
        </flux:card>

        {{-- Draft --}}
        <flux:card>
            <div class="flex items-center justify-between">
                <div>
                    <flux:text>សេចក្តីព្រាង</flux:text>
                    <flux:heading size="xl" class="mt-2 font-semibold"
                        >6</flux:heading
                    >
                </div>
                <div
                    class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center"
                >
                    <flux:icon.pencil class="size-6 text-amber-600" />
                </div>
            </div>
        </flux:card>

        {{-- Views --}}
        <flux:card>
            <div class="flex items-center justify-between">
                <div>
                    <flux:text>ចំនួនមើល</flux:text>
                    <flux:heading size="xl" class="mt-2 font-semibold"
                        >1,842</flux:heading
                    >
                </div>
                <div
                    class="w-12 h-12 bg-zinc-100 rounded-xl flex items-center justify-center"
                >
                    <flux:icon.eye class="size-6 text-zinc-600" />
                </div>
            </div>
        </flux:card>
    </div>

    {{-- Filters --}}
    <div class="flex flex-col md:flex-row gap-4 mb-6">
        <div class="flex-1">
            <flux:input
                icon="magnifying-glass"
                placeholder="ស្វែងរកអត្ថបទ..."
            />
        </div>

        <flux:select placeholder="ស្ថានភាព" class="md:w-48">
            <option value="">ទាំងអស់</option>
            <option value="published">បានបោះផ្សាយ</option>
            <option value="draft">សេចក្តីព្រាង</option>
        </flux:select>

        <flux:select placeholder="តម្រៀប" class="md:w-48">
            <option value="latest">ថ្មីបំផុត</option>
            <option value="oldest">ចាស់បំផុត</option>
            <option value="popular">ពេញនិយម</option>
        </flux:select>
    </div>

    {{-- Table --}}
    <flux:card>
        <flux:table>
            <flux:table.columns>
                <flux:table.column>ចំណងជើង</flux:table.column>
                <flux:table.column>ប្រភេទ</flux:table.column>
                <flux:table.column>ស្ថានភាព</flux:table.column>
                <flux:table.column>ចំនួនមើល</flux:table.column>
                <flux:table.column>កាលបរិច្ឆេទ</flux:table.column>
                <flux:table.column class="w-24">កាលបរិច្ឆេទ</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                {{-- Row 1 --}}
                <flux:table.row>
                    <flux:table.cell>
                        <div>
                            <p class="font-semibold text-zinc-900">
                                មូលដ្ឋានគ្រឹះនៃ Laravel 13
                            </p>
                            <p class="text-sm text-zinc-500">
                                រៀនពីរបៀបរៀបចំគម្រោងដំបូង...
                            </p>
                        </div>
                    </flux:table.cell>
                    <flux:table.cell>
                        <flux:badge color="indigo" size="sm"
                            >Laravel</flux:badge
                        >
                    </flux:table.cell>
                    <flux:table.cell>
                        <flux:badge color="green" size="sm" icon="check-circle"
                            >បានបោះផ្សាយ</flux:badge
                        >
                    </flux:table.cell>
                    <flux:table.cell>
                        <div
                            class="flex items-center gap-2 text-sm text-zinc-600"
                        >
                            <flux:icon.eye class="size-4" />
                            842
                        </div>
                    </flux:table.cell>
                    <flux:table.cell>
                        <p class="text-sm text-zinc-600">
                            {{ date('M d, Y') }}
                        </p>
                    </flux:table.cell>
                    <flux:table.cell>
                        <flux:dropdown>
                            <flux:button
                                icon:trailing="ellipsis-horizontal"
                            ></flux:button>
                            <flux:menu>
                                <flux:menu.item icon="pencil-square"
                                    >Edit</flux:menu.item
                                >
                                <flux:menu.item variant="danger" icon="trash"
                                    >Delete</flux:menu.item
                                >
                            </flux:menu>
                        </flux:dropdown>
                    </flux:table.cell>
                </flux:table.row>

                {{-- Row 2 --}}
                <flux:table.row>
                    <flux:table.cell>
                        <div>
                            <p class="font-semibold text-zinc-900">
                                ការប្រើ Blade Layouts ឱ្យបានត្រឹមត្រូវ
                            </p>
                            <p class="text-sm text-zinc-500">
                                បច្ចេកទេសបែងចែកកូដឱ្យបានល្អ...
                            </p>
                        </div>
                    </flux:table.cell>
                    <flux:table.cell>
                        <flux:badge color="purple" size="sm">Blade</flux:badge>
                    </flux:table.cell>
                    <flux:table.cell>
                        <flux:badge color="green" size="sm" icon="check-circle"
                            >បានបោះផ្សាយ</flux:badge
                        >
                    </flux:table.cell>
                    <flux:table.cell>
                        <div
                            class="flex items-center gap-2 text-sm text-zinc-600"
                        >
                            <flux:icon.eye class="size-4" />
                            624
                        </div>
                    </flux:table.cell>
                    <flux:table.cell>
                        <p class="text-sm text-zinc-600">
                            {{ date('M d, Y', strtotime('-2 days')) }}
                        </p>
                    </flux:table.cell>
                    <flux:table.cell>
                        <flux:dropdown>
                            <flux:button
                                icon:trailing="ellipsis-horizontal"
                            ></flux:button>
                            <flux:menu>
                                <flux:menu.item icon="pencil-square"
                                    >Edit</flux:menu.item
                                >
                                <flux:menu.item variant="danger" icon="trash"
                                    >Delete</flux:menu.item
                                >
                            </flux:menu>
                        </flux:dropdown>
                    </flux:table.cell>
                </flux:table.row>

                {{-- Row 3 --}}
                <flux:table.row>
                    <flux:table.cell>
                        <div>
                            <p class="font-semibold text-zinc-900">
                                ការតុបតែង UI ជាមួយ Tailwind CSS
                            </p>
                            <p class="text-sm text-zinc-500">
                                Utility-First Framework ដែលកំពុងពេញនិយម...
                            </p>
                        </div>
                    </flux:table.cell>
                    <flux:table.cell>
                        <flux:badge color="cyan" size="sm">Tailwind</flux:badge>
                    </flux:table.cell>
                    <flux:table.cell>
                        <flux:badge color="amber" size="sm" icon="pencil"
                            >សេចក្តីព្រាង</flux:badge
                        >
                    </flux:table.cell>
                    <flux:table.cell>
                        <div
                            class="flex items-center gap-2 text-sm text-zinc-600"
                        >
                            <flux:icon.eye class="size-4" />
                            145
                        </div>
                    </flux:table.cell>
                    <flux:table.cell>
                        <p class="text-sm text-zinc-600">
                            {{ date('M d, Y', strtotime('-5 days')) }}
                        </p>
                    </flux:table.cell>
                    <flux:table.cell>
                        <flux:dropdown>
                            <flux:button
                                icon:trailing="ellipsis-horizontal"
                            ></flux:button>
                            <flux:menu>
                                <flux:menu.item icon="pencil-square"
                                    >Edit</flux:menu.item
                                >
                                <flux:menu.item variant="danger" icon="trash"
                                    >Delete</flux:menu.item
                                >
                            </flux:menu>
                        </flux:dropdown>
                    </flux:table.cell>
                </flux:table.row>
            </flux:table.rows>
        </flux:table>

        {{-- Pagination --}}
        <div class="mt-6 flex items-center justify-end">
            <div class="flex gap-2">
                <flux:button variant="ghost" size="sm" disabled
                    >មុន</flux:button
                >
                <flux:button variant="filled" size="sm">1</flux:button>
                <flux:button variant="ghost" size="sm">2</flux:button>
                <flux:button variant="ghost" size="sm">3</flux:button>
                <flux:button variant="ghost" size="sm">បន្ទាប់</flux:button>
            </div>
        </div>
    </flux:card>
</x-layouts::app>
```

**💡 ពន្យល់ Flux Components:**

| Component          | ពន្យល់                                   |
| ------------------ | ---------------------------------------- |
| `<flux:header>`    | Header section ជាមួយ heading និង actions |
| `<flux:heading>`   | ចំណងជើងធំ                                |
| `<flux:separator>` | បន្ទាត់បំបែក                             |
| `<flux:button>`    | ប៊ូតុង                                   |
| `<flux:card>`      | Card container                           |
| `<flux:input>`     | Input field                              |
| `<flux:select>`    | Dropdown select                          |
| `<flux:table>`     | តារាង                                    |
| `<flux:badge>`     | Badge/Label តូចៗ                         |
| `<flux:checkbox>`  | Checkbox                                 |
| `<flux:icon.*>`    | Icons                                    |

---

### 📝 លំហាត់ទី ៣៖ បង្កើតទំព័របង្កើតអត្ថបទ (Blog Create)

#### ជំហាន ៣.១: បង្កើតឯកសារ `resources/views/pages/blogs/create.blade.php`

```html
<x-layouts::app :title="__('Create Blog')">
    {{-- Header --}}
    <div class="mb-6 flex items-center justify-between">
        <div>
            <flux:heading size="xl">បង្កើតអត្ថបទថ្មី</flux:heading>
            <flux:text class="mt-2"
                >បំពេញចំណងជើង ខ្លឹមសារ និងព៏ត៌មានផ្សេងៗខាងក្រោម</flux:text
            >
        </div>

        <div>
            <flux:button variant="ghost" href="{{ route('blogs.manage') }}">
                បោះបង់
            </flux:button>

            <flux:button variant="primary" type="submit" form="blog-form">
                បោះផ្សាយ
            </flux:button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Main Form (2/3 width) --}}
        <div class="lg:col-span-2 space-y-6">
            <flux:card>
                <flux:heading size="xl" class="mb-2">ព័ត៌មានទូទៅ</flux:heading>
                <flux:separator class="mb-2" />
                <form id="blog-form" class="space-y-6">
                    {{-- Title --}}
                    <flux:field>
                        <flux:label>ចំណងជើង</flux:label>
                        <flux:input
                            name="title"
                            placeholder="បញ្ចូលចំណងជើងអត្ថបទ"
                            required
                        />
                        <flux:description
                            >ចំណងជើងគួរតែមានចន្លោះ 10-60
                            តួអក្សរ</flux:description
                        >
                    </flux:field>

                    {{-- Slug --}}
                    <flux:field>
                        <flux:label>Slug (URL)</flux:label>
                        <flux:input
                            name="slug"
                            placeholder="my-blog-post-title"
                            required
                        />
                        <flux:description
                            >នឹងត្រូវបង្កើតដោយស្វ័យប្រវត្តិពីចំណងជើង</flux:description
                        >
                    </flux:field>

                    {{-- Excerpt --}}
                    <flux:field>
                        <flux:label>សង្ខេប</flux:label>
                        <flux:textarea
                            name="excerpt"
                            placeholder="សង្ខេបខ្លឹមសារអត្ថបទ (150-300 តួអក្សរ)"
                            rows="3"
                        />
                        <flux:description
                            >សង្ខេបនេះនឹងបង្ហាញនៅក្នុងទំព័រអត្ថបទទាំងអស់</flux:description
                        >
                    </flux:field>

                    {{-- Content --}}
                    <flux:field>
                        <flux:label>ខ្លឹមសារ</flux:label>
                        <flux:textarea
                            name="content"
                            placeholder="សរសេរខ្លឹមសារអត្ថបទរបស់អ្នកនៅទីនេះ..."
                            rows="15"
                            required
                        />
                        <flux:description
                            >ប្រើ Markdown ដើម្បីតុបតែងអត្ថបទ</flux:description
                        >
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
                        <flux:label>ស្ថានភាពបោះផ្សាយ</flux:label>
                        <flux:select name="status">
                            <option value="draft">សេចក្តីព្រាង</option>
                            <option value="published">បោះផ្សាយភ្លាម</option>
                            <option value="scheduled">កំណត់ពេល</option>
                        </flux:select>
                    </flux:field>

                    <flux:field>
                        <flux:label>ប្រភេទអត្ថបទ</flux:label>
                        <flux:select name="category" required>
                            <option value="">ជ្រើសរើសប្រភេទ</option>
                            <option value="laravel">Laravel</option>
                            <option value="blade">Blade Engine</option>
                            <option value="tailwind">Tailwind CSS</option>
                            <option value="livewire">Livewire</option>
                            <option value="flux">Flux UI</option>
                        </flux:select>
                    </flux:field>
                </div>
            </flux:card>

            {{-- Featured Image Card --}}
            <flux:card>
                <flux:heading size="xl" class="mb-2">រូបភាពបង្ហាញ</flux:heading>
                <div class="space-y-4">
                    {{-- Image Preview --}}
                    <div
                        class="aspect-video bg-zinc-100 rounded-xl border-2 border-dashed border-zinc-200 flex items-center justify-center"
                    >
                        <div class="text-center">
                            <flux:icon.photo
                                class="size-12 text-zinc-400 mx-auto mb-2"
                            />
                            <p class="text-sm text-zinc-500">គ្មានរូបភាព</p>
                        </div>
                    </div>

                    <flux:button variant="outline" class="w-full">
                        <flux:icon.arrow-up-tray class="size-4" />
                        ជ្រើសរើសរូបភាព
                    </flux:button>

                    <flux:description class="text-center">
                        JPG, PNG ឬ WebP (max 2MB)
                    </flux:description>
                </div>
            </flux:card>
        </div>
    </div>
</x-layouts::app>
```

**💡 ពន្យល់ Flux Form Components:**

| Component            | ពន្យល់                 |
| -------------------- | ---------------------- |
| `<flux:field>`       | Form field wrapper     |
| `<flux:label>`       | Label សម្រាប់ input    |
| `<flux:input>`       | Text input field       |
| `<flux:textarea>`    | Multi-line text input  |
| `<flux:select>`      | Dropdown selection     |
| `<flux:switch>`      | Toggle switch (ON/OFF) |
| `<flux:description>` | អត្ថបទពន្យល់បន្ថែម     |
| `<flux:error>`       | បង្ហាញកំហុស validation |

---

### 📝 លំហាត់ទី ៤៖ បន្ថែម Navigation Links

#### ជំហាន ៤.១: កែឯកសារ Sidebar Navigation

យើងត្រូវបន្ថែម Links ទៅកាន់ទំព័រ Blog Management នៅក្នុង Sidebar។

**ឯកសារ:** `resources/views/layouts/app/sidebar.blade.php` (ឬទីតាំងស្រដៀងគ្នា)

សូមរកផ្នែក Navigation និងបន្ថែម:

```html
{{-- Dashboard --}}
<flux:navlist.item
    icon="home"
    href="{{ route('dashboard') }}"
    :current="request()->routeIs('dashboard')"
>
    ទំព័រដើម
</flux:navlist.item>

{{-- Blog Management Section --}}
<flux:navlist.group heading="គ្រប់គ្រងអត្ថបទ" expandable>
    <flux:navlist.item
        icon="document-text"
        href="{{ route('blogs.manage') }}"
        :current="request()->routeIs('blogs.manage')"
    >
        អត្ថបទទាំងអស់
    </flux:navlist.item>

    <flux:navlist.item
        icon="plus-circle"
        href="{{ route('blogs.create') }}"
        :current="request()->routeIs('blogs.create')"
    >
        បង្កើតអត្ថបទថ្មី
    </flux:navlist.item>

    <flux:navlist.item icon="folder" href="#"> ប្រភេទ </flux:navlist.item>

    <flux:navlist.item icon="tag" href="#"> ស្លាក (Tags) </flux:navlist.item>
</flux:navlist.group>

{{-- Settings --}}
<flux:navlist.item icon="cog-6-tooth" href="#"> ការកំណត់ </flux:navlist.item>
```

**💡 ពន្យល់:**

- `<flux:navlist.item>` - Navigation link item
- `icon="document-text"` - Heroicon name
- `:current="..."` - Highlight link បើ route ត្រូវគ្នា
- `<flux:navlist.group>` - ក្រុម navigation items
- `expandable` - អាច collapse/expand បាន

---

### 📝 លំហាត់ទី ៥៖ ធ្វើតេស្ត

#### ជំហាន ៥.១: បង្កើត User Account (បើមិនទាន់មាន)

```bash
php artisan tinker
```

```php
User::create([
    'name' => 'Admin User',
    'email' => 'admin@example.com',
    'password' => bcrypt('password'),
]);
```

#### ជំហាន ៥.២: Run Development Server

```bash
npm run dev
```

#### ជំហាន ៥.៣: ធ្វើតេស្តក្នុង Browser

1. ទៅកាន់ `http://it-blog.test/blogs/manage`
2. Laravel នឹង redirect ទៅ `/login` ពីព្រោះអ្នកមិនទាន់ចូលប្រើប្រាស់
3. Login ជាមួយ:
    - Email: `admin@example.com`
    - Password: `password`
4. បន្ទាប់ពី login ជោគជ័យ សាកល្បង:
    - ទៅ `/blogs/manage` - គួរឃើញតារាងអត្ថបទ
    - ចុច "បង្កើតអត្ថបទថ្មី" - គួរទៅកាន់ `/blogs/create`
    - ពិនិត្យ Sidebar navigation - គួរឃើញ Blog Management links

---

## ៥. ការយល់ដឹងបន្ថែមអំពី Flux Components

### ៥.១. Button Variants

```html
{{-- Primary (ពណ៌ខៀវ) --}}
<flux:button variant="primary">រក្សាទុក</flux:button>

{{-- Danger (ពណ៌ក្រហម) --}}
<flux:button variant="danger">លុប</flux:button>

{{-- Ghost (ថ្លា) --}}
<flux:button variant="ghost">បោះបង់</flux:button>

{{-- Outline (មានបន្ទាត់ជុំវិញ) --}}
<flux:button variant="outline">កែប្រែ</flux:button>

{{-- Filled (ពេញ) --}}
<flux:button variant="filled">បញ្ជាក់</flux:button>
```

### ៥.២. Button Sizes

```html
<flux:button size="xs">តូចបំផុត</flux:button>
<flux:button size="sm">តូច</flux:button>
<flux:button size="md">មធ្យម</flux:button> {{-- លំនាំដើម --}}
<flux:button size="lg">ធំ</flux:button>
<flux:button size="xl">ធំបំផុត</flux:button>
```

### ៥.៣. Button Icons

```html
{{-- Icon ខាងឆ្វេង --}}
<flux:button icon="plus">បន្ថែម</flux:button>

{{-- Icon ខាងស្តាំ --}}
<flux:button icon-trailing="arrow-right">បន្ទាប់</flux:button>

{{-- តែ Icon អត់ Text --}}
<flux:button icon="pencil" square />
```

### ៥.៤. Badge Colors

```html
<flux:badge color="zinc">លំនាំដើម</flux:badge>
<flux:badge color="red">ចាំបាច់</flux:badge>
<flux:badge color="green">ជោគជ័យ</flux:badge>
<flux:badge color="amber">ព្រមាន</flux:badge>
<flux:badge color="blue">ព័ត៌មាន</flux:badge>
<flux:badge color="indigo">Laravel</flux:badge>
<flux:badge color="purple">Blade</flux:badge>
<flux:badge color="cyan">Tailwind</flux:badge>
```

### ៥.៥. Input Validation States

```html
{{-- Success State --}}
<flux:field>
    <flux:label>អ៊ីមែល</flux:label>
    <flux:input value="user@example.com" />
    <flux:success>អ៊ីមែលត្រឹមត្រូវ</flux:success>
</flux:field>

{{-- Error State --}}
<flux:field>
    <flux:label>លេខទូរស័ព្ទ</flux:label>
    <flux:input value="123" />
    <flux:error>លេខទូរស័ព្ទមិនត្រឹមត្រូវ</flux:error>
</flux:field>
```

### ៥.៦. Card Variants

```html
{{-- Simple Card --}}
<flux:card> ខ្លឹមសារ </flux:card>

{{-- Card with Header --}}
<flux:card>
    <flux:card.header>
        <flux:heading>ចំណងជើង</flux:heading>
    </flux:card.header>
    <flux:card.body> ខ្លឹមសារ </flux:card.body>
</flux:card>

{{-- Card with Footer --}}
<flux:card>
    <flux:card.body>ខ្លឹមសារ</flux:card.body>
    <flux:card.footer>
        <flux:button>រក្សាទុក</flux:button>
    </flux:card.footer>
</flux:card>
```

---

## ៦. រចនាសម្ព័ន្ធនៃ App Layout (ពន្យល់បន្ថែម)

### ៦.១. Layout Files

```
resources/views/layouts/
├── app.blade.php              ← Main layout (Dashboard, Blog Manage)
│   ├── app/
│   │   ├── header.blade.php   ← Top header
│   │   └── sidebar.blade.php  ← Side navigation
└── web.blade.php              ← Public layout (Welcome, Blogs)
```

### ៦.២. ពេលណាប្រើ Layout ណា?

| Layout         | គោលបំណង              | ឧទាហរណ៍ទំព័រ                     |
| -------------- | -------------------- | -------------------------------- |
| `layouts.web`  | ទំព័រសាធារណៈ         | Welcome, Blogs, About            |
| `layouts.app`  | ទំព័រដែលត្រូវចូល     | Dashboard, Blog Manage, Settings |
| `layouts.auth` | ទំព័រ Authentication | Login, Register, Reset Password  |

**ឧទាហរណ៍:**

```html
{{-- Public page --}}
<x-layouts.web title="ទំព័រដើម"> ខ្លឹមសារសាធារណៈ </x-layouts.web>

{{-- Authenticated page --}}
<x-layouts.app> ខ្លឹមសារសម្រាប់អ្នកប្រើប្រាស់ដែលបានចូល </x-layouts.app>
```

---

## ៧. ចំណាំសំខាន់ៗ

### ✅ សេចក្តីណែនាំល្អៗ (Best Practices)

1. **ប្រើ Flux Components ជំនួសឱ្យ HTML ធម្មតា:**

    ```html
    <!-- ល្អ -->
    <flux:button variant="primary">រក្សាទុក</flux:button>

    <!-- មិនល្អ -->
    <button class="px-4 py-2 bg-blue-600 text-white rounded">រក្សាទុក</button>
    ```

2. **ប្រើ Route Names:**

    ```html
    <!-- ល្អ -->
    <flux:button href="{{ route('blogs.create') }}">បង្កើត</flux:button>

    <!-- មិនល្អ -->
    <flux:button href="/blogs/create">បង្កើត</flux:button>
    ```

3. **Organize Routes ជាក្រុម:**

    ```php
    // ល្អ - Route Group
    Route::middleware('auth')->group(function () {
        Route::get('/blogs/manage', ...)->name('blogs.manage');
        Route::get('/blogs/create', ...)->name('blogs.create');
    });

    // មិនល្អ - ដាក់ Middleware ម្តងមួយៗ
    Route::get('/blogs/manage', ...)->middleware('auth');
    Route::get('/blogs/create', ...)->middleware('auth');
    ```

4. **ប្រើ Icons ឱ្យសមស្រប:**
    - `plus` / `plus-circle` - បង្កើតថ្មី
    - `pencil` / `pencil-square` - កែប្រែ
    - `trash` - លុប
    - `eye` - មើល
    - `document-text` - អត្ថបទ
    - `folder` - ប្រភេទ/ថត
    - `tag` - ស្លាក

### ⚠️ កំហុសញឹកញាប់

1. **ភ្លេច Middleware:**

    ```php
    // ខុស - គ្មាន middleware
    Route::get('/blogs/manage', ...);

    // ត្រូវ - មាន middleware
    Route::middleware('auth')->group(function () {
        Route::get('/blogs/manage', ...);
    });
    ```

2. **ប្រើ Layout ខុស:**

    ```html
    <!-- ខុស - ប្រើ public layout សម្រាប់ dashboard -->
    <x-layouts.web> Dashboard content </x-layouts.web>

    <!-- ត្រូវ - ប្រើ app layout -->
    <x-layouts.app> Dashboard content </x-layouts.app>
    ```

3. **ភ្លេច Required Attributes:**

    ```html
    <!-- ខុស - គ្មាន name attribute -->
    <flux:input placeholder="ចំណងជើង" />

    <!-- ត្រូវ - មាន name attribute -->
    <flux:input name="title" placeholder="ចំណងជើង" />
    ```

---

## ៨. សង្ខេប (Summary)

🎯 **អ្វីដែលយើងបានរៀន:**

1. **Flux UI Basics** - Components, Variants, Icons
2. **Authentication** - Middleware, Route Groups, Protected Routes
3. **App Layout** - Sidebar, Header, Navigation
4. **Form Design** - Inputs, Textareas, Selects, Switches
5. **Table Design** - Headers, Rows, Cells, Actions
6. **Route Organization** - Prefixes, Names, Groups

🎓 **រចនាសម្ព័ន្ធគម្រោងបច្ចុប្បន្ន:**

```
routes/
└── web.php                     ← បន្ថែម Blog Management routes

resources/views/
├── pages/
│   └── blogs/
│       ├── manage.blade.php    ← តារាងអត្ថបទ (NEW)
│       └── create.blade.php    ← ទម្រង់បង្កើត (NEW)
└── layouts/
    ├── app.blade.php           ← Dashboard layout
    │   └── app/
    │       └── sidebar.blade.php ← បន្ថែម navigation links
    └── web.blade.php           ← Public layout
```

🚀 **ជំហានបន្ទាប់:**

នៅក្នុងជំពូកទី ៥ យើងនឹង៖

- បង្កើត Database Tables សម្រាប់ Blogs
- រៀន Eloquent Models
- ភ្ជាប់ Form ជាមួយ Database
- រៀន Livewire សម្រាប់ Real-time Interactions

---

💪 **លំហាត់ការងារ (Homework):**

1. បន្ថែមទំព័រ "កែប្រែអត្ថបទ" (`/blogs/{id}/edit`)
2. បន្ថែម Filter សម្រាប់ស្វែងរកអត្ថបទ
3. សាកល្បងប្តូរពណ៌ Badge ផ្សេងៗ
4. បង្កើតទំព័រ "ប្រភេទអត្ថបទ" (`/blogs/categories`)
5. បន្ថែម Modal សម្រាប់បញ្ជាក់លុបអត្ថបទ
