<dialog
    id="admin-detail-modal"
    aria-labelledby="detail-modal-title"
    class="sadesa-modal m-auto w-[92vw] max-w-xl rounded-2xl bg-white border border-desa-bright p-0 shadow-2xl backdrop:bg-desa-dark/50 backdrop:backdrop-blur-[2px]"
>
    <div class="bg-desa-soft border-b border-desa-bright px-5 py-4 flex items-start justify-between gap-3">
        <div class="min-w-0 space-y-1">
            <div class="flex flex-wrap items-center gap-2">
                <span
                    id="detail-modal-badge"
                    class="hidden inline-flex items-center px-2.5 py-0.5 rounded-full bg-white text-desa-action border border-desa-bright text-xs font-bold"
                ></span>
                <p id="detail-modal-subtitle" class="hidden text-xs font-bold text-desa-muted"></p>
            </div>
            <h2 id="detail-modal-title" class="text-base sm:text-lg font-extrabold text-desa-dark leading-snug">
                Detail Data
            </h2>
        </div>

        <button
            type="button"
            id="detail-modal-close"
            aria-label="Tutup jendela detail"
            class="shrink-0 min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-xl bg-white text-desa-dark border border-desa-bright hover:bg-desa-bright transition-colors cursor-pointer"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <div class="max-h-[65vh] overflow-y-auto p-5 space-y-4">
        <div id="detail-modal-image-wrap" class="hidden rounded-xl overflow-hidden border border-desa-bright bg-desa-mist">
            <img id="detail-modal-image" src="" alt="" class="w-full max-h-64 object-cover" />
        </div>

        <dl id="detail-modal-fields" class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm"></dl>
    </div>

    <div class="border-t border-desa-soft bg-desa-mist/60 px-5 py-3.5 flex flex-wrap items-center justify-end gap-2.5">
        <a
            id="detail-modal-link"
            href="#"
            target="_blank"
            rel="noopener noreferrer"
            class="hidden min-h-[44px] inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-desa-action text-white text-xs font-bold hover:bg-desa-dark transition-colors"
        >
            <span id="detail-modal-link-label">Buka Halaman</span>
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
            </svg>
        </a>

        <button
            type="button"
            id="detail-modal-close-footer"
            class="min-h-[44px] inline-flex items-center justify-center px-4 py-2 rounded-xl bg-white text-desa-dark border border-desa-bright text-xs font-bold hover:bg-desa-soft transition-colors cursor-pointer"
        >
            Tutup
        </button>
    </div>
</dialog>

<script>
    (function () {
        const dialog = document.getElementById('admin-detail-modal');
        if (!dialog || typeof dialog.showModal !== 'function') return;

        const titleEl = document.getElementById('detail-modal-title');
        const subtitleEl = document.getElementById('detail-modal-subtitle');
        const badgeEl = document.getElementById('detail-modal-badge');
        const imageWrap = document.getElementById('detail-modal-image-wrap');
        const imageEl = document.getElementById('detail-modal-image');
        const fieldsEl = document.getElementById('detail-modal-fields');
        const linkEl = document.getElementById('detail-modal-link');
        const linkLabelEl = document.getElementById('detail-modal-link-label');
        const closeBtn = document.getElementById('detail-modal-close');
        const closeFooterBtn = document.getElementById('detail-modal-close-footer');
        let lastTrigger = null;

        function closeModal() {
            if (dialog.open) {
                dialog.close();
            }
            if (lastTrigger && typeof lastTrigger.focus === 'function') {
                lastTrigger.focus();
            }
        }

        document.addEventListener('click', function (event) {
            const trigger = event.target.closest('[data-detail-trigger]');
            if (!trigger) return;

            let payload = null;
            try {
                payload = JSON.parse(trigger.getAttribute('data-detail') || '{}');
            } catch (e) {
                return;
            }

            lastTrigger = trigger;
            titleEl.textContent = payload.title || 'Detail Data';

            if (payload.subtitle) {
                subtitleEl.textContent = payload.subtitle;
                subtitleEl.classList.remove('hidden');
            } else {
                subtitleEl.textContent = '';
                subtitleEl.classList.add('hidden');
            }

            if (payload.badge) {
                badgeEl.textContent = payload.badge;
                badgeEl.classList.remove('hidden');
            } else {
                badgeEl.textContent = '';
                badgeEl.classList.add('hidden');
            }

            if (payload.image) {
                imageEl.src = payload.image;
                imageEl.alt = payload.title || 'Lampiran gambar';
                imageWrap.classList.remove('hidden');
            } else {
                imageEl.removeAttribute('src');
                imageEl.alt = '';
                imageWrap.classList.add('hidden');
            }

            fieldsEl.textContent = '';
            const fields = Array.isArray(payload.fields) ? payload.fields : [];
            fields.forEach(function (item) {
                const card = document.createElement('div');
                card.className = 'rounded-xl bg-desa-mist border border-desa-soft p-3' + (item.full ? ' sm:col-span-2' : '');

                const dt = document.createElement('dt');
                dt.className = 'text-xs font-bold text-desa-muted';
                dt.textContent = item.label || '-';

                const dd = document.createElement('dd');
                dd.className = 'mt-1 text-sm font-semibold text-desa-dark whitespace-pre-line break-words';
                dd.textContent = item.value !== null && item.value !== undefined && String(item.value).trim() !== '' ? String(item.value) : '-';

                card.appendChild(dt);
                card.appendChild(dd);
                fieldsEl.appendChild(card);
            });

            if (payload.link) {
                linkEl.href = payload.link;
                linkLabelEl.textContent = payload.linkLabel || 'Buka Halaman';
                if (payload.sameTab) {
                    linkEl.removeAttribute('target');
                    linkEl.removeAttribute('rel');
                } else {
                    linkEl.setAttribute('target', '_blank');
                    linkEl.setAttribute('rel', 'noopener noreferrer');
                }
                linkEl.classList.remove('hidden');
            } else {
                linkEl.href = '#';
                linkEl.classList.add('hidden');
            }

            dialog.showModal();
        });

        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (closeFooterBtn) closeFooterBtn.addEventListener('click', closeModal);

        dialog.addEventListener('click', function (event) {
            if (event.target === dialog) {
                closeModal();
            }
        });
    })();
</script>
