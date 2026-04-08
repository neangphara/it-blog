# ជំពូកទី ២៖ ការយល់ដឹងអំពី Route, View, Blade និង Layouts

ក្នុងជំពូកនេះ យើងនឹងសិក្សាអំពីបេះដូងនៃ Laravel ដែលជាមូលដ្ឋានគ្រឹះបំផុតក្នុងការបង្កើតគេហទំព័រ។ យើងនឹងរៀនពីរបៀបដែល Laravel ទទួលសំណើ (Request) ពីអ្នកប្រើប្រាស់ និងបង្ហាញទំព័រ (Response) ត្រឡប់មកវិញ។

---

## ១. អ្វីទៅជា Route? (ផ្លូវនៃការដំណើរការ)

**Route** គឺដូចជាផែនទីនៃគេហទំព័ររបស់យើង។ វាប្រាប់ Laravel ថា នៅពេលដែលអ្នកប្រើប្រាស់ចូលមើល URL ណាមួយ តើត្រូវធ្វើអ្វី ឬបង្ហាញទំព័រអ្វី។

### ១.១. Route ធ្វើការយ៉ាងដូចម្តេច?

នៅពេលអ្នកប្រើប្រាស់វាយ URL ក្នុង Browser ដូចជា `http://it-blog.test/blogs` នោះ Laravel នឹង៖
1. ពិនិត្យមើលឯកសារ `routes/web.php`
2. ស្វែងរក Route ដែលត្រូវគ្នាជាមួយ `/blogs`
3. ប្រតិបត្តិកូដដែលបានកំណត់ក្នុង Route នោះ
4. បង្ហាញលទ្ធផល (អត្ថបទ ឬ View) ទៅកាន់អ្នកប្រើប្រាស់

### ១.២. ឯកសារ Route ស្ថិតនៅឯណា?

ក្នុង Laravel ឯកសារ Route សម្រាប់គេហទំព័រធម្មតាគឺ `routes/web.php`។ នេះជាកន្លែងដែលយើងកំណត់ URL ទាំងអស់របស់គេហទំព័រ។

### ១.៣. របៀបសរសេរ Route ជាមូលដ្ឋាន

**១. Route បង្ហាញអត្ថបទធម្មតា៖**
```php
Route::get('/hello', function () {
    return 'សួស្តីសិស្សទាំងអស់គ្នា!';
});
```
- `Route::get()` = កំណត់ Route សម្រាប់ HTTP GET Request
- `/hello` = URL Path
- `function() { ... }` = កូដដែលត្រូវប្រតិបត្តិ
- `return '...'` = អ្វីដែលត្រូវបង្ហាញ

**២. Route បង្ហាញទំព័រ (View)៖**
```php
Route::get('/blogs', function () {
    return view('pages.blogs');
});
```
- `view('pages.blogs')` = ទាញយកឯកសារ `resources/views/pages/blogs.blade.php`

**៣. Route ដែលមាន Parameter (តម្លៃប្រែប្រួល)៖**
```php
Route::get('/post/{id}', function ($id) {
    return 'អ្នកកំពុងមើលអត្ថបទលេខ៖ ' . $id;
});
```
- ប្រើ `{}` ដើម្បីកំណត់ Parameter
- URL `/post/5` នឹងបង្ហាញ "អ្នកកំពុងមើលអត្ថបទលេខ៖ 5"

---

## ២. អ្វីទៅជា View?

**View** គឺជាឯកសារដែលមាន HTML ដែលយើងចង់បង្ហាញទៅកាន់អ្នកប្រើប្រាស់។ នៅក្នុង Laravel៖
- ឯកសារ View ទាំងអស់រក្សាទុកនៅក្នុង `resources/views/`
- ឈ្មោះឯកសារត្រូវមានកន្ទុយ `.blade.php` (ឧ. `welcome.blade.php`)
- យើងអាចបង្កើតថត (Folder) ក្នុង `views/` ដើម្បីរៀបចំឯកសារឱ្យមានសណ្ដាប់ធ្នាប់

### ២.១. ឧទាហរណ៍រចនាសម្ព័ន្ធ Views

```
resources/views/
├── welcome.blade.php           (ទំព័រដើម)
├── pages/
│   ├── blogs.blade.php         (ទំព័រអត្ថបទ)
│   └── about.blade.php         (ទំព័រអំពីយើង)
├── partials/
│   ├── header.blade.php        (ផ្នែកក្បាល)
│   └── footer.blade.php        (ផ្នែកជើង)
└── components/
    └── layouts/
        └── web.blade.php       (Layout មេ)
```

### ២.២. របៀបហៅ View

```php
// ហៅឯកសារ resources/views/welcome.blade.php
return view('welcome');

// ហៅឯកសារ resources/views/pages/blogs.blade.php
return view('pages.blogs');

// ហៅ View ជាមួយទិន្នន័យ
return view('welcome', ['name' => 'សុខា']);
```

---

## ៣. អ្វីទៅជា Blade Engine?

**Blade** គឺជា Template Engine របស់ Laravel ដែលធ្វើឱ្យយើងអាចសរសេរកូដ PHP ក្នុង HTML បានយ៉ាងងាយស្រួល និងស្អាត។

### ៣.១. ហេតុអ្វីត្រូវប្រើ Blade?

❌ **ដោយមិនប្រើ Blade (PHP ធម្មតា):**
```php
<h1><?php echo $title; ?></h1>
<?php if ($user): ?>
    <p>Welcome, <?php echo $user->name; ?></p>
<?php endif; ?>
```

✅ **ប្រើ Blade:**
```php
<h1>{{ $title }}</h1>
@if($user)
    <p>Welcome, {{ $user->name }}</p>
@endif
```

→ កូដខ្លី ងាយអាន និងសុវត្ថិភាពជាងមុន!

### ៣.២. និមិត្តសញ្ញាសំខាន់ៗក្នុង Blade

#### ក. បង្ហាញតម្លៃអថេរ (Output)
```php
{{ $name }}                    // បង្ហាញតម្លៃ និងការពារ XSS
{{ $price * 1.1 }}             // អាចគណនាបាន
{{ $user->name ?? 'Guest' }}   // បង្ហាញតម្លៃ Default ប្រសិនបើ null
```

#### ខ. លក្ខខណ្ឌ (Conditionals)
```php
@if($score >= 90)
    <p>ពិន្ទុ A</p>
@elseif($score >= 80)
    <p>ពិន្ទុ B</p>
@else
    <p>ពិន្ទុ C</p>
@endif
```

#### គ. រង្វិលជុំ (Loops)
```php
@foreach($posts as $post)
    <h2>{{ $post->title }}</h2>
@endforeach

@for($i = 0; $i < 5; $i++)
    <p>លេខ {{ $i }}</p>
@endfor
```

#### ឃ. បញ្ចូលឯកសារផ្សេង (Include)
```php
@include('partials.header')    // បញ្ចូល header.blade.php
```

#### ង. Components
```php
<x-layouts.web title="ទំព័រដើម">
    <p>ខ្លឹមសារទំព័រ</p>
</x-layouts.web>
```

---

## ៤. អ្វីទៅជា Layouts និង Partials?

នៅពេលបង្កើតគេហទំព័រពិតៗ យើងមានទំព័រច្រើនដែលចែករំលែក Header និង Footer ដូចគ្នា។ ជំនួសឱ្យការ Copy-Paste កូដដូចគ្នានៅគ្រប់ទំព័រ យើងប្រើ **Layouts** និង **Partials**។

### ៤.១. Partials (ផ្នែករង)

Partials គឺជាឯកសារតូចៗដែលមានផ្នែកមួយចំនួននៃទំព័រ ដូចជា៖
- `header.blade.php` - ផ្នែក Header
- `footer.blade.php` - ផ្នែក Footer
- `navigation.blade.php` - Menu ណែនាំ

### ៤.២. Layouts (ទម្រង់ទំព័រ)

Layout គឺជា Template មេដែលកំណត់រចនាសម្ព័ន្ធទូទៅនៃទំព័រ។ ទំព័រផ្សេងៗនឹងប្រើ Layout នេះ ហើយដាក់តែខ្លឹមសារផ្ទាល់ខ្លួនរបស់វាប្៉ុណ្ណោះ។

**អត្ថប្រយោជន៍៖**
- មិនចាំបាច់សរសេរកូដដដែលៗម្តងហើយម្តងទៀត
- ងាយស្រួលកែប្រែ (ប្តូរ Header នៅកន្លែងតែមួយ គ្រប់ទំព័រប្រែទាំងអស់)
- រក្សាភាពស្រប់ស្រួល និងងាយគ្រប់គ្រង

---

## ៥. ការប្រើប្រាស់ CSS ក្នុង Laravel

### ៥.១. ហេតុអ្វីមិនសរសេរ Inline Style?

❌ **Inline Style (មិនល្អ):**
```html
<div style="background: #333; color: white; padding: 20px;">
    <h1 style="font-size: 24px; margin: 0;">ចំណងជើង</h1>
</div>
```

ปញ្ហា៖ កូដវែង រចនា ហើយពិបាកកែប្រែ

✅ **External CSS (ល្អ):**
```html
<div class="header">
    <h1 class="title">ចំណងជើង</h1>
</div>
```

```css
.header { background: #333; color: white; padding: 20px; }
.title { font-size: 24px; margin: 0; }
```

### ៥.២. ឯកសារ CSS ក្នុង Laravel

Laravel រក្សាទុកឯកសារ CSS នៅក្នុង `resources/css/app.css`។

**ឧទាហរណ៍ `resources/css/app.css`:**
```css
/* Reset មូលដ្ឋាន */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Hanuman', Arial, sans-serif;
    background-color: #f5f5f5;
    color: #333;
    line-height: 1.6;
}

/* Header */
header {
    background: #2c3e50;
    color: white;
    padding: 20px 0;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.header-content {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    font-size: 24px;
    font-weight: bold;
    color: white;
    text-decoration: none;
}

nav a {
    color: white;
    margin-left: 25px;
    text-decoration: none;
    transition: color 0.3s;
}

nav a:hover {
    color: #3498db;
}

/* Main Content */
.container {
    max-width: 1200px;
    margin: 40px auto;
    padding: 0 20px;
}

/* Footer */
footer {
    background: #34495e;
    color: #ecf0f1;
    padding: 30px 0;
    text-align: center;
    margin-top: 60px;
}

footer p {
    margin: 0;
    font-size: 14px;
}

/* Cards */
.card {
    background: white;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}

.card h2 {
    color: #2c3e50;
    margin-bottom: 15px;
}

.card p {
    color: #7f8c8d;
    margin-bottom: 15px;
}

.btn {
    display: inline-block;
    background: #3498db;
    color: white;
    padding: 10px 25px;
    text-decoration: none;
    border-radius: 5px;
    transition: background 0.3s;
}

.btn:hover {
    background: #2980b9;
}
```

### ៥.៣. របៀបប្រើ CSS File

ក្នុង Layout ត្រូវដាក់៖
```html
<head>
    <meta charset="UTF-8">
    <title>IT Blog</title>
    @vite(['resources/css/app.css'])
</head>
```

`@vite()` ជា Helper របស់ Laravel ដែលទាញយកឯកសារ CSS/JS ដែលបាន compile រួចហើយ។

---

## ៦. លំហាត់អនុវត្ត៖ បង្កើតគេហទំព័រ IT Blog

ឥឡូវនេះយើងនឹងអនុវត្តជាក់ស្តែងដោយបង្កើត IT Blog រួមទាំង Layout, Partials, និងទំព័រផ្សេងៗ។

---

### 📝 លំហាត់ទី ១៖ បង្កើត Partials (Header និង Footer)

#### ជំហាន ១.១: បង្កើត Folder Partials

```bash
mkdir -p resources/views/partials
```

#### ជំហាន ១.២: បង្កើត Header

បង្កើតឯកសារ `resources/views/partials/header.blade.php`:

```html
<header>
    <div class="header-content">
        <a href="/" class="logo">IT BLOG</a>
        <nav>
            <a href="/">ទំព័រដើម</a>
            <a href="/blogs">អត្ថបទ</a>
            <a href="/about">អំពីយើង</a>
        </nav>
    </div>
</header>
```

#### ជំហាន ១.៣: បង្កើត Footer

បង្កើតឯកសារ `resources/views/partials/footer.blade.php`:

```html
<footer>
    <p>&copy; {{ date('Y') }} IT BLOG - ចំណេះដឹងបច្ចេកវិទ្យាព័ត៌មានវិទ្យា</p>
    <p>រៀបចំដោយ Laravel 13 & Blade Template</p>
</footer>
```

**💡 ពន្យល់:**
- `{{ date('Y') }}` នឹងបង្ហាញឆ្នាំបច្ចុប្បន្ន (ឧ. 2025)
- Blade នឹង compile វាទៅជា `<?php echo date('Y'); ?>`

---

### 📝 លំហាត់ទី ២៖ បង្កើត Layout Component

#### ជំហាន ២.១: បង្កើត Folder

```bash
mkdir -p resources/views/components/layouts
```

#### ជំហាន ២.២: បង្កើត Layout File

បង្កើតឯកសារ `resources/views/components/layouts/web.blade.php`:

```html
<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'IT Blog - ចំណេះដឹងបច្ចេកវិទ្យា' }}</title>
    @vite(['resources/css/app.css'])
</head>
<body>

    {{-- Header --}}
    @include('partials.header')

    {{-- Main Content --}}
    <main class="container">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    @include('partials.footer')

</body>
</html>
```

**💡 ពន្យល់សំខាន់ៗ:**

1. **`{{ $title ?? 'IT Blog' }}`**:
   - ប្រើតម្លៃ `$title` ប្រសិនមាន
   - បើគ្មាន ប្រើតម្លៃ Default `'IT Blog'`

2. **`@include('partials.header')`**:
   - បញ្ចូលខ្លឹមសារពី `resources/views/partials/header.blade.php`

3. **`{{ $slot }}`**:
   - នេះជាកន្លែងដែលខ្លឹមសារពីទំព័រដទៃនឹងត្រូវបញ្ចូល

4. **`{{-- Comment --}}`**:
   - មតិយោបល់ក្នុង Blade (មិនបង្ហាញក្នុង HTML)

---

### 📝 លំហាត់ទី ៣៖ កែប្រែទំព័រដើម (Welcome Page)

#### ជំហាន ៣.១: កែឯកសារ `resources/views/welcome.blade.php`

```html
<x-layouts.web title="ស្វាគមន៍មកកាន់ IT Blog">

    <div style="text-align: center; padding: 60px 20px;">
        <h1 style="font-size: 48px; color: #2c3e50; margin-bottom: 20px;">
            ស្វាគមន៍មកកាន់ IT BLOG
        </h1>
        <p style="font-size: 20px; color: #7f8c8d; margin-bottom: 40px;">
            ប្រភពចំណេះដឹងបច្ចេកវិទ្យាព័ត៌មានវិទ្យាជាភាសាខ្មែរ
        </p>
        <a href="/blogs" class="btn">
            មើលអត្ថបទទាំងអស់ →
        </a>
    </div>

    <div style="margin-top: 60px;">
        <h2 style="text-align: center; margin-bottom: 40px; color: #2c3e50;">
            អ្វីដែលអ្នកនឹងរៀន
        </h2>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
            <div class="card">
                <h3 style="color: #3498db;">Laravel Framework</h3>
                <p>រៀនពីរបៀបបង្កើតគេហទំព័រដោយប្រើ Laravel ដ៏មានឥទ្ធិពលបំផុត</p>
            </div>

            <div class="card">
                <h3 style="color: #3498db;">Blade Templates</h3>
                <p>ស្វែងយល់អំពី Template Engine ដ៏ឆ្លាតវៃរបស់ Laravel</p>
            </div>

            <div class="card">
                <h3 style="color: #3498db;">Database & ORM</h3>
                <p>គ្រប់គ្រងមូលដ្ឋានទិន្នន័យដោយប្រើ Eloquent ORM</p>
            </div>
        </div>
    </div>

</x-layouts.web>
```

**💡 ពន្យល់:**
- `<x-layouts.web>` ហៅ Layout Component
- `title="..."` ផ្ញើតម្លៃ Title ទៅ Layout
- អ្វីដែលនៅក្នុង `<x-layouts.web>...</x-layouts.web>` នឹងចូលទៅក្នុង `{{ $slot }}`

---

### 📝 លំហាត់ទី ៤៖ បង្កើតទំព័រ Blogs

#### ជំហាន ៤.១: បង្កើត Folder Pages

```bash
mkdir -p resources/views/pages
```

#### ជំហាន ៤.២: បង្កើតឯកសារ `resources/views/pages/blogs.blade.php`

```html
<x-layouts.web title="អត្ថបទទាំងអស់">

    <h1 style="font-size: 36px; color: #2c3e50; margin-bottom: 10px;">
        អត្ថបទថ្មីៗ
    </h1>
    <p style="color: #7f8c8d; margin-bottom: 40px;">
        ស្វែងយល់ចំណេះដឹងថ្មីៗអំពីបច្ចេកវិទ្យាព័ត៌មាន
    </p>

    {{-- អត្ថបទទី ១ --}}
    <article class="card">
        <h2>មូលដ្ឋានគ្រឹះនៃ Laravel 13</h2>
        <p style="color: #95a5a6; font-size: 14px; margin-bottom: 15px;">
            បានបង្ហោះនៅថ្ងៃទី {{ date('d M Y') }}
        </p>
        <p>
            រៀនពីរបៀបប្រើប្រាស់ Route និង View ដំបូងរបស់អ្នក។
            យល់ដឹងពី Blade Template Engine និងរបៀបបង្កើត Layout ដ៏មានប្រសិទ្ធភាព។
        </p>
        <a href="#" class="btn">អានបន្ត →</a>
    </article>

    {{-- អត្ថបទទី ២ --}}
    <article class="card">
        <h2>ការយល់ដឹងអំពី Blade Components</h2>
        <p style="color: #95a5a6; font-size: 14px; margin-bottom: 15px;">
            បានបង្ហោះនៅថ្ងៃទី {{ date('d M Y', strtotime('-1 day')) }}
        </p>
        <p>
            Blade Components ជួយឱ្យយើងបង្កើត UI ដែលអាចប្រើឡើងវិញបាន
            និងងាយស្រួលគ្រប់គ្រង។ មករៀនពីរបៀបប្រើវាឱ្យបានត្រឹមត្រូវ។
        </p>
        <a href="#" class="btn">អានបន្ត →</a>
    </article>

    {{-- អត្ថបទទី ៣ --}}
    <article class="card">
        <h2>ការតុបតែង UI ជាមួយ Tailwind CSS</h2>
        <p style="color: #95a5a6; font-size: 14px; margin-bottom: 15px;">
            បានបង្ហោះនៅថ្ងៃទី {{ date('d M Y', strtotime('-3 days')) }}
        </p>
        <p>
            Tailwind CSS ជា Utility-First CSS Framework ដែលជួយឱ្យយើងសរសេរ
            CSS បានលឿន និងមានភាពទាន់សម័យ។ រៀនពីរបៀបប្រើវាជាមួយ Laravel។
        </p>
        <a href="#" class="btn">អានបន្ត →</a>
    </article>

</x-layouts.web>
```

---

### 📝 លំហាត់ទី ៥៖ បង្កើត Route សម្រាប់ Blogs

#### ជំហាន ៥.១: កែឯកសារ `routes/web.php`

```php
<?php

use Illuminate\Support\Facades\Route;

// ទំព័រដើម
Route::get('/', function () {
    return view('welcome');
});

// ទំព័រអត្ថបទ
Route::get('/blogs', function () {
    return view('pages.blogs');
});
```

**💡 ពន្យល់:**
- `Route::get('/', ...)` = ទំព័រដើម (Home page)
- `Route::get('/blogs', ...)` = ទំព័រអត្ថបទ (Blogs page)
- `return view('pages.blogs')` = ទាញយក `resources/views/pages/blogs.blade.php`

---

### 📝 លំហាត់ទី ៦៖ ធ្វើតេស្តគេហទំព័រ

#### ជំហាន ៦.១: ត្រូវប្រាកដថា Vite កំពុងដំណើរការ

```bash
npm run dev
```

#### ជំហាន ៦.២: បើកគេហទំព័រក្នុង Browser

1. ទៅកាន់ `http://it-blog.test` → គួរឃើញទំព័រដើម
2. ចុច "មើលអត្ថបទទាំងអស់" ឬទៅ `http://it-blog.test/blogs` → គួរឃើញទំព័រអត្ថបទ
3. សម្គាល់មើល Header និង Footer បង្ហាញដូចគ្នាទាំងពីរទំព័រ

---

## ៧. ការពន្យល់លម្អិតអំពី Component Syntax

### ៧.១. របៀបហៅ Component

```html
{{-- របៀបទី ១: ហៅ Component ធម្មតា --}}
<x-layouts.web>
    ខ្លឹមសារ
</x-layouts.web>

{{-- របៀបទី ២: ហៅ Component ជាមួយ Attributes --}}
<x-layouts.web title="ចំណងជើង" description="ពណ៌នា">
    ខ្លឹមសារ
</x-layouts.web>

{{-- របៀបទី ៣: Self-closing (គ្មានខ្លឹមសារ) --}}
<x-button label="ចុចនេះ" />
```

### ៧.២. ផ្លូវឯកសារ (File Path Mapping)

| Component Tag | File Path |
|--------------|-----------|
| `<x-button>` | `resources/views/components/button.blade.php` |
| `<x-layouts.web>` | `resources/views/components/layouts/web.blade.php` |
| `<x-cards.post>` | `resources/views/components/cards/post.blade.php` |

**ច្បាប់៖**
- ដោត (`.`) តំណាង Folder
- Dash (`-`) នៅក្នុង tag ត្រូវទៅជា dash នៅក្នុងឈ្មោះឯកសារ
- Laravel បម្លែង `<x-my-component>` → `my-component.blade.php`

---

## ៨. ចំណាំសំខាន់ៗ

### ✅ សេចក្តីណែនាំល្អៗ (Best Practices)

1. **រក្សាកូដឱ្យស្អាត:**
   - ដាក់ Inline style តែក្នុងការសិក្សាប៉ុណ្ណោះ
   - ប្រើ CSS Classes ពីឯកសារ `app.css`

2. **ដាក់ឈ្មោះឱ្យច្បាស់លាស់:**
   - ឯកសារ៖ `header.blade.php`, `footer.blade.php` (អក្សរតូច)
   - Folder: `partials/`, `layouts/`, `pages/`

3. **រៀបចំឯកសារឱ្យមានសណ្ដាប់ធ្នាប់:**
   ```
   views/
   ├── components/layouts/    (Layouts)
   ├── partials/              (Header, Footer, etc.)
   ├── pages/                 (ទំព័រផ្សេងៗ)
   └── welcome.blade.php      (ទំព័រដើម)
   ```

4. **កុំ Repeat កូដ:**
   - ប្រើ `@include()` សម្រាប់ផ្នែកតូចៗ
   - ប្រើ Layout Components សម្រាប់រចនាសម្ព័ន្ធទូទៅ

### ⚠️ កំហុសញឹកញាប់

1. **ភ្លេច Vite Directive:**
   ```html
   <!-- ខុស: គ្មាន CSS -->
   <head><title>Title</title></head>

   <!-- ត្រូវ: មាន Vite -->
   <head>
       <title>Title</title>
       @vite(['resources/css/app.css'])
   </head>
   ```

2. **ផ្លូវឯកសារខុស:**
   ```php
   // ខុស
   view('blogs')  // Laravel រក resources/views/blogs.blade.php

   // ត្រូវ
   view('pages.blogs')  // Laravel រក resources/views/pages/blogs.blade.php
   ```

3. **ភ្លេច `{{ $slot }}`:**
   ```html
   <!-- Layout គ្មាន $slot = ខ្លឹមសារមិនបង្ហាញ -->
   <main class="container">
       <!-- គ្មានអ្វីនៅទីនេះ ខុស! -->
   </main>

   <!-- ត្រូវ -->
   <main class="container">
       {{ $slot }}
   </main>
   ```

---

## ៩. សង្ខេប (Summary)

🎯 **អ្វីដែលយើងបានរៀន:**

1. **Routes** - កំណត់ផ្លូវ URL និងចង្អុលទៅ View
2. **Views** - ឯកសារ `.blade.php` ដែលមាន HTML
3. **Blade** - Template Engine ដែលងាយស្រួល និងមានអានុភាព
4. **Layouts** - Template មេដែលប្រើរួមគ្នា
5. **Partials** - ផ្នែកតូចៗដែលអាចប្រើឡើងវិញ (Header, Footer)
6. **Components** - របៀបបង្កើតនិងប្រើ `<x-component>`
7. **External CSS** - ប្រើ `app.css` ជាមួយ `@vite()`

🎓 **រចនាសម្ព័ន្ធគម្រោងដែលយើងបានបង្កើត:**
```
resources/views/
├── welcome.blade.php              ← ទំព័រដើម
├── pages/
│   └── blogs.blade.php            ← ទំព័រអត្ថបទ
├── partials/
│   ├── header.blade.php           ← Header
│   └── footer.blade.php           ← Footer
└── components/
    └── layouts/
        └── web.blade.php          ← Layout មេ
```

🚀 **ជំហានបន្ទាប់:**

នៅក្នុងជំពូកទី ៣ យើងនឹង៖
- លុបចោល Inline Styles ទាំងអស់
- ប្រើប្រាស់ **Tailwind CSS** ដើម្បីតុបតែង UI ឱ្យស្អាតប្រណិត
- រៀនពី Utility Classes ដ៏មានឥទ្ធិពល
- បង្កើត Responsive Design ដែលស្អាតនៅគ្រប់ឧបករណ៍

---

💪 **លំហាត់ការងារ (Homework):**

1. បង្កើតទំព័រ "អំពីយើង" (`/about`) ដោយប្រើ Layout ដូចគ្នា
2. បន្ថែម Navigation Link ទៅកាន់ទំព័រ About នៅក្នុង Header
3. បង្កើត Card មួយទៀតនៅក្នុងទំព័រ Blogs
4. សាកល្បងប្តូរពណ៌ និង Style នៅក្នុង `app.css`
