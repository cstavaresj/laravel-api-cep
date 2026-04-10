/**
 * Consulta CEP — Frontend Application
 * 
 * Gerencia busca de CEP/endereço via fetch(), 
 * mapa interativo com Leaflet.js e geocodificação.
 */

document.addEventListener('DOMContentLoaded', () => {
    'use strict';

    // ============================================================
    // CONFIG
    // ============================================================
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const BRAZIL_CENTER = [-15.77, -47.92];
    const BRAZIL_ZOOM = 4;

    // ============================================================
    // DOM ELEMENTS
    // ============================================================
    const formCep = document.getElementById('form-buscar-cep');
    const formEndereco = document.getElementById('form-buscar-endereco');
    const inputCep = document.getElementById('input-cep');
    const inputUf = document.getElementById('input-uf');
    const inputCidade = document.getElementById('input-cidade');
    const inputLogradouro = document.getElementById('input-logradouro');
    const btnBuscarCep = document.getElementById('btn-buscar-cep');
    const btnBuscarEndereco = document.getElementById('btn-buscar-endereco');
    const cardResultado = document.getElementById('card-resultado');
    const resultadoUnico = document.getElementById('resultado-unico');
    const resultadoLista = document.getElementById('resultado-lista');
    const resultadoMapa = document.getElementById('resultado-mapa');
    const badgeSource = document.getElementById('badge-source');
    const loadingOverlay = document.getElementById('loading-overlay');

    // ============================================================
    // LEAFLET MAP INIT
    // ============================================================
    const map = L.map('map', {
        center: BRAZIL_CENTER,
        zoom: BRAZIL_ZOOM,
        zoomControl: true,
    });

    // Tile layers
    const TILES = {
        dark: {
            url: 'https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png',
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OSM</a> &copy; <a href="https://carto.com/">CARTO</a>',
            subdomains: 'abcd',
        },
        light: {
            url: 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
            subdomains: 'abc',
        },
    };

    let currentTheme = 'dark';
    let currentTileLayer = L.tileLayer(TILES.dark.url, {
        attribution: TILES.dark.attribution,
        subdomains: TILES.dark.subdomains,
        maxZoom: 19,
    }).addTo(map);

    // Toggle mapa dark/light
    const btnToggleMap = document.getElementById('btn-toggle-map-theme');
    const iconMapTheme = document.getElementById('icon-map-theme');
    const labelMapTheme = document.getElementById('label-map-theme');

    btnToggleMap.addEventListener('click', () => {
        map.removeLayer(currentTileLayer);

        if (currentTheme === 'dark') {
            currentTheme = 'light';
            currentTileLayer = L.tileLayer(TILES.light.url, {
                attribution: TILES.light.attribution,
                subdomains: TILES.light.subdomains,
                maxZoom: 19,
            }).addTo(map);
            iconMapTheme.className = 'bi bi-moon-fill';
            labelMapTheme.textContent = 'Mapa Escuro';
            btnToggleMap.classList.remove('btn-outline-light');
            btnToggleMap.classList.add('btn-outline-warning');
        } else {
            currentTheme = 'dark';
            currentTileLayer = L.tileLayer(TILES.dark.url, {
                attribution: TILES.dark.attribution,
                subdomains: TILES.dark.subdomains,
                maxZoom: 19,
            }).addTo(map);
            iconMapTheme.className = 'bi bi-sun-fill';
            labelMapTheme.textContent = 'Mapa Claro';
            btnToggleMap.classList.remove('btn-outline-warning');
            btnToggleMap.classList.add('btn-outline-light');
        }
    });

    let marker = null;

    /**
     * Coloca ou move o marcador no mapa.
     */
    function setMarker(lat, lon, popupText) {
        if (marker) {
            marker.setLatLng([lat, lon]);
        } else {
            marker = L.marker([lat, lon], { draggable: true }).addTo(map);

            // Ao arrastar o marcador, busca endereço reverso
            marker.on('dragend', (e) => {
                const pos = e.target.getLatLng();
                handleMapClick(pos.lat, pos.lng);
            });
        }

        if (popupText) {
            marker.bindPopup(popupText).openPopup();
        }

        map.flyTo([lat, lon], 16, { duration: 1.2 });
    }

    // Clique no mapa
    map.on('click', (e) => {
        handleMapClick(e.latlng.lat, e.latlng.lng);
    });

    // ============================================================
    // FETCH HELPER
    // ============================================================
    async function postJSON(url, data) {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
            },
            body: JSON.stringify(data),
        });

        const json = await response.json();

        if (!response.ok) {
            // Erros de validação do Laravel
            if (response.status === 422 && json.errors) {
                const firstError = Object.values(json.errors)[0][0];
                throw new Error(firstError);
            }
            throw new Error(json.message || 'Erro na consulta.');
        }

        return json;
    }

    // ============================================================
    // UI HELPERS
    // ============================================================
    function showLoading() {
        loadingOverlay.classList.add('active');
    }

    function hideLoading() {
        loadingOverlay.classList.remove('active');
    }

    function showToast(message, type = 'error') {
        const toastId = type === 'error' ? 'toast-error' : 'toast-success';
        const textId = type === 'error' ? 'toast-text' : 'toast-success-text';
        document.getElementById(textId).textContent = message;
        const toast = new bootstrap.Toast(document.getElementById(toastId), { delay: 4000 });
        toast.show();
    }

    function showResult(type) {
        cardResultado.classList.remove('d-none');
        cardResultado.classList.add('result-appear');
        resultadoUnico.classList.add('d-none');
        resultadoLista.classList.add('d-none');
        resultadoMapa.classList.add('d-none');

        if (type === 'unico') resultadoUnico.classList.remove('d-none');
        if (type === 'lista') resultadoLista.classList.remove('d-none');
        if (type === 'mapa') resultadoMapa.classList.remove('d-none');

        // Re-trigger animation
        cardResultado.classList.remove('result-appear');
        void cardResultado.offsetWidth; // force reflow
        cardResultado.classList.add('result-appear');
    }

    function setBadge(fromCache, type) {
        badgeSource.className = 'badge';
        if (type === 'mapa') {
            badgeSource.classList.add('badge-mapa');
            badgeSource.innerHTML = '<i class="bi bi-cursor-fill me-1"></i>Mapa';
        } else if (fromCache) {
            badgeSource.classList.add('badge-cache');
            badgeSource.innerHTML = '<i class="bi bi-lightning-fill me-1"></i>Cache';
        } else {
            badgeSource.classList.add('badge-api');
            badgeSource.innerHTML = '<i class="bi bi-cloud-download me-1"></i>API';
        }
    }

    function clearValidation() {
        document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    }

    // ============================================================
    // CEP MASK
    // ============================================================
    inputCep.addEventListener('input', (e) => {
        let v = e.target.value.replace(/\D/g, '');
        if (v.length > 8) v = v.substring(0, 8);
        if (v.length > 5) {
            v = v.substring(0, 5) + '-' + v.substring(5);
        }
        e.target.value = v;
    });

    // ============================================================
    // BUSCA POR CEP
    // ============================================================
    formCep.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearValidation();

        const cep = inputCep.value.trim();
        if (!cep || !/^\d{5}-?\d{3}$/.test(cep)) {
            inputCep.classList.add('is-invalid');
            document.getElementById('feedback-cep').textContent = 'Informe um CEP válido (XXXXX-XXX).';
            return;
        }

        showLoading();
        btnBuscarCep.disabled = true;

        try {
            const result = await postJSON('/api/buscar-cep', { cep });
            const d = result.data;

            // Preenche resultado
            document.getElementById('res-cep').textContent = d.cep || '—';
            document.getElementById('res-logradouro').textContent = d.logradouro || '—';
            document.getElementById('res-bairro').textContent = d.bairro || '—';
            document.getElementById('res-cidade').textContent = `${d.localidade || '—'} / ${d.uf || '—'}`;
            document.getElementById('res-uf').textContent = d.uf || '—';
            document.getElementById('res-ddd').textContent = d.ddd || '—';
            document.getElementById('res-ibge').textContent = d.ibge || '—';

            setBadge(result.from_cache, 'unico');
            showResult('unico');

            // Geocodifica e mostra no mapa
            const enderecoCompleto = [d.logradouro, d.bairro, d.localidade, d.uf, 'Brasil']
                .filter(Boolean)
                .join(', ');

            try {
                const geo = await postJSON('/api/geocode', { endereco: enderecoCompleto });
                if (geo.success && geo.data) {
                    setMarker(geo.data.lat, geo.data.lon,
                        `<strong>${d.cep}</strong><br>${d.logradouro || d.localidade}`);
                }
            } catch {
                // Geocodificação falhou, mas o CEP foi encontrado
                console.warn('Geocodificação indisponível para este endereço.');
            }

            showToast('Endereço encontrado!', 'success');

        } catch (err) {
            showToast(err.message);
        } finally {
            hideLoading();
            btnBuscarCep.disabled = false;
        }
    });

    // ============================================================
    // BUSCA POR ENDEREÇO
    // ============================================================
    formEndereco.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearValidation();

        const uf = inputUf.value;
        const cidade = inputCidade.value.trim();
        const logradouro = inputLogradouro.value.trim();

        let hasError = false;

        if (!uf) {
            inputUf.classList.add('is-invalid');
            document.getElementById('feedback-uf').textContent = 'Selecione o estado.';
            hasError = true;
        }
        if (!cidade || cidade.length < 3) {
            inputCidade.classList.add('is-invalid');
            document.getElementById('feedback-cidade').textContent = 'Informe a cidade (mín. 3 caracteres).';
            hasError = true;
        }
        if (!logradouro || logradouro.length < 3) {
            inputLogradouro.classList.add('is-invalid');
            document.getElementById('feedback-logradouro').textContent = 'Informe o logradouro (mín. 3 caracteres).';
            hasError = true;
        }

        if (hasError) return;

        showLoading();
        btnBuscarEndereco.disabled = true;

        try {
            const result = await postJSON('/api/buscar-endereco', { uf, cidade, logradouro });
            const data = result.data;

            if (!Array.isArray(data) || data.length === 0) {
                showToast('Nenhum CEP encontrado para este endereço.');
                return;
            }

            // Preenche tabela
            const tbody = document.getElementById('tabela-resultados');
            tbody.innerHTML = '';

            data.forEach((item, index) => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><code>${item.cep}</code></td>
                    <td>${item.logradouro || '—'}</td>
                    <td>${item.bairro || '—'}</td>
                    <td>
                        <button class="btn-select-row" data-index="${index}" title="Ver no mapa">
                            <i class="bi bi-geo-alt"></i>
                        </button>
                    </td>
                `;
                tbody.appendChild(tr);
            });

            setBadge(result.from_cache, 'lista');
            showResult('lista');

            // Evento nos botões da tabela
            tbody.querySelectorAll('.btn-select-row').forEach(btn => {
                btn.addEventListener('click', async () => {
                    const idx = parseInt(btn.dataset.index);
                    const item = data[idx];

                    const enderecoCompleto = [item.logradouro, item.bairro, item.localidade, item.uf, 'Brasil']
                        .filter(Boolean)
                        .join(', ');

                    try {
                        const geo = await postJSON('/api/geocode', { endereco: enderecoCompleto });
                        if (geo.success && geo.data) {
                            setMarker(geo.data.lat, geo.data.lon,
                                `<strong>${item.cep}</strong><br>${item.logradouro || item.localidade}`);
                        }
                    } catch {
                        showToast('Não foi possível localizar no mapa.');
                    }
                });
            });

            // Geocodifica o primeiro resultado automaticamente
            if (data[0]) {
                const first = data[0];
                const enderecoCompleto = [first.logradouro, first.bairro, first.localidade, first.uf, 'Brasil']
                    .filter(Boolean)
                    .join(', ');

                try {
                    const geo = await postJSON('/api/geocode', { endereco: enderecoCompleto });
                    if (geo.success && geo.data) {
                        setMarker(geo.data.lat, geo.data.lon,
                            `<strong>${first.cep}</strong><br>${first.logradouro || first.localidade}`);
                    }
                } catch {
                    // Silencioso
                }
            }

            showToast(`${data.length} resultado(s) encontrado(s)!`, 'success');

        } catch (err) {
            showToast(err.message);
        } finally {
            hideLoading();
            btnBuscarEndereco.disabled = false;
        }
    });

    // ============================================================
    // CLIQUE NO MAPA → REVERSE GEOCODE
    // ============================================================
    let mapClickTimeout = null;

    async function handleMapClick(lat, lng) {
        // Debounce: impede cliques rápidos consecutivos
        if (mapClickTimeout) clearTimeout(mapClickTimeout);

        mapClickTimeout = setTimeout(async () => {
            // Valida limites do Brasil
            if (lat < -34.0 || lat > 5.3 || lng < -74.0 || lng > -32.0) {
                showToast('Clique dentro dos limites do Brasil.');
                return;
            }

            showLoading();

            try {
                const result = await postJSON('/api/reverse-geocode', { lat, lon: lng });
                const d = result.data;

                // Move marcador
                setMarker(d.lat || lat, d.lon || lng,
                    `<strong>${d.postcode || 'CEP indisponível'}</strong><br>${d.logradouro || d.display_name}`);

                // Preenche resultado do mapa
                document.getElementById('res-mapa-endereco').textContent = d.display_name || '—';
                document.getElementById('res-mapa-cep').textContent = d.postcode || '—';
                document.getElementById('res-mapa-lat').textContent = (d.lat || lat).toFixed(6);
                document.getElementById('res-mapa-lon').textContent = (d.lon || lng).toFixed(6);

                setBadge(false, 'mapa');
                showResult('mapa');

                // Preenche formulário de busca por endereço com os dados retornados
                if (d.uf) inputUf.value = d.uf;
                if (d.cidade) inputCidade.value = d.cidade;
                if (d.logradouro) inputLogradouro.value = d.logradouro;
                if (d.postcode) {
                    inputCep.value = d.postcode;
                }

                showToast('Endereço localizado pelo mapa!', 'success');

            } catch (err) {
                setMarker(lat, lng, 'Endereço não encontrado');
                showToast(err.message);
            } finally {
                hideLoading();
            }
        }, 300);
    }

    // ============================================================
    // KEYBOARD SHORTCUTS
    // ============================================================
    inputCep.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            formCep.dispatchEvent(new Event('submit'));
        }
    });
});
