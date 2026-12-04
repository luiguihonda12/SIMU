<?php
/**
 * ============================================================
 * VISTA - INICIO CLIENTE (MAPA EN TIEMPO REAL Y BUSCAR RUTA)
 * ============================================================
 */
require_once __DIR__ . '/../controllers/cmenucli.php';

$cMenuCli = new Cmenucli();
$datMapa  = $cMenuCli->obtenerMapaInicio();

$rutas    = $datMapa['rutas'];
$busqueda = $datMapa['busqueda'];
?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<div class="dashboard-container">
    <header class="dash-header">
        <h1 class="dash-title"><i class="fas fa-map-marked-alt"></i> Inicio</h1>
        <p class="dash-subtitle">Busca una ruta y consulta su recorrido, paraderos y desplazamiento en tiempo real</p>
    </header>

    <!-- Buscador de ruta conectado al mapa -->
    <div class="dash-table-card mb-4">
        <div class="dash-table-header">
            <h3><i class="fas fa-route me-2"></i>Buscar ruta</h3>
        </div>
        <form id="formBuscarRuta" class="p-3 p-md-4" onsubmit="return false;">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-lg-5">
                    <label for="buscarRutaInput" class="form-label fw-semibold">Buscar ruta</label>
                    <input
                        type="text"
                        id="buscarRutaInput"
                        class="form-control"
                        value="<?= htmlspecialchars($busqueda); ?>"
                        placeholder="Nombre, origen, destino o paradero..."
                        autocomplete="off"
                    >
                </div>
                <div class="col-12 col-lg-4">
                    <label for="selectRutaMapa" class="form-label fw-semibold">Ruta seleccionada</label>
                    <select id="selectRutaMapa" class="form-select" <?= empty($rutas) ? 'disabled' : ''; ?>>
                        <?php if (empty($rutas)) { ?>
                            <option value="">No hay rutas registradas</option>
                        <?php } else { ?>
                            <?php foreach ($rutas as $ruta) { ?>
                                <option value="<?= (int)$ruta['id']; ?>">
                                    <?= htmlspecialchars($ruta['nombre'] . ' (' . $ruta['origen'] . ' → ' . $ruta['destino'] . ')'); ?>
                                </option>
                            <?php } ?>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-12 col-lg-3 d-flex gap-2">
                    <button type="submit" id="btnBuscarRuta" class="btn btn-primary flex-grow-1" <?= empty($rutas) ? 'disabled' : ''; ?>>
                        <i class="fas fa-search me-1"></i> Buscar ruta
                    </button>
                    <button type="button" id="btnLimpiarRuta" class="btn btn-outline-secondary d-none" title="Mostrar todas las rutas">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div id="mensajeBusquedaRuta" class="alert alert-warning mt-3 mb-0 py-2 d-none" role="status"></div>
        </form>
    </div>

    <!-- Mapa en tiempo real y detalles de ruta -->
    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="dash-table-card h-100 overflow-hidden">
                <div id="mapCliente" class="w-100" style="min-height: 440px;"></div>
                <div class="p-3 border-top">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-success" id="estadoTiempoReal">
                                <i class="fas fa-circle me-1"></i> EN TIEMPO REAL
                            </span>
                            <span class="fw-bold small" id="llegandoCliente">
                                <?= empty($rutas) ? 'Sin rutas disponibles' : 'Cargando ruta en el mapa...'; ?>
                            </span>
                        </div>
                        <span class="badge bg-secondary" id="etaCliente">ETA: --:--</span>
                    </div>
                    <div class="d-flex justify-content-between text-muted small mb-1">
                        <span id="paradaActualCliente">Esperando selección de ruta</span>
                        <span id="progresoClientePct">0%</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div
                            class="progress-bar bg-info progress-bar-striped progress-bar-animated"
                            id="progressBarCliente"
                            role="progressbar"
                            style="width: 0%"
                        ></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <!-- Paraderos de la ruta -->
            <div class="dash-table-card h-100">
                <div class="dash-table-header">
                    <h3><i class="fas fa-map-marker-alt me-2"></i>Paraderos de la ruta</h3>
                </div>
                <div class="p-3">
                    <ul id="listaParaderosCliente" class="list-group list-group-flush small">
                        <li class="list-group-item text-muted px-0">Seleccione una ruta para ver sus paraderos.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const rutas = <?= json_encode($rutas, JSON_UNESCAPED_UNICODE); ?>;
    const buscarInput = document.getElementById('buscarRutaInput');
    const selectRuta = document.getElementById('selectRutaMapa');
    const formBuscar = document.getElementById('formBuscarRuta');
    const btnLimpiar = document.getElementById('btnLimpiarRuta');
    const msgBusqueda = document.getElementById('mensajeBusquedaRuta');
    const listaParaderos = document.getElementById('listaParaderosCliente');

    const CENTRO_CHIA = [4.8617, -74.0539];
    const map = L.map('mapCliente').setView(CENTRO_CHIA, 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    const busIcon = L.divIcon({
        html: '<span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white shadow" style="width:32px;height:32px;"><i class="fas fa-bus"></i></span>',
        className: '',
        iconSize: [32, 32],
        iconAnchor: [16, 16]
    });

    const origenIcon = L.divIcon({
        html: '<span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success text-white shadow-sm" style="width:24px;height:24px;"><i class="fas fa-play" style="font-size:10px;"></i></span>',
        className: '',
        iconSize: [24, 24],
        iconAnchor: [12, 12]
    });

    const destinoIcon = L.divIcon({
        html: '<span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-dark text-white shadow-sm" style="width:24px;height:24px;"><i class="fas fa-flag-checkered" style="font-size:10px;"></i></span>',
        className: '',
        iconSize: [24, 24],
        iconAnchor: [12, 12]
    });

    const stopIcon = L.divIcon({
        html: '<i class="fas fa-location-dot text-danger fs-5"></i>',
        className: '',
        iconSize: [24, 24],
        iconAnchor: [12, 24]
    });

    const geoCache = new Map();
    const referenciasLocales = {
        'centro': [4.8617, -74.0539],
        'parque central': [4.8619, -74.0544],
        'terminal': [4.8665, -74.0485],
        'universidad': [4.8548, -74.0608],
        'av. pradilla': [4.8645, -74.0435],
        'pradilla': [4.8645, -74.0435],
        'autopista norte': [4.8602, -74.0365]
    };

    let busMarker = null;
    let routeLine = null;
    let extraMarkers = [];
    let timer = null;
    let puntosRuta = [];
    let pasoActual = 0;
    let cargarToken = 0;
    let rutaActiva = null;

    function escapeHtml(texto) {
        const div = document.createElement('div');
        div.textContent = texto == null ? '' : String(texto);
        return div.innerHTML;
    }

    function coordenadaRespaldo(texto) {
        const clave = String(texto || '').trim().toLowerCase();
        for (const [nombre, coords] of Object.entries(referenciasLocales)) {
            if (clave.includes(nombre)) {
                return coords;
            }
        }
        let hash = 0;
        for (let i = 0; i < clave.length; i++) {
            hash = ((hash << 5) - hash + clave.charCodeAt(i)) | 0;
        }
        const latOffset = ((hash % 100) / 10000) * 1.4;
        const lngOffset = (((hash >> 4) % 100) / 10000) * 1.4;
        return [CENTRO_CHIA[0] + latOffset, CENTRO_CHIA[1] + lngOffset];
    }

    async function geocodificar(texto) {
        const consulta = String(texto || '').trim();
        if (!consulta) return CENTRO_CHIA;
        const cacheKey = consulta.toLowerCase();
        if (geoCache.has(cacheKey)) {
            return geoCache.get(cacheKey);
        }

        const intentos = [
            consulta + ', Chía, Cundinamarca, Colombia',
            consulta + ', Cundinamarca, Colombia'
        ];

        for (const q of intentos) {
            try {
                const resp = await fetch('https://nominatim.openstreetmap.org/search?format=json&limit=1&q=' + encodeURIComponent(q));
                if (resp.ok) {
                    const data = await resp.json();
                    if (Array.isArray(data) && data.length > 0) {
                        const coords = [Number(data[0].lat), Number(data[0].lon)];
                        geoCache.set(cacheKey, coords);
                        return coords;
                    }
                }
            } catch (e) {
                // Continúa al siguiente intento o respaldo
            }
        }

        const fallback = coordenadaRespaldo(consulta);
        geoCache.set(cacheKey, fallback);
        return fallback;
    }

    function interpolarPuntos(waypoints, pasosPorTramo) {
        const salida = [];
        for (let i = 0; i < waypoints.length - 1; i++) {
            const a = waypoints[i];
            const b = waypoints[i + 1];
            for (let s = 0; s < pasosPorTramo; s++) {
                const t = s / pasosPorTramo;
                salida.push([a[0] + (b[0] - a[0]) * t, a[1] + (b[1] - a[1]) * t]);
            }
        }
        salida.push(waypoints[waypoints.length - 1]);
        return salida;
    }

    async function calcularRecorrido(waypoints) {
        if (waypoints.length < 2) return waypoints;
        try {
            const coordStr = waypoints.map(p => `${p[1]},${p[0]}`).join(';');
            const url = `https://router.project-osrm.org/route/v1/driving/${coordStr}?overview=full&geometries=geojson`;
            const resp = await fetch(url);
            if (resp.ok) {
                const data = await resp.json();
                if (data.routes && data.routes.length > 0) {
                    return data.routes[0].geometry.coordinates.map(c => [c[1], c[0]]);
                }
            }
        } catch (e) {
            // Usa interpolación si OSRM no responde
        }
        return interpolarPuntos(waypoints, 20);
    }

    function detenerAnimacion() {
        if (timer) {
            clearInterval(timer);
            timer = null;
        }
    }

    function limpiarCapas() {
        detenerAnimacion();
        if (routeLine) {
            map.removeLayer(routeLine);
            routeLine = null;
        }
        if (busMarker) {
            map.removeLayer(busMarker);
            busMarker = null;
        }
        extraMarkers.forEach(m => map.removeLayer(m));
        extraMarkers = [];
    }

    function actualizarProgresoUI(indice, total) {
        const pct = total > 1 ? Math.round((indice / (total - 1)) * 100) : 100;
        document.getElementById('progressBarCliente').style.width = pct + '%';
        document.getElementById('progresoClientePct').textContent = pct + '%';

        const segundosRestantes = Math.max(0, Math.round((total - 1 - indice) * 0.8));
        const min = Math.floor(segundosRestantes / 60);
        const seg = String(segundosRestantes % 60).padStart(2, '0');
        document.getElementById('etaCliente').textContent = `ETA: ${min}:${seg}`;
    }

    function iniciarAnimacion() {
        detenerAnimacion();
        if (!busMarker || puntosRuta.length === 0) return;

        document.getElementById('estadoTiempoReal').className = 'badge bg-success';
        document.getElementById('estadoTiempoReal').innerHTML = '<i class="fas fa-circle me-1"></i> EN TIEMPO REAL';

        timer = setInterval(() => {
            if (!busMarker || puntosRuta.length === 0) return;

            if (pasoActual >= puntosRuta.length) {
                pasoActual = 0; // Reinicia ciclo continuo en tiempo real
            }

            const punto = puntosRuta[pasoActual];
            busMarker.setLatLng(punto);
            actualizarProgresoUI(pasoActual, puntosRuta.length);

            if (pasoActual === puntosRuta.length - 1) {
                document.getElementById('paradaActualCliente').textContent =
                    'Llegando a destino: ' + (rutaActiva ? rutaActiva.destino : '');
            } else {
                document.getElementById('paradaActualCliente').textContent =
                    'Recorrido activo hacia ' + (rutaActiva ? rutaActiva.destino : '');
            }

            pasoActual++;
        }, 800);
    }

    function renderizarListaParaderos(ruta, marcadoresParaderos) {
        listaParaderos.innerHTML = '';
        if (!ruta.paradas || ruta.paradas.length === 0) {
            listaParaderos.innerHTML = '<li class="list-group-item text-muted px-0">Esta ruta no tiene paraderos registrados.</li>';
            return;
        }

        ruta.paradas.forEach((paradero, idx) => {
            const li = document.createElement('li');
            li.className = 'list-group-item px-0 d-flex justify-content-between align-items-center';

            const info = document.createElement('div');
            info.innerHTML = `<strong>${escapeHtml(paradero.nombre)}</strong><div class="text-muted">${escapeHtml(paradero.ubicacion)}</div>`;

            const btnUbicar = document.createElement('button');
            btnUbicar.type = 'button';
            btnUbicar.className = 'btn btn-sm btn-outline-info';
            btnUbicar.title = 'Ver paradero en el mapa';
            btnUbicar.innerHTML = '<i class="fas fa-crosshairs"></i>';
            btnUbicar.addEventListener('click', () => {
                const marcador = marcadoresParaderos[idx];
                if (marcador) {
                    map.setView(marcador.getLatLng(), 15, { animate: true });
                    marcador.openPopup();
                }
            });

            li.appendChild(info);
            li.appendChild(btnUbicar);
            listaParaderos.appendChild(li);
        });
    }

    async function cargarRutaEnMapa(idRuta) {
        const ruta = rutas.find(r => String(r.id) === String(idRuta));
        if (!ruta) return;

        const miToken = ++cargarToken;
        rutaActiva = ruta;
        limpiarCapas();

        document.getElementById('llegandoCliente').innerHTML =
            `<i class="fas fa-location-arrow me-1 text-primary"></i> ${escapeHtml(ruta.origen)} → ${escapeHtml(ruta.destino)}`;
        document.getElementById('paradaActualCliente').textContent = 'Calculando ruta en el mapa...';
        document.getElementById('progressBarCliente').style.width = '0%';
        document.getElementById('progresoClientePct').textContent = '0%';
        document.getElementById('etaCliente').textContent = 'ETA: --:--';

        const inicioCoords = await geocodificar(ruta.origen);
        const destinoCoords = await geocodificar(ruta.destino);
        if (miToken !== cargarToken) return;

        const paradasCoords = [];
        const marcadoresParaderos = [];

        if (Array.isArray(ruta.paradas) && ruta.paradas.length > 0) {
            for (const paradero of ruta.paradas) {
                const c = await geocodificar(paradero.ubicacion || paradero.nombre);
                if (miToken !== cargarToken) return;
                paradasCoords.push(c);
                const m = L.marker(c, { icon: stopIcon })
                    .addTo(map)
                    .bindPopup(`<strong>${escapeHtml(paradero.nombre)}</strong><br>${escapeHtml(paradero.ubicacion)}`);
                extraMarkers.push(m);
                marcadoresParaderos.push(m);
            }
        }

        renderizarListaParaderos(ruta, marcadoresParaderos);

        const waypoints = [inicioCoords, ...paradasCoords, destinoCoords];
        const puntos = await calcularRecorrido(waypoints);
        if (miToken !== cargarToken) return;

        puntosRuta = puntos;
        pasoActual = 0;

        const mOrigen = L.marker(inicioCoords, { icon: origenIcon })
            .addTo(map)
            .bindPopup(`<strong>Origen:</strong> ${escapeHtml(ruta.origen)}`);
        const mDestino = L.marker(destinoCoords, { icon: destinoIcon })
            .addTo(map)
            .bindPopup(`<strong>Destino:</strong> ${escapeHtml(ruta.destino)}`);
        extraMarkers.push(mOrigen, mDestino);

        routeLine = L.polyline(puntosRuta, {
            color: '#00a8cd',
            weight: 5,
            opacity: 0.85
        }).addTo(map);

        busMarker = L.marker(puntosRuta[0], { icon: busIcon })
            .addTo(map)
            .bindPopup(`<strong>${escapeHtml(ruta.nombre)}</strong><br>Buseta: ${escapeHtml(ruta.vehiculo)}`);

        map.fitBounds(routeLine.getBounds(), { padding: [45, 45] });
        iniciarAnimacion();
    }

    function filtrarRutas(texto, cargarPrimeraCoincidencia) {
        const termino = String(texto || '').trim().toLowerCase();
        btnLimpiar.classList.toggle('d-none', termino === '');

        const coincidencias = rutas.filter(r => {
            if (!termino) return true;
            const enRuta = [r.nombre, r.origen, r.destino, r.vehiculo].some(
                campo => String(campo || '').toLowerCase().includes(termino)
            );
            const enParadas = Array.isArray(r.paradas) && r.paradas.some(
                p => String(p.nombre || '').toLowerCase().includes(termino) ||
                     String(p.ubicacion || '').toLowerCase().includes(termino)
            );
            return enRuta || enParadas;
        });

        const seleccionPrevia = selectRuta.value;
        selectRuta.innerHTML = '';

        if (coincidencias.length === 0) {
            const opt = document.createElement('option');
            opt.value = '';
            opt.textContent = 'Sin coincidencias';
            selectRuta.appendChild(opt);
            msgBusqueda.textContent = 'No se encontraron rutas con ese criterio. Prueba con otro nombre, origen, destino o paradero.';
            msgBusqueda.classList.remove('d-none');
            return;
        }

        msgBusqueda.classList.add('d-none');
        coincidencias.forEach(r => {
            const opt = document.createElement('option');
            opt.value = r.id;
            opt.textContent = `${r.nombre} (${r.origen} → ${r.destino})`;
            selectRuta.appendChild(opt);
        });

        if (!cargarPrimeraCoincidencia && coincidencias.some(r => String(r.id) === String(seleccionPrevia))) {
            selectRuta.value = seleccionPrevia;
        } else {
            selectRuta.value = coincidencias[0].id;
            cargarRutaEnMapa(coincidencias[0].id);
        }
    }

    formBuscar.addEventListener('submit', function (e) {
        e.preventDefault();
        filtrarRutas(buscarInput.value, true);
    });

    buscarInput.addEventListener('input', function () {
        filtrarRutas(buscarInput.value, true);
    });

    btnLimpiar.addEventListener('click', function () {
        buscarInput.value = '';
        filtrarRutas('', true);
        buscarInput.focus();
    });

    selectRuta.addEventListener('change', function () {
        if (this.value) {
            cargarRutaEnMapa(this.value);
        }
    });

    if (rutas.length > 0) {
        if (buscarInput.value.trim() !== '') {
            filtrarRutas(buscarInput.value, true);
        } else {
            cargarRutaEnMapa(selectRuta.value || rutas[0].id);
        }
    }
});
</script>
