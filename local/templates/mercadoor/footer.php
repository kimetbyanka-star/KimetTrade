<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
        </div>
        <footer>
            <div class="row">
                <div class="col-6 col-md">&copy; 2025 Mercadoor</div>

                <div class="col-6 col-md-auto text-end">
                    <a href="mailto: info@mercadoor.ru">info@mercadoor.ru</a>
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
        </footer>
    </div>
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
            })
        });
    </script>
</body>
</html>
<?php
if($APPLICATION->GetProperty("not_show_h1") !== "Y") {
    if ($APPLICATION->GetTitle()) $APPLICATION->SetPageProperty("h1", "<h1>" . $APPLICATION->GetTitle() . "</h1>");
}
?>