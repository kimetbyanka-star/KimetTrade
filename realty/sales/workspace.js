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