(function () {
    document.querySelectorAll('button[data-themes-inn-starter-confirm]').forEach(function (button) {
        var checkbox = button.form.elements.namedItem(button.dataset.themesInnStarterConfirm);
        if (!checkbox)
            return;
        function sync() {
            button.disabled = !checkbox.checked;
        }
        checkbox.addEventListener('change', sync);
        window.addEventListener('pageshow', sync);
        sync();
    });
})();
