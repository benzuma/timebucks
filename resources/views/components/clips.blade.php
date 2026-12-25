{{-- Reply clipboard (shortcut expansion) for the admin ticket reply box.

     The agent on duty answers the same handful of questions all day, so saved
     snippets are typed instead of retyped. A shortcut is inserted by typing its
     key in the reply box and pressing Space: the key is swapped for the saved
     text in place. Clips are stored on the server (shared by the whole support
     desk) so they follow every admin across devices, and are managed from the
     "Clips" button above the composer.

     Scoped to the ticket reply textarea (#content); this partial is only
     rendered for support/admin viewers. --}}
<script>
(function () {
    if (window.__circleDeskClips) return;
    var btn = document.querySelector('[data-clips-btn]');
    var ta = document.getElementById('content');
    if (!btn || !ta) return;
    window.__circleDeskClips = 1;

    var BASE = '{{ route('support.ticket.user.reply.clips') }}';
    var CSRF = '{{ csrf_token() }}';

    var clips = []; // [{ id, k, t }]
    var byKey = {};
    var expanding = false; // guards against re-entering on our own input event

    function api(method, url, body) {
        return fetch(url, {
            method: method,
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': CSRF,
                'Content-Type': 'application/json'
            },
            body: body == null ? undefined : JSON.stringify(body)
        }).then(function (r) {
            if (!r.ok) throw new Error('HTTP ' + r.status);
            return r.json();
        });
    }

    function setClips(list) {
        clips = (Array.isArray(list) ? list : []).map(function (c) {
            return { id: c.id, k: String(c.shortcut), t: String(c.text) };
        });
        reindex();
        paintList();
    }

    function reindex() {
        byKey = {};
        for (var i = 0; i < clips.length; i++) byKey[clips[i].k.toLowerCase()] = clips[i].t;
    }

    function load() {
        api('GET', BASE)
            .then(function (res) { setClips(res.clips); })
            .catch(function () { setClips([]); });
    }

    function clipText(key) {
        var v = byKey[String(key || '').toLowerCase()];
        return v == null ? null : v;
    }

    /* Resolve a typed token to clip text. An exact key wins; otherwise a token
       that uniquely prefixes one saved key is accepted, so "/pay" finds
       "/payout". An ambiguous prefix resolves to nothing. */
    function resolveClip(token) {
        var t = String(token || '').toLowerCase();
        if (!t) return null;
        if (byKey[t] != null) return byKey[t];
        if (t.length < 2) return null;
        var hit = null;
        for (var i = 0; i < clips.length; i++) {
            if (clips[i].k.toLowerCase().indexOf(t) === 0) {
                if (hit != null) return null;
                hit = clips[i].t;
            }
        }
        return hit;
    }

    /* ---------------------------------------------------------------- styles */
    function injectCss() {
        if (document.getElementById('cc-desk-clips-css')) return;
        var s = document.createElement('style');
        s.id = 'cc-desk-clips-css';
        s.textContent = [
            '.cc-clips-btn{padding:.42rem .8rem;border:1px solid rgba(79,70,229,.35);border-radius:.6rem;',
            'background:rgba(79,70,229,.10);color:#4338ca;font-family:inherit;font-size:.74rem;font-weight:700;',
            'letter-spacing:.03em;text-transform:uppercase;cursor:pointer;white-space:nowrap}',
            '.cc-clips-btn:hover{background:rgba(79,70,229,.18)}',
            '.cc-clips-btn.is-on{background:rgba(79,70,229,.26);border-color:rgba(79,70,229,.6)}',
            '.cc-clips{position:fixed;right:1rem;bottom:1rem;z-index:2147483650;width:min(420px,92vw);',
            'max-height:min(70vh,560px);overflow:auto;display:none;flex-direction:column;gap:.55rem;padding:.85rem;',
            'border:1px solid #c7d2fe;border-radius:1rem;background:#ffffff;color:#1f2937;',
            'box-shadow:0 24px 60px rgba(15,23,42,.28);font-family:system-ui,"Segoe UI",Roboto,sans-serif;font-size:.82rem;line-height:1.45}',
            '.cc-clips.is-open{display:flex}',
            '.cc-clips-head{display:flex;align-items:center;gap:.5rem}',
            '.cc-clips-head b{font-size:.94rem;color:#111827}',
            '.cc-clips-x{margin-left:auto;width:1.6rem;height:1.6rem;border:0;border-radius:.5rem;background:#eef2ff;',
            'color:#4338ca;font-size:1.05rem;line-height:1;cursor:pointer}',
            '.cc-clips-hint{margin:0;color:#6b7280;font-size:.72rem}',
            '.cc-clips-hint kbd{border:1px solid #cbd5e1;border-bottom-width:2px;border-radius:.3rem;padding:0 .3rem;',
            'background:#f8fafc;font-family:inherit;font-size:.68rem}',
            '.cc-clips-list{display:flex;flex-direction:column;gap:.4rem}',
            '.cc-clip-row{display:grid;grid-template-columns:auto minmax(0,1fr);gap:.15rem .6rem;padding:.5rem .55rem;',
            'border:1px solid #e5e7eb;border-radius:.7rem;background:#f9fafb}',
            '.cc-clip-key{grid-column:1;justify-self:start;font-family:ui-monospace,Consolas,monospace;font-size:.72rem;',
            'font-weight:700;color:#4338ca;background:#eef2ff;border-radius:.4rem;padding:.1rem .4rem}',
            '.cc-clip-prev{grid-column:2;color:#4b5563;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}',
            '.cc-clip-acts{grid-column:1/-1;display:flex;gap:.35rem;margin-top:.3rem}',
            '.cc-clip-btn{border:1px solid rgba(79,70,229,.35);background:#eef2ff;color:#3730a3;',
            'border-radius:.5rem;padding:.25rem .55rem;font-family:inherit;font-size:.72rem;font-weight:600;cursor:pointer}',
            '.cc-clip-btn:hover{background:#e0e7ff}',
            '.cc-clips-empty{margin:.2rem 0;color:#6b7280}',
            '.cc-clips-form{display:flex;flex-direction:column;gap:.4rem;border-top:1px solid #e5e7eb;padding-top:.6rem}',
            '.cc-clips-key,.cc-clips-text{width:100%;box-sizing:border-box;border:1px solid #cbd5e1;border-radius:.6rem;',
            'background:#ffffff;color:#111827;padding:.45rem .55rem;font-family:inherit;font-size:.82rem;outline:none}',
            '.cc-clips-text{resize:vertical;min-height:3.6rem}',
            '.cc-clips-key:focus,.cc-clips-text:focus{border-color:#6366f1}',
            '.cc-clips-act{display:flex;gap:.4rem;justify-content:flex-end}',
            '.cc-clips-save{border:0;border-radius:.6rem;padding:.42rem .85rem;background:linear-gradient(135deg,#4f46e5,#7c3aed);',
            'color:#ffffff;font-family:inherit;font-size:.76rem;font-weight:700;cursor:pointer}',
            '.cc-clips-cancel{border:1px solid #cbd5e1;border-radius:.6rem;padding:.42rem .7rem;background:transparent;',
            'color:#4b5563;font-family:inherit;font-size:.76rem;font-weight:600;cursor:pointer}'
        ].join('');
        document.head.appendChild(s);
    }

    function field(tag, cls, text) {
        var n = document.createElement(tag);
        if (cls) n.className = cls;
        if (text != null) n.textContent = text;
        return n;
    }

    /* Swap a token immediately before the caret for the clip text. Shared by the
       Space shortcut and the "Use" button (which replaces the whole token too,
       so the key never lingers in the reply). */
    function insertAtCaret(textarea, text, replaceFrom) {
        var v = String(textarea.value || '');
        var s = textarea.selectionStart == null ? v.length : textarea.selectionStart;
        var e = textarea.selectionEnd == null ? v.length : textarea.selectionEnd;
        var head = replaceFrom == null ? s : replaceFrom;
        expanding = true;
        try {
            textarea.value = v.slice(0, head) + text + v.slice(e);
            var p = head + text.length;
            try { textarea.setSelectionRange(p, p); } catch (err) {}
            textarea.focus();
            try { textarea.dispatchEvent(new Event('input', { bubbles: true })); } catch (err) {}
        } finally {
            expanding = false;
        }
    }

    /* Expand a shortcut when the admin finishes it with a Space. The trigger is
       the `input` event, not a Space keydown: phone soft keyboards do not report
       the space key reliably on keydown (they usually send key="Unidentified"),
       so a keydown listener only ever fired on a desktop keyboard. After any
       keystroke, if the character just before the caret is a space and the word
       before it is a saved key, the key is swapped for its text — the typed
       space is kept so the admin can carry straight on typing. */
    function expandShortcut(t) {
        var v = String(t.value || '');
        var s = t.selectionStart;
        var e = t.selectionEnd;
        if (s == null || s !== e) return;
        if (s === 0 || v.charAt(s - 1) !== ' ') return;
        var j = s - 1; // the space the admin just typed
        var i = j;
        while (i > 0 && !/\s/.test(v.charAt(i - 1))) i--;
        var token = v.slice(i, j);
        if (!token) return;
        var text = resolveClip(token);
        if (text == null) return;
        var head = v.slice(0, i);
        expanding = true;
        try {
            t.value = head + text + v.slice(j); // keep the typed space
            var p = head.length + text.length + 1;
            try { t.setSelectionRange(p, p); } catch (err) {}
            try { t.dispatchEvent(new Event('input', { bubbles: true })); } catch (err) {}
        } finally {
            expanding = false;
        }
    }

    document.addEventListener(
        'input',
        function (ev) {
            if (expanding) return;
            var t = ev.target;
            if (!t || t.id !== 'content') return;
            expandShortcut(t);
        },
        true
    );

    /* ------------------------------------------------------- clipboard panel */
    var pop = null;
    var editingId = null;

    function buildPanel() {
        if (document.getElementById('cc-desk-clips')) return;
        var p = field('div', 'cc-clips');
        p.id = 'cc-desk-clips';
        p.innerHTML =
            '<div class="cc-clips-head"><b>Reply clipboard</b>' +
            '<button type="button" class="cc-clips-x" data-c="close" aria-label="Close">\u00d7</button></div>' +
            '<p class="cc-clips-hint">In the reply box, type a shortcut and press <kbd>Space</kbd> to drop in the saved text.</p>' +
            '<div class="cc-clips-list" data-c="list"></div>' +
            '<div class="cc-clips-form">' +
            '<input class="cc-clips-key" data-c="key" maxlength="40" placeholder="Shortcut, e.g. /hi" />' +
            '<textarea class="cc-clips-text" data-c="text" rows="3" placeholder="Saved reply text"></textarea>' +
            '<div class="cc-clips-act">' +
            '<button type="button" class="cc-clips-cancel" data-c="cancel" hidden>Cancel</button>' +
            '<button type="button" class="cc-clips-save" data-c="save">Save clip</button>' +
            '</div></div>';
        document.body.appendChild(p);
        p.addEventListener('click', onPanelClick);
        pop = p;
    }

    function onPanelClick(ev) {
        var b = ev.target && ev.target.closest ? ev.target.closest('[data-c]') : null;
        if (!b || !pop || !pop.contains(b)) return;
        var c = b.getAttribute('data-c');
        if (c === 'close') { close(); return; }
        if (c === 'save') { saveClip(); return; }
        if (c === 'cancel') { resetForm(); return; }
        var k = b.getAttribute('data-k');
        if (c === 'use') { useClip(k); return; }
        if (c === 'edit') { editClip(k); return; }
        if (c === 'del') { dropClip(k); return; }
    }

    function paintList() {
        if (!pop) return;
        var host = pop.querySelector('[data-c="list"]');
        if (!host) return;
        host.innerHTML = '';
        if (!clips.length) {
            host.appendChild(field('p', 'cc-clips-empty', 'No saved clips yet — add one below.'));
            return;
        }
        clips.forEach(function (c) {
            var row = field('div', 'cc-clip-row');
            row.appendChild(field('code', 'cc-clip-key', c.k));
            row.appendChild(field('span', 'cc-clip-prev', c.t));
            var acts = field('div', 'cc-clip-acts');
            [['use', 'Use'], ['edit', 'Edit'], ['del', 'Delete']].forEach(function (a) {
                var b = field('button', 'cc-clip-btn', a[1]);
                b.type = 'button';
                b.setAttribute('data-c', a[0]);
                b.setAttribute('data-k', c.k);
                acts.appendChild(b);
            });
            row.appendChild(acts);
            host.appendChild(row);
        });
    }

    function findClip(k) {
        for (var i = 0; i < clips.length; i++) {
            if (clips[i].k.toLowerCase() === String(k).toLowerCase()) return clips[i];
        }
        return null;
    }

    function useClip(k) {
        var text = clipText(k);
        if (text == null) return;
        insertAtCaret(ta, text);
    }

    function editClip(k) {
        var found = findClip(k);
        if (!found || !pop) return;
        editingId = found.id;
        pop.querySelector('[data-c="key"]').value = found.k;
        pop.querySelector('[data-c="text"]').value = found.t;
        pop.querySelector('[data-c="cancel"]').hidden = false;
        pop.querySelector('[data-c="save"]').textContent = 'Update clip';
        pop.querySelector('[data-c="key"]').focus();
    }

    function resetForm() {
        if (!pop) return;
        editingId = null;
        pop.querySelector('[data-c="key"]').value = '';
        pop.querySelector('[data-c="text"]').value = '';
        pop.querySelector('[data-c="cancel"]').hidden = true;
        pop.querySelector('[data-c="save"]').textContent = 'Save clip';
    }

    function saveClip() {
        if (!pop) return;
        var key = String(pop.querySelector('[data-c="key"]').value || '').trim();
        var text = String(pop.querySelector('[data-c="text"]').value || '');
        if (!key || !text.trim()) return;
        var req = editingId
            ? api('PUT', BASE + '/' + editingId, { shortcut: key, text: text })
            : api('POST', BASE, { shortcut: key, text: text });
        req.then(function (res) {
            setClips(res.clips);
            resetForm();
        }).catch(function () {});
    }

    function dropClip(k) {
        var found = findClip(k);
        if (!found) return;
        api('DELETE', BASE + '/' + found.id)
            .then(function (res) { setClips(res.clips); })
            .catch(function () {});
    }

    function open() {
        buildPanel();
        if (pop) {
            pop.classList.add('is-open');
            paintList();
        }
        btn.classList.add('is-on');
    }

    function close() {
        if (pop) pop.classList.remove('is-open');
        btn.classList.remove('is-on');
        resetForm();
    }

    function toggle() {
        if (pop && pop.classList.contains('is-open')) close();
        else open();
    }

    /* Close when the click lands outside the panel. */
    document.addEventListener('click', function (ev) {
        if (!pop || !pop.classList.contains('is-open')) return;
        var t = ev.target;
        if (pop.contains(t)) return;
        if (t && t.closest && t.closest('[data-clips-btn]')) return;
        close();
    });

    injectCss();
    btn.addEventListener('click', function (ev) {
        ev.preventDefault();
        ev.stopPropagation();
        toggle();
    });
    load();
})();
</script>
