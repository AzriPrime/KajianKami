for (const group of document.querySelectorAll('[data-region]')) {
    const province = group.querySelector('[name="province"]');
    const city = group.querySelector('[name="city"]');
    const message = group.querySelector('[data-region-note]');
    const choices = [...city.options].slice(1);
    const placeholder = city.options[0];
    const defaultLabel = placeholder.textContent;

    function sync() {
        const selected = city.value;
        const available = choices.filter(option =>
            !province.value || option.dataset.province === province.value
        );
        city.replaceChildren(placeholder, ...available);
        city.value = available.some(option => option.value === selected) ? selected : '';
        city.disabled = !available.length;
        placeholder.textContent = city.disabled ? 'Belum tersedia' : defaultLabel;
        message.hidden = !city.disabled;
    }

    province.addEventListener('change', sync);
    city.addEventListener('change', () => {
        if (city.value && !province.value) {
            province.value = city.selectedOptions[0].dataset.province;
            sync();
        }
    });
    window.addEventListener('pageshow', sync);
    sync();
}
