<?php

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$data = json_decode(base64_decode($_REQUEST["data"]), true);

foreach($data as $action => $actionData) {

    if($action == "subscription") {

        ?>
        <?php if(!$USER->IsAuthorized()) { ?>
        <button type="button" class="btn btn-sm btn-outline-secondary popover" data-bs-toggle="popover" title="Подписка" data-bs-content="Для продолжения подписки требуется вход в систему.">Подписаться</button>
        <script type="text/javascript">
            var popover = new bootstrap.Popover(document.querySelector('.popover'), {
                trigger: 'focus'
            });
        </script>
        <?php } else {

            $uuid = false;
            $currentUser = \Bitrix\Main\Engine\CurrentUser::get();

            $arFilter = ["ID" => $currentUser->getId()];
            $arParams["SELECT"] = array("ID", "UF_TELEGRAM_UUID");
            $existUser = \CUser::GetList($by = "ID", $desc = "ASC", $arFilter, $arParams);
            if ($arUser = $existUser->Fetch()) $uuid = $arUser["UF_TELEGRAM_UUID"];

            $chat = \Kimet\Trade\Entities\Telegram\TelegramChatsTable::getList([
                "filter" => [
                    "UF_USER_ID" => $currentUser->getId()
                ]
            ])->fetchObject();
            ?>
            <button type="button" class="btn btn-sm btn-outline-secondary popover" data-bs-toggle="modal" data-bs-target="#subscribeModal">Подписаться</button>
            <div class="modal fade" id="subscribeModal" tabindex="-1" aria-labelledby="subscribeModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Подписка</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <?php if(empty($chat)) { ?>
                            <?php if(empty($uuid)) { ?>
                            <p>Сгенерируйте уникальный токен для подключения к Telegram-боту:</p>
                            <form id="tokenGenerateForm" action="/profile/subscriptions/ajax/token.php" method="post">
                                <input type="hidden" name="action" value="generate">
                            <?php } ?>
                                <div class="row mb-3">
                                    <label for="token" class="col-3 col-md-2 col-form-label text-end">Токен</label>
                                    <div class="col col-md-<?=(empty($uuid) ? "6" : "9")?>">
                                        <input type="text" readonly class="form-control" id="token" name="token" maxlength="50" value="<?=$uuid ? $uuid : ''?>">
                                    </div>
                                    <?php if(empty($uuid)) { ?>
                                    <div class="col col-md-3">
                                        <input type="submit" class="btn btn-primary" name="generate" value="Генерировать">
                                    </div>
                                    <?php } ?>
                                </div>
                            <?php if(empty($uuid)) { ?>
                            </form>
                            <?php } ?>
                            <?php } ?>
                            <?php if(empty($chat)) { ?>
                            <ol>
                                <li>Перейдите в Telegram-бот <a href="https://t.me/MercadoorBot" target="_blank">@MercadoorBot</a>.</li>
                                <li>Введите команду <strong>/attachUser</strong> и введите токен.</li>
                                <li>Перезагрузите страницу.</li>
                            </ol>
                            <?php } else {
                                ?>
                                <div class="subscribe-checkboxes">
                                <?php
                                foreach($actionData as $checkbox) {

                                    $typeCode = $checkbox["type"];
                                    $variantIds = $checkbox["variants"];

                                    $variants = \Bitrix\Iblock\Elements\ElementIndicatorVariantsTable::getList(
                                            [
                                                    'filter' => ['=ID' => $variantIds],
                                                    'select' => ['ID', 'NAME', 'CODE', 'INDICATOR.ELEMENT', 'TICKER.ELEMENT', 'PARAMS', 'UPDATE_PERIOD', 'UPDATED_DATATIME', 'BUTTON_TITLE']
                                            ]
                                    )->fetchCollection();

                                    $subscriptions = \Kimet\Trade\Entities\Telegram\TelegramSubscriptionsTable::getList([
                                            "select" => ["ID", "UF_ENTITY_ID"],
                                            "filter" => [
                                                    "UF_TYPE" => \Kimet\Trade\Entities\Telegram\TelegramSubscriptionsTable::typeIdByCode($typeCode),
                                                    "UF_USER" => $currentUser->getId(),
                                                    "UF_ENTITY_ID" => $variantIds
                                            ]
                                    ])->fetchCollection();

                                    $checkedVariantIds = [];
                                    if($subscriptions) {

                                        foreach($subscriptions as $subscription) {

                                            $checkedVariantIds[] = $subscription->getUfEntityId();
                                        }
                                    }

                                    foreach($variants as $variant) {

                                        $name = $variant->getButtonTitle()->getValue() ? $variant->getButtonTitle()->getValue() : $variant->getName();
                                        ?>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" data-type="<?=$typeCode?>"<?=(in_array($variant->getId(), $checkedVariantIds) ? " checked" : "")?> data-id="<?=$variant->getId()?>" type="checkbox" id="flexSwitchCheckDefault">
                                            <label class="form-check-label" for="flexSwitchCheckDefault"><?=$name?></label>
                                        </div>
                                        <?php
                                    }
                                }
                                ?></div><?php
                            } ?>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
    }
}