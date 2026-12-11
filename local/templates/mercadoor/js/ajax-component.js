/**
 * <div data-ajax-component="true" data-entity="portfolio" data-params="{id: 123}"></div>
 * HTML блока приходит с /ajax/<entity>/?<params>
 */
(function () {
    'use strict';

    const SELECTOR = '[data-ajax-component="true"]';

    class InlineWidgetAjaxComponent {
        static instances = new WeakMap();

        static init(root = document) {
            const nodes = [...root.querySelectorAll(SELECTOR)];
            if (root.matches?.(SELECTOR)) nodes.push(root);

            nodes.forEach((node) => {
                if (InlineWidgetAjaxComponent.instances.has(node)) return;
                const component = new InlineWidgetAjaxComponent(node);
                InlineWidgetAjaxComponent.instances.set(node, component);
                component.load();
            });
        }

        // Принимает и JSON, и запись вида {id: 123}, без eval
        static parseParams(raw) {
            if (!raw) return {};
            try {
                return JSON.parse(raw);
            } catch (e) {
                return JSON.parse(raw.replace(/'/g, '"').replace(/([{,]\s*)([A-Za-z_]\w*)\s*:/g, '$1"$2":'));
            }
        }

        constructor(node) {
            this.node = node;
        }

        async load() {
            this.node.innerHTML = '<div class="text-center p-4"><div class="spinner-border text-secondary" role="status"></div></div>';

            try {
                const entity = this.node.dataset.entity || '';
                if (!/^[a-z0-9_-]+$/i.test(entity)) throw new Error('Некорректный data-entity');

                const query = new URLSearchParams(InlineWidgetAjaxComponent.parseParams(this.node.dataset.params));
                const response = await fetch(`/ajax/${entity}/?${query}`, {
                    headers: {'X-Requested-With': 'XMLHttpRequest'},
                    cache: 'no-store'
                });
                if (!response.ok) throw new Error(`HTTP ${response.status}`);

                this.node.innerHTML = await response.text();
            } catch (error) {
                console.error('InlineWidgetAjaxComponent:', error);
                this.showError();
            }
        }

        showError() {
            this.node.innerHTML = '<div class="alert alert-light border d-flex justify-content-between align-items-center">' +
                '<span>Не удалось загрузить блок</span>' +
                '<button type="button" class="btn btn-sm btn-outline-secondary">Повторить</button></div>';
            this.node.querySelector('button').addEventListener('click', () => this.load());
        }
    }

    window.InlineWidgetAjaxComponent = InlineWidgetAjaxComponent;

    function start() {
        InlineWidgetAjaxComponent.init();
        // Блоки, добавленные на страницу позже
        new MutationObserver((mutations) => mutations.forEach((mutation) => mutation.addedNodes.forEach((node) => {
            if (node.nodeType === 1) InlineWidgetAjaxComponent.init(node);
        }))).observe(document.body, {childList: true, subtree: true});
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start);
    } else {
        start();
    }
})();
