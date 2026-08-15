class ZoneSlider {
    constructor(container) {
        this.container = $(container);
        this.containerOuter = $(container).parents(".realty-slider-outer");
        this.swiperContainer = this.container.find(".swiper");
        this.zonesContainer = this.container.find('.slider-hover-zones');
        this.currentSpan = this.container.find('.slider-current-slide');
        this.totalSlidesSpan = this.container.find('.slider-total-slides');
        this.dotsContainer = this.container.find('.slider-custom-dots');

        this.slideCount = 0;
        this.currentIndex = 0;
        this.swiper = null;
        this.zones = [];
        this.hoverTimeout = null;

        this.init();
    }

    init() {

        const _this = this;

        // Инициализируем Swiper
        this.swiper = new Swiper(this.swiperContainer[0], {
            slidesPerView: 1,
            spaceBetween: 0,
            speed: 300,
            effect: 'slide',
            // Отключаем стандартные touch события, чтобы не мешали
            //simulateTouch: false,
            //allowTouchMove: false,
            //touchStartPreventDefault: false
        });

        this.slideCount = this.swiper.slides.length;
        this.totalSlidesSpan.textContent = this.slideCount;

        // Создаем зоны (полоски)
        this.createZones();

        // Создаем точки-индикаторы
        this.createDots();

        // Обновляем UI
        this.updateUI();

        // Слушаем событие смены слайда
        this.swiper.on('slideChange', () => {
            this.currentIndex = this.swiper.activeIndex;
            this.updateUI();
            this.updateActiveZone();
        });

        this.swiper.on('click', () => {
            this.openGallery(_this.container[0]);
        });

        this.containerOuter.find(".slider-gallery-link button").on('click', () => {
            this.openGallery(_this.container[0]);
        });
    }

    openGallery(element) {

        const id = Number(this.container.data("id"));
        const flatId = Number(this.container.data("flat-id"));
        const _this = this;

        if(id > 0 || flatId > 0) {

            $.ajax({
                url: id > 0 ? '/realty/sales/ajax/gallery.php?ID=' + id : '/realty/sales/ajax/gallery.php?FID=' + flatId,
                success: function (response) {

                    if (response.success) {

                        const dynamicGallery = lightGallery(element, {
                            thumbnail: true,
                            animateThumb: false,
                            zoomFromOrigin: false,
                            //allowMediaOverlap: true,
                            //toggleThumb: true,
                            plugins: [lgThumbnail],
                            dynamic: true,
                            dynamicEl: response.data,
                            mobileSettings: {
                                controls: true,       // Показывать кнопки "вперед/назад"
                                showCloseIcon: true,  // Показывать крестик закрытия ⬅️
                                download: true        // Показывать кнопку скачивания
                            }
                        });

                        dynamicGallery.openGallery(_this.currentIndex);
                    }
                },
                error: function (xhr, status, error) {
                }
            });
        } else {

            lightGallery(this, {
                thumbnail: true,
            });
        }
    }

    /**
     * Создание вертикальных зон (полосок)
     * Количество зон = количество слайдов
     */
    createZones() {
        const _this = this;
        this.zonesContainer.innerHTML = '';
        this.zones = [];

        for (let i = 0; i < this.slideCount; i++) {
            const zone = document.createElement('div');
            zone.className = 'slider-hover-zone';
            zone.dataset.slideIndex = i;

            // Добавляем обработчик наведения
            zone.addEventListener('mouseenter', () => {
                this.onZoneHover(i);
            });

            // Добавляем обработчик клика (на случай если нужно)
            zone.addEventListener('click', (e) => {
                this.openGallery(_this.container[0]);
            });

            this.zonesContainer.append(zone);
            this.zones.push(zone);
        }
    }

    /**
     * Обработка наведения на зону
     * Переключаем слайд с задержкой (чтобы избежать случайных переключений)
     */
    onZoneHover(slideIndex) {
        // Если уже на этом слайде — не переключаем
        if (slideIndex === this.currentIndex) return;

        // Очищаем предыдущий таймаут
        if (this.hoverTimeout) {
            clearTimeout(this.hoverTimeout);
        }

        // Небольшая задержка для более плавного опыта (опционально)
        // Можно убрать задержку, если нужно мгновенное переключение
        this.hoverTimeout = setTimeout(() => {
            this.goToSlide(slideIndex);
            this.hoverTimeout = null;
        }, 50);
    }

    /**
     * Переключение на указанный слайд
     */
    goToSlide(index) {
        if (index === this.currentIndex) return;
        if (index < 0 || index >= this.slideCount) return;

        this.swiper.slideTo(index);
        this.currentIndex = index;
    }

    /**
     * Создание точек-индикаторов
     */
    createDots() {
        this.dotsContainer.html('');

        for (let i = 0; i < this.slideCount; i++) {
            const dot = document.createElement('div');
            dot.classList.add('slider-custom-dot');
            dot.addEventListener('click', () => {
                this.goToSlide(i);
            });
            this.dotsContainer.append(dot);
        }
    }

    /**
     * Обновление UI (точки, счетчик)
     */
    updateUI() {
        // Обновляем счетчик
        this.currentSpan.text(this.currentIndex + 1);

        // Обновляем точки
        const dots = this.container.find('.slider-custom-dot');
        const _this = this;
        dots.each(function(i, dot) {
            if(i === _this.currentIndex) $(this).addClass('active');
            else $(this).removeClass('active');
        });
    }

    /**
     * Обновление активной зоны (подсветка)
     */
    updateActiveZone() {
        this.zones.forEach((zone, i) => {
            if (i === this.currentIndex) {
                zone.classList.add('active-zone');
            } else {
                zone.classList.remove('active-zone');
            }
        });
    }

    /**
     * Изменение количества зон (если нужно динамически)
     */
    updateSlidesCount(newCount) {
        // Этот метод можно расширить для динамического добавления слайдов
        console.log('Обновление количества зон:', newCount);
    }
}