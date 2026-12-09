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

    <div class="dash-table-card route-search-card mb-3 mb-md-4">
        <div class="dash-table-header">
            <h3><i class="fas fa-route me-2"></i>Buscar ruta</h3>
        </div>
        <form id="formBuscarRuta" class="p-3 p-md-4" onsubmit="return false;">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-8 col-lg-9">
                    <label for="buscarRutaInput" class="form-label fw-semibold">Buscar ruta</label>
                    <div class="route-autocomplete" id="routeAutocomplete">
                        <div class="route-search-input-wrap">
                            <span class="route-search-icon"><i class="fas fa-search"></i></span>
                            <input
                                type="text"
                                id="buscarRutaInput"
                                class="form-control route-search-input"
                                value="<?= htmlspecialchars($busqueda); ?>"
                                placeholder="<?= empty($rutas) ? 'No hay rutas registradas' : 'Nombre, origen, destino o paradero...'; ?>"
                                autocomplete="off"
                                role="combobox"
                                aria-autocomplete="list"
                                aria-expanded="false"
                                aria-controls="sugerenciasRuta"
                                <?= empty($rutas) ? 'disabled' : ''; ?>
                            >
                            <button
                                type="button"
                                id="btnLimpiarRuta"
                                class="route-clear-btn <?= $busqueda === '' ? 'd-none' : ''; ?>"
                                aria-label="Limpiar búsqueda"
                                title="Limpiar búsqueda"
                            >
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div id="sugerenciasRuta" class="route-suggestions d-none" role="listbox" aria-label="Sugerencias de rutas"></div>
                    </div>
                </div>
                <div class="col-12 col-md-4 col-lg-3 d-flex">
                    <button
                        type="button"
                        id="btnInvertirSentido"
                        class="btn btn-outline-simu route-invert-btn w-100"
                        disabled
                        aria-disabled="true"
                        title="Esta ruta no cuenta con sentido inverso registrado"
                    >
                        <i class="fas fa-exchange-alt me-2"></i>
                        <span>Invertir sentido</span>
                    </button>
                </div>
            </div>

            <div id="rutaActivaIndicador" class="route-active-badge d-none" aria-live="polite">
                <span class="route-active-pill"><i class="fas fa-route me-1"></i>Ruta activa</span>
                <div class="route-active-details">
                    <span id="rutaActivaNombre" class="route-active-name"></span>
                    <span id="rutaActivaTrayecto" class="route-active-meta"></span>
                </div>
            </div>

            <div id="mensajeBusquedaRuta" class="alert alert-warning mt-3 mb-0 py-2 d-none" role="status"></div>
        </form>
    </div>

    <div class="row g-3 g-md-4">
        <div class="col-12 col-lg-8">
            <div class="dash-table-card h-100 overflow-hidden">
                <div class="map-stage-wrap">
                    <div id="mapCliente" class="w-100 route-map-container"></div>

                    <div class="map-quick-controls" aria-label="Controles rápidos del mapa">
                        <button type="button" id="btnCentrarBus" class="map-float-btn" disabled title="Centrar en el bus activo">
                            <i class="fas fa-bus"></i>
                            <span>Centrar en el bus</span>
                        </button>
                        <button type="button" id="btnMiUbicacion" class="map-float-btn" title="Mostrar mi ubicación en el mapa">
                            <i class="fas fa-location-crosshairs"></i>
                            <span>Mi ubicación</span>
                        </button>
                    </div>

                    <div id="mapLegend" class="map-legend" aria-label="Leyenda del mapa">
                        <button type="button" id="btnToggleLegend" class="map-legend-toggle" aria-expanded="true">
                            <span><i class="fas fa-layer-group me-1 text-info"></i>Leyenda</span>
                            <i class="fas fa-chevron-down" id="legendChevron"></i>
                        </button>
                        <div class="map-legend-body">
                            <div class="map-legend-item">
                                <span class="map-legend-dot map-legend-dot--bus"><i class="fas fa-bus"></i></span>
                                <span>Bus en movimiento</span>
                            </div>
                            <div class="map-legend-item">
                                <span class="map-legend-dot map-legend-dot--user"><i class="fas fa-circle"></i></span>
                                <span>Tu ubicación</span>
                            </div>
                            <div class="map-legend-item">
                                <span class="map-legend-dot map-legend-dot--stop"><i class="fas fa-location-dot"></i></span>
                                <span>Paraderos de la ruta</span>
                            </div>
                            <div class="map-legend-item">
                                <span class="map-legend-dot map-legend-dot--ref"><i class="fas fa-flag-checkered"></i></span>
                                <span>Origen / Destino</span>
                            </div>
                        </div>
                    </div>

                    <div id="avisoUbicacionMapa" class="map-geo-notice d-none" role="status" aria-live="polite"></div>
                </div>

                <div class="p-3 border-top route-status-card">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="badge bg-success" id="estadoTiempoReal">
                                <i class="fas fa-circle me-1"></i> EN TIEMPO REAL
                            </span>
                            <span class="route-bus-badge is-unassigned" id="vehiculoActivoBadge">
                                <i class="fas fa-bus"></i>
                                <span id="vehiculoActivoTexto">Bus · Sin asignar</span>
                            </span>
                        </div>
                        <div class="route-eta-pill" id="etaCliente">
                            <i class="fas fa-clock"></i>
                            <span id="etaTextoCliente">Calculando llegada...</span>
                        </div>
                    </div>
                    <div class="fw-bold small mb-2" id="llegandoCliente">
                        <?= empty($rutas) ? 'Sin rutas disponibles' : 'Cargando ruta en el mapa...'; ?>
                    </div>
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 text-muted small mb-1">
                        <span id="paradaActualCliente">Esperando selección de ruta</span>
                        <div class="d-flex align-items-center gap-2 ms-auto">
                            <span id="progresoParaderoContexto" class="fw-semibold"></span>
                            <span id="progresoClientePct" class="fw-bold text-info">0%</span>
                        </div>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div
                            class="progress-bar bg-info progress-bar-striped progress-bar-animated"
                            id="progressBarCliente"
                            role="progressbar"
                            style="width: 0%"
                        ></div>
                    </div>
                    <div id="pqrsRutaWrap" class="route-pqrs-link-wrap d-none">
                        <a id="linkPqrsRuta" href="index.php?pg=nuevaPQRS" class="route-pqrs-link">
                            <i class="fas fa-comment-dots"></i>
                            <span>¿Algún problema con esta ruta?</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="dash-table-card h-100 d-flex flex-column">
                <div class="dash-table-header stops-card-header">
                    <h3><i class="fas fa-map-marker-alt me-2"></i>Paraderos de la ruta</h3>
                    <span id="contadorParaderosRuta" class="stops-count-pill d-none">0</span>
                </div>
                <div id="paraderosScrollWrap" class="stops-timeline-scroll flex-grow-1">
                    <ul id="listaParaderosCliente" class="stops-timeline">
                        <li class="stops-empty-state">
                            <span class="stops-empty-icon"><i class="fas fa-route"></i></span>
                            <span class="stops-empty-title">Sin ruta seleccionada</span>
                            <span class="stops-empty-desc">Busca y selecciona una ruta para ver el orden de sus paraderos.</span>
                        </li>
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
    const autocompleteWrap = document.getElementById('routeAutocomplete');
    const buscarInput = document.getElementById('buscarRutaInput');
    const sugerenciasBox = document.getElementById('sugerenciasRuta');
    const btnInvertir = document.getElementById('btnInvertirSentido');
    const rutaActivaIndicador = document.getElementById('rutaActivaIndicador');
    const rutaActivaNombre = document.getElementById('rutaActivaNombre');
    const rutaActivaTrayecto = document.getElementById('rutaActivaTrayecto');
    const formBuscar = document.getElementById('formBuscarRuta');
    const btnLimpiar = document.getElementById('btnLimpiarRuta');
    const msgBusqueda = document.getElementById('mensajeBusquedaRuta');
    const listaParaderos = document.getElementById('listaParaderosCliente');
    const paraderosScrollWrap = document.getElementById('paraderosScrollWrap');
    const contadorParaderosRuta = document.getElementById('contadorParaderosRuta');
    const btnCentrarBus = document.getElementById('btnCentrarBus');
    const btnMiUbicacion = document.getElementById('btnMiUbicacion');
    const mapLegend = document.getElementById('mapLegend');
    const btnToggleLegend = document.getElementById('btnToggleLegend');
    const legendChevron = document.getElementById('legendChevron');
    const avisoUbicacionMapa = document.getElementById('avisoUbicacionMapa');
    const vehiculoActivoBadge = document.getElementById('vehiculoActivoBadge');
    const vehiculoActivoTexto = document.getElementById('vehiculoActivoTexto');
    const etaTextoCliente = document.getElementById('etaTextoCliente');
    const progresoParaderoContexto = document.getElementById('progresoParaderoContexto');
    const pqrsRutaWrap = document.getElementById('pqrsRutaWrap');
    const linkPqrsRuta = document.getElementById('linkPqrsRuta');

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

    const userIcon = L.divIcon({
        html: '<span class="user-location-pin"></span>',
        className: '',
        iconSize: [18, 18],
        iconAnchor: [9, 9]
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
    let userLocationMarker = null;
    let routeLine = null;
    let extraMarkers = [];
    let timer = null;
    let avisoTimer = null;
    let puntosRuta = [];
    let indicesParadas = [];
    let pasoActual = 0;
    let paraderoEnfocadoIdx = -1;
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
        btnCentrarBus.disabled = true;
        extraMarkers.forEach(m => map.removeLayer(m));
        extraMarkers = [];
    }

    function calcularIndicesParadas(puntos, paradasCoords) {
        if (!Array.isArray(puntos) || puntos.length === 0 || !Array.isArray(paradasCoords) || paradasCoords.length === 0) {
            return [];
        }
        const indices = [];
        let inicioBusqueda = 0;
        for (const coord of paradasCoords) {
            let mejorIdx = inicioBusqueda;
            let mejorDist = Infinity;
            for (let i = inicioBusqueda; i < puntos.length; i++) {
                const dLat = puntos[i][0] - coord[0];
                const dLng = puntos[i][1] - coord[1];
                const dist = dLat * dLat + dLng * dLng;
                if (dist < mejorDist) {
                    mejorDist = dist;
                    mejorIdx = i;
                }
            }
            indices.push(mejorIdx);
            inicioBusqueda = mejorIdx;
        }
        return indices;
    }

    function formatearTiempoNatural(segundos) {
        if (segundos <= 0) {
            return 'en segundos';
        }
        if (segundos < 60) {
            return 'en < 1 min';
        }
        if (segundos < 3600) {
            const mins = Math.max(1, Math.round(segundos / 60));
            return `en ~${mins} min`;
        }
        const horas = Math.floor(segundos / 3600);
        const minsRest = Math.round((segundos % 3600) / 60);
        return minsRest > 0 ? `en ~${horas} h ${minsRest} min` : `en ~${horas} h`;
    }

    function actualizarBadgeVehiculo(ruta) {
        const vehiculo = ruta && ruta.vehiculo ? String(ruta.vehiculo).trim() : '';
        const activas = ruta && ruta.busetas_activas != null ? Number(ruta.busetas_activas) : 0;
        if (vehiculo && vehiculo.toLowerCase() !== 'sin asignar' && activas !== 0) {
            vehiculoActivoBadge.classList.remove('is-unassigned');
            vehiculoActivoTexto.textContent = `Bus · ${vehiculo}`;
        } else {
            vehiculoActivoBadge.classList.add('is-unassigned');
            vehiculoActivoTexto.textContent = 'Bus · Sin asignar';
        }
    }

    function actualizarProgresoUI(indice, total) {
        const pct = total > 1 ? Math.round((indice / (total - 1)) * 100) : 100;
        document.getElementById('progressBarCliente').style.width = pct + '%';
        document.getElementById('progresoClientePct').textContent = pct + '%';

        const totalParadas = rutaActiva && Array.isArray(rutaActiva.paradas) ? rutaActiva.paradas.length : 0;
        if (totalParadas > 0 && indicesParadas.length === totalParadas) {
            let idxSiguiente = indicesParadas.findIndex(idxP => idxP > indice);
            if (idxSiguiente === -1) {
                progresoParaderoContexto.textContent = `Paradero ${totalParadas} de ${totalParadas}`;
                const segDestino = Math.max(0, Math.round((total - 1 - indice) * 0.8));
                const destinoNombre = rutaActiva ? rutaActiva.destino : 'destino';
                etaTextoCliente.textContent = segDestino === 0
                    ? `Llegando a ${destinoNombre}`
                    : `Llega ${formatearTiempoNatural(segDestino)} a ${destinoNombre}`;
            } else {
                const paraderoObj = rutaActiva.paradas[idxSiguiente];
                progresoParaderoContexto.textContent = `Paradero ${idxSiguiente + 1} de ${totalParadas}`;
                const segParadero = Math.max(0, Math.round((indicesParadas[idxSiguiente] - indice) * 0.8));
                etaTextoCliente.textContent = `Llega ${formatearTiempoNatural(segParadero)} al ${paraderoObj.nombre}`;
            }
        } else {
            progresoParaderoContexto.textContent = 'Recorrido directo';
            const segDestino = Math.max(0, Math.round((total - 1 - indice) * 0.8));
            const destinoNombre = rutaActiva ? rutaActiva.destino : 'destino';
            etaTextoCliente.textContent = segDestino === 0
                ? `Llegando a ${destinoNombre}`
                : `Llega ${formatearTiempoNatural(segDestino)} a ${destinoNombre}`;
        }

        actualizarTimelineParaderos(indice, false);
    }

    function formatearEtaParadero(segundos) {
        if (segundos <= 0) return 'Llegando';
        if (segundos < 60) return '< 1 min';
        if (segundos < 3600) {
            return `~${Math.max(1, Math.round(segundos / 60))} min`;
        }
        const h = Math.floor(segundos / 3600);
        const m = Math.round((segundos % 3600) / 60);
        return m > 0 ? `~${h} h ${m} min` : `~${h} h`;
    }

    function marcarParaderoEnfocado(idx) {
        paraderoEnfocadoIdx = idx;
        const items = listaParaderos.querySelectorAll('.stops-timeline-item');
        items.forEach((item, i) => {
            item.classList.toggle('is-focused', i === idx);
        });
    }

    function actualizarTimelineParaderos(indiceActual, autoScroll) {
        const items = listaParaderos.querySelectorAll('.stops-timeline-item');
        if (!items.length || !rutaActiva || !Array.isArray(rutaActiva.paradas)) return;

        const tieneIndices = indicesParadas.length === rutaActiva.paradas.length;
        const idxSiguiente = tieneIndices
            ? indicesParadas.findIndex(idxP => idxP > indiceActual)
            : 0;

        items.forEach((item, idx) => {
            const paradero = rutaActiva.paradas[idx];
            const nodeEl = item.querySelector('.stops-timeline-node');
            const badgeEl = item.querySelector('.stops-next-badge');
            const etaEl = item.querySelector('.stops-eta-chip');

            const recorrido = tieneIndices && idxSiguiente === -1
                ? true
                : (tieneIndices && idx < idxSiguiente);
            const esProximo = idx === idxSiguiente;

            item.classList.toggle('is-passed', recorrido);
            item.classList.toggle('is-next', esProximo);

            if (nodeEl) {
                nodeEl.innerHTML = recorrido ? '<i class="fas fa-check"></i>' : String(idx + 1);
            }
            if (badgeEl) {
                badgeEl.classList.toggle('d-none', !esProximo);
            }

            if (etaEl) {
                if (paradero && paradero.tiempo_estimado) {
                    etaEl.innerHTML = `<i class="fas fa-clock"></i>${escapeHtml(paradero.tiempo_estimado)}`;
                    etaEl.classList.remove('d-none');
                } else if (recorrido) {
                    etaEl.innerHTML = '<i class="fas fa-check"></i>Recorrido';
                    etaEl.classList.remove('d-none');
                } else if (tieneIndices) {
                    const segs = Math.max(0, Math.round((indicesParadas[idx] - indiceActual) * 0.8));
                    etaEl.innerHTML = `<i class="fas fa-clock"></i>${formatearEtaParadero(segs)}`;
                    etaEl.classList.remove('d-none');
                } else {
                    etaEl.classList.add('d-none');
                }
            }
        });

        if (autoScroll && idxSiguiente >= 0 && items[idxSiguiente] && paraderosScrollWrap) {
            const target = items[idxSiguiente];
            const topOffset = Math.max(0, target.offsetTop - 16);
            paraderosScrollWrap.scrollTo({ top: topOffset, behavior: 'smooth' });
        }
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
        paraderoEnfocadoIdx = -1;

        if (!ruta || !ruta.paradas || ruta.paradas.length === 0) {
            contadorParaderosRuta.classList.add('d-none');
            listaParaderos.innerHTML = `
                <li class="stops-empty-state">
                    <span class="stops-empty-icon"><i class="fas fa-map-signs"></i></span>
                    <span class="stops-empty-title">Sin paraderos registrados</span>
                    <span class="stops-empty-desc">Esta ruta opera con recorrido directo entre origen y destino.</span>
                </li>
            `;
            return;
        }

        contadorParaderosRuta.textContent = `${ruta.paradas.length}`;
        contadorParaderosRuta.classList.remove('d-none');

        ruta.paradas.forEach((paradero, idx) => {
            const li = document.createElement('li');
            li.className = 'stops-timeline-item';
            li.setAttribute('tabindex', '0');
            li.setAttribute('role', 'button');
            li.setAttribute('aria-label', `Enfocar paradero ${paradero.nombre} en el mapa`);

            const node = document.createElement('span');
            node.className = 'stops-timeline-node';
            node.textContent = String(idx + 1);

            const content = document.createElement('div');
            content.className = 'stops-timeline-content';

            const top = document.createElement('div');
            top.className = 'stops-timeline-top';

            const name = document.createElement('span');
            name.className = 'stops-timeline-name';
            name.textContent = paradero.nombre || '';

            const nextBadge = document.createElement('span');
            nextBadge.className = 'stops-next-badge d-none';
            nextBadge.textContent = 'Próximo';

            top.appendChild(name);
            top.appendChild(nextBadge);

            const meta = document.createElement('div');
            meta.className = 'stops-timeline-meta';

            const ubicacion = document.createElement('span');
            ubicacion.textContent = paradero.ubicacion || '';

            const etaChip = document.createElement('span');
            etaChip.className = 'stops-eta-chip d-none';

            meta.appendChild(ubicacion);
            meta.appendChild(etaChip);

            content.appendChild(top);
            content.appendChild(meta);

            const btnUbicar = document.createElement('button');
            btnUbicar.type = 'button';
            btnUbicar.className = 'stops-focus-btn';
            btnUbicar.title = 'Ver en el mapa';
            btnUbicar.setAttribute('aria-label', `Ver ${paradero.nombre} en el mapa`);
            btnUbicar.innerHTML = '<i class="fas fa-crosshairs"></i>';

            const enfocarEnMapa = () => {
                marcarParaderoEnfocado(idx);
                const marcador = marcadoresParaderos[idx];
                if (marcador) {
                    map.setView(marcador.getLatLng(), 15, { animate: true });
                    marcador.openPopup();
                }
            };

            li.addEventListener('click', enfocarEnMapa);
            li.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    enfocarEnMapa();
                }
            });
            btnUbicar.addEventListener('click', (e) => {
                e.stopPropagation();
                enfocarEnMapa();
            });

            li.appendChild(node);
            li.appendChild(content);
            li.appendChild(btnUbicar);
            listaParaderos.appendChild(li);
        });
    }

    let indiceResaltado = -1;
    let coincidenciasActuales = [];

    function normalizarTexto(texto) {
        return String(texto || '')
            .trim()
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/\s+/g, ' ');
    }

    function buscarRutaInversa(ruta) {
        if (!ruta) return null;
        const origenNorm = normalizarTexto(ruta.origen);
        const destinoNorm = normalizarTexto(ruta.destino);
        return rutas.find(r =>
            String(r.id) !== String(ruta.id) &&
            normalizarTexto(r.origen) === destinoNorm &&
            normalizarTexto(r.destino) === origenNorm
        ) || null;
    }

    function actualizarIndicadorRuta(ruta) {
        if (!ruta) {
            rutaActivaIndicador.classList.add('d-none');
            pqrsRutaWrap.classList.add('d-none');
            btnInvertir.disabled = true;
            btnInvertir.setAttribute('aria-disabled', 'true');
            btnInvertir.title = 'Selecciona una ruta para invertir su sentido';
            return;
        }

        linkPqrsRuta.href = `index.php?pg=nuevaPQRS&id_ruta=${encodeURIComponent(ruta.id)}&ruta=${encodeURIComponent(ruta.nombre)}`;
        pqrsRutaWrap.classList.remove('d-none');

        rutaActivaNombre.textContent = ruta.nombre;
        const partes = [`${ruta.origen} → ${ruta.destino}`];
        if (ruta.horario) {
            partes.push(`Horario: ${ruta.horario}`);
        }
        if (ruta.vehiculo) {
            partes.push(`Buseta: ${ruta.vehiculo}`);
        }
        rutaActivaTrayecto.textContent = partes.join(' · ');
        rutaActivaIndicador.classList.remove('d-none');

        const inversa = buscarRutaInversa(ruta);
        if (inversa) {
            btnInvertir.disabled = false;
            btnInvertir.setAttribute('aria-disabled', 'false');
            btnInvertir.title = `Cambiar a ${inversa.origen} → ${inversa.destino}`;
        } else {
            btnInvertir.disabled = true;
            btnInvertir.setAttribute('aria-disabled', 'true');
            btnInvertir.title = 'Esta ruta no cuenta con sentido inverso registrado';
        }
    }

    async function cargarRutaEnMapa(idRuta) {
        const ruta = rutas.find(r => String(r.id) === String(idRuta));
        if (!ruta) return;

        const miToken = ++cargarToken;
        rutaActiva = ruta;
        actualizarIndicadorRuta(ruta);
        actualizarBadgeVehiculo(ruta);
        limpiarCapas();

        document.getElementById('llegandoCliente').innerHTML =
            `<i class="fas fa-location-arrow me-1 text-primary"></i> ${escapeHtml(ruta.origen)} → ${escapeHtml(ruta.destino)}`;
        document.getElementById('paradaActualCliente').textContent = 'Calculando ruta en el mapa...';
        document.getElementById('progressBarCliente').style.width = '0%';
        document.getElementById('progresoClientePct').textContent = '0%';
        progresoParaderoContexto.textContent = Array.isArray(ruta.paradas) && ruta.paradas.length > 0
            ? `Paradero 1 de ${ruta.paradas.length}`
            : 'Recorrido directo';
        etaTextoCliente.textContent = 'Calculando llegada...';

        const inicioCoords = await geocodificar(ruta.origen);
        const destinoCoords = await geocodificar(ruta.destino);
        if (miToken !== cargarToken) return;

        const paradasCoords = [];
        const marcadoresParaderos = [];

        if (Array.isArray(ruta.paradas) && ruta.paradas.length > 0) {
            for (let idx = 0; idx < ruta.paradas.length; idx++) {
                const paradero = ruta.paradas[idx];
                const c = await geocodificar(paradero.ubicacion || paradero.nombre);
                if (miToken !== cargarToken) return;
                paradasCoords.push(c);
                const m = L.marker(c, { icon: stopIcon })
                    .addTo(map)
                    .bindTooltip(`Paradero: ${escapeHtml(paradero.nombre)}`, { direction: 'top', offset: [0, -18] })
                    .bindPopup(`<strong>${escapeHtml(paradero.nombre)}</strong><br>${escapeHtml(paradero.ubicacion)}`);
                m.on('click', () => {
                    marcarParaderoEnfocado(idx);
                });
                extraMarkers.push(m);
                marcadoresParaderos.push(m);
            }
        }

        renderizarListaParaderos(ruta, marcadoresParaderos);

        const waypoints = [inicioCoords, ...paradasCoords, destinoCoords];
        const puntos = await calcularRecorrido(waypoints);
        if (miToken !== cargarToken) return;

        puntosRuta = puntos;
        indicesParadas = calcularIndicesParadas(puntosRuta, paradasCoords);
        pasoActual = 0;
        actualizarTimelineParaderos(0, true);

        const mOrigen = L.marker(inicioCoords, { icon: origenIcon })
            .addTo(map)
            .bindTooltip(`Origen: ${escapeHtml(ruta.origen)}`, { direction: 'top', offset: [0, -10] })
            .bindPopup(`<strong>Origen:</strong> ${escapeHtml(ruta.origen)}`);
        const mDestino = L.marker(destinoCoords, { icon: destinoIcon })
            .addTo(map)
            .bindTooltip(`Destino: ${escapeHtml(ruta.destino)}`, { direction: 'top', offset: [0, -10] })
            .bindPopup(`<strong>Destino:</strong> ${escapeHtml(ruta.destino)}`);
        extraMarkers.push(mOrigen, mDestino);

        routeLine = L.polyline(puntosRuta, {
            color: '#00a8cd',
            weight: 5,
            opacity: 0.85
        }).addTo(map);

        const busTooltip = ruta.vehiculo && String(ruta.vehiculo).toLowerCase() !== 'sin asignar'
            ? `Bus ${escapeHtml(ruta.vehiculo)} en movimiento`
            : 'Bus en movimiento';

        busMarker = L.marker(puntosRuta[0], { icon: busIcon })
            .addTo(map)
            .bindTooltip(busTooltip, { direction: 'top', offset: [0, -14] })
            .bindPopup(`<strong>${escapeHtml(ruta.nombre)}</strong><br>Buseta: ${escapeHtml(ruta.vehiculo)}`);

        btnCentrarBus.disabled = false;
        map.fitBounds(routeLine.getBounds(), { padding: [45, 45] });
        iniciarAnimacion();
    }

    function obtenerCoincidencias(texto) {
        const termino = normalizarTexto(texto);
        if (!termino) {
            return rutas.map(r => ({ ruta: r, paraderoCoincidente: null }));
        }

        const resultados = [];
        for (const r of rutas) {
            const enRuta = [r.nombre, r.origen, r.destino, r.vehiculo].some(
                campo => normalizarTexto(campo).includes(termino)
            );
            const paradaMatch = Array.isArray(r.paradas)
                ? r.paradas.find(p =>
                    normalizarTexto(p.nombre).includes(termino) ||
                    normalizarTexto(p.ubicacion).includes(termino)
                )
                : null;

            if (enRuta || paradaMatch) {
                resultados.push({
                    ruta: r,
                    paraderoCoincidente: !enRuta && paradaMatch ? paradaMatch.nombre : null
                });
            }
        }
        return resultados;
    }

    function cerrarSugerencias() {
        sugerenciasBox.classList.add('d-none');
        buscarInput.setAttribute('aria-expanded', 'false');
        indiceResaltado = -1;
    }

    function actualizarResaltado() {
        const items = sugerenciasBox.querySelectorAll('.route-suggestion-item');
        items.forEach((item, idx) => {
            const activo = idx === indiceResaltado;
            item.classList.toggle('is-highlighted', activo);
            if (activo) {
                item.scrollIntoView({ block: 'nearest' });
            }
        });
    }

    function seleccionarRuta(ruta, enfocarInput) {
        if (!ruta) return;
        buscarInput.value = ruta.nombre;
        btnLimpiar.classList.toggle('d-none', buscarInput.value.trim() === '');
        msgBusqueda.classList.add('d-none');
        cerrarSugerencias();
        cargarRutaEnMapa(ruta.id);
        if (enfocarInput) {
            buscarInput.blur();
        }
    }

    function renderizarSugerencias(textoFiltro, abrirLista) {
        coincidenciasActuales = obtenerCoincidencias(textoFiltro);
        sugerenciasBox.innerHTML = '';
        indiceResaltado = -1;

        if (coincidenciasActuales.length === 0) {
            const vacio = document.createElement('div');
            vacio.className = 'route-suggestion-empty';
            vacio.textContent = 'No se encontraron rutas por nombre, origen, destino o paradero.';
            sugerenciasBox.appendChild(vacio);
            msgBusqueda.textContent = 'No se encontraron rutas con ese criterio. Prueba con otro nombre, origen, destino o paradero.';
            msgBusqueda.classList.remove('d-none');
        } else {
            msgBusqueda.classList.add('d-none');
            coincidenciasActuales.forEach((itemData, idx) => {
                const r = itemData.ruta;
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'route-suggestion-item';
                btn.setAttribute('role', 'option');
                btn.setAttribute('data-index', String(idx));
                if (rutaActiva && String(rutaActiva.id) === String(r.id)) {
                    btn.classList.add('is-active');
                }

                const matchHtml = itemData.paraderoCoincidente
                    ? `<span class="route-suggestion-match"><i class="fas fa-map-marker-alt me-1"></i>${escapeHtml(itemData.paraderoCoincidente)}</span>`
                    : '';

                btn.innerHTML = `
                    <span class="route-suggestion-title">${escapeHtml(r.nombre)}</span>
                    <span class="route-suggestion-meta">
                        <span><i class="fas fa-arrow-right me-1 text-info"></i>${escapeHtml(r.origen)} → ${escapeHtml(r.destino)}</span>
                        ${matchHtml}
                    </span>
                `;

                btn.addEventListener('mousedown', function (e) {
                    e.preventDefault();
                    seleccionarRuta(r, true);
                });

                sugerenciasBox.appendChild(btn);
            });
        }

        if (abrirLista) {
            sugerenciasBox.classList.remove('d-none');
            buscarInput.setAttribute('aria-expanded', 'true');
        }
    }

    formBuscar.addEventListener('submit', function (e) {
        e.preventDefault();
        if (coincidenciasActuales.length > 0) {
            const elegido = indiceResaltado >= 0 ? coincidenciasActuales[indiceResaltado] : coincidenciasActuales[0];
            seleccionarRuta(elegido.ruta, true);
        }
    });

    buscarInput.addEventListener('focus', function () {
        if (rutas.length === 0) return;
        const mostrarTodas = !buscarInput.value.trim() ||
            (rutaActiva && normalizarTexto(buscarInput.value) === normalizarTexto(rutaActiva.nombre));
        renderizarSugerencias(mostrarTodas ? '' : buscarInput.value, true);
    });

    buscarInput.addEventListener('input', function () {
        const valor = buscarInput.value;
        btnLimpiar.classList.toggle('d-none', valor.trim() === '');
        renderizarSugerencias(valor, true);
    });

    buscarInput.addEventListener('keydown', function (e) {
        if (sugerenciasBox.classList.contains('d-none')) {
            if (e.key === 'ArrowDown' && rutas.length > 0) {
                e.preventDefault();
                renderizarSugerencias('', true);
            }
            return;
        }

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            if (coincidenciasActuales.length > 0) {
                indiceResaltado = (indiceResaltado + 1) % coincidenciasActuales.length;
                actualizarResaltado();
            }
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            if (coincidenciasActuales.length > 0) {
                indiceResaltado = indiceResaltado <= 0 ? coincidenciasActuales.length - 1 : indiceResaltado - 1;
                actualizarResaltado();
            }
        } else if (e.key === 'Enter') {
            e.preventDefault();
            if (coincidenciasActuales.length > 0) {
                const elegido = indiceResaltado >= 0 ? coincidenciasActuales[indiceResaltado] : coincidenciasActuales[0];
                seleccionarRuta(elegido.ruta, true);
            }
        } else if (e.key === 'Escape') {
            cerrarSugerencias();
        }
    });

    btnLimpiar.addEventListener('click', function () {
        buscarInput.value = '';
        btnLimpiar.classList.add('d-none');
        msgBusqueda.classList.add('d-none');
        renderizarSugerencias('', true);
        buscarInput.focus();
    });

    btnInvertir.addEventListener('click', function () {
        const inversa = buscarRutaInversa(rutaActiva);
        if (inversa) {
            seleccionarRuta(inversa, false);
        }
    });

    function mostrarAvisoMapa(mensaje) {
        if (avisoTimer) {
            clearTimeout(avisoTimer);
            avisoTimer = null;
        }
        avisoUbicacionMapa.innerHTML = `<i class="fas fa-circle-info text-warning"></i><span>${escapeHtml(mensaje)}</span>`;
        avisoUbicacionMapa.classList.remove('d-none');
        avisoTimer = setTimeout(() => {
            avisoUbicacionMapa.classList.add('d-none');
        }, 4500);
    }

    function actualizarEstadoLeyenda(colapsada) {
        mapLegend.classList.toggle('is-collapsed', colapsada);
        btnToggleLegend.setAttribute('aria-expanded', colapsada ? 'false' : 'true');
        legendChevron.className = colapsada ? 'fas fa-chevron-up' : 'fas fa-chevron-down';
    }

    if (window.matchMedia('(max-width: 767.98px)').matches) {
        actualizarEstadoLeyenda(true);
    }

    btnToggleLegend.addEventListener('click', function () {
        const estaColapsada = mapLegend.classList.contains('is-collapsed');
        actualizarEstadoLeyenda(!estaColapsada);
    });

    btnCentrarBus.addEventListener('click', function () {
        if (!busMarker) return;
        map.flyTo(busMarker.getLatLng(), Math.max(map.getZoom(), 15), { animate: true, duration: 0.7 });
    });

    btnMiUbicacion.addEventListener('click', function () {
        if (!navigator.geolocation) {
            mostrarAvisoMapa('Tu navegador no admite geolocalización.');
            return;
        }

        btnMiUbicacion.disabled = true;
        navigator.geolocation.getCurrentPosition(
            function (pos) {
                btnMiUbicacion.disabled = false;
                const coords = [pos.coords.latitude, pos.coords.longitude];
                if (userLocationMarker) {
                    userLocationMarker.setLatLng(coords);
                } else {
                    userLocationMarker = L.marker(coords, { icon: userIcon })
                        .addTo(map)
                        .bindTooltip('Tu ubicación', { direction: 'top', offset: [0, -10] })
                        .bindPopup('<strong>Tu ubicación actual</strong>');
                }
                map.flyTo(coords, 15, { animate: true, duration: 0.7 });
            },
            function (err) {
                btnMiUbicacion.disabled = false;
                if (err && err.code === 1) {
                    mostrarAvisoMapa('Permiso de ubicación denegado. Actívalo en tu navegador para verte en el mapa.');
                } else {
                    mostrarAvisoMapa('No se pudo obtener tu ubicación actual.');
                }
            },
            { enableHighAccuracy: true, timeout: 8000, maximumAge: 30000 }
        );
    });

    document.addEventListener('click', function (e) {
        if (!autocompleteWrap.contains(e.target)) {
            cerrarSugerencias();
        }
    });

    if (rutas.length > 0) {
        if (buscarInput.value.trim() !== '') {
            const iniciales = obtenerCoincidencias(buscarInput.value);
            if (iniciales.length > 0) {
                cargarRutaEnMapa(iniciales[0].ruta.id);
            } else {
                msgBusqueda.textContent = 'No se encontraron rutas con ese criterio. Prueba con otro nombre, origen, destino o paradero.';
                msgBusqueda.classList.remove('d-none');
                cargarRutaEnMapa(rutas[0].id);
            }
        } else {
            cargarRutaEnMapa(rutas[0].id);
        }
    }
});
</script>
