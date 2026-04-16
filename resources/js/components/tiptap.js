import { Editor } from "@tiptap/core";
import StarterKit from "@tiptap/starter-kit";
import Placeholder from "@tiptap/extension-placeholder";

export function initTiptapEditor(element, wire, field = "content") {
    if (!element) return null;

    const editor = new Editor({
        element: element,
        extensions: [
            StarterKit,
            Placeholder.configure({
                placeholder: "សរសេរខ្លឹមសារនៅទីនេះ...",
            }),
        ],
        content: wire.get(field) || "",
        editorProps: {
            attributes: {
                class: "prose max-w-none focus:outline-none min-h-[300px] px-4 py-3",
            },
        },
        onUpdate: ({ editor }) => {
            wire.set(field, editor.getHTML());
        },
    });

    return editor;
}

export function setupToolbar(editor, toolbar) {
    if (!editor || !toolbar) return;

    const actions = {
        bold: () => editor.chain().focus().toggleBold().run(),
        italic: () => editor.chain().focus().toggleItalic().run(),
        heading: () => editor.chain().focus().toggleHeading({ level: 2 }).run(),
        "bullet-list": () => editor.chain().focus().toggleBulletList().run(),
    };

    Object.keys(actions).forEach((action) => {
        const btn = toolbar.querySelector(`[data-action="${action}"]`);
        if (btn) btn.addEventListener("click", (e) => {
            e.preventDefault();
            actions[action]();
        });
    });
}