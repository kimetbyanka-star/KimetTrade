<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
            <?php if ($APPLICATION->GetDirProperty('right_menu') === 'Y' && $USER->IsAdmin()): ?>
            </div><aside class="col-md-3">
                <?php $APPLICATION->IncludeComponent("bitrix:menu", "right", ["ROOT_MENU_TYPE" => "right", "MAX_LEVEL" => "1", "USE_EXT" => "N", "MENU_CACHE_TYPE" => "N"]); ?>
            </aside></div></div>
            <?php endif; ?>
        </div>
    </div>
    <div class="container">
        <div class="mt-4 mb-4 adv-yandex">
            <!-- Yandex.RTB R-A-20292804-2 -->
            <div id="yandex_rtb_R-A-20292804-2"></div>
            <script>
                window.yaContextCb.push(() => {
                    Ya.Context.AdvManager.render({
                        "blockId": "R-A-20292804-2",
                        "renderTo": "yandex_rtb_R-A-20292804-2",
                        "type": "feed"
                    })
                })
            </script>
        </div>
    </div>
    <footer class="bg-dark text-white"><div class="container">
        <div class="row">
            <div class="col-6 col-md">
                <h6>Инвестиции</h6>
                <div><a href="/fonds/" class="text-secondary">Акции</a></div>
                <div><a href="/bonds/ofz/" class="text-secondary">Облигации</a></div>
                <div><a href="/realty/sales/moskva-gorod/moskva/" class="text-secondary">Недвижимость</a></div>
            </div>
            <div class="col-6 col-md">
                <h6>Информация</h6>
                <div><a href="/blog/" class="text-secondary">Блог</a></div>
                <div><a href="/prices/" class="text-secondary">Инфляция</a></div>
                <div><a href="/realty/stats/" class="text-secondary">&laquo;Запасы&raquo; недвижимости</a></div>
                <div><a href="/loto/stats/" class="text-secondary">Лото.Статистика</a></div>
            </div>
            <div class="col-12 col-md-auto text-end">
                &copy; 2025 - <?=date("Y")?> Mercadoor<br />
                <a href="mailto: info@mercadoor.ru" class="text-white">info@mercadoor.ru</a>
                <?php if(false) { ?><br />
                <!-- Yandex.Metrika informer -->
                <a href="https://metrika.yandex.ru/stat/?id=105676545&amp;from=informer" target="_blank" rel="nofollow">
                    <img src="https://informer.yandex.ru/informer/105676545/3_1_FFFFFFFF_EFEFEFFF_0_pageviews"
                         style="width:88px; height:31px; border:0;"
                         alt="Яндекс.Метрика"
                         title="Яндекс.Метрика: данные за сегодня (просмотры, визиты и уникальные посетители)"
                         class="ym-advanced-informer" data-cid="105676545" data-lang="ru"/>
                </a>
                <!-- /Yandex.Metrika informer -->
                <?php } ?>
            </div>
        </div>
    </div></footer>
<script type="text/javascript">
    $(document).ready(function () {

        const actions = new PageActions('.page-actions');
        actions.init();

        up({
            bottom: '20px',
            right: '20px',
            width: '45px',
            height: '45px',
            bg: 'green',
            src: '/local/templates/mercadoor/assets/libs/up-btn/chevron-up-solid.svg',
            whenShow: 400,
            circle: true
        });

        function addClassBasedOnWidth() {

            const width = window.innerWidth;
            if (width < 768) $('body').addClass('mobile');
            else $('body').removeClass('mobile');
        }

        window.onload = addClassBasedOnWidth;
        window.onresize = addClassBasedOnWidth;
    });
</script>
</body>
</html>
<?php
if($APPLICATION->GetProperty("not_show_h1") !== "Y") {
    if ($APPLICATION->GetProperty("h1")) $APPLICATION->SetPageProperty("h1", "<h1>" . $APPLICATION->GetProperty("h1") . "</h1>");
    else if ($APPLICATION->GetTitle()) $APPLICATION->SetPageProperty("h1", "<h1>" . $APPLICATION->GetTitle() . "</h1>");
}
?>