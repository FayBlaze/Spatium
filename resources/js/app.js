import './bootstrap';

const pending = new Map();
document.addEventListener('submit', event => {
    const form = event.target;
    if (event.defaultPrevented || form.method !== 'post') return;
    if (pending.has(form)) {
        event.preventDefault();
        return;
    }
    const button = event.submitter ?? form.querySelector('button[type="submit"]');
    if (!button) return;
    pending.set(form, { button, contents: [...button.childNodes] });
    form.setAttribute('aria-busy', 'true');
    button.disabled = true;
    button.textContent = 'Memproses…';
});

function restoreForms() {
    for (const [form, { button, contents }] of pending) {
        form.removeAttribute('aria-busy');
        button.disabled = false;
        button.replaceChildren(...contents);
    }
    pending.clear();
}
window.addEventListener('pageshow', restoreForms);
window.addEventListener('pagehide', restoreForms);

const menu = document.querySelector('[aria-controls="admin-sidebar"]');
if (menu) {
    const sidebar = document.getElementById('admin-sidebar');
    function setMenu(open) {
        menu.setAttribute('aria-expanded', String(open));
        sidebar.classList.toggle('is-open', open);
    }
    menu.addEventListener('click', () => setMenu(!sidebar.classList.contains('is-open')));
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && sidebar.classList.contains('is-open')) {
            setMenu(false);
            menu.focus();
        }
    });
    document.addEventListener('click', event => {
        if (!sidebar.contains(event.target) && !menu.contains(event.target)) setMenu(false);
    });
}
