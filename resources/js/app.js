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

const sidebar = document.getElementById('admin-sidebar');
if (sidebar) {
    const toggle = document.getElementById('sidebar-toggle');
    const close = document.getElementById('sidebar-close');
    const overlay = document.getElementById('sidebar-overlay');
    const content = document.getElementById('admin-content');
    const tip = document.getElementById('sidebar-tip');
    const desktop = window.matchMedia('(min-width: 48rem)');
    const key = 'spatium.sidebar.compact';
    let compact = false;
    let open = false;
    try {
        compact = localStorage.getItem(key) === '1';
    } catch {
        // Browser dapat membatasi penyimpanan lokal.
    }

    function renderSidebar() {
        const small = desktop.matches && compact;
        const drawer = !desktop.matches && open;
        const label = desktop.matches
            ? (small ? 'Perluas sidebar' : 'Perkecil sidebar')
            : (drawer ? 'Tutup menu' : 'Buka menu');
        tip.hidden = true;
        sidebar.classList.toggle('is-compact', small);
        sidebar.classList.toggle('is-open', drawer);
        document.body.classList.toggle('sidebar-open', drawer);
        toggle.setAttribute('aria-expanded', String(desktop.matches ? !small : drawer));
        toggle.setAttribute('aria-label', label);
        toggle.title = label;
        overlay.hidden = !drawer;
        content.inert = drawer;
        if (drawer) close.focus();
    }

    function closeDrawer() {
        open = false;
        renderSidebar();
        toggle.focus();
    }

    toggle.addEventListener('click', () => {
        if (desktop.matches) {
            compact = !compact;
            try {
                localStorage.setItem(key, compact ? '1' : '0');
            } catch {
                // Mode ringkas tetap berfungsi selama halaman terbuka.
            }
        } else {
            open = !open;
        }
        renderSidebar();
    });
    close.addEventListener('click', closeDrawer);
    overlay.addEventListener('click', closeDrawer);
    desktop.addEventListener('change', () => {
        const restoreFocus = open || sidebar.contains(document.activeElement);
        open = false;
        renderSidebar();
        if (restoreFocus) toggle.focus();
    });
    document.addEventListener('keydown', event => {
        if (event.key !== 'Escape') return;
        tip.hidden = true;
        if (open) closeDrawer();
    });

    sidebar.querySelectorAll('a, button[type="submit"]').forEach(item => {
        function showTip() {
            if (!desktop.matches || !compact) return;
            const label = item.querySelector('.sidebar-label');
            if (!label) return;
            const rect = item.getBoundingClientRect();
            tip.textContent = label.textContent;
            tip.style.left = (sidebar.getBoundingClientRect().right + 8) + 'px';
            tip.style.top = Math.max(24, Math.min(innerHeight - 24, rect.top + rect.height / 2)) + 'px';
            tip.hidden = false;
        }
        item.addEventListener('mouseenter', showTip);
        item.addEventListener('focus', showTip);
        item.addEventListener('mouseleave', () => { tip.hidden = true; });
        item.addEventListener('blur', () => { tip.hidden = true; });
    });
    sidebar.addEventListener('scroll', () => { tip.hidden = true; });
    window.addEventListener('pageshow', () => {
        open = false;
        renderSidebar();
    });
    renderSidebar();
}

document.querySelectorAll('[data-password-toggle]').forEach(button => {
    const field = document.getElementById(button.getAttribute('aria-controls'));
    if (!field || field.type !== 'password') return;

    function showPassword(visible) {
        field.type = visible ? 'text' : 'password';
        const label = visible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi';
        button.setAttribute('aria-label', label);
        button.title = label;
        button.querySelector('[data-eye-slash]').setAttribute('visibility', visible ? 'visible' : 'hidden');
    }

    button.hidden = false;
    button.addEventListener('click', () => showPassword(field.type === 'password'));
    field.form?.addEventListener('submit', () => showPassword(false));
    window.addEventListener('pagehide', () => showPassword(false));
});
