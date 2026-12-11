<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die(); ?>
<?php if ($arResult): ?>
    <div class="list-group">
        <?php foreach ($arResult as $item): ?>
            <a href="<?= htmlspecialcharsbx($item['LINK']) ?>"
               class="list-group-item list-group-item-action<?= $item['SELECTED'] ? ' active' : '' ?>"><?= $item['TEXT'] ?></a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
