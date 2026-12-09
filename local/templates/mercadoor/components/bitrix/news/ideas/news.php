<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

use Kimet\Trade\Application;

/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);
?>
<div class="d-flex flex-wrap flex-row-reverse mb-3">
	<button<?php if(!$USER->IsAuthorized()) { ?> id="ideaAuthBtn"<?php } ?> type="button" class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#addIdeaModal">Новая идея</button>
</div>
<p>Данная страница предназначена для сбора предложений по улучшению продуктов, процессов и сервисов. Заполните поля, чтобы ваша инициатива попала в общую базу идей, где её рассмотрят профильные эксперты. Чем конкретнее вы опишете проблему и ожидаемый результат, тем выше шансы на быструю реализацию.</p>

<?if($arParams["USE_RSS"]=="Y"):?>
	<?
	if(method_exists($APPLICATION, 'addheadstring'))
		$APPLICATION->AddHeadString('<link rel="alternate" type="application/rss+xml" title="'.$arResult["FOLDER"].$arResult["URL_TEMPLATES"]["rss"].'" href="'.$arResult["FOLDER"].$arResult["URL_TEMPLATES"]["rss"].'" />');
	?>
<?endif?>

<?if($arParams["USE_SEARCH"]=="Y"):?>
	<?$APPLICATION->IncludeComponent(
		"bitrix:search.form",
		"flat",
		Array(
			"PAGE" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["search"]
		),
		$component
	);?>
<?endif?>

<?if($arParams["USE_FILTER"]=="Y"):?>
<?$APPLICATION->IncludeComponent(
	"bitrix:catalog.filter",
	"flat",
	Array(
		"IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
		"IBLOCK_ID" => $arParams["IBLOCK_ID"],
		"FILTER_NAME" => $arParams["FILTER_NAME"],
		"FIELD_CODE" => $arParams["FILTER_FIELD_CODE"],
		"PROPERTY_CODE" => $arParams["FILTER_PROPERTY_CODE"],
		"CACHE_TYPE" => $arParams["CACHE_TYPE"],
		"CACHE_TIME" => $arParams["CACHE_TIME"],
		"CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
		"PAGER_PARAMS_NAME" => $arParams["PAGER_PARAMS_NAME"],
	),
	$component
);
?>
<?endif?>

<?$APPLICATION->IncludeComponent(
	"bitrix:news.list",
	"ideas",
	Array(
		"IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
		"IBLOCK_ID" => $arParams["IBLOCK_ID"],
		"NEWS_COUNT" => $arParams["NEWS_COUNT"],

		"SORT_BY1" => $arParams["SORT_BY1"],
		"SORT_ORDER1" => $arParams["SORT_ORDER1"],
		"SORT_BY2" => $arParams["SORT_BY2"],
		"SORT_ORDER2" => $arParams["SORT_ORDER2"],

		"FILTER_NAME" => $arParams["FILTER_NAME"],
		"FIELD_CODE" => $arParams["LIST_FIELD_CODE"],
		"PROPERTY_CODE" => $arParams["LIST_PROPERTY_CODE"],
		"CHECK_DATES" => $arParams["CHECK_DATES"],
		"IBLOCK_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["news"],
		"SECTION_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["section"],
		"DETAIL_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["detail"],
		"SEARCH_PAGE" => ($arParams["USE_SEARCH"] == "Y" ? $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["search"] : ''),

		"CACHE_TYPE" => $arParams["CACHE_TYPE"],
		"CACHE_TIME" => $arParams["CACHE_TIME"],
		"CACHE_FILTER" => $arParams["CACHE_FILTER"],
		"CACHE_GROUPS" => $arParams["CACHE_GROUPS"],

		"PREVIEW_TRUNCATE_LEN" => $arParams["PREVIEW_TRUNCATE_LEN"],
		"ACTIVE_DATE_FORMAT" => $arParams["LIST_ACTIVE_DATE_FORMAT"],
		"SET_TITLE" => $arParams["SET_TITLE"],
		"SET_BROWSER_TITLE" => "Y",
		"SET_META_KEYWORDS" => "Y",
		"SET_META_DESCRIPTION" => "Y",
		"MESSAGE_404" => $arParams["MESSAGE_404"],
		"SET_STATUS_404" => $arParams["SET_STATUS_404"],
		"SHOW_404" => $arParams["SHOW_404"],
		"FILE_404" => $arParams["FILE_404"],
		"SET_LAST_MODIFIED" => $arParams["SET_LAST_MODIFIED"],
		"INCLUDE_IBLOCK_INTO_CHAIN" => $arParams["INCLUDE_IBLOCK_INTO_CHAIN"],
		"ADD_SECTIONS_CHAIN" => "N",
		"HIDE_LINK_WHEN_NO_DETAIL" => $arParams["HIDE_LINK_WHEN_NO_DETAIL"],

		"PARENT_SECTION" => "",
		"PARENT_SECTION_CODE" => "",
		"INCLUDE_SUBSECTIONS" => "Y",

		"DISPLAY_DATE" => $arParams["DISPLAY_DATE"],
		"DISPLAY_NAME" => "Y",
		"DISPLAY_PICTURE" => $arParams["DISPLAY_PICTURE"],
		"DISPLAY_PREVIEW_TEXT" => $arParams["DISPLAY_PREVIEW_TEXT"],
		"MEDIA_PROPERTY" => $arParams["MEDIA_PROPERTY"],
		"SLIDER_PROPERTY" => $arParams["SLIDER_PROPERTY"],

		"PAGER_TEMPLATE" => $arParams["PAGER_TEMPLATE"],
		"DISPLAY_TOP_PAGER" => $arParams["DISPLAY_TOP_PAGER"],
		"DISPLAY_BOTTOM_PAGER" => $arParams["DISPLAY_BOTTOM_PAGER"],
		"PAGER_TITLE" => $arParams["PAGER_TITLE"],
		"PAGER_SHOW_ALWAYS" => $arParams["PAGER_SHOW_ALWAYS"],
		"PAGER_DESC_NUMBERING" => $arParams["PAGER_DESC_NUMBERING"],
		"PAGER_DESC_NUMBERING_CACHE_TIME" => $arParams["PAGER_DESC_NUMBERING_CACHE_TIME"],
		"PAGER_SHOW_ALL" => $arParams["PAGER_SHOW_ALL"],
		"PAGER_BASE_LINK_ENABLE" => $arParams["PAGER_BASE_LINK_ENABLE"],
		"PAGER_BASE_LINK" => $arParams["PAGER_BASE_LINK"],
		"PAGER_PARAMS_NAME" => $arParams["PAGER_PARAMS_NAME"],

		"USE_RATING" => $arParams["USE_RATING"],
		"DISPLAY_AS_RATING" => $arParams["DISPLAY_AS_RATING"],
		"MAX_VOTE" => $arParams["MAX_VOTE"],
		"VOTE_NAMES" => $arParams["VOTE_NAMES"],

		"USE_SHARE" => $arParams["LIST_USE_SHARE"],
		"SHARE_HIDE" => $arParams["SHARE_HIDE"],
		"SHARE_TEMPLATE" => $arParams["SHARE_TEMPLATE"],
		"SHARE_HANDLERS" => $arParams["SHARE_HANDLERS"],
		"SHARE_SHORTEN_URL_LOGIN" => $arParams["SHARE_SHORTEN_URL_LOGIN"],
		"SHARE_SHORTEN_URL_KEY" => $arParams["SHARE_SHORTEN_URL_KEY"],

		"TEMPLATE_THEME" => $arParams["TEMPLATE_THEME"],
	),
	$component
);?>
<?php if($USER->IsAuthorized()) { ?>
	<div class="modal fade right" id="addIdeaModal" tabindex="-1" aria-labelledby="addIdeaModalLabel" aria-hidden="true" style="display: none;">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Добавить новую идею</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<form class="ajax-form" method="post" action="/content/ideas/ajax/add/">
						<div class="form-result d-none"></div>
						<div class="form-body">
							<div class="form-inputs">
								<div class="form-input">
									<div class="d-none alert alert-danger mb-0 border-danger border-bottom-0 rounded-0 rounded-top" data-errors="title"></div>
									<div class="mb-3 rounded-bottom" data-input="title">
										<label for="title" class="form-label">Название идеи</label>
										<input type="text" data-reset="Y" data-name="title" class="form-control" id="title" name="title" placeholder="" required>
									</div>
								</div>
								<div class="form-input">
									<div class="d-none alert alert-danger mb-0 border-danger border-bottom-0 rounded-0 rounded-top" data-errors="content"></div>
									<div class="mb-3 rounded-bottom" data-input="content">
										<label for="content" class="form-label">Опишите вашу идею</label>
										<textarea type="text" data-reset="Y" data-name="content" class="form-control" id="content" name="content" placeholder="" rows="11" required></textarea>
									</div>
								</div>
							</div>
							<button type="submit" class="btn btn-outline-success mt-3">Отправить заявку</button>
						</div>
					</form>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
				</div>
			</div>
		</div>
	</div>
	<script type="text/javascript">

		var RECAPTCHA_SITE_KEY = '<?=Application::getEnvConfigParam('google.captcha.siteKey')?>';

		$(document).ready(function() {

			$(".ajax-form").on('submit', function(e) {

				e.preventDefault();

				var $form = $(this);
				var $btn = $form.find('button[type="submit"]');
				var originalText = $btn.text();

				grecaptcha.ready(function() {

					grecaptcha.execute(RECAPTCHA_SITE_KEY, {action: 'submit'})
						.then(function (token) {


							$btn.prop('disabled', true).text('Отправка...');
							$form.find(".alert").addClass('d-none');

							$.ajax({
								url: $form.attr('action'),
								type: $form.attr('method') || 'POST',
								data: $form.serialize() + '&g-recaptcha-response=' + token,
								dataType: 'json',
								success: function (response) {

									if (response.success) {

										$form.find(".form-result").removeClass('d-none').addClass("alert alert-success").html(response.message);
										$form.find(".form-body").hide();

									} else {

										Object.entries(response.errors).forEach(([key, error]) => {

											const $input = $form.find("[data-errors=" + key + "]");
											if ($input.length > 0) $input.html(error).removeClass('d-none');
										});
									}

									$btn.prop('disabled', false).text(originalText);
								},
								error: function (xhr, status, error) {

									console.error('Ошибка:', error);
									$btn.prop('disabled', false).text(originalText);
								}
							});

						});
				});
			});
		});

	</script>
<?php } else { ?>
	<script>
		document.addEventListener('DOMContentLoaded', function() {
			const commentsBtn = document.getElementById('ideaAuthBtn');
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
<?php } ?>
