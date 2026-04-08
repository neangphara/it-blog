import { Editor } from '@tiptap/core'
import StarterKit from '@tiptap/starter-kit'
import Link from '@tiptap/extension-link'
import Image from '@tiptap/extension-image'
import Placeholder from '@tiptap/extension-placeholder'

/**
 * Initialize Tiptap Editor
 */
export function initTiptapEditor(element, wire, field = 'content', placeholder = 'សរសេរខ្លឹមសារនៅទីនេះ...') {
    // ពិនិត្យថា element មាន
    if (!element) {
        console.error('Tiptap: Editor element not found');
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
                    class: 'text-indigo-600 underline hover:text-indigo-700',
                },
            }),
            Image.configure({
                HTMLAttributes: {
                    class: 'max-w-full h-auto rounded-lg',
                },
            }),
            Placeholder.configure({
                placeholder: placeholder,
            }),
        ],
        content: wire.get(field) || '',
        editorProps: {
            attributes: {
                class: 'prose prose-sm sm:prose lg:prose-lg max-w-none focus:outline-none min-h-[300px] px-4 py-3',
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
            editor.commands.setContent(content || '');
        }
    });

    // Cleanup on destroy
    editor.on('destroy', () => {
        console.log('Tiptap editor destroyed');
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
        'heading-1': () => editor.chain().focus().toggleHeading({ level: 1 }).run(),
        'heading-2': () => editor.chain().focus().toggleHeading({ level: 2 }).run(),
        'heading-3': () => editor.chain().focus().toggleHeading({ level: 3 }).run(),
        'paragraph': () => editor.chain().focus().setParagraph().run(),

        // Formatting
        'bold': () => editor.chain().focus().toggleBold().run(),
        'italic': () => editor.chain().focus().toggleItalic().run(),
        'strike': () => editor.chain().focus().toggleStrike().run(),
        'code': () => editor.chain().focus().toggleCode().run(),

        // Lists
        'bullet-list': () => editor.chain().focus().toggleBulletList().run(),
        'ordered-list': () => editor.chain().focus().toggleOrderedList().run(),
        'blockquote': () => editor.chain().focus().toggleBlockquote().run(),
        'code-block': () => editor.chain().focus().toggleCodeBlock().run(),

        // Link
        'link': () => {
            const url = prompt('បញ្ចូល URL:');
            if (url) {
                editor.chain().focus().setLink({ href: url }).run();
            }
        },
        'unlink': () => editor.chain().focus().unsetLink().run(),

        // Misc
        'horizontal-rule': () => editor.chain().focus().setHorizontalRule().run(),
        'undo': () => editor.chain().focus().undo().run(),
        'redo': () => editor.chain().focus().redo().run(),
    };

    // Attach click handlers
    Object.keys(buttons).forEach(action => {
        const button = toolbarElement.querySelector(`[data-action="${action}"]`);
        if (button) {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                buttons[action]();
            });
        }
    });

    // Update active states
    editor.on('selectionUpdate', () => {
        updateToolbarState(editor, toolbarElement);
    });

    editor.on('update', () => {
        updateToolbarState(editor, toolbarElement);
    });
}

/**
 * Update toolbar button active states
 */
function updateToolbarState(editor, toolbarElement) {
    const activeClass = 'bg-indigo-100 text-indigo-700';
    const inactiveClass = 'text-zinc-600 hover:bg-zinc-100';

    const states = {
        'bold': editor.isActive('bold'),
        'italic': editor.isActive('italic'),
        'strike': editor.isActive('strike'),
        'code': editor.isActive('code'),
        'heading-1': editor.isActive('heading', { level: 1 }),
        'heading-2': editor.isActive('heading', { level: 2 }),
        'heading-3': editor.isActive('heading', { level: 3 }),
        'paragraph': editor.isActive('paragraph'),
        'bullet-list': editor.isActive('bulletList'),
        'ordered-list': editor.isActive('orderedList'),
        'blockquote': editor.isActive('blockquote'),
        'code-block': editor.isActive('codeBlock'),
        'link': editor.isActive('link'),
    };

    Object.keys(states).forEach(action => {
        const button = toolbarElement.querySelector(`[data-action="${action}"]`);
        if (button) {
            if (states[action]) {
                button.classList.add(...activeClass.split(' '));
                button.classList.remove(...inactiveClass.split(' '));
            } else {
                button.classList.remove(...activeClass.split(' '));
                button.classList.add(...inactiveClass.split(' '));
            }
        }
    });
}