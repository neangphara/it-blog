# Chapter 12: Rich Text Editor ជាមួយ Tiptap

## 🎯 គោលដៅនៃជំពូកនេះ

នៅក្នុងជំពូកមុន យើងបានរៀនបង្កើតទំព័រសាធារណៈសម្រាប់បង្ហាញអត្ថបទរួចហើយ។ ប៉ុន្តែយើងប្រើតែ plain textarea សម្រាប់សរសេរខ្លឹមសារ។ ឥឡូវនេះយើងនឹងបន្ថែម **Rich Text Editor** ដើម្បីឱ្យអ្នកនិពន្ធអាចតុបតែងអត្ថបទបានស្រស់ស្អាត។

នៅក្នុងជំពូកនេះ យើងនឹងរៀន:

- ការយល់ដឹងអំពី Rich Text Editor និង Tiptap
- ការ Install Tiptap via npm
- ការបង្កើត Tiptap Component ជាមួយ Livewire
- ការ Configure Extensions (Bold, Italic, Headings, Lists, Links, etc.)
- ការ Sync content រវាង Tiptap និង Livewire
- ការបង្ហាញ HTML content ត្រឹមត្រូវនៅ frontend
- ការ Sanitize HTML content (security)
- ការ Style rich text content ដោយ Tailwind Typography

---

## 📚 ការយល់ដឹងមូលដ្ឋាន

### ១. Rich Text Editor vs Plain Textarea

**Plain Textarea (ដែលយើងប្រើឥឡូវ):**

```html
<textarea>
This is plain text.
No formatting available.
</textarea>
```

**ផលវិបាក:**

- មិនអាច bold, italic, headings
- មិនអាច insert links, lists
- មិនស្រស់ស្អាតសម្រាប់អ្នកនិពន្ធ

**Rich Text Editor:**

```html
<div class="editor">
    <p>This is <strong>bold</strong> and <em>italic</em> text.</p>
    <h2>Heading 2</h2>
    <ul>
        <li>List item</li>
    </ul>
</div>
```

**ផលប្រយោជន៍:**

- អាចតុបតែងបាន (formatting)
- WYSIWYG (What You See Is What You Get)
- រក្សាទុកជា HTML
- បង្ហាញស្រស់ស្អាតនៅ frontend

### ២. Tiptap Overview

**Tiptap** គឺជា headless, framework-agnostic rich text editor built on [ProseMirror](https://prosemirror.net/).

**ផលប្រយោជន៍:**

- ✅ Modern និង customizable
- ✅ Headless (no default UI - យើងអាច style ដោយខ្លួនឯង)
- ✅ Extensions system (modular)
- ✅ TypeScript support
- ✅ ដំណើរការល្អជាមួយ Vue, React, Livewire
- ✅ Open source និង free

**Alternatives:**

- TinyMCE (heavy, មាន licensing)
- CKEditor (heavy)
- Quill (simple ប៉ុន្តែ limited)
- Summernote (old)

យើងជ្រើសរើស Tiptap ព្រោះវា modern, flexible, និង lightweight។

### ៣. Tiptap Architecture

```
┌─────────────────────────┐
│   Tiptap Editor         │
│   (JavaScript)          │
└───────────┬─────────────┘
            │
            ├─ Extensions
            │  ├─ Bold
            │  ├─ Italic
            │  ├─ Heading
            │  ├─ Link
            │  ├─ List
            │  └─ ...
            │
            ├─ Content (HTML)
            │
            └─ Events
               ├─ onUpdate
               ├─ onCreate
               └─ ...
```

**ដំណើរការ:**

1. អ្នកប្រើ type/format នៅក្នុង editor
2. Tiptap generate HTML
3. យើង sync HTML ទៅ Livewire property
4. Livewire save HTML ទៅ database
5. នៅ frontend យើង render HTML

### ៤. Livewire Integration

Tiptap ជា JavaScript library ហើយ Livewire ជា PHP framework។ យើងត្រូវ sync data រវាងពួកវា:

```javascript
// Tiptap → Livewire
editor.on('update', ({ editor }) => {
    @this.set('content', editor.getHTML());
});

// Livewire → Tiptap
@this.on('content-updated', (content) => {
    editor.commands.setContent(content);
});
```

### ៥. HTML Sanitization (Security)

ពេល allow HTML content យើងត្រូវ **sanitize** ដើម្បីបង្ការ XSS attacks:

```php
// ❌ មិនសុវត្ថិភាព
{!! $blog->content !!}

// ✅ សុវត្ថិភាព - ប្រើ HTMLPurifier
{!! Purify::clean($blog->content) !!}
```

យើងនឹង install `mews/purifier` package។

### ៦. Tailwind Typography

Tailwind CSS មាន `@tailwindcss/typography` plugin សម្រាប់ style prose content:

```html
<article class="prose prose-lg">{!! $blog->content !!}</article>
```

Plugin នេះនឹង style headings, paragraphs, lists, links, etc. ដោយស្វ័យប្រវត្តិ។

---

## 🛠️ ការអនុវត្តជាជំហាន

### ជំហានទី ១: Install Tiptap និង Dependencies

Install Tiptap packages via npm:

```bash
npm install @tiptap/core @tiptap/starter-kit @tiptap/extension-link @tiptap/extension-image @tiptap/extension-placeholder
```

**Packages:**

- `@tiptap/core` - Core library
- `@tiptap/starter-kit` - Bundle នៃ extensions (Bold, Italic, Heading, etc.)
- `@tiptap/extension-link` - Link support
- `@tiptap/extension-image` - Image support
- `@tiptap/extension-placeholder` - Placeholder text

**Output:**

```
added 45 packages, and audited 789 packages in 5s
```

---

### ជំហានទី ២: Install HTMLPurifier (Sanitization)

Install Laravel HTMLPurifier:

```bash
composer require mews/purifier
```

Publish configuration:

```bash
php artisan vendor:publish --provider="Mews\Purifier\PurifierServiceProvider"
```

កែប្រែ `config/purifier.php` (optional - default settings គ្រប់គ្រាន់)។

---

### ជំហានទី ៣: Install Tailwind Typography

Install Tailwind Typography plugin:

```bash
npm install @tailwindcss/typography
```

បន្ថែមទៅ `tailwind.config.js`:

```javascript
export default {
    content: ["./resources/**/*.blade.php", "./resources/**/*.js"],
    theme: {
        extend: {},
    },
    plugins: [
        require("@tailwindcss/typography"), // ✨ បន្ថែមនេះ
    ],
};
```

---

### ជំហានទី ៤: បង្កើត Tiptap Component

បង្កើតឯកសារ `resources/js/components/tiptap.js`:

```bash
mkdir -p resources/js/components
touch resources/js/components/tiptap.js
```

បើកឯកសារ `resources/js/components/tiptap.js` ហើយសរសេរ:

```javascript
import { Editor } from "@tiptap/core";
import StarterKit from "@tiptap/starter-kit";
import Link from "@tiptap/extension-link";
import Image from "@tiptap/extension-image";
import Placeholder from "@tiptap/extension-placeholder";

/**
 * Initialize Tiptap Editor
 */
export function initTiptapEditor(
    element,
    wire,
    field = "content",
    placeholder = "សរសេរខ្លឹមសារនៅទីនេះ...",
) {
    // ពិនិត្យថា element មាន
    if (!element) {
        console.error("Tiptap: Editor element not found");
        return null;
    }

    // បង្កើត Editor instance
    const editor = new Editor({
        element: element,
        extensions: [
            StarterKit.configure({
                heading: {
                    levels: [1, 2, 3, 4],
                },
            }),
            Link.configure({
                openOnClick: false,
                HTMLAttributes: {
                    class: "text-indigo-600 underline hover:text-indigo-700",
                },
            }),
            Image.configure({
                HTMLAttributes: {
                    class: "max-w-full h-auto rounded-lg",
                },
            }),
            Placeholder.configure({
                placeholder: placeholder,
            }),
        ],
        content: wire.get(field) || "",
        editorProps: {
            attributes: {
                class: "prose prose-sm sm:prose lg:prose-lg max-w-none focus:outline-none min-h-[300px] px-4 py-3",
            },
        },
        onUpdate: ({ editor }) => {
            // Sync content ទៅ Livewire
            wire.set(field, editor.getHTML());
        },
    });

    // Listen for Livewire updates
    wire.on(`${field}-updated`, (content) => {
        if (editor.getHTML() !== content) {
            editor.commands.setContent(content || "");
        }
    });

    // Cleanup on destroy
    editor.on("destroy", () => {
        console.log("Tiptap editor destroyed");
    });

    return editor;
}

/**
 * Tiptap Toolbar Buttons
 */
export function setupTiptapToolbar(editor, toolbarElement) {
    if (!editor || !toolbarElement) return;

    const buttons = {
        // Headings
        "heading-1": () =>
            editor.chain().focus().toggleHeading({ level: 1 }).run(),
        "heading-2": () =>
            editor.chain().focus().toggleHeading({ level: 2 }).run(),
        "heading-3": () =>
            editor.chain().focus().toggleHeading({ level: 3 }).run(),
        paragraph: () => editor.chain().focus().setParagraph().run(),

        // Formatting
        bold: () => editor.chain().focus().toggleBold().run(),
        italic: () => editor.chain().focus().toggleItalic().run(),
        strike: () => editor.chain().focus().toggleStrike().run(),
        code: () => editor.chain().focus().toggleCode().run(),

        // Lists
        "bullet-list": () => editor.chain().focus().toggleBulletList().run(),
        "ordered-list": () => editor.chain().focus().toggleOrderedList().run(),
        blockquote: () => editor.chain().focus().toggleBlockquote().run(),
        "code-block": () => editor.chain().focus().toggleCodeBlock().run(),

        // Link
        link: () => {
            const url = prompt("បញ្ចូល URL:");
            if (url) {
                editor.chain().focus().setLink({ href: url }).run();
            }
        },
        unlink: () => editor.chain().focus().unsetLink().run(),

        // Misc
        "horizontal-rule": () =>
            editor.chain().focus().setHorizontalRule().run(),
        undo: () => editor.chain().focus().undo().run(),
        redo: () => editor.chain().focus().redo().run(),
    };

    // Attach click handlers
    Object.keys(buttons).forEach((action) => {
        const button = toolbarElement.querySelector(
            `[data-action="${action}"]`,
        );
        if (button) {
            button.addEventListener("click", (e) => {
                e.preventDefault();
                buttons[action]();
            });
        }
    });

    // Update active states
    editor.on("selectionUpdate", () => {
        updateToolbarState(editor, toolbarElement);
    });

    editor.on("update", () => {
        updateToolbarState(editor, toolbarElement);
    });
}

/**
 * Update toolbar button active states
 */
function updateToolbarState(editor, toolbarElement) {
    const activeClass = "bg-indigo-100 text-indigo-700";
    const inactiveClass = "text-zinc-600 hover:bg-zinc-100";

    const states = {
        bold: editor.isActive("bold"),
        italic: editor.isActive("italic"),
        strike: editor.isActive("strike"),
        code: editor.isActive("code"),
        "heading-1": editor.isActive("heading", { level: 1 }),
        "heading-2": editor.isActive("heading", { level: 2 }),
        "heading-3": editor.isActive("heading", { level: 3 }),
        paragraph: editor.isActive("paragraph"),
        "bullet-list": editor.isActive("bulletList"),
        "ordered-list": editor.isActive("orderedList"),
        blockquote: editor.isActive("blockquote"),
        "code-block": editor.isActive("codeBlock"),
        link: editor.isActive("link"),
    };

    Object.keys(states).forEach((action) => {
        const button = toolbarElement.querySelector(
            `[data-action="${action}"]`,
        );
        if (button) {
            if (states[action]) {
                button.classList.add(...activeClass.split(" "));
                button.classList.remove(...inactiveClass.split(" "));
            } else {
                button.classList.remove(...activeClass.split(" "));
                button.classList.add(...inactiveClass.split(" "));
            }
        }
    });
}
```

---

### ជំហានទី ៥: Import Tiptap នៅក្នុង app.js

បើកឯកសារ `resources/js/app.js` ហើយ import Tiptap functions:

```javascript
import "./bootstrap";
import { initTiptapEditor, setupTiptapToolbar } from "./components/tiptap";

// Make available globally
window.initTiptapEditor = initTiptapEditor;
window.setupTiptapToolbar = setupTiptapToolbar;
```

Build assets:

```bash
npm run build
```

**Output:**

```
vite v5.x.x building for production...
✓ built in 3.45s
```

---

### ជំហានទី ៦: ធ្វើបច្ចុប្បន្នភាព Create Component (បន្ថែម Tiptap)

បើកឯកសារ `resources/views/livewire/blogs/create.blade.php` ហើយជំនួស Content textarea ដោយ Tiptap editor:

រកឃើញ `{{-- Content --}}` section ហើយជំនួសដោយ:

```blade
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
```

ដូចគ្នានេះដែរ ធ្វើបច្ចុប្បន្នភាពនៅក្នុង `edit.blade.php`។

---

### ជំហានទី ៧: ធ្វើបច្ចុប្បន្នភាព Blog Detail Page (បង្ហាញ Rich Content)

បើកឯកសារ `resources/views/livewire/pages/blog-show.blade.php` ហើយកែប្រែ content section:

រកឃើញ `{{-- Content --}}` section ហើយជំនួសដោយ:

```blade
{{-- Content --}}
<div class="prose prose-lg prose-zinc max-w-none mb-16">
    {!! $blog->content !!}
</div>
```

**ពន្យល់:**

- `prose` classes មកពី Tailwind Typography plugin
- `Purify::clean()` sanitize HTML ដើម្បីបង្ការ XSS

---

### ជំហានទី ៨: ធ្វើបច្ចុប្បន្នភាព Blogs Listing (បង្ហាញ Excerpt)

នៅក្នុង listing page excerpt របស់យើងប្រើ `excerpt_display` accessor ដែលធ្វើ `strip_tags()`។ ឥឡូវយើងអាចបង្ហាញ HTML excerpt:

បើកឯកសារ `resources/views/livewire/pages/blogs.blade.php` ហើយកែប្រែ excerpt:

```blade
{{-- Excerpt --}}
<div class="text-zinc-500 text-lg leading-relaxed mb-6 line-clamp-2 prose prose-sm">
    {!! Str::limit(Purify::clean($blog->excerpt ?: $blog->content), 150) !!}
</div>
```

ឬរក្សាទុកដូចចាស់ (plain text) គឺល្អដែរ - អាស្រ័យលើចំណង់របស់អ្នក។

---

## 🧪 ការធ្វើតេស្តគ្រប់ជ្រុងជ្រោយ

### តេស្តទី ១: Tiptap Editor Load

**ជំហាន:**

1. ចូលទៅកាន់: `https://it-blog.test/blogs/create`
2. Scroll ទៅ "ខ្លឹមសារ" field
3. ពិនិត្យមើល editor

**សាកល្បងឱ្យឃើញ:**

- ✅ Toolbar បង្ហាញជាមួយ buttons (H1, H2, Bold, Italic, etc.)
- ✅ Editor area បង្ហាញជាមួយ placeholder text
- ✅ Cursor អាច click ចូលក្នុង editor
- ✅ គ្មាន console errors

---

### តេស្តទី ២: Basic Text Formatting

**ជំហាន:**

1. Type text: "This is a test"
2. Select "test"
3. ចុច Bold button
4. Type more text

**សាកល្បងឱ្យឃើញ:**

- ✅ "test" ក្លាយជា bold
- ✅ Bold button active (highlighted)
- ✅ Text បន្ទាប់ពី "test" មិន bold

**សាកល្បង Italic, Strikethrough, Code:**

- ✅ Italic works ត្រឹមត្រូវ
- ✅ Strikethrough បន្ថែម line-through
- ✅ Inline code បង្ហាញជា monospace

---

### តេស្តទី ៣: Headings

**ជំហាន:**

1. Type "My Heading"
2. ចុច H1 button

**សាកល្បងឱ្យឃើញ:**

- ✅ Text ក្លាយជា heading level 1 (large, bold)
- ✅ H1 button active
- ✅ ចុច H2 → converts to H2
- ✅ ចុច P → converts back to paragraph

---

### តេស្តទី ៤: Lists

**Bullet List:**

1. Type "Item 1"
2. ចុច Bullet List button
3. Press Enter
4. Type "Item 2"

**សាកល្បងឱ្យឃើញ:**

- ✅ បង្កើត bullet list
- ✅ Enter បង្កើត list item ថ្មី
- ✅ Tab indent nested list
- ✅ Shift+Enter line break ក្នុង list item

**Ordered List:**

- ✅ ដូចគ្នាជាមួយលេខ (1, 2, 3...)

---

### តេស្តទី ៥: Blockquote និង Code Block

**Blockquote:**

1. Type "This is a quote"
2. ចុច Blockquote button

**សាកល្បងឱ្យឃើញ:**

- ✅ Text នៅក្នុង blockquote style
- ✅ មាន border-left និង indentation

**Code Block:**

1. Type some code
2. ចុច Code Block button

**សាកល្បងឱ្យឃើញ:**

- ✅ Monospace font
- ✅ Background color ខុសគ្នា
- ✅ Preserves formatting

---

### តេស្តទី ៦: Link Insertion

**ជំហាន:**

1. Type "Google"
2. Select "Google"
3. ចុច Link button
4. បញ្ចូល URL: `https://google.com`
5. Click OK

**សាកល្បងឱ្យឃើញ:**

- ✅ "Google" ក្លាយជា link
- ✅ Link button active
- ✅ Link មាន underline និង color
- ✅ ចុច link មិន navigate (editor mode)

---

### តេស្តទី ៧: Undo/Redo

**ជំហាន:**

1. Type some text
2. Make bold
3. ចុច Undo button
4. ចុច Redo button

**សាកល្បងឱ្យឃើញ:**

- ✅ Undo removes bold
- ✅ Redo adds bold back
- ✅ Keyboard shortcuts work (Ctrl+Z, Ctrl+Shift+Z)

---

### តេស្តទី ៨: Content Syncing with Livewire

**ជំហាន:**

1. Type formatted text នៅក្នុង editor
2. ចុច "រក្សាទុក" button
3. ពិនិត្យ database

**សាកល្បងឱ្យឃើញ:**

- ✅ HTML content saved ក្នុង database
- ✅ Formatting preserved (tags មាននៅក្នុង HTML)

**ពិនិត្យ database:**

```bash
php artisan tinker
```

```php
$blog = Blog::latest()->first();
echo $blog->content;
```

**Output:**

```html
<h2>My Heading</h2>
<p>This is <strong>bold</strong> and <em>italic</em> text.</p>
<ul>
    <li>Item 1</li>
    <li>Item 2</li>
</ul>
```

---

### តេស្តទី ៩: Display Rich Content on Detail Page

**ជំហាន:**

1. បង្កើត blog ជាមួយ formatted content
2. រក្សាទុក និង publish
3. ទៅកាន់ blog detail page

**សាកល្បងឱ្យឃើញ:**

- ✅ Headings បង្ហាញជាមួយ correct sizes
- ✅ Bold/Italic/Strikethrough បង្ហាញត្រឹមត្រូវ
- ✅ Lists បង្ហាញជាមួយ bullets/numbers
- ✅ Links clickable និងមាន styling
- ✅ Blockquotes styled ត្រឹមត្រូវ
- ✅ Code blocks monospace និង highlighted
- ✅ Typography plugin styles ដំណើរការ (spacing, colors)

---

### តេស្តទី ១០: HTML Sanitization (Security)

**ជំហាន:**

1. បើក browser inspector
2. ក្នុង Tiptap editor manually inject:
    ```javascript
    editor.commands.setContent('<script>alert("XSS")</script><p>Test</p>');
    ```
3. រក្សាទុក blog
4. មើល blog detail page

**សាកល្បងឱ្យឃើញ:**

- ✅ `<script>` tag stripped (មិនដំណើរការ)
- ✅ "Test" paragraph បង្ហាញត្រឹមត្រូវ
- ✅ គ្មាន alert popup
- ✅ HTMLPurifier cleaned dangerous HTML

**សាកល្បង inline styles និង attributes:**

```html
<p style="color: red" onclick="alert('test')">Text</p>
```

- ✅ `onclick` removed
- ✅ `style` អាច allowed ឬ removed អាស្រ័យលើ purifier config

---

### តេស្តទី ១១: Edit Existing Content

**ជំហាន:**

1. បើក blog ដែលមាន rich content រួចហើយ
2. ពិនិត្យថា Tiptap load content ត្រឹមត្រូវ

**សាកល្បងឱ្យឃើញ:**

- ✅ HTML content loaded ចូល editor
- ✅ Formatting preserved (bold, headings, lists)
- ✅ អាចកែប្រែបន្ត
- ✅ Toolbar buttons reflect current formatting

---

## 🎨 បន្ថែមលក្ខណៈពិសេស (Optional)

### ១. Image Upload via Tiptap

បន្ថែម image upload functionality ដោយផ្ទាល់ក្នុង editor:

**Install extension:**

```bash
npm install @tiptap/extension-image
```

**បន្ថែម image button ក្នុង toolbar:**

```javascript
'image': () => {
    const url = prompt('បញ្ចូល Image URL:');
    if (url) {
        editor.chain().focus().setImage({ src: url }).run();
    }
},
```

**Advanced: Upload to server**

```javascript
'image-upload': async () => {
    const input = document.createElement('input');
    input.type = 'file';
    input.accept = 'image/*';

    input.onchange = async (e) => {
        const file = e.target.files[0];
        const formData = new FormData();
        formData.append('image', file);

        // Upload via Livewire
        const response = await $wire.upload('tempImage', file);
        const url = await $wire.call('getTempImageUrl');

        editor.chain().focus().setImage({ src: url }).run();
    };

    input.click();
},
```

---

### ២. Character/Word Count

បង្ហាញ character និង word count:

```javascript
editor.on("update", ({ editor }) => {
    const text = editor.getText();
    const characters = text.length;
    const words = text.split(/\s+/).filter(Boolean).length;

    document.getElementById("char-count").textContent = characters;
    document.getElementById("word-count").textContent = words;
});
```

```blade
<div class="text-sm text-zinc-500 mt-2">
    Characters: <span id="char-count">0</span> |
    Words: <span id="word-count">0</span>
</div>
```

---

### ៣. Table Support

Add table functionality:

```bash
npm install @tiptap/extension-table @tiptap/extension-table-row @tiptap/extension-table-cell @tiptap/extension-table-header
```

```javascript
import Table from '@tiptap/extension-table'
import TableRow from '@tiptap/extension-table-row'
import TableCell from '@tiptap/extension-table-cell'
import TableHeader from '@tiptap/extension-table-header'

extensions: [
    // ... other extensions
    Table.configure({
        resizable: true,
    }),
    TableRow,
    TableCell,
    TableHeader,
],
```

---

### ៤. Markdown Support

Import/export markdown:

```bash
npm install @tiptap/extension-markdown
```

```javascript
import Markdown from '@tiptap/extension-markdown'

extensions: [
    Markdown,
    // ... other extensions
],

// Get markdown
const markdown = editor.storage.markdown.getMarkdown();

// Set markdown
editor.commands.setContent('# Heading\n\n**Bold text**');
```

---

### ៥. Collaboration (Real-time Editing)

Multiple users editing simultaneously:

```bash
npm install @tiptap/extension-collaboration @tiptap/extension-collaboration-cursor
```

Requires WebSocket server (e.g., Laravel Reverb, Pusher).

---

### ៦. Slash Commands (/)

Type `/` ដើម្បីបើក command menu:

```bash
npm install @tiptap/extension-slash-commands
```

---

### ៧. Bubble Menu (Floating Toolbar)

Toolbar បង្ហាញពេល select text:

```bash
npm install @tiptap/extension-bubble-menu
```

---

## ✅ Best Practices និង Tips

### ១. Always Sanitize HTML Output

```php
// ✅ ល្អ
{!! Purify::clean($blog->content) !!}

// ❌ មិនសុវត្ថិភាព
{!! $blog->content !!}
```

### ២. ប្រើ wire:ignore សម្រាប់ Tiptap Element

```blade
<div id="tiptap-editor" wire:ignore></div>
```

ដើម្បីបង្ការ Livewire rerenders destroy editor។

### ៣. Cleanup Editor on Component Destroy

```javascript
Livewire.hook("element.removed", (el) => {
    if (editor) {
        editor.destroy();
    }
});
```

### ៤. Debounce Updates to Livewire

```javascript
let updateTimeout;
editor.on("update", ({ editor }) => {
    clearTimeout(updateTimeout);
    updateTimeout = setTimeout(() => {
        $wire.set("content", editor.getHTML());
    }, 300); // debounce 300ms
});
```

### ៥. Configure Purifier Whitelist

នៅក្នុង `config/purifier.php`:

```php
'default' => [
    'HTML.Allowed' => 'h1,h2,h3,h4,p,br,strong,em,u,a[href|title],ul,ol,li,blockquote,code,pre',
],
```

### ៦. Add Loading State

```blade
<div wire:loading wire:target="save">
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center">
        <div class="bg-white p-6 rounded-lg">
            កំពុងរក្សាទុក...
        </div>
    </div>
</div>
```

### ៧. Validate HTML Content Length

```php
protected function rules(): array
{
    return [
        'content' => [
            'required',
            function ($attribute, $value, $fail) {
                $textLength = strlen(strip_tags($value));
                if ($textLength < 100) {
                    $fail('ខ្លឹមសារត្រូវមានយ៉ាងតិច 100 តួអក្សរ');
                }
            },
        ],
    ];
}
```

### ៨. Optimize Bundle Size

Import តែ extensions ដែលចាំបាច់:

```javascript
// ❌ មិនប្រសើរ - import ទាំងអស់
import StarterKit from "@tiptap/starter-kit";

// ✅ ល្អ - import តែអ្វីដែលប្រើ
import Bold from "@tiptap/extension-bold";
import Italic from "@tiptap/extension-italic";
import Heading from "@tiptap/extension-heading";
```

---

## ⚠️ កំហុសញឹកញាប់

### ១. ភ្លេច wire:ignore

```blade
{{-- ❌ កំហុស - editor destroyed on Livewire update --}}
<div id="editor"></div>

{{-- ✅ ត្រឹមត្រូវ --}}
<div id="editor" wire:ignore></div>
```

### ២. Tiptap not initialized

```javascript
// ❌ កំហុស - initTiptapEditor undefined
editor = initTiptapEditor(element, $wire);

// ✅ ត្រឹមត្រូវ - check existence
if (typeof initTiptapEditor !== "undefined") {
    editor = initTiptapEditor(element, $wire);
}
```

### ៣. HTML not sanitized

```php
// ❌ ចោទជា XSS
{!! $blog->content !!}

// ✅ ត្រឹមត្រូវ
{!! Purify::clean($blog->content) !!}
```

### ៤. Memory Leak (មិន destroy editor)

```javascript
// ❌ កំហុស - editor not destroyed
// (memory leak)

// ✅ ត្រឹមត្រូវ
Livewire.hook("element.removed", () => {
    editor?.destroy();
});
```

### ៥. Content not syncing

```javascript
// ❌ កំហុស - no sync
editor.on("update", ({ editor }) => {
    // មិនបាន sync
});

// ✅ ត្រឹមត្រូវ
editor.on("update", ({ editor }) => {
    $wire.set("content", editor.getHTML());
});
```

### ៦. Styles not applied

```bash
# ❌ ភ្លេច install typography plugin
npm install @tailwindcss/typography

# ✅ បន្ថែមក្នុង tailwind.config.js
plugins: [require('@tailwindcss/typography')]
```

### ៧. Toolbar buttons not working

```javascript
// ❌ កំហុស - buttons not attached
const toolbar = document.getElementById("toolbar");
setupTiptapToolbar(editor, toolbar); // missing

// ✅ ត្រឹមត្រូវ - call setup function
```

---

## 🏠 លំហាត់ផ្ទះ

### ១. Add Text Color Picker ⭐⭐

បន្ថែម button ដើម្បីផ្លាស់ប្តូរ text color:

```bash
npm install @tiptap/extension-color @tiptap/extension-text-style
```

### ២. Add Highlight/Background Color ⭐⭐

Highlight text ជាមួយ background color:

```bash
npm install @tiptap/extension-highlight
```

### ៣. Add Font Size Selector ⭐⭐⭐

Dropdown ដើម្បីជ្រើសរើស font size:

```bash
npm install @tiptap/extension-font-size
```

### ៤. Implement Auto-save ⭐⭐

រក្សាទុក draft ដោយស្វ័យប្រវត្តិរៀងរាល់ 30 វិនាទី:

```javascript
setInterval(() => {
    if (editor.getHTML() !== lastSavedContent) {
        $wire.call("saveDraft");
        lastSavedContent = editor.getHTML();
    }
}, 30000);
```

### ៥. Add Emoji Picker ⭐⭐⭐

Insert emojis ចូលក្នុង content:

```bash
npm install emoji-picker-element
```

### ៦. Export to PDF ⭐⭐⭐

Generate PDF ពី rich text content:

```bash
composer require barryvdh/laravel-dompdf
```

### ៧. Version History ⭐⭐⭐⭐

រក្សាទុក content versions និង revert:

- បង្កើត `blog_versions` table
- Save version on each update
- UI ដើម្បីមើល និង restore versions

---

## 📝 សង្ខេប

នៅក្នុងជំពូកនេះ យើងបានរៀន:

✅ **Tiptap Rich Text Editor**

- Install Tiptap និង dependencies
- បង្កើត custom editor component
- Configure extensions (StarterKit, Link, Image, Placeholder)
- Sync content ជាមួយ Livewire

✅ **Editor Features**

- Text formatting (Bold, Italic, Strike, Code)
- Headings (H1, H2, H3, H4)
- Lists (Bullet, Numbered)
- Blockquote និង Code Block
- Link insertion
- Undo/Redo functionality
- Custom toolbar

✅ **Content Display**

- Install Tailwind Typography plugin
- Style prose content (`prose` classes)
- HTML sanitization (HTMLPurifier)
- Render rich content safely

✅ **Security**

- Sanitize HTML output
- Prevent XSS attacks
- Configure allowed HTML tags
- Validate content length

✅ **Best Practices**

- Use `wire:ignore` for Tiptap element
- Cleanup editor on destroy
- Debounce updates
- Optimize bundle size
- Validate HTML content

✅ **Optional Features**

- Image upload
- Character/Word count
- Table support
- Markdown import/export
- Collaboration (real-time)
- Slash commands
- Bubble menu

នៅជំពូកបន្ទាប់ យើងនឹងរៀនអំពី Advanced Features: Comments System, Tags, Notifications, និង Analytics Dashboard! 🎉

---

**ចំណាំចុងក្រោយ:**

បច្ចុប្បន្ន application របស់យើងមានមុខងារ professional blog platform ពេញលេញ:

**មុខងារដែលមាន:**

✅ **Admin Features:**

- CRUD operations with rich text editor
- Featured image upload
- Statistics dashboard
- Advanced filtering

✅ **Public Features:**

- Beautiful blog listing
- Rich content display with typography
- SEO optimization
- Social sharing

✅ **Content Creation:**

- Professional rich text editor (Tiptap)
- Formatting toolbar (headings, lists, links, etc.)
- Real-time preview
- HTML sanitization

**មុខងារបន្ទាប់ (Chapter 13+):**

- 💬 Comments & Replies System
- 🏷️ Tags with autocomplete
- 🔔 Email notifications
- 📊 Analytics dashboard
- 🔍 Full-text search
- 📧 Newsletter system
