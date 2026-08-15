class WorkspaceProfileEdit {
    constructor(selector) {

        this.block = $(selector);
        this.list = this.block.find(".realty-objects");
        this.map = null;
        this.form = null;
    }

    capitalizeFirstLetter(str) {
        return str.charAt(0).toUpperCase() + str.slice(1);
    }

    init() {

        this.initSliders();

        const _this = this;
        var mutationObserver = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {

                if(mutation.target == _this.list[0])
                    _this.initSliders();
            });
        });

        mutationObserver.observe(this.list[0], {
            childList: true,
            subtree: true
        });

        $(document).on('click', '.ajax-modal', function() {

            const entity = $(this).data("entity");
            const modalCallback = $(this).data("callback");
            $('[data-body="' + entity + '"]').html('');

            $.ajax({
                url: $(this).data('ajax-url'),
                success: function (data) {

                    if(data.success) {

                        if(typeof data?.form !== "undefined") {

                            _this.form = new JsonForm(data.form);
                            _this.form.processResult(function(data) {

                                if(typeof data?.form?.callbackJsFunction != "undefined") {

                                    _this[data.form.callbackJsFunction](data.form);
                                }

                                if(data.blocks && data.blocks.length > 0) _this.initBlocks(data);
                                if(typeof data?.data != "undefined") _this.initData(data.data);
                            });
                            _this.form.init();
                        }

                        if(data.blocks && data.blocks.length > 0) _this.initBlocks(data);
                        if(typeof data?.data != "undefined") _this.initData(data.data);
                    }

                    if(typeof modalCallback != "undefined" && modalCallback != "") {

                        if(typeof _this[modalCallback] == "function") _this[modalCallback](data);
                    }
                }
            });
        });
    }

    initBlocks(data) {

        data.blocks.forEach((item) => {
            const entityName = this.capitalizeFirstLetter(item);
            const functionName = 'init' + entityName;
            this[functionName](data[item]);
        });
    }

    initData(data) {

        for (let index in data) {

            const value = data[index];
            $('[data-code=' + index + ']').html(value);
        }
    }

    resetForm() {

        if(this.form) {

            this.form.reset();
            this.form.setInputValue('action', 'add');
            this.form.setInputValue('pid', '0');
        }
    }

    initEnums(enums) {

        for (let code in enums) {

            var inputs = '';
            var values = enums[code];

            for (let id in values) {

                inputs += '<div class="mb-2 form-check"><input id="check' + code + values[id].id + '" class="form-check-input" type="checkbox" name="' + code + '[]" value="' + values[id].id + '"><label class="form-check-label" for="check' + code + values[id].id + '">' + values[id].name + '</div>';
            }

            $('[data-enums="' + code + '"]').html(inputs);

        }
    }

    initSliders() {

        $(".realty-slider").each(function () {

            if($(this).data("init") != true) new ZoneSlider(this);
            $(this).data("init", true);
        });
    }

    initStatistics(data) {

        var htmlBody = '';
        if(data.current) {
            htmlBody += '<h3>Текущий месяц</h3>';
            for (let index in data.current) {

                const dataItem = data.current[index];
                htmlBody += '<div class="statistic-property"><p><span>' + dataItem.title + '</span><span><strong>' + dataItem.value + '</strong></span></p></div>';
            }
        }
        if(data.previous) {
            htmlBody += '<h3 class="mt-3">Предыдущий месяц</h3>';
            for (let index in data.previous) {

                const dataItem = data.previous[index];
                htmlBody += '<div class="statistic-property"><p><span>' + dataItem.title + '</span><span><strong>' + dataItem.value + '</strong></span></p></div>';
            }
        }
        $(".block-list-object-statistics").html(htmlBody);
    }

    initFlats(flats) {

        var htmlBody = '<div class="d-none alert alert-danger mt-2"></div>';
        htmlBody += '<table class="table table-striped table-hover table-modal">';
        htmlBody += '<thead><tr><th class="text-center text-nowrap small">&nbsp;</th><th class="text-center text-nowrap small">Подъезд</th><th class="text-center text-nowrap small">Этаж</th><th class="text-center text-nowrap small">Комнаты</th><th class="text-center text-nowrap small">Площадь</th><th class="text-center text-nowrap small">Цена</th></tr></thead>';
        htmlBody += '<tbody>';
        for (let index in flats) {

            const flat = flats[index];
            htmlBody += '<tr>';
            htmlBody += '<td><div class="form-check form-switch"><input class="form-check-input check-flat-payed" type="checkbox" data-id="' + flat.id + '" name="flats[]"' + (flat.forSale == true ? " checked" : "") + ' value="Y"></div></td>';
            htmlBody += '<td class="text-center text-nowrap small">' + flat.entranceNumber + '</td>';
            htmlBody += '<td class="text-center text-nowrap small">' + flat.floorNumber + '</td>';
            htmlBody += '<td class="text-center text-nowrap small">' + flat.rooms + '</td>';
            htmlBody += '<td class="text-center text-nowrap small">' + flat.square + '&nbsp;м<sup>2</sup></sub></td>';
            htmlBody += '<td class="text-center text-nowrap small">' + (flat.price ? (flat.price.price + '&nbsp;руб.') : '-') + '</td>';
            htmlBody += '</tr>';
        }
        htmlBody += '</tbody></table>';

        $(".block-list-object-flats").html(htmlBody);

        this.initFlatsInputs();
    }

    initPlans(plans) {

        var htmlBody = '';
        for (let index in plans) {

            const plan = plans[index];
            htmlBody += '<tr><td class="text-center text-nowrap small">' + plan.rooms + '-комн.</td><td class="text-center text-nowrap small">' + plan.square + '&nbsp;м<sup>2</sup></sub></td><td>';
            htmlBody += '<div class="plans-gallery" data-index="' + plan.index + '">';
            htmlBody += this.initPlan(plan, 'flat', 'Загрузить план квартиры');
            htmlBody += this.initPlan(plan, 'floor', 'Загрузить план этажа');
            htmlBody += '</div>';
            htmlBody += '</td></tr>';
        }

        $(".ajax-form-object-plans .table-body-list-plans").html(htmlBody);

        this.initPlansInputs();
    }

    initPrices(prices) {

        const _this = this;

        if (typeof prices == "undefined" || prices.length == 0) {

            $(".ajax-list-object-prices").html('<div class="alert alert-light">Нет доступных ценовых предложений</div>');

        } else {

            _this.initPriceList(prices);
        }

        $("#editObjectPricesModal .btn-price-add").each(function () {

            const block = this;
            if ($(block).data("_init") == true) return;

            $(block).click(function () {

                $(".block-form-object-prices").data('visible', ($(".block-form-object-prices").data('visible') == true ? false : true));
                if ($(".block-form-object-prices").data('visible') == true) {

                    $(".block-list-object-prices").addClass("d-none");
                    $(".block-form-object-prices").removeClass("d-none");
                    $("#editObjectPricesModal .modal-header .btn-price-add").removeClass("d-none");

                    $("#editObjectPricesModal .modal-header .modal-title").html("Новое ценовое предложение");

                } else {

                    $(".block-list-object-prices").removeClass("d-none");
                    $(".block-form-object-prices").addClass("d-none");
                    $("#editObjectPricesModal .modal-header .btn-price-add").addClass("d-none");

                    $("#editObjectPricesModal .modal-header .modal-title").html("Ценовые предложения");
                }

                $('.block-form-object-prices .ajax-form-object-prices .form-inputs').removeClass('d-none');
                $('.block-form-object-prices .block-form-extra-btns').addClass('d-none');

                _this.resetForm();

                return false;
            });

            $(block).data("_init", true);
        });

        $("#editObjectPricesModal .btn-more-add").each(function () {

            const block = this;
            if ($(block).data("_init") == true) return;

            $(block).click(function () {

                $('.block-form-object-prices .ajax-form-object-prices .form-inputs').removeClass('d-none');
                $('.block-form-object-prices .block-form-extra-btns').addClass('d-none');
                $("#editObjectPricesModal .modal-header .modal-title").html("Новое ценовое предложение");

                _this.resetForm();
            });

            $(block).data("_init", true);
        });
    }

    initPriceList(prices) {

        var htmlBody = '';
        for (let index in prices) {

            const price = prices[index];
            htmlBody += '<div class="price-item mb-3 bg-light p-3 rounded">';
            htmlBody += this.initPrice(price);
            htmlBody += '</div>';
        }

        $(".ajax-list-object-prices").html(htmlBody);

        this.initPricesInputs();
    }

    initPrice(price) {

        var htmlBody = '';

        htmlBody += '<div class="actions">';
        htmlBody += '<a class="action" data-id="' + price.id + '" data-action="edit"><i class="fa fa-edit"></i></a>';
        htmlBody += '<a class="action" data-id="' + price.id + '" data-action="delete"><i class="fa fa-trash"></i></a>';
        htmlBody += '</div>';

        htmlBody += '<div class="name fw-bold mb-3">' + price.name + '</div>';
        htmlBody += '<div class="price mb-2">Цена: <strong>' + price.price + '</strong> руб.</div>';
        htmlBody += '<div class="d-flex rooms align-items-center mb-2"><div class="title me-2">Комнаты:</div><div class="room border border-dark rounded me-2">' + price.rooms.join('</div><div class="room border border-dark rounded me-2">') + '</div></div>';
        htmlBody += '<div class="d-flex floors align-items-center"><div class="title me-2">Этажи:</div><div class="floor border border-dark rounded me-2">' + price.floors.join('</div><div class="floor border border-dark rounded me-2">') + '</div></div>';

        return htmlBody;
    }

    initFlatsInputs() {

        const _this = this;

        $(".block-list-object-flats .check-flat-payed").each(function() {

            const checkbox = this;

            if($(checkbox).data("init") != true) {

                $(checkbox).change(function() {

                    var data = new FormData()
                    data.append('id', $(checkbox).data('id'))
                    data.append('payed', ($(checkbox).is(':checked') ? 'Y' : 'N'))

                    fetch('/profile/realty/ajax/actions/flat.payed.php', {
                        method: 'POST',
                        body: data
                    })
                        .then(response => response.json())
                        .then(data => {

                            if(data.success == false) {

                                $(".block-list-object-flats .alert").html(data.message);
                                $(".block-list-object-flats .alert").removeClass("d-none");
                            }

                        })
                        .catch(error => console.error(error));
                });
            }

            $(this).data("init", true);

        });
    }

    initPricesInputs() {

        const _this = this;

        $(".ajax-list-object-prices .action").each(function() {

            const btn = this;

            if($(btn).data("init") != true) {

                $(btn).click(function() {

                    var data = new FormData()
                    data.append('pid', $(btn).data('id'))
                    data.append('action', $(btn).data('action'))

                    fetch('/profile/realty/ajax/prices.php', {
                        method: 'POST',
                        body: data
                    })
                        .then(response => response.json())
                        .then(data => {

                            const inputs = data?.form?.inputs;
                            if (inputs) {
                                for (let name in inputs) {
                                    _this.form.setInputValue(name, inputs[name].value);
                                }

                                $(".block-form-object-prices").data('visible', true);
                                $(".block-list-object-prices").addClass("d-none");
                                $(".block-form-object-prices").removeClass("d-none");
                                $("#editObjectPricesModal .modal-header .btn-price-add").removeClass("d-none");

                                $("#editObjectPricesModal .modal-header .modal-title").html("Редактирование ценового предложения");
                            }

                            if(data.blocks && data.blocks.length > 0) _this.initBlocks(data);

                        })
                        .catch(error => console.error(error));

                    return false;
                });
            }

            $(this).data("init", true);

        });
    }

    modalPricesInit(data) {

        $(".block-form-object-prices").data('visible', false);

        $(".block-list-object-prices").removeClass("d-none");
        $(".block-form-object-prices").addClass("d-none");
        $("#editObjectPricesModal .modal-header .btn-price-add").addClass("d-none");

        $("#editObjectPricesModal .modal-header .modal-title").html("Ценовые предложения");
    }

    processPriceFormResult(form) {

        if(form.success == true) {

            if (form.inputs.action.value == "add" || form.inputs.action.value == "edit") {

                $('.block-form-object-prices .ajax-form-object-prices .form-inputs').addClass('d-none');
                $('.block-form-object-prices .block-form-extra-btns').removeClass('d-none');

            }
        }
    }

    initPlan(plan, action, btnText) {

        const urlImage = plan[action + 'Plan'];
        const urlImagePreview = plan[action + 'PlanPreview'];

        if(plan.id == false || urlImage == false) return '<div class="custom-file-upload" data-action="' + action + '" data-id="' + plan.id + '" data-rooms="' + plan.rooms + '" data-square="' + plan.square + '" data-developer="' + plan.developerId + '" data-object="' + plan.objectId + '">' +
            '<input type="file" id="plan_' + action + '_' + plan.index+ '" class="file-input-hidden" accept=".jpg,.jpeg,.png">' +
            '<label for="plan_' + action + '_' + plan.index + '" class="btn btn-sm btn-outline-success file-label mb-2">' +
                '<span>' + btnText + '</span>' +
            '</label>' +
        '</div>';

        return '<div class="d-flex align-items-center justify-content-center plan-item-picture">' +
            '<div class="preview-picture"><a href="' + urlImage + '" target="_blank"><img src="' + urlImagePreview + '" data-src="' + urlImage + '" /></a></div>' +
            '<a class="delete-action" data-id="' + plan.id + '" data-action="' + action + '"><i class="fa fa-trash"></i></a>' +
        '</div>';
    }

    initPlansInputs() {

        var _this = this;

        $(".ajax-form-object-plans .custom-file-upload").each(function() {

            const block = this;

            if($(block).data("_init") != true) {

                $(this).find("input[type=file]").on("change", function () {

                    const input = this;

                    if (input.files && input.files[0]) {

                        $(block).html('<span class="clearfix mb-2"><span class="spinner-border float-start mt-2 mb-2" role="status" aria-hidden="true"></span><span style="width: calc(100% - 50px);" class="float-end">Загрузка изображения...</span></span>');

                        var data = new FormData()
                        data.append('id', $(block).data('id'))
                        data.append('action', $(block).data('action'))
                        data.append('developerId', $(block).data('developer'));
                        data.append('objectId', $(block).data('object'));
                        data.append('rooms', $(block).data('rooms'))
                        data.append('square', $(block).data('square'))
                        data.append('image', input.files[0])

                        fetch('/profile/realty/ajax/actions/plan.upload.php', {
                            method: 'POST',
                            body: data
                        })
                            .then(response => response.json())
                            .then(data => {

                                _this.loadPlan(data.id, $(block).parents(".plans-gallery"));

                            })
                            .catch(error => console.error(error));
                    }
                });
                $(block).data("_init", true);
            }
        });

        $(".ajax-form-object-plans .delete-action").each(function() {

            const btn = this;

            if($(btn).data("_init") != true) {

                $(btn).click(function () {

                    var data = new FormData()
                    data.append('id', $(btn).data('id'))
                    data.append('action', $(btn).data('action'))

                    fetch('/profile/realty/ajax/actions/plan.delete.php', {
                        method: 'POST',
                        body: data
                    })
                        .then(response => response.json())
                        .then(data => {

                            _this.loadPlan(data.id, $(btn).parents(".plans-gallery"));

                        })
                        .catch(error => console.error(error));
                });
                $(btn).data("_init", true);
            }
        });
    }

    loadPlan(id, selector) {

        var _this = this;
        var data = new FormData()
        data.append('id', id)

        fetch('/profile/realty/ajax/actions/plan.load.php', {
            method: 'POST',
            body: data
        })
            .then(response => response.json())
            .then(data => {

                var htmlBody = '';

                if(typeof data?.index == "undefined") data.index = selector.data('index');

                htmlBody += this.initPlan(data, 'flat', 'Загрузить план квартиры');
                htmlBody += this.initPlan(data, 'floor', 'Загрузить план этажа');

                selector.html(htmlBody);

                _this.initPlansInputs();

            })
            .catch(error => console.error(error));
    }
}