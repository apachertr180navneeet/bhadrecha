(function () {
    'use strict';

    // Disable right-click / long-press context menu
    document.addEventListener('contextmenu', function (e) {
        e.preventDefault();
    }, true);

    // Block common browser Developer Tools & View Source shortcuts
    document.addEventListener('keydown', function (e) {
        const key = (e.key || '').toUpperCase();
        const code = e.keyCode || e.which;
        const hasCtrlOrCmd = e.ctrlKey || e.metaKey;

        // F12
        if (code === 123 || key === 'F12') {
            e.preventDefault();
            e.stopPropagation();
            return false;
        }

        // Ctrl+Shift+I / J / C / K (and Cmd+Option+I / J / C / K on macOS)
        if ((e.ctrlKey && e.shiftKey) || (e.metaKey && e.altKey)) {
            if (key === 'I' || key === 'J' || key === 'C' || key === 'K') {
                e.preventDefault();
                e.stopPropagation();
                return false;
            }
        }

        // Ctrl+U / Cmd+U / Cmd+Option+U (View Source)
        if (hasCtrlOrCmd && key === 'U') {
            e.preventDefault();
            e.stopPropagation();
            return false;
        }
    }, true);
})();
