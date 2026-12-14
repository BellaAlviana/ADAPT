import './bootstrap';

const menuToggle = document.getElementById('mobile-menu-toggle');
const appLayout = document.querySelector('.app-layout');
const sidebarOverlay = document.getElementById('sidebar-overlay');
const sidebar = document.getElementById('app-sidebar');

if (menuToggle && appLayout && sidebarOverlay && sidebar) {
    const setMenuOpen = (isOpen) => {
        appLayout.classList.toggle('menu-open', isOpen);
        document.body.classList.toggle('menu-open', isOpen);
        menuToggle.setAttribute('aria-expanded', String(isOpen));
        menuToggle.setAttribute('aria-label', isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi');

        if (isOpen) {
            sidebar.querySelector('.nav-item')?.focus();
        } else {
            menuToggle.focus();
        }
    };

    menuToggle.addEventListener('click', () => {
        setMenuOpen(menuToggle.getAttribute('aria-expanded') !== 'true');
    });

    sidebarOverlay.addEventListener('click', () => setMenuOpen(false));
    sidebar.querySelectorAll('.nav-item').forEach((link) => {
        link.addEventListener('click', () => setMenuOpen(false));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && appLayout.classList.contains('menu-open')) {
            setMenuOpen(false);
        }
    });
}

const syncPageAlerts = (parsedDoc) => {
    const currentMain = document.querySelector('main.page-content');
    if (!currentMain || !parsedDoc) return [];

    currentMain.querySelectorAll(':scope > .alert').forEach((el) => el.remove());

    const nextMain = parsedDoc.querySelector('main.page-content');
    if (!nextMain) return [];

    const alerts = Array.from(nextMain.querySelectorAll(':scope > .alert'));
    const anchor = currentMain.querySelector('.dashboard-grid');
    alerts.forEach((alertEl) => {
        const cloned = document.importNode(alertEl, true);
        if (anchor) {
            currentMain.insertBefore(cloned, anchor);
        } else {
            currentMain.prepend(cloned);
        }
    });

    return alerts;
};

const showInlineError = (errorEl, title, htmlOrText, isWarning = false, isHtml = false) => {
    if (!errorEl) return;
    errorEl.classList.toggle('is-warning', isWarning);

    const head = document.createElement('div');
    head.className = 'inline-error-head';
    head.textContent = (isWarning ? '! ' : '✕ ') + title;

    const body = document.createElement('div');
    body.className = 'inline-error-body';
    if (isHtml) {
        body.innerHTML = htmlOrText;
    } else {
        body.textContent = htmlOrText;
    }

    errorEl.replaceChildren(head, body);
    errorEl.hidden = false;
};

document.querySelectorAll('form[data-inline-loading-form]').forEach((form) => {
    const submitBtn = form.querySelector('[data-loading-btn]');
    const resultArea = document.getElementById(form.getAttribute('data-result-area'));
    const orbEl = document.getElementById(form.getAttribute('data-orb-id'));
    const errorEl = document.getElementById(form.getAttribute('data-error-id'));
    const contentEl = document.getElementById(form.getAttribute('data-content-id'));
    const initFnName = form.getAttribute('data-init-fn');

    if (!submitBtn || !orbEl || !contentEl) return;

    const labelEl = submitBtn.querySelector('.btn-label');
    const arrowEl = submitBtn.querySelector('.arrow-right');
    const stopIconEl = submitBtn.querySelector('.btn-stop-icon');
    const orbTitleEl = orbEl.querySelector('[data-orb-title]');
    const orbDescEl = orbEl.querySelector('[data-orb-desc]');
    const orbStageEl = orbEl.querySelector('.orb-stage');
    const orbRippleEl = orbEl.querySelector('.orb-ripple');

    if (orbStageEl && orbStageEl.dataset.interactiveBound !== 'true') {
        orbStageEl.dataset.interactiveBound = 'true';
        const triggerOrbPulse = () => {
            orbStageEl.classList.remove('is-tapped');
            void orbStageEl.offsetWidth;
            orbStageEl.classList.add('is-tapped');
            setTimeout(() => orbStageEl.classList.remove('is-tapped'), 340);

            if (orbRippleEl) {
                orbRippleEl.classList.remove('is-pulsing');
                void orbRippleEl.offsetWidth;
                orbRippleEl.classList.add('is-pulsing');
            }
        };

        orbStageEl.addEventListener('click', triggerOrbPulse);
        orbStageEl.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                triggerOrbPulse();
            }
        });
    }

    const defaultLabel = labelEl ? labelEl.textContent : 'Generate Diagram';
    const stopLabel = submitBtn.getAttribute('data-stop-label') || 'Stop Generating';
    const defaultOrbTitle = orbTitleEl ? orbTitleEl.textContent : 'ADAPt sedang berpikir...';
    const defaultOrbDesc = orbDescEl ? orbDescEl.textContent : '';

    let isProcessing = false;
    let abortController = null;

    const setStopMode = (active) => {
        isProcessing = active;
        submitBtn.classList.toggle('btn-stop', active);
        submitBtn.setAttribute('aria-busy', String(active));
        if (labelEl) labelEl.textContent = active ? stopLabel : defaultLabel;
        if (arrowEl) arrowEl.hidden = active;
        if (stopIconEl) stopIconEl.hidden = !active;
    };

    const resetOrbState = () => {
        orbEl.classList.remove('is-complete', 'is-hiding');
        orbEl.hidden = true;
        if (orbTitleEl) orbTitleEl.textContent = defaultOrbTitle;
        if (orbDescEl) orbDescEl.textContent = defaultOrbDesc;
    };

    form.addEventListener('submit', async (event) => {
        // Clicking "Stop Generating" aborts the active request and restores previous result
        if (isProcessing) {
            event.preventDefault();
            if (abortController) {
                abortController.abort();
            }
            return;
        }

        if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
            return;
        }

        event.preventDefault();
        abortController = new AbortController();
        setStopMode(true);

        if (errorEl) errorEl.hidden = true;
        contentEl.hidden = true;
        orbEl.classList.remove('is-complete', 'is-hiding');
        orbEl.hidden = false;

        if (resultArea) {
            resultArea.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        try {
            const response = await fetch(form.action, {
                method: (form.method || 'POST').toUpperCase(),
                body: new FormData(form),
                headers: { Accept: 'text/html' },
                credentials: 'same-origin',
                signal: abortController.signal,
            });

            const contentType = response.headers.get('content-type') || '';
            if (!contentType.includes('text/html')) {
                throw new Error('Respons server tidak valid.');
            }

            const html = await response.text();
            const parsedDoc = new DOMParser().parseFromString(html, 'text/html');

            // Refresh CSRF token if returned in HTML
            const nextToken = parsedDoc.querySelector('input[name="_token"]')?.value;
            const currentToken = form.querySelector('input[name="_token"]');
            if (nextToken && currentToken) {
                currentToken.value = nextToken;
            }

            const nextContentEl = parsedDoc.getElementById(contentEl.id);
            const nextMainEl = parsedDoc.querySelector('main.page-content');
            const parsedAlerts = nextMainEl ? Array.from(nextMainEl.querySelectorAll(':scope > .alert')) : [];

            if (!response.ok || !nextContentEl) {
                throw new Error('Gagal memproses permintaan di server (HTTP ' + response.status + ').');
            }

            const hasRenderedResult = nextContentEl.innerHTML.trim().length > 0;

            if (hasRenderedResult) {
                syncPageAlerts(parsedDoc);

                // Smoothly finish orb into Checkmark, then show new diagram in the exact same area
                orbEl.classList.add('is-complete');
                if (orbTitleEl) orbTitleEl.textContent = 'Proses selesai';
                if (orbDescEl) orbDescEl.textContent = 'Menampilkan hasil pada area diagram.';

                setTimeout(() => {
                    orbEl.classList.add('is-hiding');
                    setTimeout(() => {
                        resetOrbState();
                        contentEl.innerHTML = nextContentEl.innerHTML;
                        contentEl.hidden = false;

                        if (parsedDoc.title) document.title = parsedDoc.title;
                        if (response.redirected && response.url) {
                            window.history.replaceState(null, '', response.url);
                        }
                        if (initFnName && typeof window[initFnName] === 'function') {
                            window[initFnName]();
                        }
                        setStopMode(false);
                        abortController = null;
                    }, 240);
                }, 520);
                return;
            }

            // Clear stale top alerts so the message displays cleanly once inside the diagram result area
            const currentMainEl = document.querySelector('main.page-content');
            if (currentMainEl) {
                currentMainEl.querySelectorAll(':scope > .alert').forEach((el) => el.remove());
            }

            // Guardrail / needs_clarification / validation warning without diagram output
            resetOrbState();
            contentEl.hidden = false;

            const firstAlert = parsedAlerts.find((el) => el.classList.contains('alert-error') || el.classList.contains('alert-warning'));
            if (firstAlert) {
                const isWarning = firstAlert.classList.contains('alert-warning');
                const bodyNode = firstAlert.querySelector('div:last-child');
                showInlineError(
                    errorEl,
                    isWarning ? 'Memerlukan Klarifikasi' : 'Permintaan Tidak Dapat Diproses',
                    bodyNode ? bodyNode.innerHTML : firstAlert.textContent.trim(),
                    isWarning,
                    true
                );
            } else {
                showInlineError(
                    errorEl,
                    'Pemrosesan Tidak Menghasilkan Diagram',
                    'Periksa kembali masukan Anda dan coba ulangi.',
                    true
                );
            }

            setStopMode(false);
            abortController = null;
        } catch (err) {
            if (err && err.name === 'AbortError') {
                // Stopped by user: restore previous result area cleanly
                resetOrbState();
                contentEl.hidden = false;
                setStopMode(false);
                abortController = null;
                return;
            }

            resetOrbState();
            contentEl.hidden = false;
            showInlineError(
                errorEl,
                'Terjadi Kesalahan Pemrosesan',
                'Layanan gagal menyelesaikan permintaan saat ini. Narasi Anda tetap tersimpan—silakan periksa masukan atau coba lagi.',
                false
            );
            setStopMode(false);
            abortController = null;
        }
    });

    window.addEventListener('pageshow', () => {
        resetOrbState();
        contentEl.hidden = false;
        setStopMode(false);
    });
});
