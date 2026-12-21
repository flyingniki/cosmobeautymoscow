const menu = document.getElementById('mobile-menu');
const toggle = document.getElementById('menu-toggle');

toggle?.addEventListener('click', () => {
    const open = menu.classList.toggle('hidden') === false;
    toggle.setAttribute('aria-expanded', String(open));
});

const toTop = document.getElementById('to-top');

if (toTop) {
    const update = () => toTop.classList.toggle('hidden', window.scrollY < 400);
    window.addEventListener('scroll', update, { passive: true });
    update();
}
