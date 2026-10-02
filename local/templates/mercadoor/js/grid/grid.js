class Grid {
    constructor(options = {}) {
        this.container = options.container || document.body;
        this.columns = options.columns || [];
        this.data = options.data || [];
        this.pageSize = options.pageSize || 20;
        this.currentPage = 1;
        this.sortColumn = null;
        this.sortDirection = 'asc';
        this.filters = {};
        this.selectedRows = new Set();

        // Настройки отображения
        this.showHeader = options.showHeader !== false;
        this.showFooter = options.showFooter !== false;
        this.showPagination = options.showPagination !== false;
        this.showSearch = options.showSearch || false;
        this.showFilters = options.showFilters || false;
        this.responsive = options.responsive !== false;
        this.mobileWrap = options.mobileWrap !== false;
        this.mobileBreakpoint = options.mobileBreakpoint || 768;
        this.emptyMessage = options.emptyMessage || 'Нет данных для отображения';
        this.loadingMessage = options.loadingMessage || 'Загрузка...';
        this.rowClickHandler = options.onRowClick || null;

        // Кастомные функции отображения
        this.cellRenderers = options.cellRenderers || {};
        this.headerRenderers = options.headerRenderers || {};
        this.footerRenderers = options.footerRenderers || {};

        this.cellMobileRenderers = options.cellMobileRenderers || {};

        // Состояние
        this.isMobile = window.innerWidth < this.mobileBreakpoint;
        this.isLoading = false;
        this.originalData = [...this.data];
        this.cellsData = [];

        // Инициализация
        this.init();
    }

    // Инициализация грида
    init() {
        this.render();
        this.attachEvents();
    }

    // Настройка колонок
    setColumns(columns) {
        this.columns = columns.map(col => ({
            field: col.field,
            title: col.title || col.field,
            width: col.width || 'auto',
            full: col.full,
            minWidth: col.minWidth || 100,
            maxWidth: col.maxWidth || null,
            mobileWidth: col.mobileWidth || 'auto',
            mobileMinWidth: col.mobileMinWidth || 0,
            mobileMaxWidth: col.mobileMaxWidth || null,
            align: col.align || 'left',
            mobileAlign: col.mobileAlign || 'left',
            sortable: col.sortable || false,
            filterable: col.filterable || false,
            hidden: col.hidden || false,
            hiddenMobile: col.hiddenMobile || false,
            hiddenDesktop: col.hiddenDesktop || false,
            formatter: col.formatter || null,
            mobileFormatter: col.mobileFormatter || null,
            headerFormatter: col.headerFormatter || null,
            footerFormatter: col.footerFormatter || null,
            className: col.className || '',
            headerClassName: col.headerClassName || '',
            footerClassName: col.footerClassName || ''
        }));

        this.render();
        return this;
    }

    // Загрузка данных
    loadData(data, append = false, callback = false) {
        this.isLoading = true;
        this.render();

        // Симуляция асинхронной загрузки
        setTimeout(() => {
            if (append) {
                this.data = [...this.data, ...data];
                this.originalData = [...this.originalData, ...data];
            } else {
                this.data = [...data];
                this.originalData = [...data];
            }

            this.currentPage = 1;
            this.isLoading = false;
            this.applyFilters();
            this.render();

            if(callback != false) callback();

        }, 300);

        return this;
    }

    // Обновление данных
    updateData(data) {
        this.data = [...data];
        this.originalData = [...data];
        this.applyFilters();
        return this;
    }

    // Добавление строки
    addRow(rowData) {
        this.data.push(rowData);
        this.originalData.push(rowData);
        this.render();
        return this;
    }

    // Удаление строки
    removeRow(index) {
        this.data.splice(index, 1);
        this.originalData.splice(index, 1);
        this.render();
        return this;
    }

    // Фильтрация
    setFilter(field, value) {
        if (value === '' || value === null || value === undefined) {
            delete this.filters[field];
        } else {
            this.filters[field] = value;
        }
        this.currentPage = 1;
        this.applyFilters();
        return this;
    }

    applyFilters() {
        let filteredData = [...this.originalData];

        Object.keys(this.filters).forEach(field => {
            const filterValue = this.filters[field].toString().toLowerCase();
            filteredData = filteredData.filter(item => {
                const itemValue = item[field]?.toString().toLowerCase() || '';
                return itemValue.includes(filterValue);
            });
        });

        this.data = filteredData;
        this.render();
    }

    // Сортировка
    sort(field) {
        if (this.sortColumn === field) {
            this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            this.sortColumn = field;
            this.sortDirection = 'asc';
        }

        this.data.sort((a, b) => {
            let valA = a[field];
            let valB = b[field];

            if (typeof valA === 'string') valA = valA.toLowerCase();
            if (typeof valB === 'string') valB = valB.toLowerCase();

            if (valA < valB) return this.sortDirection === 'asc' ? -1 : 1;
            if (valA > valB) return this.sortDirection === 'asc' ? 1 : -1;
            return 0;
        });

        this.render();
    }

    // Выбор строк
    toggleRow(index) {
        if (this.selectedRows.has(index)) {
            this.selectedRows.delete(index);
        } else {
            this.selectedRows.add(index);
        }
        this.render();
    }

    selectAll() {
        const visibleRows = this.getCurrentPageData();
        visibleRows.forEach((_, index) => {
            this.selectedRows.add(index);
        });
        this.render();
    }

    deselectAll() {
        this.selectedRows.clear();
        this.render();
    }

    // Пагинация
    setPage(page) {
        this.currentPage = Math.max(1, Math.min(page, this.totalPages));
        this.render();
    }

    get totalPages() {
        return Math.ceil(this.data.length / this.pageSize) || 1;
    }

    getCurrentPageData() {
        const start = (this.currentPage - 1) * this.pageSize;
        const end = start + this.pageSize;
        return this.data.slice(start, end);
    }

    formatMobileCellValue(column, rowData, index) {

        // Проверяем кастомный рендерер для этой колонки
        if (this.cellMobileRenderers[column.field]) {
            return this.cellMobileRenderers[column.field](rowData[column.field], rowData, index, column);
        }

        // Проверяем formatter из настроек колонки
        if (column.mobileFormatter) {
            return column.mobileFormatter(rowData[column.field], rowData, index, column);
        }

        return `<span class="grid-cell-label">${column.title}:</span><span class="grid-cell-value">${this.formatCellValue(column, rowData, index)}</span>`;
    }

    // Форматирование ячейки
    formatCellValue(column, rowData, index) {
        // Проверяем кастомный рендерер для этой колонки
        if (this.cellRenderers[column.field]) {
            return this.cellRenderers[column.field](rowData[column.field], rowData, index, column);
        }

        // Проверяем formatter из настроек колонки
        if (column.formatter) {
            return column.formatter(rowData[column.field], rowData, index, column);
        }

        // Дефолтное форматирование
        const value = rowData[column.field];
        if (value === null || value === undefined) return '';
        if (value instanceof Date) return value.toLocaleDateString();
        if (typeof value === 'boolean') return value ? '✓' : '✗';
        if (typeof value === 'number') return value.toLocaleString();
        return String(value);
    }

    // Форматирование заголовка
    formatHeader(column) {
        if (this.headerRenderers[column.field]) {
            return this.headerRenderers[column.field](column);
        }
        if (column.headerFormatter) {
            return column.headerFormatter(column);
        }
        return column.title;
    }

    // Форматирование футера
    formatFooter(column) {
        if (this.footerRenderers[column.field]) {
            return this.footerRenderers[column.field](this.data, column);
        }
        if (column.footerFormatter) {
            return column.footerFormatter(this.data, column);
        }
        return null;
    }

    // Проверка видимости колонки на текущем устройстве
    isColumnVisible(column) {
        if (column.hidden) return false;
        if (this.isMobile && column.hiddenMobile) return false;
        if (!this.isMobile && column.hiddenDesktop) return false;
        return true;
    }

    // Рендеринг
    render() {
        const wrapper = document.createElement('div');
        wrapper.className = 'grid-wrapper';

        if (this.isMobile) {
            wrapper.classList.add('grid-mobile');
        }

        // Поиск
        if (this.showSearch) {
            wrapper.appendChild(this.renderSearch());
        }

        // Фильтры
        if (this.showFilters) {
            wrapper.appendChild(this.renderFilters());
        }

        // Заголовок
        if (this.showHeader) {
            wrapper.appendChild(this.renderHeader());
        }

        // Тело грида
        wrapper.appendChild(this.renderBody());

        // Футер
        if (this.showFooter) {
            wrapper.appendChild(this.renderFooter());
        }

        // Пагинация
        if (this.showPagination) {
            wrapper.appendChild(this.renderPagination());
        }

        // Информация о выбранных строках
        if (this.selectedRows.size > 0) {
            wrapper.appendChild(this.renderSelectionInfo());
        }

        const oldWrapper = this.container.querySelector('.grid-wrapper');
        if (oldWrapper) {
            oldWrapper.replaceWith(wrapper);
        } else {
            this.container.appendChild(wrapper);
        }
    }

    highlightChangedCells() {
        const rows = this.container.querySelectorAll('.grid-row');
        rows.forEach((row, rowIndex) => {
            const cells = row.querySelectorAll('.grid-cell');
            cells.forEach((cell, cellIndex) => {

                // Отслеживание изменений в реальном времени
                const observer = new MutationObserver(() => {
                    cell.classList.add('highlight');
                    setTimeout(() => cell.classList.remove('highlight'), 2000);
                });

                observer.observe(cell, { childList: true, subtree: true, characterData: true });
            });
        });
    }

    renderSearch() {
        const searchDiv = document.createElement('div');
        searchDiv.className = 'grid-search';
        searchDiv.innerHTML = `
            <input type="text" 
                   class="grid-search-input" 
                   placeholder="Поиск..." 
                   value="${this.globalSearch || ''}">
        `;

        const input = searchDiv.querySelector('input');
        input.addEventListener('input', (e) => {
            this.globalSearch = e.target.value;
            this.applyGlobalSearch();
        });

        return searchDiv;
    }

    applyGlobalSearch() {
        if (!this.globalSearch) {
            this.data = [...this.originalData];
        } else {
            const searchTerm = this.globalSearch.toLowerCase();
            this.data = this.originalData.filter(item => {
                return Object.values(item).some(val =>
                    val?.toString().toLowerCase().includes(searchTerm)
                );
            });
        }
        this.currentPage = 1;
        this.render();
    }

    renderFilters() {
        const filtersDiv = document.createElement('div');
        filtersDiv.className = 'grid-filters';

        this.columns
            .filter(col => col.filterable && this.isColumnVisible(col))
            .forEach(column => {
                const filterWrapper = document.createElement('div');
                filterWrapper.className = 'grid-filter';
                filterWrapper.innerHTML = `
                    <label>${column.title}</label>
                    <input type="text" 
                           data-field="${column.field}"
                           placeholder="Фильтр..."
                           value="${this.filters[column.field] || ''}">
                `;

                const input = filterWrapper.querySelector('input');
                input.addEventListener('input', (e) => {
                    this.setFilter(column.field, e.target.value);
                });

                filtersDiv.appendChild(filterWrapper);
            });

        return filtersDiv;
    }

    renderHeader() {
        const header = document.createElement('div');
        header.className = 'grid-header';

        const row = document.createElement('div');
        row.className = 'grid-row grid-header-row';

        this.columns
            .filter(col => this.isColumnVisible(col))
            .forEach(column => {

                if(column.full != true) {
                    const cell = document.createElement('div');
                    cell.className = `grid-cell grid-header-cell` + (column.headerClassName ? ' ' + column.headerClassName : '');

                    if (column.width !== 'auto') {
                        cell.style.width = column.width;
                    }
                    if (column.minWidth) {
                        cell.style.minWidth = `${column.minWidth}px`;
                    }

                    cell.style.textAlign = column.align;

                    // Сортировка
                    if (column.sortable) {
                        cell.classList.add('sortable');
                        cell.innerHTML = `
                        ${this.formatHeader(column)}
                        <span class="sort-icon">
                            ${this.sortColumn === column.field
                            ? (this.sortDirection === 'asc' ? '↑' : '↓')
                            : '↕'}
                        </span>
                    `;

                        cell.addEventListener('click', () => this.sort(column.field));
                    } else {
                        cell.textContent = this.formatHeader(column);
                    }

                    row.appendChild(cell);
                }
            });

        header.appendChild(row);
        return header;
    }

    renderBody() {
        const body = document.createElement('div');
        body.className = 'grid-body';

        if (this.isLoading) {
            body.innerHTML = `<div class="grid-loading">${this.loadingMessage}</div>`;
            return body;
        }

        const pageData = this.getCurrentPageData();

        if (pageData.length === 0) {
            body.innerHTML = `<div class="grid-empty">${this.emptyMessage}</div>`;
            return body;
        }

        pageData.forEach((rowData, rowIndex) => {
            const absoluteIndex = (this.currentPage - 1) * this.pageSize + rowIndex;
            const row = document.createElement('div');
            row.className = 'grid-row';

            if(this.isMobile && this.mobileWrap)  row.className += ' flex-wrap';

            const extraRows = [];

            if (this.selectedRows.has(absoluteIndex)) {
                row.classList.add('grid-row-selected');
            }

            this.columns
                .filter(col => this.isColumnVisible(col))
                .forEach((column, columnIndex) => {
                    const cell = document.createElement('div');
                    if(!column.className) column.className = '';
                    cell.className = `grid-cell ${column.className}`;

                    if (this.isMobile) {

                        cell.style.textAlign = column.mobileAlign ? column.mobileAlign : column.align;

                        if(column.mobileRow) {

                            const rowExtra = document.createElement('div');
                            rowExtra.className = 'grid-row';

                            const extraCell = document.createElement('div');
                            extraCell.className = `grid-cell ${column.className}`;
                            extraCell.style.textAlign = column.align;

                            extraCell.innerHTML = this.formatMobileCellValue(column, rowData, absoluteIndex);

                            if(extraCell.innerHTML.length) {

                                row.className += ' grid-extra-row';
                                rowExtra.appendChild(extraCell);
                                extraRows.push(rowExtra);
                            }

                        } else {

                            if (column.mobileWidth !== 'auto') {
                                cell.style.width = column.mobileWidth;
                                cell.style.flex = 'auto';
                            }

                            if (column.mobileMinWidth) {
                                cell.style.minWidth = `${column.mobileMinWidth}px`;
                            }

                            cell.innerHTML = this.formatMobileCellValue(column, rowData, absoluteIndex);
                        }

                    } else {

                        cell.style.textAlign = column.align;

                        if(column.row) {

                            const rowExtra = document.createElement('div');
                            rowExtra.className = 'grid-row';

                            const extraCell = document.createElement('div');
                            extraCell.className = `grid-cell ${column.className}`;
                            extraCell.style.textAlign = column.align;

                            extraCell.innerHTML = this.formatCellValue(column, rowData, absoluteIndex);

                            if (extraCell.innerHTML.length) {

                                row.className += ' grid-extra-row';
                                rowExtra.appendChild(extraCell);
                                extraRows.push(rowExtra);
                            }

                        } else {

                            if (column.width !== 'auto') {
                                cell.style.width = column.width;
                            }
                            if (column.minWidth) {
                                cell.style.minWidth = `${column.minWidth}px`;
                            }

                            cell.innerHTML = this.formatCellValue(column, rowData, absoluteIndex);
                        }
                    }

                    if (!this.row || !column.mobileRow) {

                        if(this.cellsData[rowIndex] && this.cellsData[rowIndex][columnIndex] != cell.innerHTML) {
                            cell.className += ' highlight';
                            setTimeout(() => cell.classList.remove('highlight'), 2000);
                        }

                        if(!this.cellsData[rowIndex]) this.cellsData[rowIndex] = [];
                        this.cellsData[rowIndex][columnIndex] = cell.innerHTML;

                        row.appendChild(cell);

                    } else if(extraCell) {

                        if(!this.cellsData[rowIndex]) this.cellsData[rowIndex] = [];
                        this.cellsData[rowIndex][columnIndex] = extraCell.innerHTML;
                    }
                });

            if (this.rowClickHandler) {
                row.addEventListener('click', (e) => {
                    this.rowClickHandler(rowData, absoluteIndex, e);
                });
            }

            body.appendChild(row);
            if (extraRows.length) {

                extraRows.forEach(function(item) {
                    body.appendChild(item);
                })
            }

        });

        return body;
    }

    renderFooter() {
        const footer = document.createElement('div');
        footer.className = 'grid-footer';

        const hasFooterContent = this.columns.some(col =>
            this.isColumnVisible(col) &&
            (this.footerRenderers[col.field] || col.footerFormatter)
        );

        if (!hasFooterContent) {
            return footer;
        }

        const row = document.createElement('div');
        row.className = 'grid-row grid-footer-row';

        this.columns
            .filter(col => this.isColumnVisible(col))
            .forEach(column => {
                const cell = document.createElement('div');
                cell.className = `grid-cell grid-footer-cell ${column.footerClassName}`;
                cell.style.textAlign = column.align;

                const footerContent = this.formatFooter(column);
                if (footerContent !== null && footerContent !== undefined) {
                    cell.innerHTML = footerContent;
                }

                row.appendChild(cell);
            });

        footer.appendChild(row);
        return footer;
    }

    renderPagination() {
        const pagination = document.createElement('div');
        pagination.className = 'grid-pagination';

        const totalPages = this.totalPages;
        const startItem = (this.currentPage - 1) * this.pageSize + 1;
        const endItem = Math.min(this.currentPage * this.pageSize, this.data.length);

        pagination.innerHTML = `
            <div class="grid-pagination-info">
                Показано ${startItem}-${endItem} из ${this.data.length}
            </div>
            <div class="grid-pagination-controls">
                <button class="grid-pagination-btn" ${this.currentPage === 1 ? 'disabled' : ''} data-page="first">
                    ⟪
                </button>
                <button class="grid-pagination-btn" ${this.currentPage === 1 ? 'disabled' : ''} data-page="prev">
                    ←
                </button>
                <span class="grid-pagination-current">
                    ${this.currentPage} / ${totalPages}
                </span>
                <button class="grid-pagination-btn" ${this.currentPage === totalPages ? 'disabled' : ''} data-page="next">
                    →
                </button>
                <button class="grid-pagination-btn" ${this.currentPage === totalPages ? 'disabled' : ''} data-page="last">
                    ⟫
                </button>
            </div>
        `;

        pagination.querySelectorAll('[data-page]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const action = e.currentTarget.dataset.page;
                switch(action) {
                    case 'first': this.setPage(1); break;
                    case 'prev': this.setPage(this.currentPage - 1); break;
                    case 'next': this.setPage(this.currentPage + 1); break;
                    case 'last': this.setPage(totalPages); break;
                }
            });
        });

        return pagination;
    }

    renderSelectionInfo() {
        const info = document.createElement('div');
        info.className = 'grid-selection-info';
        info.innerHTML = `
            <span>Выбрано строк: ${this.selectedRows.size}</span>
            <button class="grid-selection-clear">Очистить</button>
        `;

        info.querySelector('.grid-selection-clear').addEventListener('click', () => {
            this.deselectAll();
        });

        return info;
    }

    // Обновление при изменении размера окна
    attachEvents() {
        window.addEventListener('resize', () => {
            const newIsMobile = window.innerWidth < this.mobileBreakpoint;
            if (newIsMobile !== this.isMobile) {
                this.isMobile = newIsMobile;
                this.render();
            }
        });
    }

    // Очистка
    destroy() {
        const wrapper = this.container.querySelector('.grid-wrapper');
        if (wrapper) {
            wrapper.remove();
        }
    }
}