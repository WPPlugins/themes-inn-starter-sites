(() => {
    const body = document.getElementById('themes-inn-starter-nav-rows'), tpl = document.getElementById('themes-inn-starter-nav-template'), form = document.getElementById('themes-inn-starter-nav-form');
    if (!body || !tpl || !form)
        return;
    const rows = () => Array.from(body.children), field = (r, n) => r.querySelector(`[name="${n}[]"]`), depth = r => Number(field(r, 'depth').value), setDepth = (r, d) => field(r, 'depth').value = d;
    function refresh() {
        let parent = '';
        rows().forEach((r, i) => {
            if (!i)
                setDepth(r, 0);
            const d = depth(r), label = field(r, 'label').value;
            r.dataset.depth = d;
            r.querySelector('.themes-inn-starter-nav-title').textContent = label || 'New link';
            r.querySelector('.themes-inn-starter-nav-type').textContent = d ? 'Submenu of ' + parent : (field(r, 'page_id').value !== '0' ? 'Page' : 'Link');
            if (!d)
                parent = label;
        });
    }
    function add(label, url, id = 0) {
        const r = tpl.content.firstElementChild.cloneNode(true);
        field(r, 'label').value = label;
        field(r, 'url').value = url;
        field(r, 'page_id').value = id;
        body.append(r);
        refresh();
    }
    function group(r) {
        const a = [r];
        if (!depth(r)) {
            let n = r.nextElementSibling;
            while (n && depth(n)) {
                a.push(n);
                n = n.nextElementSibling;
            }
        }
        return a;
    }
    function move(r, target) {
        group(r).forEach(n => body.insertBefore(n, target));
        refresh();
    }
    document.getElementById('themes-inn-starter-nav-add-page').onclick = () => {
        document.querySelectorAll('.themes-inn-starter-nav-page:checked').forEach(o => {
            add(o.dataset.label, o.value, o.dataset.id);
            o.checked = false;
        });
    };
    document.getElementById('themes-inn-starter-nav-add').onclick = () => {
        const l = document.getElementById('themes-inn-starter-nav-label'), u = document.getElementById('themes-inn-starter-nav-url');
        if (!l.value.trim() || !u.value.trim()) {
            document.getElementById('themes-inn-starter-nav-message').textContent = 'Enter the link text and URL.';
            return;
        }
        add(l.value, u.value);
        l.value = u.value = '';
    };
    body.addEventListener('input', refresh);
    body.addEventListener('click', e => {
        const b = e.target.closest('[data-move]');
        if (!b)
            return;
        const r = b.closest('.themes-inn-starter-nav-item'), g = group(r), prev = r.previousElementSibling, next = g[g.length - 1].nextElementSibling;
        switch (b.dataset.move) {
            case 'remove':
                if (g.length > 1 && !window.confirm('Remove this link and its submenus?'))
                    return;
                g.forEach(n => n.remove());
                break;
            case 'in':
                if (prev && g.length === 1)
                    setDepth(r, 1);
                break;
            case 'out':
                if (depth(r)) {
                    let n = r.nextElementSibling;
                    while (n && depth(n))
                        n = n.nextElementSibling;
                    body.insertBefore(r, n);
                    setDepth(r, 0);
                }
                break;
            case 'up':
                if (prev) {
                    let t = prev;
                    if (!depth(r))
                        while (t.previousElementSibling && depth(t))
                            t = t.previousElementSibling;
                    else if (!depth(prev))
                        return;
                    move(r, t);
                }
                break;
            case 'down':
                if (next) {
                    if (depth(r) && !depth(next))
                        return;
                    const ng = group(next);
                    move(r, ng[ng.length - 1].nextElementSibling);
                }
                break;
        }
        refresh();
    });
    let dragged = null, startX = 0;
    body.addEventListener('dragstart', e => {
        const h = e.target.closest('.themes-inn-starter-nav-grip');
        if (!h)
            return;
        dragged = h.closest('.themes-inn-starter-nav-item');
        startX = e.clientX;
        e.dataTransfer.setData('text/plain', 'menu');
        e.dataTransfer.effectAllowed = 'move';
    });
    body.addEventListener('dragover', e => {
        if (dragged)
            e.preventDefault();
    });
    body.addEventListener('drop', e => {
        if (!dragged)
            return;
        e.preventDefault();
        const target = e.target.closest('.themes-inn-starter-nav-item'), g = group(dragged);
        if (target && g.includes(target))
            return;
        let anchor = target;
        if (target && e.clientY > target.getBoundingClientRect().top + target.getBoundingClientRect().height / 2)
            anchor = target.nextElementSibling;
        if (g.includes(anchor))
            return;
        const dx = e.clientX - startX;
        if (g.length === 1 && dx > 24)
            setDepth(dragged, 1);
        else if (dx < -24)
            setDepth(dragged, 0);
        if (!depth(dragged) && anchor && depth(anchor)) {
            while (anchor && depth(anchor))
                anchor = anchor.nextElementSibling;
        }
        move(dragged, anchor);
        dragged = null;
    });
    body.addEventListener('dragend', () => dragged = null);
    form.addEventListener('submit', e => {
        const op = e.submitter?.value;
        if (op === 'restore' || op === 'default') {
            if (!window.confirm('Replace the current menu?'))
                e.preventDefault();
            return;
        }
        const bad = rows().find(r => !field(r, 'label').value.trim() || !field(r, 'url').value.trim());
        if (bad || !rows().length) {
            e.preventDefault();
            document.getElementById('themes-inn-starter-nav-message').textContent = 'Add at least one link and complete all fields.';
            if (bad) {
                bad.querySelector('details').open = true;
                field(bad, 'label').focus();
            }
        }
    });
    refresh();
})();
