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
        markerElement.title = data.name;
        markerElement.innerHTML = '<div class="title">' + data.name + '</div><div class="description">' + data.description + '</div>';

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

    initSliders() {

        $(".realty-slider").each(function () {

            if($(this).data("init") != true) new ZoneSlider(this);
            $(this).data("init", true);
        });
    }
}