function initResize() {
    const resizeHandle = document.getElementById('resizeHandle');
    const floatMenu = document.getElementById('floatMenu');
    const floatMenuPhantom = document.getElementById('floatMenuPhantom');

    let isResizing = false;
    let startY = 0;
    let startHeight = 0;

    // Начало ресайза
    function startResize(e) {
        isResizing = true;

        // Получаем начальную координату Y
        if (e.type === 'touchstart') {
            startY = e.touches[0].clientY;
            e.preventDefault();
        } else {
            startY = e.clientY;
            e.preventDefault();
        }

        // Запоминаем текущую высоту
        startHeight = floatMenu.offsetHeight;

        // Добавляем класс для стилей
        // document.body.classList.add('resizing');

        // Убираем transition для плавности во время ресайза
        floatMenu.style.transition = 'none';
    }

    // Процесс ресайза
    function doResize(e) {
        if (!isResizing) return;

        // Получаем текущую координату Y
        let currentY;
        if (e.type === 'touchmove') {
            currentY = e.touches[0].clientY;
            e.preventDefault();
        } else {
            currentY = e.clientY;
        }

        // Вычисляем новую высоту (движение мыши вверх - увеличение, вниз - уменьшение)
        const deltaY = startY - currentY;
        // let newHeight = startHeight + (deltaY*5);
        let newHeight = startHeight + deltaY;

        // Применяем новую высоту
        floatMenu.style.height = newHeight + 'px';
        // floatMenuPhantom.style.height = newHeight + 'px';
    }

    // Конец ресайза
    function stopResize() {
        if (!isResizing) return;

        isResizing = false;
        // document.body.classList.remove('resizing');

        // Возвращаем transition
        floatMenu.style.transition = '';

        // Сохраняем высоту
        // localStorage.setItem('floatMenuHeight', floatMenu.offsetHeight);
    }

    // Обработчики мыши
    resizeHandle.addEventListener('mousedown', startResize);
    window.addEventListener('mousemove', doResize);
    window.addEventListener('mouseup', stopResize);

    // Обработчики для тач-экранов
    resizeHandle.addEventListener('touchstart', startResize, { passive: false });
    window.addEventListener('touchmove', doResize, { passive: false });
    window.addEventListener('touchend', stopResize);

    // Загружаем сохраненную высоту
    // const savedHeight = localStorage.getItem('floatMenuHeight');
    // if (savedHeight) {
    //     floatMenu.style.height = parseInt(savedHeight) + 'px';
    // }
}

// Запускаем скрипт
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initResize);
} else {
    initResize();
}