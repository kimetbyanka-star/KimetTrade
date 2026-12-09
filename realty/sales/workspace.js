class WorkspaceRealty {
    constructor(selector) {

        this.block = $(selector);
        this.list = this.block.find(".realty-objects");
        this.map = null;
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

            $.ajax({
                url: $(this).data('ajax-url'),
                success: function (data) {

                    if(data.success) {

                        for (let index in data.data) {

                            const value = data.data[index];
                            $('[data-code=' + index + ']').html(value);
                        }
                    }
                }
            });
        });

        $(document).on('click', '.ajax-map', function() {

            $.ajax({
                url: $(this).data('ajax-url'),
                success: function (data) {

                    if(data.success) {

                        _this.initMap(data.data);
                    }
                }
            });
        });

        $(document).on('click', '.ajax-objects-map', function() {

            $.ajax({
                url: $(this).data('ajax-url'),
                success: function (data) {

                    if(data.success) {

                        _this.initObjectsMap(data.data);
                    }
                }
            });
        });

        $(document).on('click', '.object-ajax-request-form', function() {

            const objectId = $(this).data('id');
            $('#requestFormModal input[name="oid"]').val(objectId);
            $('#requestFormModal form .form-body').show();
            $('#requestFormModal form').find(".form-result").addClass('d-none').html('');

        });

        $(".ajax-form").on('submit', function(e) {

            e.preventDefault();

            var $form = $(this);
            var $btn = $form.find('button[type="submit"]');
            var originalText = $btn.text();

            $btn.prop('disabled', true).text('Отправка...');
            $form.find(".alert").addClass('d-none');

            grecaptcha.ready(function() {

                grecaptcha.execute(RECAPTCHA_SITE_KEY, {action: 'submit'})
                    .then(function (token) {

                        $.ajax({
                            url: $form.attr('action'),
                            type: $form.attr('method') || 'POST',
                            data: $form.serialize() + '&g-recaptcha-response=' + token,
                            dataType: 'json',
                            success: function (response) {

                                if(response.success) {

                                    $form.find(".form-result").removeClass('d-none').addClass("alert alert-success").html(response.message);
                                    $form.find("[data-reset='Y']").val('');
                                    $form.find(".form-body").hide();

                                } else {

                                    Object.entries(response.errors).forEach(([key, error]) => {

                                        const $input = $form.find("[data-errors=" + key + "]");
                                        if($input.length > 0) $input.html(error).removeClass('d-none');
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

        $("input[name=phone]").each(function() {
            IMask(
                this,
                {
                    mask: '+{7} (000) 000-00-00'/*,
                    lazy: false,
                    placeholderChar: '_'*/
                }
            )
        });

        $(".form-input-slider").each(function() {

            const thisElement = $(this);
            const sliderElement = $(this).find(".slider-block");
            const minElement = $(this).find(".slider-value-min");
            const maxElement = $(this).find(".slider-value-max");
            const minInputElement = $(this).find(".slider-input-min");
            const maxInputElement = $(this).find(".slider-input-max");


            noUiSlider.create(sliderElement[0], {
                start: [parseInt(minElement.text()), parseInt(maxElement.text())],
                connect: true,
                step: 100,
                range: { 'min': parseInt(thisElement.data('min')), 'max': parseInt(thisElement.data('max')) }
            });

            sliderElement[0].noUiSlider.on('update', (values) => {
                const minValue = Math.round(values[0]).toLocaleString('ru-RU');
                const maxValue = Math.round(values[1]).toLocaleString('ru-RU');

                minElement.text(minValue);
                maxElement.text(maxValue);

                minInputElement.val(minValue);
                maxInputElement.val(maxValue);
            });

            sliderElement[0].noUiSlider.on('change', (values) => {

                _this.changeAjaxFilterForm(sliderElement[0]);
            });

        });

        this.initAjaxFilterForm();

        const date = new Date();
        const offset = date.getTimezoneOffset();

        Highcharts.setOptions({
            time: {
                timezoneOffset: offset
            }
        });

        $(".btn-ajax-highcharts-modal").click(function() {

            $.ajax({
                url: '/realty/sales/ajax/statistics/?id=' + $(this).data("id") + '&type=' + $(this).data("type"),
                success: function (response) {

                    if(response.success) {

                        $("#ajaxHighchartsModal .modal-title").html(response.title);

                        let yAxis = [];
                        response.data.yAxis.forEach((item, index) => {
                            yAxis.push({
                                labels: {
                                    format: '{value}'
                                },
                                title: {
                                    text: item.title,
                                },
                                opposite: (index % 2 === 0 ? false : true)
                            });
                        });

                        let series = [];
                        response.data.series.forEach((item, index) => {
                            series.push({
                                name: item.title,
                                type: 'spline',
                                yAxis: item.yAxis,
                                data: item.data,
                                marker: {
                                    enabled: false
                                },
                                dashStyle: 'line',
                                tooltip: {
                                    valueSuffix: ''
                                }
                            });
                        });

                        _this.initHighchartsContainer(
                            'highcharts-modal-statistics-container',
                            yAxis,
                            series
                        );
                    }
                }
            });
        });
    }

    initHighchartsContainer(id, yAxis, series) {

        Highcharts.chart(id, {
            chart: {
                zooming: {
                    type: 'xy'
                }
            },
            title: {
                text: '',
                align: 'left',
            },
            xAxis: {
                type: 'datetime'
            },
            yAxis: yAxis,
            tooltip: {
                shared: true,
                formatter: function () {
                    var s = [];

                    $.each(this.points, function(i, point) {
                        s.push('<div>'+ point.series.name +' : '+
                            point.y +'</div>');
                    });

                    return '<strong>' + Highcharts.dateFormat('%e.%m.%Y', new Date(this.x)) + '</strong><br />' + s.join('<br />');
                }
            },
            scrollbar: {
                enabled: false,
            },
            series: series,
            responsive: {
                rules: [{
                    condition: {
                        maxWidth: 500
                    },
                    chartOptions: {
                        legend: {
                            floating: false,
                            layout: 'horizontal',
                            align: 'center',
                            verticalAlign: 'bottom',
                            x: 0,
                            y: 0
                        },
                        yAxis: [{
                            labels: {
                                align: 'right',
                                x: 0,
                                y: -6
                            },
                            showLastLabel: false
                        }, {
                            visible: false
                        }]
                    }
                }]
            },
            credits: {
                enabled: false
            }
        }, function(chart) {
            var arr = chart.options.exporting.buttons.contextButton.menuItems;
            var index = arr.indexOf("viewData");
            if (index !== -1) arr.splice(index, 1);
        });
    }

    initAjaxFilterForm() {

        const _this = this;

        /*$(".ajax-filter-form").on('submit', function(e) {

            e.preventDefault();

            var $form = $(this);
            var $btn = $form.find('button[type="submit"]');
        });*/

        $(".ajax-filter-form").on('reset', function(e) {

            $(this).find('input[name=filter]').val('N');
            $(this).submit();
        });

        $(".ajax-filter-form input, .ajax-filter-form select").on('change', function() {

            _this.changeAjaxFilterForm(this);
        });
    }

    changeAjaxFilterForm(input) {

        var $form = $(input).closest(".ajax-filter-form");
        var $btn = $form.find('button[type="submit"]');

        $.ajax({
            url: "/realty/sales/ajax/filter.count.php",
            type: $form.attr('method') || 'GET',
            data: $form.serialize(),
            dataType: 'json',
            success: function (response) {

                if(response.success) {
                    $btn.find('.status-block').removeClass('d-none');
                    $btn.find('.status-block-count').text(response.count);
                }
            },
            error: function (xhr, status, error) {

                console.error('Ошибка:', error);
            }
        });
    }

    async initMap(data) {
        await ymaps3.ready;

        const {YMap, YMapDefaultSchemeLayer, YMapDefaultFeaturesLayer, YMapControls, YMapMarker} = ymaps3;
        const { YMapZoomControl } = await ymaps3.import('@yandex/ymaps3-controls@0.0.1');

        if(this.map != null) this.map.destroy();

        this.map = new YMap(
            document.getElementById('objectMap'),
            {
                location: {
                    center: data.coords,
                    zoom: 14
                }
            }
        );

        this.map.addChild(new YMapDefaultSchemeLayer());

        const zoomControls = new YMapControls({ position: 'right' });
        zoomControls.addChild(new YMapZoomControl({}));
        this.map.addChild(zoomControls);

        this.map.addChild(new YMapDefaultFeaturesLayer());

        // 1. Создаем HTML-элемент для нашей иконки
        const markerElement = document.createElement('div');
        markerElement.className = 'custom-house-marker';
        // Можно добавить всплывающую подсказку
        //markerElement.title = data.name;
        markerElement.innerHTML = '<div class="marker-info"><div class="info"><div class="title">' + data.name + '</div><div class="description">' + data.description + '</div></div></div>';

        // 2. Создаем маркер, связывая элемент с координатами
        const customMarker = new YMapMarker(
            {
                coordinates: data.coords,
                draggable: false  // Можно включить перетаскивание, если нужно
            },
            markerElement
        );

        this.map.addChild(customMarker);
    }

    getCenterLocation(data) {

        let bounds = null;

        if (data && data.length > 0) {
            bounds = data.reduce((acc, item) => {
                const [lng, lat] = item.coords;
                return {
                    minLng: Math.min(acc.minLng, lng),
                    maxLng: Math.max(acc.maxLng, lng),
                    minLat: Math.min(acc.minLat, lat),
                    maxLat: Math.max(acc.maxLat, lat)
                };
            }, {
                minLng: Infinity,
                maxLng: -Infinity,
                minLat: Infinity,
                maxLat: -Infinity
            });
        }

        // Устанавливаем центр и зум в зависимости от количества точек
        let location;

        if (!data || data.length === 0) {
            // Если данных нет - центр по умолчанию
            location = {
                center: [37.6173, 55.7558], // Москва
                zoom: 10
            };
        } else if (data.length === 1) {
            // Если одна точка - центрируем на ней
            location = {
                center: data[0].coords,
                zoom: 14
            };
        } else {
            // Если несколько точек - вычисляем центр и подбираем зум
            const center = [
                (bounds.minLng + bounds.maxLng) / 2,
                (bounds.minLat + bounds.maxLat) / 2
            ];

            // Рассчитываем необходимый зум на основе разницы координат
            const latDiff = bounds.maxLat - bounds.minLat;
            const lngDiff = bounds.maxLng - bounds.minLng;
            const maxDiff = Math.max(latDiff, lngDiff);

            // Эмпирическая формула для расчета зума
            let zoom;
            if (maxDiff > 50) zoom = 5;
            else if (maxDiff > 20) zoom = 6;
            else if (maxDiff > 10) zoom = 7;
            else if (maxDiff > 5) zoom = 8;
            else if (maxDiff > 2) zoom = 9;
            else if (maxDiff > 1) zoom = 10;
            else if (maxDiff > 0.5) zoom = 11;
            else if (maxDiff > 0.1) zoom = 12;
            else zoom = 13;

            location = {
                center: center,
                zoom: zoom
            };
        }

        return location;
    }

    async initObjectsMap(data) {
        await ymaps3.ready;

        const {YMap, YMapDefaultSchemeLayer, YMapDefaultFeaturesLayer, YMapControls, YMapMarker} = ymaps3;
        const { YMapZoomControl } = await ymaps3.import('@yandex/ymaps3-controls@0.0.1');

        if(this.map != null) this.map.destroy();

        console.log(this.getCenterLocation(data));

        this.map = new YMap(
            document.getElementById('objectsMap'),
            {
                location: this.getCenterLocation(data)
            }
        );

        this.map.addChild(new YMapDefaultSchemeLayer());

        const zoomControls = new YMapControls({ position: 'right' });
        zoomControls.addChild(new YMapZoomControl({}));
        this.map.addChild(zoomControls);

        this.map.addChild(new YMapDefaultFeaturesLayer());

        data.forEach((item) => {

            // 1. Создаем HTML-элемент для нашей иконки
            const markerElement = document.createElement('div');
            markerElement.className = 'custom-house-marker';
            // Можно добавить всплывающую подсказку
            //markerElement.title = item.name;
            markerElement.innerHTML = '<div class="marker-info marker-popup">' +
                '<div class="info">' +
                    (item.picture.length > 1 ? '<div class="picture"><img src="' + item.picture + '" alt="' + item.name + '"></div>' : '') +
                    '<div class="title">' + item.name + '</div>' +
                    '<div class="description">' + item.description + '</div>' +
                    (item.price.length > 1 ? '<div class="price">Средняя цена <span>' + item.price + '</span> за кв. м.</div>' : '') +
                    '<a href="' + item.url + '" class="btn btn-sm btn-success mb-2 mt-1" style="margin-left: 10px;">Подробнее</a>' +
                '</div>' +
            '</div>';

            // 2. Создаем маркер, связывая элемент с координатами
            const customMarker = new YMapMarker(
                {
                    coordinates: item.coords,
                    draggable: false  // Можно включить перетаскивание, если нужно
                },
                markerElement
            );

            this.map.addChild(customMarker);

            //При наведении увеличивать z-index у родителя маркера
            markerElement.addEventListener('mouseenter', () => {
                markerElement.parentElement.style.zIndex = '901';
            });

            markerElement.addEventListener('mouseleave', () => {
                markerElement.parentElement.style.zIndex = '0';
            });
        });
    }

    initSliders() {

        $(".realty-slider").each(function () {

            if($(this).data("init") != true) new ZoneSlider(this);
            $(this).data("init", true);
        });
    }
}