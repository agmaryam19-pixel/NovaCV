import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (!reducedMotion) {
    const titleSelector = 'h1, .section-title, #home-cta-title, .xml-title, .chart-title, .cv-title';
    const titles = document.querySelectorAll(titleSelector);
    const revealItems = document.querySelectorAll(
        '.home-page .preview-wrap, .home-page .feature-card, .home-page .step-card, .home-page .home-cta'
    );

    titles.forEach((title) => {
        const label = title.textContent.replace(/\s+/g, ' ').trim();

        if (!label) {
            return;
        }

        if (!title.hasAttribute('aria-label')) {
            title.setAttribute('aria-label', label);
        }

        const walker = document.createTreeWalker(title, NodeFilter.SHOW_TEXT);
        const textNodes = [];
        let textNode;

        while ((textNode = walker.nextNode())) {
            textNodes.push(textNode);
        }

        let characterIndex = 0;

        textNodes.forEach((node) => {
            const fragment = document.createDocumentFragment();

            Array.from(node.nodeValue).forEach((character) => {
                if (/\s/.test(character)) {
                    fragment.appendChild(document.createTextNode(character));
                    return;
                }

                const characterElement = document.createElement('span');
                characterElement.className = 'nova-typewriter-character';
                characterElement.style.setProperty('--nova-character-index', characterIndex);
                characterElement.textContent = character;
                fragment.appendChild(characterElement);
                characterIndex += 1;
            });

            node.replaceWith(fragment);
        });

        title.classList.add('nova-typewriter');
    });

    revealItems.forEach((item, index) => {
        item.classList.add('nova-reveal');
        item.style.setProperty('--nova-reveal-delay', `${(index % 4) * 90}ms`);
    });

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries, currentObserver) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    currentObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        document.querySelectorAll('.nova-typewriter, .nova-reveal').forEach((item) => {
            observer.observe(item);
        });
    } else {
        document.querySelectorAll('.nova-typewriter, .nova-reveal').forEach((item) => {
            item.classList.add('is-visible');
        });
    }
}
