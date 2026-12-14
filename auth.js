document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.passwordToggle);
        if (!input) {
            return;
        }

        const showPassword = input.type === 'password';
        input.type = showPassword ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(showPassword));
        button.setAttribute(
            'aria-label',
            showPassword ? 'Sembunyikan password' : 'Tampilkan password'
        );
    });
});

const regionApiBase = 'https://www.emsifa.com/api-wilayah-indonesia/v2';
const regionSelectIds = ['provinsi', 'kabupaten_kota', 'kecamatan', 'desa_kelurahan'];
const regionSelects = regionSelectIds.map((id) => document.getElementById(id));

if (regionSelects.every(Boolean)) {
    const regionSearches = regionSelectIds.map((id) => document.getElementById(`search-${id}`));
    const regionStatus = document.getElementById('region-status');
    const regionError = document.getElementById('region-error');
    const regionErrorText = document.getElementById('region-error-text');
    const regionRetry = document.getElementById('region-retry');
    const controllers = new Map();
    const placeholders = ['Pilih provinsi', 'Pilih kabupaten/kota', 'Pilih kecamatan', 'Pilih desa/kelurahan'];

    function clearRegionError() {
        regionError.hidden = true;
        regionRetry.hidden = true;
        regionErrorText.textContent = '';
        regionRetry.onclick = null;
    }

    function renderRegionOptions(index) {
        const select = regionSelects[index];
        const query = regionSearches[index].value.trim().toLocaleLowerCase('id');
        const selectedValue = select.value;
        const items = select.regionItems || [];
        const filteredItems = items.filter((item) => {
            const matchesQuery = item.name.toLocaleLowerCase('id').includes(query);
            return matchesQuery || item.name === selectedValue;
        });

        select.replaceChildren(new Option(placeholders[index], ''));
        filteredItems.forEach((item) => {
            const option = new Option(item.name, item.name);
            option.dataset.regionId = item.id;
            select.add(option);
        });
        select.value = selectedValue;
    }

    function resetRegion(index) {
        const controller = controllers.get(index);
        if (controller) {
            controller.abort();
            controllers.delete(index);
        }
        regionSelects[index].disabled = true;
        regionSelects[index].regionItems = [];
        regionSearches[index].disabled = true;
        regionSearches[index].value = '';
        regionSelects[index].replaceChildren(new Option(placeholders[index], ''));
    }

    function loadNextRegion(index) {
        if (index >= regionSelects.length - 1) {
            return;
        }

        const selectedOption = regionSelects[index].selectedOptions[0];
        const selectedId = selectedOption && selectedOption.dataset.regionId;
        if (!selectedId) {
            return;
        }

        const endpointNames = ['regencies', 'districts', 'villages'];
        const endpoint = `${regionApiBase}/${endpointNames[index]}/${encodeURIComponent(selectedId)}.json`;
        loadRegion(index + 1, endpoint);
    }

    async function loadRegion(index, url) {
        const previousController = controllers.get(index);
        if (previousController) {
            previousController.abort();
        }

        const controller = new AbortController();
        controllers.set(index, controller);
        regionSelects[index].disabled = true;
        regionSearches[index].disabled = true;
        regionStatus.textContent = `Memuat ${placeholders[index].replace('Pilih ', '').toLowerCase()}...`;
        regionSelects[index].setAttribute('aria-busy', 'true');
        clearRegionError();

        try {
            const response = await fetch(url, { signal: controller.signal });
            if (!response.ok) {
                throw new Error(`Layanan wilayah merespons dengan status ${response.status}.`);
            }

            const payload = await response.json();
            const items = Array.isArray(payload) ? payload : payload && payload.data;
            if (!Array.isArray(items) || items.some((item) => !item.id || !item.name)) {
                throw new Error('Format data wilayah dari layanan tidak valid.');
            }
            if (controller.signal.aborted) {
                return;
            }

            regionSelects[index].regionItems = items;
            regionSearches[index].value = '';
            renderRegionOptions(index);
            regionSelects[index].disabled = items.length === 0;
            regionSearches[index].disabled = items.length === 0;
            regionStatus.textContent = items.length
                ? `${items.length} pilihan tersedia.`
                : 'Tidak ada data wilayah untuk pilihan ini.';

            if (regionSelects[index].value !== '') {
                loadNextRegion(index);
            }
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            regionSelects[index].disabled = true;
            regionSearches[index].disabled = true;
            regionStatus.textContent = '';
            regionErrorText.textContent = 'Data wilayah gagal dimuat. Periksa koneksi internet, lalu coba lagi.';
            regionError.hidden = false;
            regionRetry.hidden = false;
            regionRetry.onclick = () => loadRegion(index, url);
        } finally {
            if (controllers.get(index) === controller) {
                regionSelects[index].removeAttribute('aria-busy');
                controllers.delete(index);
            }
        }
    }

    regionSearches.forEach((search, index) => {
        search.addEventListener('input', () => renderRegionOptions(index));
    });

    regionSelects.forEach((select, index) => {
        select.addEventListener('change', () => {
            clearRegionError();
            regionSearches[index].value = '';
            renderRegionOptions(index);

            for (let childIndex = index + 1; childIndex < regionSelects.length; childIndex += 1) {
                resetRegion(childIndex);
            }

            if (!select.value) {
                regionStatus.textContent = 'Pilih wilayah untuk melanjutkan.';
                return;
            }

            loadNextRegion(index);
        });
    });

    loadRegion(0, `${regionApiBase}/provinces.json`);
}
