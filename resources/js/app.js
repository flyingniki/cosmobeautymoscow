const menu = document.getElementById('mobile-menu');
const toggle = document.getElementById('menu-toggle');

toggle?.addEventListener('click', () => {
    const open = menu.classList.toggle('hidden') === false;
    toggle.setAttribute('aria-expanded', String(open));
});

const toTop = document.getElementById('to-top');

if (toTop) {
    const update = () => {
        const visible = window.scrollY >= 400;
        toTop.classList.toggle('hidden', !visible);
        toTop.classList.toggle('flex', visible);
    };
    window.addEventListener('scroll', update, { passive: true });
    update();
}

document.querySelectorAll('.prose-content').forEach((content) => {
    const paragraphs = content.querySelectorAll('p');
    const isExplicitItem = (text) => /^[-–—•]\s/u.test(text);
    const isLabel = (text) => !isExplicitItem(text) && text.length > 1 && text.length <= 110
        && (text.endsWith(':') || text.endsWith('?')
            || (text.length <= 60 && /\p{L}/u.test(text) && text === text.toLocaleUpperCase('ru'))
            || (text.length <= 60 && /^эффективность(?:\s|$)/iu.test(text) && !/[.!]$/u.test(text)));

    paragraphs.forEach((paragraph) => {
        const text = paragraph.textContent.trim();

        if (content.classList.contains('prose-contraindications') && paragraphs.length > 1 && text && text.length <= 180) {
            paragraph.classList.add('prose-item');
        }

        if (isLabel(text) && !paragraph.classList.contains('prose-item')) {
            paragraph.classList.add('prose-label');

            const items = [];
            let next = paragraph.nextElementSibling;
            while (next?.tagName === 'P') {
                const nextText = next.textContent.trim();
                if (!nextText || isLabel(nextText) || nextText.length > 150) break;
                items.push(next);
                next = next.nextElementSibling;
            }

            if (items.length >= 2) {
                items.forEach((item) => item.classList.add('prose-item'));
            }
        }

        if (isExplicitItem(text)) {
            paragraph.classList.add('prose-item', 'prose-item-explicit');
        }
    });
});
