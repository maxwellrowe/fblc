(() => {
    'use strict';
    let printTarget = null;
    const tools = document.querySelectorAll('[data-fblc-tools]');
    tools.forEach((tool) => {
        tool.querySelectorAll('.fblc-print, .fblc-copy').forEach((button) => { button.hidden = false; });
        if (tool.dataset.hideLegacy === '1') {
            const article = tool.closest('article') || tool.closest('[data-fblc-article]');
            if (article) article.classList.add('fblc-replace-legacy');
        }
    });

    const clearPrint = () => {
        document.querySelectorAll('.fblc-print-ancestor, .fblc-print-target').forEach((element) => {
            element.classList.remove('fblc-print-ancestor', 'fblc-print-target');
        });
        printTarget = null;
    };
    window.addEventListener('beforeprint', () => {
        const target = printTarget || document.querySelector('[data-fblc-article]');
        if (!target) return;
        target.classList.add('fblc-print-target');
        let parent = target.parentElement;
        while (parent) {
            parent.classList.add('fblc-print-ancestor');
            parent = parent.parentElement;
        }
    });
    window.addEventListener('afterprint', clearPrint);

    document.addEventListener('click', async (event) => {
        const printButton = event.target.closest('.fblc-print');
        if (printButton) {
            printTarget = printButton.closest('[data-fblc-article]');
            window.print();
            return;
        }
        const copyButton = event.target.closest('.fblc-copy');
        if (copyButton) {
            const status = copyButton.closest('.fblc-share-panel').querySelector('.fblc-status');
            try {
                if (!navigator.clipboard || !window.isSecureContext) throw new Error('Clipboard unavailable');
                await navigator.clipboard.writeText(copyButton.dataset.url);
                status.textContent = 'Link copied.';
            } catch (error) {
                // A manual fallback also works when browser clipboard permission is denied.
                window.prompt('Copy this article link:', copyButton.dataset.url);
                status.textContent = 'Copy the link from the dialog.';
            }
        }
        document.querySelectorAll('.fblc-share[open]').forEach((details) => {
            if (!details.contains(event.target)) details.open = false;
        });
    });
    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        document.querySelectorAll('.fblc-share[open]').forEach((details) => {
            const containedFocus = details.contains(document.activeElement);
            details.open = false;
            if (containedFocus) details.querySelector('summary').focus();
        });
    });
})();
