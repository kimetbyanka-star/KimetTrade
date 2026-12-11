(function () {
    const url = '/content/ideas/ajax/vote/';
    let state = {authorized: false, sessid: ''};

    function render(data) {
        state = data;
        Object.entries(data.items).forEach(([id, item]) => {
            document.querySelectorAll(`[data-idea-vote="${id}"]`).forEach((button) => {
                button.querySelector('.idea-vote-count').textContent = item.count;
                button.classList.toggle('is-voted', item.voted);
                button.setAttribute('aria-pressed', item.voted);
                button.title = item.voted ? 'Вы уже проголосовали' : 'Поддержать идею';
            });
        });
    }

    async function request(options, query = '') {
        const response = await fetch(url + query, {cache: 'no-store', ...options});
        const data = await response.json();
        if (!response.ok) throw new Error(data.error);
        render(data);
    }

    function load() {
        const ids = [...document.querySelectorAll('[data-idea-vote]')].map((b) => b.dataset.ideaVote);
        if (ids.length) request({}, '?ids=' + ids.join(',')).catch(console.error);
    }

    document.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-idea-vote]');
        if (!button || button.classList.contains('is-voted') || button.disabled) return;

        // Как в комментариях: открываем окно входа из шапки
        if (!state.authorized) {
            event.preventDefault();
            event.stopPropagation();
            window.scrollTo({top: 0, behavior: 'smooth'});
            document.getElementById('dropdownAuthButton')?.click();
            return;
        }

        button.disabled = true;
        try {
            await request({method: 'POST', body: new URLSearchParams({id: button.dataset.ideaVote, sessid: state.sessid})});
        } catch (error) {
            alert(error.message || 'Не удалось проголосовать');
        } finally {
            button.disabled = false;
        }
    });

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', load);
    else load();
})();
