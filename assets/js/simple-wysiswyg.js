class SingleLineACFEditor {
    constructor(selector = '.single-line-editor .acf-editor-wrap', editorHeight = 50) {
        this.selector = selector;
        this.editorHeight = editorHeight;

        // Initialize existing fields immediately
        this.initEditors(document);

        // Attach ACF ready/append callback for dynamic fields
        if (typeof acf !== 'undefined') {
            acf.addAction('ready append', ($el) => {
                this.initEditors($el);
            });
        }
    }

    initEditors($context = document) {
        const editors = $context.querySelectorAll(this.selector);

        editors.forEach((wrap) => {
            const textarea = wrap.querySelector('textarea');
            if (!textarea) return;

            const editorId = textarea.id;
            if (!editorId) return;

            // Prevent double initialization
            if (tinymce.get(editorId)) return;

            console.log('Initializing TinyMCE for:', editorId, textarea);

            tinymce.init({
                selector: `#${editorId}`,
                menubar: false,
                toolbar: 'bold italic',
                branding: false,
                height: this.editorHeight,
                forced_root_block: false,
                valid_elements: 'strong,em',
                invalid_elements: 'p,h1,h2,h3,h4,h5,h6,div,span',
                content_style: `
                    body {
                        font-family: Inter, system-ui, sans-serif;
                        font-size: 16px;
                        font-weight: 400;
                    }
                    strong, b { font-weight: 700 !important; }
                    em, i { font-style: italic !important; }
                    h1,h2,h3,h4,h5,h6 {
                        font-weight: 400 !important;
                        font-size: 16px !important;
                        margin: 0 !important;
                    }
                `,
                setup: (editor) => {
                    // Prevent Enter key
                    editor.on('keydown', (e) => {
                        if (e.key === 'Enter') e.preventDefault();
                    });

                    // Clean pasted content: only <strong> and <em>
                    editor.on('Paste PreProcess', (e) => {
                        if (!e.content) return;
                        e.content = this.cleanHTML(e.content);
                    });
                },
                init_instance_callback: (editor) => {
                    // Force wrapper height
                    const wrapEl = document.querySelector(`#${editorId}_ifr`)?.closest('.acf-editor-wrap');
                    if (wrapEl) wrapEl.style.height = `${this.editorHeight}px`;

                    // Also force TinyMCE container
                    editor.getContainer().style.height = `${this.editorHeight}px`;
                }
            });
        });
    }

    // Only allows <strong> and <em>
    cleanHTML(html) {
        if (typeof html !== 'string') return '';
        html = html.replace(/<b\b[^>]*>/gi, '<strong>');
        html = html.replace(/<\/b>/gi, '</strong>');
        html = html.replace(/<i\b[^>]*>/gi, '<em>');
        html = html.replace(/<\/i>/gi, '</em>');
        // Strip all tags except strong/em
        return html.replace(/<(?!\/?(strong|em)\b)[^>]*>/gi, '');
    }
}

// Initialize editor on page load
window.addEventListener('load', () => {
    new SingleLineACFEditor('.single-line-editor .acf-editor-wrap', 40);
});
