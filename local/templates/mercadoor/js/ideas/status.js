// Смена статуса идеи. Список получают только администраторы, остальным сервер отвечает 403
(function () {
    async function init() {
        const box = document.querySelector('[data-idea-status]');
        if (!box) return;
        const id = box.dataset.ideaStatus;
        const url = '/content/ideas/ajax/status/';

        const response = await fetch(`${url}?id=${id}`, {cache: 'no-store'});
        if (!response.ok) return;
        const data = await response.json();
        let current = data.current;

        const select = document.createElement('select');
        select.className = 'form-select form-select-sm idea-status-select';
        select.setAttribute('aria-label', 'Статус идеи');
        if (!current) select.add(new Option('Без статуса', '0', true, true));
        data.options.forEach((o) => select.add(new Option(o.name, o.id, false, o.id === current)));
        box.append(select);

        select.addEventListener('change', async () => {
            select.disabled = true;
            try {
                const result = await fetch(url, {method: 'POST', body: new URLSearchParams({id, status: select.value, sessid: data.sessid})});
                const answer = await result.json();
                if (!result.ok) throw new Error(answer.error);
                current = Number(select.value);
                const label = document.querySelector(`[data-idea-status-label="${id}"]`);
                label.textContent = answer.label;
                label.classList.remove('d-none');
            } catch (error) {
                select.value = String(current);
                alert(error.message || 'Не удалось сменить статус');
            } finally {
                select.disabled = false;
            }
        });
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();
