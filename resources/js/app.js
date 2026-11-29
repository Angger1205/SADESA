(function () {
    const instances = new Map();
    let activeInstance = null;
    let menuCounter = 0;

    function createChevronIcon() {
        const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        svg.setAttribute('class', 'sadesa-select-chevron');
        svg.setAttribute('fill', 'none');
        svg.setAttribute('stroke', 'currentColor');
        svg.setAttribute('viewBox', '0 0 24 24');
        svg.setAttribute('aria-hidden', 'true');

        const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        path.setAttribute('stroke-linecap', 'round');
        path.setAttribute('stroke-linejoin', 'round');
        path.setAttribute('stroke-width', '2.5');
        path.setAttribute('d', 'M19 9l-7 7-7-7');
        svg.appendChild(path);

        return svg;
    }

    function createCheckIcon() {
        const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        svg.setAttribute('class', 'w-4 h-4 shrink-0 text-desa-action');
        svg.setAttribute('fill', 'none');
        svg.setAttribute('stroke', 'currentColor');
        svg.setAttribute('viewBox', '0 0 24 24');
        svg.setAttribute('aria-hidden', 'true');

        const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        path.setAttribute('stroke-linecap', 'round');
        path.setAttribute('stroke-linejoin', 'round');
        path.setAttribute('stroke-width', '2.5');
        path.setAttribute('d', 'M5 13l4 4L19 7');
        svg.appendChild(path);

        return svg;
    }

    function closeActive(returnFocus) {
        if (!activeInstance) return;
        const inst = activeInstance;
        activeInstance = null;

        inst.menu.classList.remove('is-open');
        inst.trigger.classList.remove('is-open');
        inst.trigger.setAttribute('aria-expanded', 'false');

        if (returnFocus && typeof inst.trigger.focus === 'function') {
            inst.trigger.focus();
        }
    }

    function positionMenu(inst) {
        const rect = inst.trigger.getBoundingClientRect();
        const spaceBelow = window.innerHeight - rect.bottom;
        const spaceAbove = rect.top;
        const maxMenuHeight = 248;
        const flipUp = spaceBelow < maxMenuHeight && spaceAbove > spaceBelow;

        inst.menu.style.width = rect.width + 'px';
        inst.menu.style.left = rect.left + 'px';

        if (flipUp) {
            inst.menu.classList.add('is-flipped');
            inst.menu.style.top = 'auto';
            inst.menu.style.bottom = (window.innerHeight - rect.top + 6) + 'px';
            inst.menu.style.maxHeight = Math.max(120, Math.min(maxMenuHeight, spaceAbove - 12)) + 'px';
        } else {
            inst.menu.classList.remove('is-flipped');
            inst.menu.style.bottom = 'auto';
            inst.menu.style.top = (rect.bottom + 6) + 'px';
            inst.menu.style.maxHeight = Math.max(120, Math.min(maxMenuHeight, spaceBelow - 12)) + 'px';
        }
    }

    function openInstance(inst) {
        if (inst.select.disabled) return;
        if (activeInstance && activeInstance !== inst) {
            closeActive(false);
        }

        inst.syncOptions();
        positionMenu(inst);

        activeInstance = inst;
        inst.menu.classList.add('is-open');
        inst.trigger.classList.add('is-open');
        inst.trigger.setAttribute('aria-expanded', 'true');

        const selectedBtn = inst.menu.querySelector('.sadesa-select-option.is-selected:not(:disabled)');
        if (selectedBtn) {
            selectedBtn.scrollIntoView({ block: 'nearest' });
        }
    }

    function enhanceSelect(select) {
        if (!select || select.tagName !== 'SELECT') return;
        if (select.multiple || select.hasAttribute('data-native-select')) return;
        if (select.dataset.sadesaEnhanced === '1') return;

        select.dataset.sadesaEnhanced = '1';

        const wrap = document.createElement('div');
        wrap.className = 'sadesa-select-wrap';
        if (select.classList.contains('w-full')) {
            wrap.classList.add('is-full');
        }

        const sizingTokens = Array.from(select.classList).filter(function (cls) {
            return /^(sm:|md:|lg:|xl:)?w-/.test(cls) || /^(flex-|grow|shrink)/.test(cls);
        });
        sizingTokens.forEach(function (cls) {
            wrap.classList.add(cls);
        });

        select.parentNode.insertBefore(wrap, select);
        wrap.appendChild(select);

        select.classList.add('sadesa-select-native');
        select.setAttribute('tabindex', '-1');
        select.setAttribute('aria-hidden', 'true');

        menuCounter++;
        const menuId = 'sadesa-select-menu-' + menuCounter;

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'sadesa-select-trigger';
        if (select.classList.contains('bg-white')) {
            trigger.classList.add('is-surface-white');
        }
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');
        trigger.setAttribute('aria-controls', menuId);
        if (select.disabled) {
            trigger.disabled = true;
        }

        const labelEl = select.id
            ? document.querySelector('label[for="' + CSS.escape(select.id) + '"]')
            : null;
        if (labelEl) {
            if (!labelEl.id) {
                labelEl.id = 'sadesa-label-' + menuCounter;
            }
            trigger.setAttribute('aria-labelledby', labelEl.id);
        }

        const valueSpan = document.createElement('span');
        valueSpan.className = 'sadesa-select-value';
        trigger.appendChild(valueSpan);
        trigger.appendChild(createChevronIcon());
        wrap.appendChild(trigger);

        const menu = document.createElement('div');
        menu.id = menuId;
        menu.className = 'sadesa-select-menu';
        menu.setAttribute('role', 'listbox');
        if (labelEl && labelEl.id) {
            menu.setAttribute('aria-labelledby', labelEl.id);
        }

        const portalHost = select.closest('dialog') || document.body;
        portalHost.appendChild(menu);

        let optionButtons = [];

        function updateTriggerText() {
            const selectedOption = select.options[select.selectedIndex] || select.options[0];
            const text = selectedOption ? selectedOption.textContent.trim() : '-';
            valueSpan.textContent = text;
            const isEmpty = !selectedOption || selectedOption.value === '';
            valueSpan.classList.toggle('is-placeholder', isEmpty);
            trigger.disabled = select.disabled;
        }

        function appendOptionButton(opt, container) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'sadesa-select-option';
            btn.setAttribute('role', 'option');
            btn.dataset.value = opt.value;
            btn.disabled = opt.disabled;

            const isSelected = opt.value === select.value && select.selectedIndex >= 0 && select.options[select.selectedIndex] === opt;
            btn.setAttribute('aria-selected', isSelected ? 'true' : 'false');
            if (isSelected) {
                btn.classList.add('is-selected');
            }

            const textSpan = document.createElement('span');
            textSpan.textContent = opt.textContent.trim();
            btn.appendChild(textSpan);

            if (isSelected) {
                btn.appendChild(createCheckIcon());
            }

            btn.addEventListener('click', function () {
                if (opt.disabled) return;
                const changed = select.value !== opt.value;
                select.value = opt.value;
                updateTriggerText();
                closeActive(true);
                if (changed) {
                    select.dispatchEvent(new Event('input', { bubbles: true }));
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });

            container.appendChild(btn);
            optionButtons.push(btn);
        }

        function syncOptions() {
            menu.textContent = '';
            optionButtons = [];

            Array.from(select.children).forEach(function (child) {
                if (child.tagName === 'OPTGROUP') {
                    const groupLabel = document.createElement('div');
                    groupLabel.className = 'sadesa-select-group-label';
                    groupLabel.textContent = child.label || '';
                    menu.appendChild(groupLabel);

                    Array.from(child.children).forEach(function (opt) {
                        if (opt.tagName === 'OPTION') {
                            appendOptionButton(opt, menu);
                        }
                    });
                } else if (child.tagName === 'OPTION') {
                    appendOptionButton(child, menu);
                }
            });

            updateTriggerText();
        }

        const inst = {
            select: select,
            wrap: wrap,
            trigger: trigger,
            menu: menu,
            syncOptions: syncOptions,
            updateTriggerText: updateTriggerText,
            getEnabledButtons: function () {
                return optionButtons.filter(function (b) { return !b.disabled; });
            },
        };

        instances.set(select, inst);
        syncOptions();

        trigger.addEventListener('click', function (e) {
            e.stopPropagation();
            if (activeInstance === inst) {
                closeActive(false);
            } else {
                openInstance(inst);
            }
        });

        let typeBuffer = '';
        let typeTimer = null;

        trigger.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowDown' || e.key === 'ArrowUp' || e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                openInstance(inst);
                const enabled = inst.getEnabledButtons();
                if (enabled.length > 0) {
                    const current = enabled.find(function (b) { return b.classList.contains('is-selected'); }) || enabled[0];
                    current.focus();
                }
                return;
            }

            if (e.key.length === 1 && !e.ctrlKey && !e.metaKey && !e.altKey) {
                typeBuffer += e.key.toLowerCase();
                clearTimeout(typeTimer);
                typeTimer = setTimeout(function () { typeBuffer = ''; }, 500);

                const match = Array.from(select.options).find(function (opt) {
                    return !opt.disabled && opt.textContent.trim().toLowerCase().startsWith(typeBuffer);
                });
                if (match && select.value !== match.value) {
                    select.value = match.value;
                    updateTriggerText();
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                }
            }
        });

        menu.addEventListener('keydown', function (e) {
            const enabled = inst.getEnabledButtons();
            if (e.key === 'Escape') {
                e.preventDefault();
                closeActive(true);
                return;
            }
            if (e.key === 'Tab') {
                closeActive(false);
                return;
            }
            if (enabled.length === 0) return;

            const currentIndex = enabled.indexOf(document.activeElement);
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                const next = enabled[(currentIndex + 1) % enabled.length];
                next.focus();
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                const prev = enabled[(currentIndex - 1 + enabled.length) % enabled.length];
                prev.focus();
            } else if (e.key === 'Home') {
                e.preventDefault();
                enabled[0].focus();
            } else if (e.key === 'End') {
                e.preventDefault();
                enabled[enabled.length - 1].focus();
            }
        });

        select.addEventListener('focus', function () {
            trigger.focus();
        });

        select.addEventListener('change', function () {
            updateTriggerText();
        });
    }

    function initSadesaSelects(root) {
        const scope = root && typeof root.querySelectorAll === 'function' ? root : document;
        if (root && root.tagName === 'SELECT') {
            enhanceSelect(root);
            return;
        }
        scope.querySelectorAll('select').forEach(enhanceSelect);
    }

    document.addEventListener('click', function (e) {
        if (!activeInstance) return;
        if (!activeInstance.wrap.contains(e.target) && !activeInstance.menu.contains(e.target)) {
            closeActive(false);
        }
    });

    window.addEventListener('resize', function () {
        if (activeInstance) {
            closeActive(false);
        }
    });

    window.addEventListener('scroll', function (e) {
        if (!activeInstance) return;
        if (e.target && activeInstance.menu.contains(e.target)) return;
        positionMenu(activeInstance);
    }, true);

    function startObserver() {
        initSadesaSelects(document);

        if (!document.body || typeof MutationObserver !== 'function') return;
        const observer = new MutationObserver(function (mutations) {
            mutations.forEach(function (mutation) {
                mutation.addedNodes.forEach(function (node) {
                    if (node.nodeType === 1) {
                        initSadesaSelects(node);
                    }
                });
                mutation.removedNodes.forEach(function (node) {
                    if (node.nodeType !== 1) return;
                    instances.forEach(function (inst, select) {
                        if (!document.body.contains(select)) {
                            inst.menu.remove();
                            instances.delete(select);
                            if (activeInstance === inst) {
                                activeInstance = null;
                            }
                        }
                    });
                });
            });
        });

        observer.observe(document.body, { childList: true, subtree: true });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', startObserver);
    } else {
        startObserver();
    }

    window.initSadesaSelects = initSadesaSelects;
})();
