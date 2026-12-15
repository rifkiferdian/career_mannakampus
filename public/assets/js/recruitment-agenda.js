(() => {
    'use strict';
    const form = document.querySelector('[data-agenda-participants]');
    if (!form) return;
    const filter = document.querySelector('[data-agenda-candidate-filter]');
    const all = form.querySelector('[data-agenda-select-all]');
    const count = form.querySelector('[data-agenda-selection-count]');
    const submit = form.querySelector('[data-agenda-add]');
    const tbody = form.querySelector('tbody');
    const selected = new Set([...form.querySelectorAll('input[name="application_ids[]"]:checked')].map(box => box.value));
    const boxes = () => [...tbody.querySelectorAll('input[name="application_ids[]"]')];
    const refresh = () => {
        const visible = boxes();
        visible.forEach(box => { box.checked = selected.has(box.value); });
        const checked = visible.filter(box => box.checked).length;
        count.textContent = `${selected.size} lamaran dipilih (termasuk di luar hasil pencarian)`;
        submit.textContent = selected.size ? `Proses lamaran terpilih (${selected.size})` : 'Proses lamaran terpilih';
        submit.disabled = selected.size === 0;
        all.checked = visible.length > 0 && checked === visible.length;
        all.indeterminate = checked > 0 && checked < visible.length;
        all.disabled = visible.length === 0;
    };
    all.addEventListener('change', () => {
        boxes().forEach(box => all.checked ? selected.add(box.value) : selected.delete(box.value));
        refresh();
    });
    tbody.addEventListener('change', event => {
        const box = event.target;
        if (!box.matches('input[name="application_ids[]"]')) return;
        box.checked ? selected.add(box.value) : selected.delete(box.value);
        refresh();
    });
    form.addEventListener('submit', () => {
        form.querySelectorAll('[data-agenda-selected-id]').forEach(input => input.remove());
        boxes().forEach(box => { box.disabled = true; });
        selected.forEach(id => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'application_ids[]';
            input.value = id;
            input.dataset.agendaSelectedId = '1';
            form.append(input);
        });
        submit.disabled = true;
        submit.textContent = 'Menyimpan peserta…';
    });
    if (filter) {
        const status = document.createElement('p');
        status.setAttribute('role', 'status');
        status.setAttribute('aria-live', 'polite');
        filter.after(status);
        let timer;
        let controller;
        let version = 0;
        const search = async () => {
            clearTimeout(timer);
            const requestVersion = ++version;
            controller?.abort();
            controller = new AbortController();
            const url = new URL(filter.action);
            new FormData(filter).forEach((value, key) => url.searchParams.set(key, value));
            status.textContent = 'Mencari pelamar…';
            tbody.setAttribute('aria-busy', 'true');
            try {
                const response = await fetch(url, { signal: controller.signal, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                if (!response.ok) throw new Error('Search failed');
                const page = new DOMParser().parseFromString(await response.text(), 'text/html');
                const result = page.querySelector('[data-agenda-participants] tbody');
                if (!result) throw new Error('Invalid response');
                if (requestVersion !== version) return;
                tbody.replaceChildren(...result.childNodes);
                refresh();
                status.textContent = `${boxes().length} lamaran ditemukan. Pilihan sebelumnya tetap tersimpan.`;
            } catch (error) {
                if (requestVersion === version && error.name !== 'AbortError') status.textContent = 'Pencarian gagal. Silakan coba lagi; pilihan Anda tetap tersimpan.';
            } finally {
                if (requestVersion === version) tbody.removeAttribute('aria-busy');
            }
        };
        filter.addEventListener('submit', event => { event.preventDefault(); search(); });
        filter.querySelector('[name="keyword"]').addEventListener('input', () => {
            clearTimeout(timer);
            ++version;
            controller?.abort();
            timer = setTimeout(search, 300);
        });
        filter.querySelector('[name="vacancy_id"]').addEventListener('change', search);
    }
    refresh();
})();