document.addEventListener('DOMContentLoaded', () => {
    const initLoadMoreButton = () => {
        document.querySelectorAll('.plg-load-more-btn').forEach(btn => {
            if (btn.dataset.initialized) return;
            btn.dataset.initialized = true;

            btn.addEventListener('click', (e) => {
                e.preventDefault();

                const currentPage = parseInt(btn.dataset.currentPage);
                const totalPages = parseInt(btn.dataset.totalPages);
                const nextPage = currentPage + 1;
                const perPage = parseInt(btn.dataset.perPage);
                const totalItems = parseInt(btn.dataset.totalItems);
                const widgetId = btn.dataset.widgetId;

                if (nextPage > totalPages) return;

                // Добавляем состояние загрузки
                btn.classList.add('loading');
                btn.disabled = true;

                const container = document.querySelector('[data-widget-id="' + widgetId + '"]');
                if (!container) return;

                // Получаем все элементы галереи из скрытого источника
                const wrapper = btn.closest('.' + widgetId + '-wrapper');
                if (!wrapper) return;

                // Имитируем получение следующего батча элементов
                // В реальном приложении это будет AJAX запрос
                setTimeout(() => {
                    const startIndex = currentPage * perPage;
                    const endIndex = Math.min(startIndex + perPage, totalItems);

                    // Находим все элементы в контейнере и показываем скрытые
                    let addedCount = 0;
                    const allItems = wrapper.querySelectorAll('[data-item-index]');

                    for (let i = startIndex; i < endIndex && i < allItems.length; i++) {
                        const item = allItems[i];
                        if (item) {
                            item.style.display = '';
                            addedCount++;
                        }
                    }

                    // Обновляем номер страницы
                    btn.dataset.currentPage = nextPage;

                    btn.classList.remove('loading');
                    btn.disabled = false;

                    // Если это последняя страница, скрываем кнопку
                    if (nextPage >= totalPages) {
                        btn.parentElement.style.display = 'none';
                    }
                }, 300);
            });
        });
    };

    // Инициализируем при загрузке
    initLoadMoreButton();

    // Для Elementor редактора
    if (window.elementorFrontend) {
        window.elementorFrontend.hooks.addAction('frontend/element_ready/PLG_gallery.default', initLoadMoreButton);
    }

    // Для динамически добавленных элементов
    const observer = new MutationObserver(initLoadMoreButton);
    observer.observe(document.body, { childList: true, subtree: true });
});
