import EmblaCarousel from 'embla-carousel';

const carousels = new WeakMap();

export function initAttachmentCarousels() {
    document.querySelectorAll('[data-attachment-carousel]').forEach((root) => {
        if (carousels.has(root)) {
            return;
        }

        const viewport = root.querySelector('[data-embla-viewport]');

        if (!viewport) {
            return;
        }

        const embla = EmblaCarousel(viewport, { align: 'start' });
        carousels.set(root, embla);

        const previousButton = root.querySelector('[data-embla-prev]');
        const nextButton = root.querySelector('[data-embla-next]');

        const updateButtons = () => {
            if (previousButton) {
                previousButton.disabled = !embla.canScrollPrev();
            }

            if (nextButton) {
                nextButton.disabled = !embla.canScrollNext();
            }
        };

        previousButton?.addEventListener('click', () => embla.scrollPrev());
        nextButton?.addEventListener('click', () => embla.scrollNext());

        embla.on('select', updateButtons);
        embla.on('reInit', updateButtons);
        updateButtons();
    });
}
