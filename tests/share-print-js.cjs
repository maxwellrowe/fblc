const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');

function element(parent = null) {
    const classes = new Set();
    return {
        parentElement: parent,
        classList: { add: (...names) => names.forEach((name) => classes.add(name)), remove: (...names) => names.forEach((name) => classes.delete(name)), contains: (name) => classes.has(name) },
        closest: () => null,
    };
}
const root = element();
const body = element(root);
const article = element(body);
const wrapper = element(article);
const print = element();
print.hidden = true;
print.closest = (selector) => selector === '.fblc-print' ? print : selector === '[data-fblc-article]' ? wrapper : null;
const status = { textContent: '' };
const panel = { querySelector: () => status };
const copy = element();
copy.hidden = true;
copy.dataset = { url: 'https://example.com/article/' };
copy.closest = (selector) => selector === '.fblc-copy' ? copy : selector === '.fblc-share-panel' ? panel : null;
let focused = false;
const summary = { focus: () => { focused = true; } };
const details = { open: true, contains: (node) => node === copy, querySelector: () => summary };
const tool = { dataset: { hideLegacy: '1' }, querySelectorAll: () => [print, copy], closest: () => article };
const windowEvents = {};
const documentEvents = {};
let printCalls = 0;
let copied = '';
let prompted = '';
const nodes = [root, body, article, wrapper];
const document = {
    activeElement: copy,
    querySelector: () => wrapper,
    querySelectorAll: (selector) => {
        if (selector === '[data-fblc-tools]') return [tool];
        if (selector === '.fblc-share[open]') return details.open ? [details] : [];
        return nodes.filter((node) => node.classList.contains('fblc-print-ancestor') || node.classList.contains('fblc-print-target'));
    },
    addEventListener: (name, callback) => { documentEvents[name] = callback; },
};
const window = {
    isSecureContext: true,
    addEventListener: (name, callback) => { windowEvents[name] = callback; },
    print: () => { printCalls++; windowEvents.beforeprint(); },
    prompt: (label, url) => { prompted = url; },
};
const navigator = { clipboard: { writeText: async (text) => { copied = text; } } };
vm.runInNewContext(fs.readFileSync('plugins/fblc-share-print/assets/share-print.js', 'utf8'), { window, document, navigator });
(async () => {
    assert.equal(print.hidden, false);
    assert.equal(copy.hidden, false);
    assert.equal(article.classList.contains('fblc-replace-legacy'), true);
    await documentEvents.click({ target: print });
    assert.equal(printCalls, 1, 'Print must invoke native window.print');
    assert.equal(wrapper.classList.contains('fblc-print-target'), true);
    assert.equal(body.classList.contains('fblc-print-ancestor'), true);
    windowEvents.afterprint();
    assert.equal(nodes.some((node) => node.classList.contains('fblc-print-target') || node.classList.contains('fblc-print-ancestor')), false, 'Print classes must clear after printing/cancel');
    windowEvents.beforeprint();
    assert.equal(wrapper.classList.contains('fblc-print-target'), true, 'Browser keyboard print must use article styles');
    windowEvents.afterprint();
    await documentEvents.click({ target: copy });
    assert.equal(copied, copy.dataset.url);
    assert.equal(status.textContent, 'Link copied.');
    navigator.clipboard.writeText = async () => { throw new Error('Denied'); };
    await documentEvents.click({ target: copy });
    assert.equal(prompted, copy.dataset.url, 'Denied clipboard must offer a manual fallback');
    details.open = true;
    documentEvents.keydown({ key: 'Escape' });
    assert.equal(details.open, false);
    assert.equal(focused, true, 'Escape must return focus to the share summary');
    details.open = true;
    await documentEvents.click({ target: element() });
    assert.equal(details.open, false, 'Outside click must close disclosure');
    console.log('Browser-script checks passed: native print, print cleanup, clipboard/fallback, Escape and outside click.');
})().catch((error) => { console.error(error); process.exitCode = 1; });
