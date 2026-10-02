<?php
$asset = \Bitrix\Main\Page\Asset::getInstance();
$asset->getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/libs/sceditor-3.2.1/minified/sceditor.min.js");
$asset->getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/libs/sceditor-3.2.1/minified/jquery.sceditor.bbcode.min.js");
$asset->getInstance()->addCss(SITE_TEMPLATE_PATH."/assets/libs/sceditor-3.2.1/minified/themes/custom.min.css");

$asset->getInstance()->addJs(SITE_TEMPLATE_PATH."/js/comments/comments.js");
//$asset->getInstance()->addCss(SITE_TEMPLATE_PATH."/js/comments/comments.css");
?>
<div class="block-comments mt-5 mb-5">
    <a name="block-comments-anchor"></a>
    <h3>Комментарии</h3>
    <div class="block-comments-list" data-entity-type="iblock-element" data-entity-id="<?=$arParams['ID']?>"></div>
    <?php if($USER->IsAuthorized()) { ?>
    <div class="block-comments-form-container">
        <?php
        $app = \Kimet\Trade\Application::getInstance();
        $photoSrc = $app->getCurrentUserPersonalPhoto();
        ?>
        <div class="d-flex align-items-center mt-2">
            <a class="btn btn-outline-secondary btn-sm comments-btn-add rounded-5 d-flex align-items-center <?=($photoSrc) ? 'ps-2 pe-4' : 'ps-4 pe-4'?>" href="#" onclick="return false;">
                <?php if($photoSrc) { ?>
                <span class="me-2">
                    <img src="<?=$photoSrc?>" alt="Добавить комментарий" class="rounded-circle" width="40" height="40">
                </span>
                <?php } ?>
                <span>Добавить комментарий</span>
            </a>
        </div>
        <div class="block-comments-form" data-id="0" data-entity-type="iblock-element" data-entity-id="<?=$arParams['ID']?>">
        </div>
    </div>
    <?php } else { ?>
        <div class="block-comments-form-container">
            <?php
            $app = \Kimet\Trade\Application::getInstance();
            $photoSrc = $app->getCurrentUserPersonalPhoto();
            ?>
            <div class="d-flex align-items-center mt-2">
                <button id="commentsAuthBtn" class="btn btn-outline-secondary btn-sm comments-btn-add rounded-5 d-flex align-items-center ps-4 pe-4">
                    <span>Добавить комментарий</span>
                </button>
            </div>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const commentsBtn = document.getElementById('commentsAuthBtn');
                    const dropdownButton = document.getElementById('dropdownAuthButton');

                    if (commentsBtn && dropdownButton) {
                        commentsBtn.addEventListener('click', function(e) {
                            e.preventDefault();
                            e.stopPropagation();

                            const dropdownInstance = bootstrap.Dropdown.getInstance(dropdownButton) || new bootstrap.Dropdown(dropdownButton);
                            dropdownInstance.show();
                        });
                    }
                });
            </script>
            <script type="text/javascript">

            </script>
        </div>
    <?php } ?>
</div>