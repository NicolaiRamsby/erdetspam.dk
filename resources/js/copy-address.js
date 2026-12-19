// Copies the inbox address and says so in words: the reader must never wonder whether the click worked.
const CONFIRMATION_MS = 5000;
// Longer, because the reader has to read it and then act.
const FALLBACK_MS = 12000;

document.querySelectorAll('[data-copy-address]').forEach((card) => {
    const source = card.querySelector('[data-copy-source]');
    const button = card.querySelector('[data-copy-button]');
    const status = card.querySelector('[data-copy-status]');
    // A button with an icon keeps its words in their own element, so the icon survives the text change.
    const label = button.querySelector('[data-button-label]') ?? button;
    const idleLabel = label.textContent;
    let reset;

    const say = (message) => {
        status.textContent = message;
        status.dataset.visible = '';
    };

    const settle = () => {
        delete status.dataset.visible;
        label.textContent = idleLabel;
    };

    button.addEventListener('click', async () => {
        const address = source.textContent.trim();
        clearTimeout(reset);

        try {
            await navigator.clipboard.writeText(address);
            // The shorter word must not shrink the button and move what sits next to it.
            button.style.minWidth = `${button.offsetWidth}px`;
            label.textContent = 'Kopieret';
            say('Adressen er kopieret');
            reset = setTimeout(settle, CONFIRMATION_MS);
        } catch {
            // Older browsers and pages without https: mark the address so it can be copied by hand.
            window.getSelection().selectAllChildren(source);
            say('Adressen er markeret. Kopiér den selv.');
            reset = setTimeout(settle, FALLBACK_MS);
        }
    });
});
