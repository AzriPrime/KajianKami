for (const fieldset of document.querySelectorAll('[data-geo-filter]')) {
    fieldset.querySelector('[data-geo-current]').addEventListener('click', () => {
        const status = fieldset.querySelector('[data-geo-status]');
        if (!navigator.geolocation) {
            status.textContent = 'Lokasi perangkat tidak tersedia. Isi koordinat manual atau gunakan filter kota.';
            return;
        }
        status.textContent = 'Meminta izin lokasi perangkat…';
        navigator.geolocation.getCurrentPosition(
            ({ coords }) => {
                fieldset.querySelector('[data-geo-lat]').value = coords.latitude.toFixed(6);
                fieldset.querySelector('[data-geo-lon]').value = coords.longitude.toFixed(6);
                status.textContent = 'Lokasi terisi. Pilih radius lalu tekan Cari.';
            },
            () => { status.textContent = 'Izin lokasi ditolak atau tidak tersedia. Isi koordinat manual atau gunakan filter kota.'; },
            { enableHighAccuracy: false, timeout: 10000, maximumAge: 60000 },
        );
    });
}
