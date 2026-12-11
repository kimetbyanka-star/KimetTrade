<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die(); ?>
<?php if ($arResult): ?>
    <div class="list-group">
        <?php foreach ($arResult as $item): ?>
            <a href="<?= htmlspecialcharsbx($item['LINK']) ?>"
               class="list-group-item list-group-item-action<?= $item['SELECTED'] ? ' active' : '' ?>"><?= $item['TEXT'] ?>
                <?php if ($item['LINK'] === '/manager/news/'): ?>
                    <span id="news-count-badge" class="badge rounded-pill bg-danger position-absolute top-0 end-0 translate-middle-y d-none" style="z-index: 3"></span>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<script>
(function () {
    const badge = document.getElementById('news-count-badge');
    if (!badge) return;

    async function update() {
        if (document.hidden) return;
        try {
            const response = await fetch('/manager/news/ajax/count.php', {cache: 'no-store'});
            if (!response.ok) return;
            const {count} = await response.json();
            badge.textContent = count;
            badge.classList.toggle('d-none', !count);
        } catch (e) {
            // Сеть недоступна: попробуем в следующий раз
        }
    }

    update();
    setInterval(update, 15000);
})();
</script>
