# ជំពូកទី ៣៖ ការប្រើប្រាស់ Tailwind CSS សម្រាប់ការរចនាបែបអាជីព

ក្នុងជំពូកនេះ យើងនឹងសិក្សាឱ្យស៊ីជម្រៅអំពី Tailwind CSS ដែលជា CSS Framework ដ៏ពេញនិយមបំផុតសម្រាប់រចនាគេហទំព័រឱ្យបានលឿន ស្អាត និងទាន់សម័យ។ យើងនឹងរៀនពីគោលគំនិត **Utility-First** និងអនុវត្តដោយការរចនាទំព័រពីជំពូកទី ២ឡើងវិញទាំងស្រុង។

---

## ១. អ្វីទៅជា Tailwind CSS?

**Tailwind CSS** គឺជា Utility-First CSS Framework ដែលផ្ដល់នូវ Classes តូចៗ (Utilities) ដែលមាន គោលបំណងជាក់លាក់មួយៗ។

### ១.១. ភាពខុសគ្នារវាង Tailwind និង Traditional CSS

#### ❌ Traditional CSS (មុន)
```html
<div class="card">
    <h2 class="card-title">ចំណងជើង</h2>
</div>
```

```css
.card {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.card-title {
    font-size: 24px;
    font-weight: bold;
    color: #333;
}
```

**បញ្ហា:**
- ត្រូវសរសេរ CSS នៅកន្លែងផ្សេង
- ពិបាកគ្រប់គ្រង Class Names
- លំបាកក្នុងការប្តូរប្រែ

#### ✅ Tailwind CSS (ឥឡូវ)
```html
<div class="bg-white p-5 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold text-zinc-900">ចំណងជើង</h2>
</div>
```

**អត្ថប្រយោជន៍:**
- កូដទាំងអស់នៅកន្លែងតែមួយ
- មិនចាំបាច់គិតឈ្មោះ Class
- ងាយស្រួលប្តូរប្រែ
- Responsive រហ័ស

### ១.២. ភាពខុសគ្នារវាង Tailwind និង Bootstrap

| លក្ខណៈ | Bootstrap | Tailwind CSS |
|---------|-----------|--------------|
| **ទម្រង់** | Component-Based | Utility-First |
| **ឧទាហរណ៍** | `<button class="btn btn-primary">` | `<button class="px-4 py-2 bg-blue-600 text-white rounded">` |
| **ភាពបត់បែន** | កំណត់រចនាជាស្រេច | បត់បែនខ្ពស់ |
| **រូបរាងលំនាំដើម** | មានរូបរាងច្បាស់លាស់ | គ្មានរូបរាងលំនាំដើម |
| **ទំហំ File** | ធំ | តូច (បើប្រើ Purge) |

---

## ២. គោលគំនិតមូលដ្ឋាននៃ Tailwind CSS

### ២.១. Spacing (ចន្លោះ)

Tailwind ប្រើលេខ `0, 1, 2, 3, 4, 5, 6, 8, 10, 12, 16, 20, 24, 32...` តំណាងឱ្យ spacing។

| Class | CSS Equivalent | ពន្យល់ |
|-------|----------------|--------|
| `p-4` | `padding: 1rem` (16px) | Padding គ្រប់ទិស |
| `px-4` | `padding-left: 1rem; padding-right: 1rem` | Padding ឆ្វេង-ស្តាំ |
| `py-4` | `padding-top: 1rem; padding-bottom: 1rem` | Padding លើ-ក្រោម |
| `pt-4` | `padding-top: 1rem` | Padding ខាងលើតែមួយ |
| `m-4` | `margin: 1rem` | Margin គ្រប់ទិស |
| `mt-8` | `margin-top: 2rem` (32px) | Margin ខាងលើ |
| `gap-4` | `gap: 1rem` | គម្លាតក្នុង Grid/Flex |

**ឧទាហរណ៍:**
```html
<div class="p-6">           <!-- padding 24px គ្រប់ខាង -->
<div class="px-4 py-2">     <!-- padding left-right 16px, top-bottom 8px -->
<div class="mt-8 mb-4">     <!-- margin top 32px, bottom 16px -->
```

### ២.២. Colors (ពណ៌)

Tailwind មានពណ៌រាប់ពាន់ ដោយប្រើឈ្មោះពណ៌ + កម្រិតពន្លឺ (50-950)។

#### Zinc Color Scale (ពណ៌ប្រផេះ)
```html
<p class="text-zinc-50">   <!-- ស្រាលបំផុត (ស) -->
<p class="text-zinc-100">
<p class="text-zinc-200">
<p class="text-zinc-300">
<p class="text-zinc-400">
<p class="text-zinc-500">  <!-- មធ្យម -->
<p class="text-zinc-600">
<p class="text-zinc-700">
<p class="text-zinc-800">
<p class="text-zinc-900">  <!-- ខ្មៅបំផុត (ខ) -->
<p class="text-zinc-950">
```

#### Color Prefixes
| Prefix | ពន្យល់ |
|--------|--------|
| `text-` | ពណ៌អត្ថបទ |
| `bg-` | ពណ៌ផ្ទៃខាងក្រោយ |
| `border-` | ពណ៌ Border |
| `ring-` | ពណ៌ Outline |

**ឧទាហរណ៍:**
```html
<div class="bg-indigo-600 text-white border-indigo-700">
    ផ្ទៃខាងក្រោយពណ៌ខៀវ អត្ថបទសរៀង border ខៀវចាស់
</div>
```

### ២.៣. Typography (អក្សរ)

| Class | CSS | ពន្យល់ |
|-------|-----|--------|
| `text-xs` | `font-size: 0.75rem` (12px) | តូចបំផុត |
| `text-sm` | `font-size: 0.875rem` (14px) | តូច |
| `text-base` | `font-size: 1rem` (16px) | ធម្មតា |
| `text-lg` | `font-size: 1.125rem` (18px) | ធំ |
| `text-xl` | `font-size: 1.25rem` (20px) | ធំជាង |
| `text-2xl` | `font-size: 1.5rem` (24px) | ធំខ្លាំង |
| `text-3xl` | `font-size: 1.875rem` (30px) | |
| `text-6xl` | `font-size: 3.75rem` (60px) | ធំបំផុត |
| `font-bold` | `font-weight: 700` | អក្សរធាត់ |
| `font-black` | `font-weight: 900` | អក្សរធាត់បំផុត |
| `italic` | `font-style: italic` | អក្សរទ្រេត |
| `tracking-tight` | `letter-spacing: -0.025em` | បង្រួមគម្លាតអក្សរ |
| `leading-relaxed` | `line-height: 1.625` | គម្លាតបន្ទាត់ធំ |

### ២.៤. Flexbox

| Class | CSS | ពន្យល់ |
|-------|-----|--------|
| `flex` | `display: flex` | បើក Flexbox |
| `justify-between` | `justify-content: space-between` | ចន្លោះរវាង items |
| `justify-center` | `justify-content: center` | កណ្តាលផ្តេក |
| `items-center` | `align-items: center` | កណ្តាលបញ្ឈរ |
| `flex-col` | `flex-direction: column` | ផ្តេកបញ្ឈរ |
| `space-x-4` | | គម្លាតផ្តេក 16px រវាង items |
| `space-y-4` | | គម្លាតបញ្ឈរ 16px រវាង items |

**ឧទាហរណ៍:**
```html
<!-- Header ដែលមាន logo ខាងឆ្វេង, menu កណ្តាល, button ខាងស្តាំ -->
<header class="flex justify-between items-center">
    <div>Logo</div>
    <nav class="flex space-x-8">
        <a href="#">Link 1</a>
        <a href="#">Link 2</a>
    </nav>
    <button>Login</button>
</header>
```

### ២.៥. Grid System

| Class | CSS | ពន្យល់ |
|-------|-----|--------|
| `grid` | `display: grid` | បើក Grid |
| `grid-cols-1` | `grid-template-columns: repeat(1, 1fr)` | 1 ជួរឈរ |
| `grid-cols-2` | `grid-template-columns: repeat(2, 1fr)` | 2 ជួរឈរ |
| `grid-cols-3` | `grid-template-columns: repeat(3, 1fr)` | 3 ជួរឈរ |
| `gap-4` | `gap: 1rem` | គម្លាត 16px |

**ឧទាហរណ៍:**
```html
<!-- បង្ហាញ Cards 3 ជួរ -->
<div class="grid grid-cols-3 gap-8">
    <div>Card 1</div>
    <div>Card 2</div>
    <div>Card 3</div>
</div>
```

### ២.៦. Responsive Design

Tailwind ប្រើ Breakpoints: `sm:`, `md:`, `lg:`, `xl:`, `2xl:`

| Breakpoint | ទំហំអេក្រង់ | ឧទាហរណ៍ឧបករណ៍ |
|-----------|------------|----------------|
| *លំនាំដើម* | < 640px | Mobile |
| `sm:` | ≥ 640px | Mobile ធំ |
| `md:` | ≥ 768px | Tablet |
| `lg:` | ≥ 1024px | Desktop តូច |
| `xl:` | ≥ 1280px | Desktop ធំ |
| `2xl:` | ≥ 1536px | Desktop ធំខ្លាំង |

**ឧទាហរណ៍:**
```html
<!-- លើ Mobile: 1 ជួរ, លើ Tablet: 2 ជួរ, លើ Desktop: 3 ជួរ -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    <div>Card 1</div>
    <div>Card 2</div>
    <div>Card 3</div>
</div>

<!-- លើ Mobile: បង្ហាញ, លើ Desktop: លាក់ -->
<div class="block md:hidden">Mobile Menu</div>

<!-- លើ Mobile: លាក់, លើ Desktop: បង្ហាញ -->
<nav class="hidden md:flex">Desktop Nav</nav>
```

### ២.៧. Borders & Rounded

| Class | CSS | ពន្យល់ |
|-------|-----|--------|
| `border` | `border-width: 1px` | Border 1px |
| `border-2` | `border-width: 2px` | Border 2px |
| `border-t` | `border-top-width: 1px` | Border ខាងលើតែមួយ |
| `border-zinc-200` | `border-color: ...` | ពណ៌ Border |
| `rounded` | `border-radius: 0.25rem` (4px) | មុំមូល តូច |
| `rounded-lg` | `border-radius: 0.5rem` (8px) | មុំមូល មធ្យម |
| `rounded-xl` | `border-radius: 0.75rem` (12px) | មុំមូល ធំ |
| `rounded-full` | `border-radius: 9999px` | មូលពេញលេញ |

### ២.៨. Shadows & Effects

| Class | ពន្យល់ |
|-------|--------|
| `shadow-sm` | ស្រមោលតូច |
| `shadow` | ស្រមោលធម្មតា |
| `shadow-md` | ស្រមោលមធ្យម |
| `shadow-lg` | ស្រមោលធំ |
| `shadow-xl` | ស្រមោលធំខ្លាំង |
| `hover:shadow-lg` | ស្រមោលធំនៅពេល Hover |

### ២.៩. Hover & Transitions

| Class | ពន្យល់ |
|-------|--------|
| `hover:bg-indigo-700` | ប្តូរពណ៌នៅពេល Hover |
| `transition-all` | Animate គ្រប់ការផ្លាស់ប្តូរ |
| `transition-colors` | Animate តែពណ៌ |
| `duration-300` | រយៈពេល Animation 300ms |

**ឧទាហរណ៍:**
```html
<button class="bg-indigo-600 hover:bg-indigo-700 transition-colors duration-300">
    ពណ៌ប្តូរយឺតៗនៅពេល Hover
</button>
```

---

## ៣. លំហាត់អនុវត្ត៖ រចនាទំព័រឡើងវិញជាមួយ Tailwind CSS

ឥឡូវនេះយើងនឹងយកគេហទំព័រពីជំពូកទី ២ មករចនាឡើងវិញទាំងស្រុងដោយប្រើ Tailwind CSS។

---

### 📝 លំហាត់ទី ១៖ សម្អាត app.css (លុបចោល Old CSS)

#### ជំហាន ១.១: កែឯកសារ `resources/css/app.css`

យើងនឹងលុប CSS ចាស់ទាំងអស់ ហើយដាក់តែ Tailwind Directives និង Custom Components តូចៗ។

```css
/* Tailwind Directives */
@import 'tailwindcss';

/* Custom Base Styles */
body {
    font-family: 'Hanuman', system-ui, -apple-system, sans-serif;
}

/* Custom Component: Blog Card Hover Animation */
@layer components {
    .blog-card-image {
        @apply transition-transform duration-700 ease-out;
    }

    .blog-card:hover .blog-card-image {
        @apply scale-105;
    }
}

/* Custom Utilities */
@layer utilities {
    .text-balance {
        text-wrap: balance;
    }
}
```

**💡 ពន្យល់:**
- `@import 'tailwindcss'` - ទាញយក Tailwind CSS
- `@layer components` - កំណត់ Components ផ្ទាល់ខ្លួន
- `@layer utilities` - កំណត់ Utility Classes ថ្មី
- យើងលុប CSS ទាំងអស់ចេញពីជំពូកទី ២

---

### 📝 លំហាត់ទី ២៖ រចនា Layout មេ ឡើងវិញ

#### ជំហាន ២.១: កែឯកសារ `resources/views/components/layouts/web.blade.php`

```html
<!DOCTYPE html>
<html lang="km" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'IT Blog - ចំណេះដឹងបច្ចេកវិទ្យា' }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="antialiased bg-white text-zinc-900">

    {{-- Header --}}
    @include('partials.header')

    {{-- Main Content --}}
    <main>
        {{ $slot }}
    </main>

    {{-- Footer --}}
    @include('partials.footer')

</body>
</html>
```

**💡 ពន្យល់ Classes:**
- `scroll-smooth` (html) - Scroll រលូន
- `antialiased` (body) - អក្សរស្រួល
- `bg-white` - ផ្ទៃខាងក្រោយសរៀង
- `text-zinc-900` - អត្ថបទពណ៌ខ្មៅ

---

### 📝 លំហាត់ទី ៣៖ រចនា Header ឡើងវិញ

#### ជំហាន ៣.១: កែឯកសារ `resources/views/partials/header.blade.php`

```html
<header class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-zinc-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            {{-- Logo --}}
            <div class="flex items-center">
                <a
                    href="/"
                    class="text-xl font-bold tracking-tight text-zinc-900 no-underline hover:opacity-80 transition-opacity"
                >
                    IT<span class="text-indigo-600">BLOG</span>
                </a>
            </div>

            {{-- Navigation --}}
            <nav class="hidden md:flex items-center space-x-8">
                <a
                    href="/"
                    class="text-sm font-medium text-zinc-600 no-underline pb-1 border-b-2 border-transparent hover:text-zinc-900 hover:border-zinc-900 transition-all"
                >
                    ទំព័រដើម
                </a>
                <a
                    href="/blogs"
                    class="text-sm font-medium text-zinc-900 no-underline pb-1 border-b-2 border-zinc-900 transition-all"
                >
                    អត្ថបទ
                </a>
                <a
                    href="#"
                    class="text-sm font-medium text-zinc-600 no-underline pb-1 border-b-2 border-transparent hover:text-zinc-900 hover:border-zinc-900 transition-all"
                >
                    អំពីយើង
                </a>
            </nav>

            {{-- Login Button (Mobile + Desktop) --}}
            <div class="flex items-center">
                <a
                    href="/login"
                    class="inline-flex items-center px-6 py-2 text-sm font-bold rounded-full text-white bg-zinc-900 hover:bg-zinc-800 transition-all no-underline shadow-sm hover:shadow-md"
                >
                    ចូលប្រើប្រាស់
                </a>
            </div>

        </div>
    </div>
</header>
```

**💡 ពន្យល់ Classes សំខាន់ៗ:**

| Class | ពន្យល់ |
|-------|--------|
| `sticky top-0` | Header ជាប់ខាងលើគេហទំព័រ |
| `z-50` | ស្រទាប់ខ្ពស់ដើម្បីបង្ហាញពីលើគេ |
| `bg-white/80` | ផ្ទៃខាងក្រោយសរៀងថ្លា 80% |
| `backdrop-blur-md` | Blur ខាងក្រោយ (Glass Effect) |
| `border-b` | Border ខាងក្រោម |
| `max-w-7xl` | ទទឹងអតិបរមា |
| `mx-auto` | កណ្តាលផ្តេក |
| `px-4 sm:px-6 lg:px-8` | Padding responsive |
| `flex justify-between items-center` | Flexbox ចន្លោះរវាង |
| `h-16` | កម្ពស់ 64px |
| `hidden md:flex` | លាក់លើ Mobile, បង្ហាញលើ Desktop |
| `space-x-8` | គម្លាតផ្តេក 32px |
| `no-underline` | គ្មានបន្ទាត់ក្រោម Link |
| `hover:opacity-80` | Opacity 80% នៅពេល Hover |
| `transition-all` | Animate smooth |

---

### 📝 លំហាត់ទី ៤៖ រចនា Footer ឡើងវិញ

#### ជំហាន ៤.១: កែឯកសារ `resources/views/partials/footer.blade.php`

```html
<footer class="bg-zinc-950 text-zinc-400 pt-16 pb-8 border-t border-zinc-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

        {{-- Logo --}}
        <h2 class="text-xl font-bold text-white mb-4 italic tracking-tight">
            IT BLOG.
        </h2>

        {{-- Description --}}
        <p class="text-zinc-500 text-sm max-w-md mx-auto leading-relaxed">
            ចែករំលែកចំណេះដឹងផ្នែកបច្ចេកវិទ្យា
            និងការអភិវឌ្ឍន៍កម្មវិធីជារៀងរាល់ថ្ងៃ។
        </p>

        {{-- Social Links --}}
        <div class="mt-8 flex justify-center space-x-8">
            <a
                href="#"
                class="text-zinc-500 hover:text-white text-xs font-bold uppercase tracking-widest no-underline transition-colors"
            >
                Facebook
            </a>
            <a
                href="#"
                class="text-zinc-500 hover:text-white text-xs font-bold uppercase tracking-widest no-underline transition-colors"
            >
                Telegram
            </a>
            <a
                href="#"
                class="text-zinc-500 hover:text-white text-xs font-bold uppercase tracking-widest no-underline transition-colors"
            >
                LinkedIn
            </a>
        </div>

        {{-- Copyright --}}
        <div class="mt-16 border-t border-zinc-900 pt-8">
            <p class="text-zinc-600 text-[10px] tracking-[0.2em] uppercase font-bold">
                &copy; {{ date('Y') }} IT BLOG. ALL RIGHTS RESERVED.
            </p>
        </div>

    </div>
</footer>
```

**💡 ពន្យល់ Classes សំខាន់ៗ:**

| Class | ពន្យល់ |
|-------|--------|
| `bg-zinc-950` | ផ្ទៃខាងក្រោយខ្មៅដិតបំផុត |
| `text-zinc-400` | អត្ថបទប្រផេះ |
| `pt-16 pb-8` | Padding top 64px, bottom 32px |
| `max-w-md` | ទទឹងអតិបរមាមធ្យម |
| `leading-relaxed` | គម្លាតបន្ទាត់ធំ |
| `tracking-widest` | គម្លាតអក្សរធំបំផុត |
| `tracking-[0.2em]` | គម្លាតអក្សរ Custom 0.2em |
| `text-[10px]` | ទំហំអក្សរ Custom 10px |
| `hover:text-white` | ពណ៌សរៀងនៅពេល Hover |
| `transition-colors` | Animate តែពណ៌ |

---

### 📝 លំហាត់ទី ៥៖ រចនាទំព័រដើម (Welcome) ឡើងវិញ

#### ជំហាន ៥.១: កែឯកសារ `resources/views/welcome.blade.php`

```html
<x-layouts.web title="ស្វាគមន៍មកកាន់ IT Blog">

    {{-- Hero Section --}}
    <section class="py-32 bg-white text-center overflow-hidden">
        <div class="max-w-5xl mx-auto px-4 relative">

            {{-- Badge --}}
            <span class="inline-block py-1 px-3 rounded-full bg-indigo-50 text-indigo-600 font-bold tracking-widest uppercase text-[10px] mb-8">
                ស្វាគមន៍មកកាន់ IT BLOG ថ្មី
            </span>

            {{-- Main Heading --}}
            <h1 class="text-7xl md:text-8xl font-black tracking-tighter text-zinc-900 mb-8 leading-[0.9]">
                រចនា <span class="text-zinc-400">និង</span>
                <br />
                <span class="text-indigo-600 underline decoration-zinc-100 underline-offset-8">
                    អភិវឌ្ឍន៍
                </span>
            </h1>

            {{-- Description --}}
            <p class="text-xl text-zinc-500 leading-relaxed max-w-2xl mx-auto mb-12">
                ចែករំលែកចំណេះដឹងផ្នែកបច្ចេកវិទ្យា ការណែនាំអំពីការសរសេរកូដ
                និងគន្លឹះល្អៗសម្រាប់អ្នកអភិវឌ្ឍន៍កម្មវិធីកម្ពុជា។
            </p>

            {{-- CTA Button --}}
            <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-6">
                <a
                    href="/blogs"
                    class="px-10 py-5 bg-zinc-900 text-white font-bold rounded-full hover:bg-zinc-800 transition-all no-underline shadow-xl shadow-zinc-200"
                >
                    អានអត្ថបទទាំងអស់
                </a>
            </div>

        </div>
    </section>

    {{-- Features Section --}}
    <section class="py-24 bg-zinc-50 border-y border-zinc-100">
        <div class="max-w-6xl mx-auto px-4">

            <h2 class="text-4xl font-black text-center text-zinc-900 mb-16">
                អ្វីដែលអ្នកនឹងរៀន
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                {{-- Feature 1 --}}
                <div class="bg-white p-8 rounded-2xl border border-zinc-100 hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center mb-6">
                        <span class="text-2xl">🚀</span>
                    </div>
                    <h3 class="text-xl font-bold text-zinc-900 mb-3">
                        Laravel Framework
                    </h3>
                    <p class="text-zinc-600 leading-relaxed">
                        រៀនពីរបៀបបង្កើតគេហទំព័រដោយប្រើ Laravel Framework ដ៏ល្បីល្បាញបំផុត
                    </p>
                </div>

                {{-- Feature 2 --}}
                <div class="bg-white p-8 rounded-2xl border border-zinc-100 hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center mb-6">
                        <span class="text-2xl">🎨</span>
                    </div>
                    <h3 class="text-xl font-bold text-zinc-900 mb-3">
                        Tailwind CSS
                    </h3>
                    <p class="text-zinc-600 leading-relaxed">
                        ស្វែងយល់អំពី Utility-First CSS Framework ដែលកំពុងពេញនិយម
                    </p>
                </div>

                {{-- Feature 3 --}}
                <div class="bg-white p-8 rounded-2xl border border-zinc-100 hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center mb-6">
                        <span class="text-2xl">💾</span>
                    </div>
                    <h3 class="text-xl font-bold text-zinc-900 mb-3">
                        Database & ORM
                    </h3>
                    <p class="text-zinc-600 leading-relaxed">
                        គ្រប់គ្រងមូលដ្ឋានទិន្នន័យដោយប្រើ Eloquent ORM ដ៏មានអានុភាព
                    </p>
                </div>

            </div>
        </div>
    </section>

</x-layouts.web>
```

**💡 ពន្យល់ Classes សំខាន់ៗ:**

| Class | ពន្យល់ |
|-------|--------|
| `py-32` | Padding top-bottom 128px |
| `overflow-hidden` | លាក់អ្វីដែលហួសចេញ |
| `text-7xl md:text-8xl` | Mobile: 72px, Desktop: 96px |
| `tracking-tighter` | បង្រួមគម្លាតអក្សរ |
| `leading-[0.9]` | Line height 0.9 (ជិតគ្នាខ្លាំង) |
| `underline decoration-zinc-100 underline-offset-8` | បន្ទាត់ក្រោមពណ៌ប្រផេះ ចម្ងាយ 8px |
| `shadow-xl shadow-zinc-200` | ស្រមោលធំពណ៌ប្រផេះ |
| `flex-col sm:flex-row` | Mobile: បញ្ឈរ, Desktop: ផ្តេក |
| `space-y-4 sm:space-y-0` | គម្លាតបញ្ឈរលើ Mobile, គ្មានលើ Desktop |
| `hover:shadow-lg transition-shadow` | ស្រមោលធំនៅពេល Hover |

---

### 📝 លំហាត់ទី ៦៖ រចនាទំព័រអត្ថបទ (Blogs) ឡើងវិញ

#### ជំហាន ៦.១: កែឯកសារ `resources/views/pages/blogs.blade.php`

```html
<x-layouts.web title="អត្ថបទទាំងអស់">

    {{-- Hero Section --}}
    <section class="py-24 bg-zinc-50 border-b border-zinc-100 text-center">
        <div class="max-w-3xl mx-auto px-4">
            <h1 class="text-6xl font-black tracking-tight text-zinc-900 mb-6 leading-tight">
                អត្ថបទទាំងអស់
            </h1>
            <p class="text-xl text-zinc-500 leading-relaxed max-w-2xl mx-auto">
                ស្វែងយល់ពីបច្ចេកវិទ្យាថ្មីៗ ការអភិវឌ្ឍន៍កម្មវិធី
                និងគន្លឹះក្នុងការសរសេរកូដពីអ្នកជំនាញ។
            </p>
        </div>
    </section>

    {{-- Blog Feed --}}
    <section class="max-w-5xl mx-auto px-4 py-24">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16">

            {{-- Blog Card 1 --}}
            <article class="blog-card group cursor-pointer">

                {{-- Featured Image --}}
                <div class="aspect-video bg-zinc-100 rounded-3xl mb-8 overflow-hidden border border-zinc-100">
                    <div class="blog-card-image w-full h-full bg-gradient-to-br from-indigo-50 to-zinc-100 flex items-center justify-center">
                        <span class="text-zinc-300 text-5xl font-black italic tracking-tighter opacity-50">
                            BLOG POST
                        </span>
                    </div>
                </div>

                {{-- Meta Info --}}
                <div class="flex items-center space-x-3 text-zinc-400 text-[10px] font-bold uppercase tracking-[0.2em] mb-4">
                    <span class="text-indigo-600">Laravel 13</span>
                    <span class="text-zinc-200">&bull;</span>
                    <span>{{ date('M d, Y') }}</span>
                </div>

                {{-- Title --}}
                <h2 class="text-3xl font-bold text-zinc-900 mb-4 group-hover:text-indigo-600 transition-colors leading-tight">
                    <a href="#" class="no-underline">
                        មូលដ្ឋានគ្រឹះនៃ Laravel 13 សម្រាប់អ្នកចាប់ផ្តើម
                    </a>
                </h2>

                {{-- Excerpt --}}
                <p class="text-zinc-500 text-lg leading-relaxed mb-6 line-clamp-2">
                    ស្វែងយល់ពីរបៀបរៀបចំគម្រោងដំបូងរបស់អ្នកជាមួយ Laravel
                    និងស្ថាបត្យកម្ម MVC ដែលជាបេះដូងនៃ Framework នេះ...
                </p>

                {{-- Read More Link --}}
                <div class="flex items-center space-x-2 group/btn">
                    <a
                        href="#"
                        class="text-sm font-bold border-b-2 border-zinc-900 pb-1 no-underline hover:text-indigo-600 hover:border-indigo-600 transition-all uppercase tracking-widest"
                    >
                        អានបន្ត
                    </a>
                    <span class="group-hover/btn:translate-x-1 transition-transform">
                        &rarr;
                    </span>
                </div>

            </article>

            {{-- Blog Card 2 --}}
            <article class="blog-card group cursor-pointer">

                <div class="aspect-video bg-zinc-100 rounded-3xl mb-8 overflow-hidden border border-zinc-100">
                    <div class="blog-card-image w-full h-full bg-gradient-to-br from-zinc-100 to-indigo-50 flex items-center justify-center">
                        <span class="text-zinc-300 text-5xl font-black italic tracking-tighter opacity-50">
                            DESIGN
                        </span>
                    </div>
                </div>

                <div class="flex items-center space-x-3 text-zinc-400 text-[10px] font-bold uppercase tracking-[0.2em] mb-4">
                    <span class="text-indigo-600">Blade Engine</span>
                    <span class="text-zinc-200">&bull;</span>
                    <span>{{ date('M d, Y', strtotime('-2 days')) }}</span>
                </div>

                <h2 class="text-3xl font-bold text-zinc-900 mb-4 group-hover:text-indigo-600 transition-colors leading-tight">
                    <a href="#" class="no-underline">
                        របៀបប្រើ Blade Layouts ឱ្យមានប្រសិទ្ធភាព
                    </a>
                </h2>

                <p class="text-zinc-500 text-lg leading-relaxed mb-6 line-clamp-2">
                    បច្ចេកទេសបែងចែកកូដឱ្យបានល្អដោយប្រើប្រាស់ Blade Components
                    និង Layout ដែលអាចប្រើឡើងវិញបាន...
                </p>

                <div class="flex items-center space-x-2 group/btn">
                    <a
                        href="#"
                        class="text-sm font-bold border-b-2 border-zinc-900 pb-1 no-underline hover:text-indigo-600 hover:border-indigo-600 transition-all uppercase tracking-widest"
                    >
                        អានបន្ត
                    </a>
                    <span class="group-hover/btn:translate-x-1 transition-transform">
                        &rarr;
                    </span>
                </div>

            </article>

            {{-- Blog Card 3 --}}
            <article class="blog-card group cursor-pointer">

                <div class="aspect-video bg-zinc-100 rounded-3xl mb-8 overflow-hidden border border-zinc-100">
                    <div class="blog-card-image w-full h-full bg-gradient-to-br from-violet-50 to-zinc-100 flex items-center justify-center">
                        <span class="text-zinc-300 text-5xl font-black italic tracking-tighter opacity-50">
                            CODE
                        </span>
                    </div>
                </div>

                <div class="flex items-center space-x-3 text-zinc-400 text-[10px] font-bold uppercase tracking-[0.2em] mb-4">
                    <span class="text-indigo-600">Tailwind CSS</span>
                    <span class="text-zinc-200">&bull;</span>
                    <span>{{ date('M d, Y', strtotime('-5 days')) }}</span>
                </div>

                <h2 class="text-3xl font-bold text-zinc-900 mb-4 group-hover:text-indigo-600 transition-colors leading-tight">
                    <a href="#" class="no-underline">
                        ការតុបតែង UI ជាមួយ Tailwind CSS
                    </a>
                </h2>

                <p class="text-zinc-500 text-lg leading-relaxed mb-6 line-clamp-2">
                    Tailwind CSS ជា Utility-First Framework ដែលជួយឱ្យយើងសរសេរ
                    CSS បានលឿន និងមានភាពទាន់សម័យ។ រៀនពីរបៀបប្រើវាជាមួយ Laravel...
                </p>

                <div class="flex items-center space-x-2 group/btn">
                    <a
                        href="#"
                        class="text-sm font-bold border-b-2 border-zinc-900 pb-1 no-underline hover:text-indigo-600 hover:border-indigo-600 transition-all uppercase tracking-widest"
                    >
                        អានបន្ត
                    </a>
                    <span class="group-hover/btn:translate-x-1 transition-transform">
                        &rarr;
                    </span>
                </div>

            </article>

        </div>
    </section>

</x-layouts.web>
```

**💡 ពន្យល់ Classes សំខាន់ៗ:**

| Class | ពន្យល់ |
|-------|--------|
| `aspect-video` | Ratio 16:9 |
| `rounded-3xl` | មុំមូល 24px |
| `overflow-hidden` | លាក់អ្វីដែលហួសចេញ |
| `bg-gradient-to-br` | Gradient ពីឆ្វេងលើទៅស្តាំក្រោម |
| `from-indigo-50 to-zinc-100` | ពីពណ៌ខៀវស្រាលទៅប្រផេះ |
| `group` | Parent element សម្រាប់ group hover |
| `group-hover:scale-105` | Scale 105% នៅពេល hover parent |
| `group-hover:text-indigo-600` | ប្តូរពណ៌នៅពេល hover parent |
| `line-clamp-2` | បង្ហាញ 2 បន្ទាត់ ហើយដាក់ ... |
| `cursor-pointer` | Mouse pointer នៅពេល hover |
| `group/btn` | Named group សម្រាប់ nested groups |
| `group-hover/btn:translate-x-1` | ផ្លាស់ទីស្តាំ 4px នៅពេល hover named group |

---

### 📝 លំហាត់ទី ៧៖ ធ្វើតេស្តគេហទំព័រ

#### ជំហាន ៧.១: Run Development Server

```bash
npm run dev
```

#### ជំហាន ៧.២: បើកក្នុង Browser

1. ទៅកាន់ `http://it-blog.test`
2. សម្គាល់មើល៖
   - Header ថ្លាៗ (Glass effect)
   - ពណ៌ថ្មី (Zinc + Indigo)
   - Hover animations
   - Responsive design
3. ទៅ `/blogs` សម្គាល់មើល Blog cards ជាមួយ hover effects

---

## ៤. Tailwind CSS Advanced Techniques

### ៤.១. Group Hover (ដែលយើងបានប្រើ)

```html
<!-- Parent ដែលមាន class "group" -->
<div class="group">
    <!-- Child នេះនឹងប្តូរពណ៌នៅពេល hover parent -->
    <h2 class="text-zinc-900 group-hover:text-indigo-600">
        ចំណងជើង
    </h2>
</div>
```

### ៤.២. Arbitrary Values (តម្លៃផ្ទាល់ខ្លួន)

```html
<!-- ពណ៌ Custom -->
<div class="bg-[#1a1a1a]">

<!-- ទំហំ Custom -->
<p class="text-[17px]">

<!-- Spacing Custom -->
<div class="mt-[33px]">

<!-- Letter spacing Custom -->
<h1 class="tracking-[0.2em]">
```

### ៤.៣. Dark Mode (ប្រើក្នុងគម្រោងពិតប្រាកដ)

```html
<!-- លំនាំដើម: ស, Dark mode: ខ្មៅ -->
<div class="bg-white dark:bg-zinc-900 text-zinc-900 dark:text-white">
    ខ្លឹមសារ
</div>
```

Enable Dark Mode ក្នុង `tailwind.config.js`:
```js
export default {
    darkMode: 'class', // ឬ 'media'
    // ...
}
```

### ៤.៤. Custom Animations

បន្ថែមក្នុង `tailwind.config.js`:
```js
export default {
    theme: {
        extend: {
            animation: {
                'fade-in': 'fadeIn 0.5s ease-in',
                'slide-up': 'slideUp 0.7s ease-out',
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                slideUp: {
                    '0%': { transform: 'translateY(20px)', opacity: '0' },
                    '100%': { transform: 'translateY(0)', opacity: '1' },
                },
            },
        },
    },
}
```

ប្រើ:
```html
<div class="animate-fade-in">
<div class="animate-slide-up">
```

---

## ៥. ចំណាំសំខាន់ៗ

### ✅ សេចក្តីណែនាំល្អៗ (Best Practices)

1. **ប្រើ Utility Classes ជំនួសឱ្យ Custom CSS:**
   ```html
   <!-- ល្អ -->
   <div class="p-4 bg-white rounded-lg shadow">

   <!-- មិនល្អ -->
   <div class="my-custom-card">
   ```

2. **ប្រើ Components សម្រាប់កូដដដែលៗ:**
   ```css
   @layer components {
       .btn-primary {
           @apply px-6 py-2 bg-indigo-600 text-white rounded-full hover:bg-indigo-700 transition-colors;
       }
   }
   ```

3. **ប្រើ Responsive Utilities:**
   ```html
   <div class="text-sm md:text-base lg:text-lg">
   ```

4. **ប្រើ Hover States:**
   ```html
   <button class="bg-blue-600 hover:bg-blue-700 transition-colors">
   ```

### ⚠️ កំហុសញឹកញាប់

1. **ភ្លេច Transition:**
   ```html
   <!-- ខុស: គ្មាន animation -->
   <div class="bg-blue-600 hover:bg-blue-700">

   <!-- ត្រូវ: មាន smooth animation -->
   <div class="bg-blue-600 hover:bg-blue-700 transition-colors">
   ```

2. **ប្រើតែពណ៌លំនាំដើម:**
   Tailwind មាន `blue`, `red`, `green` តែវាមើលទៅចាស់។ ប្រើ `indigo`, `zinc`, `violet` ជំនួសវិញ។

3. **មិនប្រើ Group Hover:**
   ```html
   <!-- ខុស: ពិបាកគ្រប់គ្រង -->
   <div>
       <h2 class="hover:text-blue-600">Title</h2>
       <p class="hover:text-blue-600">Description</p>
   </div>

   <!-- ត្រូវ: ងាយស្រួល -->
   <div class="group">
       <h2 class="group-hover:text-blue-600">Title</h2>
       <p class="group-hover:text-blue-600">Description</p>
   </div>
   ```

---

## ៦. សង្ខេប (Summary)

🎯 **អ្វីដែលយើងបានរៀន:**

1. **Tailwind Basics** - Spacing, Colors, Typography, Flexbox, Grid
2. **Responsive Design** - Breakpoints (`sm:`, `md:`, `lg:`)
3. **Hover & Transitions** - `hover:`, `transition-*`, `group-hover:`
4. **Migration** - ប្តូរពី Traditional CSS ទៅ Tailwind
5. **Advanced Techniques** - Group hover, Arbitrary values, Custom animations

🎓 **រចនាសម្ព័ន្ធគម្រោងបច្ចុប្បន្ន:**
```
resources/
├── css/
│   └── app.css                  ← Tailwind directives + Custom components
└── views/
    ├── welcome.blade.php        ← Hero section + Features (Tailwind)
    ├── pages/
    │   └── blogs.blade.php      ← Blog cards grid (Tailwind)
    ├── partials/
    │   ├── header.blade.php     ← Glass header (Tailwind)
    │   └── footer.blade.php     ← Dark footer (Tailwind)
    └── components/
        └── layouts/
            └── web.blade.php    ← Clean layout (Tailwind)
```

🚀 **ជំហានបន្ទាប់:**

នៅក្នុងជំពូកទី ៤ យើងនឹង៖
- បង្កើត Database Tables
- រៀន Eloquent ORM
- បង្ហាញទិន្នន័យពិតៗពី Database
- បង្កើត CRUD Operations

---

💪 **លំហាត់ការងារ (Homework):**

1. បន្ថែម Blog Card ទី ៤ និង ៥ ក្នុងទំព័រ Blogs
2. បង្កើតទំព័រ "អំពីយើង" (`/about`) ដោយប្រើ Tailwind
3. សាកល្បងផ្លាស់ប្តូរពណ៌ `indigo` ទៅជា `violet` ឬ `emerald`
4. បន្ថែម Dark Mode toggle (Advanced)
5. សាកល្បងបង្កើត Custom Animation មួយ
