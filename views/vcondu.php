<?php
require_once __DIR__ . '/../controllers/ccondu.php';

$controladorConductor = new Ccondu();
$datosConductor = $controladorConductor->index();

$esConductor = !empty($datosConductor["esConductor"]);
$autorizado = $datosConductor["autorizado"] ?? true;
$errorBd = !empty($datosConductor["errorBd"]);
$conductor = $datosConductor["conductor"] ?? null;
$rutas = $datosConductor["rutas"] ?? [];
$listaConductores = $datosConductor["listaConductores"] ?? [];
$idSeleccionado = $datosConductor["idSeleccionado"] ?? null;
?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<div class="dashboard-container">

    <header class="dash-header">
        <h1 class="dash-title"><i class="fas fa-route"></i> Panel Operativo Conductor</h1>
        <p class="dash-subtitle">Seguimiento en vivo de trayectos, paraderos y telemetría de ruta</p>
    </header>

    <?php if (!$autorizado) { ?>
        <div class="alert alert-danger shadow-sm" role="alert">
            <i class="fas fa-lock me-2"></i> No tienes permisos para acceder a este módulo.
        </div>
    <?php } elseif ($errorBd) { ?>
        <div class="alert alert-warning shadow-sm" role="alert">
            <i class="fas fa-database me-2"></i> No se pudo conectar con la base de datos. Verifica que el servicio <strong>MySQL</strong> esté iniciado en XAMPP.
        </div>
    <?php } else { ?>

    <?php if (!$esConductor) { ?>
        <!-- Selector de Conductor (solo Administrador / Operador) -->
        <div class="card mb-4">
            <div class="card-body p-3">
                <div class="row align-items-center">
                    <div class="col-12 col-md-3">
                        <label for="selectorConductorPrincipal" class="form-label fw-bold text-dark mb-1 mb-md-0">
                            <i class="fas fa-user-check text-primary me-1"></i> Conductor a cargo:
                        </label>
                    </div>
                    <div class="col-12 col-md-9">
                        <select id="selectorConductorPrincipal" class="form-select">
                            <option value="">-- Seleccione o busque un conductor --</option>
                            <?php foreach ($listaConductores as $c) { ?>
                                <option value="<?= $c['id']; ?>" <?= (string)$c['id'] === (string)$idSeleccionado ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($c['nombre']); ?> (Licencia: <?= htmlspecialchars($c['licencia']); ?>)
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    <?php } else { ?>
        <!-- Identificación del conductor autenticado (sin selector de otros conductores) -->
        <div class="card mb-4">
            <div class="card-body p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-user-check text-primary"></i>
                    <span class="fw-bold text-dark">Conductor a cargo:</span>
                    <span class="text-dark"><?= htmlspecialchars($conductor['nombre'] ?? ($_SESSION['usuario'] ?? 'Conductor')); ?></span>
                </div>
                <div class="d-flex align-items-center gap-2 small text-muted">
                    <span>Licencia: <strong><?= htmlspecialchars($conductor['licencia'] ?? 'Sin licencia'); ?></strong></span>
                    <span class="badge bg-success"><?= htmlspecialchars($conductor['estado'] ?? 'Activo'); ?></span>
                </div>
            </div>
        </div>
    <?php } ?>

    <!-- Selector de Trayecto y Destino -->
    <div class="bg-white p-4 rounded shadow-sm border mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-12 col-md-4">
                <label for="rutaConductor" class="form-label fw-bold small text-secondary">Seleccionar trayecto:</label>
                <select id="rutaConductor" class="form-select">
                    <?php foreach ($rutas as$ruta) { ?>
                        <option value="<?= $ruta["id"]; ?>"><?= htmlspecialchars($ruta["nombre"]); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label for="paradaConductor" class="form-label fw-bold small text-secondary">Parada de destino:</label>
                <select id="paradaConductor" class="form-select">
                    <option value="destino">Seleccione destino...</option>
                </select>
            </div>
            <div class="col-12 col-md-4 text-md-end pt-md-3">
                <div class="alert alert-info py-2 mb-0 d-inline-block w-100 text-center">
                    <i class="fas fa-bus me-1"></i> Vehículo: <strong id="vehiculoRuta"><?= htmlspecialchars($rutas[0]["vehiculo"] ?? 'BUS-7892'); ?></strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Mapa y Panel Operativo -->
    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="card shadow-sm border-0 h-100">
                <div id="map" class="w-100 rounded-top" style="height: 430px; min-height: 400px;"></div>
                <div class="card-body bg-light">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold text-dark small" id="llegando"><i class="fas fa-location-arrow me-1 text-primary"></i> Seleccione una ruta</span>
                        <span class="badge bg-secondary" id="eta">ETA: --:--</span>
                    </div>
                    <div class="d-flex justify-content-between text-muted small mb-1">
                        <span id="paradaActual">Punto de inicio</span>
                        <span id="progresoPorcentaje">0%</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" id="progressBar" role="progressbar" style="width: 0%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card shadow-sm border-0 mb-3 text-center p-3 bg-white">
                <button type="button" id="btnRuta" class="btn btn-success btn-lg w-100 mb-2 shadow-sm py-3 fw-bold">
                    <i class="fas fa-play me-1"></i> <span id="textoRuta">INICIAR RUTA</span>
                </button>
                <div id="estadoRuta" class="text-muted small fw-bold mt-2">
                    <i class="fas fa-circle text-secondary me-1"></i> <span>LISTA PARA INICIAR</span>
                </div>
            </div>

            <div class="card shadow-sm border-0 mb-3 bg-white">
                <div class="card-body">
                    <h6 class="card-title fw-bold text-dark mb-3"><i class="fas fa-satellite-dish me-1 text-primary"></i> Telemetría en Vivo</h6>
                    <div class="row text-center g-2">
                        <div class="col-6 border-end">
                            <span class="text-muted d-block small">Velocidad</span>
                            <strong class="text-dark fs-4" id="velocidad">0 km/h</strong>
                        </div>
                        <div class="col-6">
                            <span class="text-muted d-block small">Estado</span>
                            <strong class="text-success fs-5" id="estadoTiempo">A tiempo</strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0 bg-white">
                <div class="card-body">
                    <h6 class="card-title fw-bold text-dark mb-2"><i class="fas fa-triangle-exclamation me-1 text-warning"></i> Alertas de Tráfico</h6>
                    <p class="text-muted small mb-0">No hay alertas de tráfico registradas en este momento.</p>
                </div>
            </div>
        </div>
    </div>
    <?php } ?>
</div>

<?php if ($autorizado && !$errorBd) { ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const rutas = <?= json_encode($rutas, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) ?: '[]'; ?>;
    const esConductor = <?= json_encode($esConductor); ?>;
    const conductorAutenticadoId = <?= json_encode($esConductor ? (int)($conductor['id'] ?? 0) : null); ?>;
    const rutaSel = document.getElementById("rutaConductor");
    const paradaSel = document.getElementById("paradaConductor");
    const selectorConductor = document.getElementById("selectorConductorPrincipal");
    const btn = document.getElementById("btnRuta");
    const CENTRO_CHIA = [4.8617, -74.0539];
    const map = L.map("map").setView(CENTRO_CHIA, 13);

    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", { attribution: "&copy; OpenStreetMap" }).addTo(map);
    setTimeout(() => map.invalidateSize(), 250);
    window.addEventListener("resize", () => map.invalidateSize());

    let bus = null, linea = null, timer = null, activo = false, extraMarkers = [], cargarToken = 0;

    const busIcon = L.divIcon({
        html: '<i class="fas fa-bus text-primary fs-4"></i>',
        className: "",
        iconSize: [30, 30],
        iconAnchor: [15, 15]
    });

    const stopIcon = L.divIcon({
        html: '<i class="fas fa-location-dot text-danger fs-5"></i>',
        className: "",
        iconSize: [25, 25],
        iconAnchor: [12, 24]
    });

    const destinoIcon = L.divIcon({
        html: '<i class="fas fa-flag-checkered text-dark fs-5"></i>',
        className: "",
        iconSize: [24, 24],
        iconAnchor: [12, 12]
    });

    const geoCache = new Map();
    const referenciasLocales = {
        "terminal": [4.8665, -74.0485],
        "centro": [4.8617, -74.0539],
        "la caro": [4.8439, -74.0322],
        "yerbabuena": [4.8350, -74.0065],
        "pradilla": [4.8645, -74.0435],
        "samaria": [4.8685, -74.0390],
        "chilacos": [4.8722, -74.0470],
        "fagua": [4.8768, -74.0695],
        "tiquiza": [4.8675, -74.0840],
        "bojacá": [4.8832, -74.0585],
        "bojaca": [4.8832, -74.0585],
        "fonquetá": [4.8520, -74.0735],
        "fonqueta": [4.8520, -74.0735],
        "cerca de piedra": [4.8485, -74.0660],
        "la balsa": [4.8415, -74.0525],
        "guaymaral": [4.8190, -74.0490],
        "cajicá": [4.9186, -74.0280],
        "cajica": [4.9186, -74.0280],
        "portal 170": [4.7545, -74.0460],
        "portal 80": [4.7098, -74.1105],
        "variante": [4.8510, -74.0645],
        "cota": [4.8105, -74.1018],
        "parque": [4.8619, -74.0544]
    };

    function coordenadaRespaldo(texto) {
        const clave = String(texto || "").trim().toLowerCase();
        for (const [nombre, coords] of Object.entries(referenciasLocales)) {
            if (clave.includes(nombre)) return coords;
        }
        let hash = 0;
        for (let i = 0; i < clave.length; i++) {
            hash = ((hash << 5) - hash + clave.charCodeAt(i)) | 0;
        }
        const latOffset = ((hash % 80) / 10000) * 1.5;
        const lngOffset = (((hash >> 4) % 80) / 10000) * 1.5;
        return [CENTRO_CHIA[0] + latOffset, CENTRO_CHIA[1] + lngOffset];
    }

    async function lugar(texto) {
        const consulta = String(texto || "").trim();
        if (!consulta) return CENTRO_CHIA;
        const key = consulta.toLowerCase();
        if (geoCache.has(key)) return geoCache.get(key);

        const intentos = [
            consulta + ", Chía, Cundinamarca, Colombia",
            consulta + ", Cundinamarca, Colombia"
        ];
        for (const q of intentos) {
            try {
                const r = await fetch("https://nominatim.openstreetmap.org/search?format=json&limit=1&q=" + encodeURIComponent(q));
                if (r.ok) {
                    const d = await r.json();
                    if (Array.isArray(d) && d.length > 0) {
                        const coords = [+d[0].lat, +d[0].lon];
                        geoCache.set(key, coords);
                        return coords;
                    }
                }
            } catch (e) {
                // Continúa al siguiente intento o respaldo local
            }
        }

        const fallback = coordenadaRespaldo(consulta);
        geoCache.set(key, fallback);
        return fallback;
    }

    function interpolarPuntos(origen, destino, pasos = 25) {
        const salida = [];
        for (let s = 0; s <= pasos; s++) {
            const t = s / pasos;
            salida.push([origen[0] + (destino[0] - origen[0]) * t, origen[1] + (destino[1] - origen[1]) * t]);
        }
        return salida;
    }

    async function carretera(origen, destino) {
        try {
            const url = `https://router.project-osrm.org/route/v1/driving/${origen[1]},${origen[0]};${destino[1]},${destino[0]}?overview=full&geometries=geojson`;
            const r = await fetch(url);
            if (r.ok) {
                const d = await r.json();
                if (d.routes?.length) {
                    return d.routes[0].geometry.coordinates.map(p => [p[1], p[0]]);
                }
            }
        } catch (e) {
            // Usa interpolación directa si OSRM no responde
        }
        return interpolarPuntos(origen, destino);
    }

    function limpiar() {
        if (timer) clearInterval(timer);
        if (linea) map.removeLayer(linea);
        if (bus) map.removeLayer(bus);
        extraMarkers.forEach(m => map.removeLayer(m));
        extraMarkers = [];
        timer = null; linea = null; bus = null; activo = false;
        document.getElementById("progressBar").style.width = "0%";
        document.getElementById("progresoPorcentaje").textContent = "0%";
        document.getElementById("eta").textContent = "ETA: --:--";
        document.getElementById("velocidad").textContent = "0 km/h";
        btn.className = "btn btn-success btn-lg w-100 mb-2 shadow-sm py-3 fw-bold";
        btn.innerHTML = '<i class="fas fa-play me-1"></i> <span id="textoRuta">INICIAR RUTA</span>';
    }

    async function cargar() {
        const token = ++cargarToken;
        limpiar();
        const ruta = rutas.find(r => String(r.id) === String(rutaSel.value));
        if (!ruta) return;
        document.getElementById("vehiculoRuta").textContent = ruta.vehiculo || "BUS-7892";
        document.getElementById("llegando").innerHTML = `<i class="fas fa-location-arrow me-1 text-primary"></i> ${ruta.origen} → ${ruta.destino}`;
        
        paradaSel.innerHTML = '<option value="destino">Destino: ' + ruta.destino + "</option>";
        if (ruta.paradas?.length) {
            ruta.paradas.forEach((p, i) => {
                const o = document.createElement("option");
                o.value = i;
                o.textContent = "Paradero: " + p.nombre;
                paradaSel.appendChild(o);
            });
        }

        const [inicio, destino] = await Promise.all([
            lugar(ruta.origen),
            lugar(ruta.destino)
        ]);
        if (token !== cargarToken) return;

        ruta.inicioCoords = inicio;
        ruta.destinoCoords = destino;

        bus = L.marker(inicio, { icon: busIcon }).addTo(map).bindTooltip("Inicio: " + ruta.origen);
        const destMarker = L.marker(destino, { icon: destinoIcon }).addTo(map).bindTooltip("Destino: " + ruta.destino);
        extraMarkers.push(destMarker);

        const puntosVista = [inicio, destino];

        if (ruta.paradas?.length) {
            for (const p of ruta.paradas) {
                const c = await lugar(p.ubicacion || p.nombre);
                if (token !== cargarToken) return;
                if (c) {
                    p.coords = c;
                    puntosVista.push(c);
                    const pm = L.marker(c, { icon: stopIcon }).addTo(map).bindTooltip(p.nombre);
                    extraMarkers.push(pm);
                }
            }
        }

        const trazoInicial = await carretera(inicio, destino);
        if (token !== cargarToken) return;
        if (trazoInicial && trazoInicial.length > 1) {
            linea = L.polyline(trazoInicial, { color: "#0d6efd", weight: 4, opacity: 0.55, dashArray: "6, 6" }).addTo(map);
        }

        map.fitBounds(L.latLngBounds(puntosVista), { padding: [40, 40] });
        map.invalidateSize();
    }

    async function iniciar() {
        const conductorIdActivo = esConductor
            ? conductorAutenticadoId
            : (selectorConductor ? selectorConductor.value : "");

        if (!conductorIdActivo) {
            if (!esConductor && selectorConductor) {
                alert("¡Atención! Debe seleccionar un conductor antes de iniciar el recorrido.");
                selectorConductor.focus();
            } else {
                alert("No se pudo identificar al conductor autenticado para iniciar el recorrido.");
            }
            return;
        }

        const ruta = rutas.find(r => String(r.id) === String(rutaSel.value));
        if (!ruta || !ruta.inicioCoords || !ruta.destinoCoords) return;

        let destino = ruta.destinoCoords;
        let nombre = ruta.destino;

        if (paradaSel.value !== "destino" && paradaSel.value !== "") {
            const p = ruta.paradas[paradaSel.value];
            if (p?.coords) {
                destino = p.coords;
                nombre = p.nombre;
            }
        }

        const origen = bus ? bus.getLatLng() : { lat: ruta.inicioCoords[0], lng: ruta.inicioCoords[1] };
        const puntos = await carretera([origen.lat, origen.lng], destino);

        if (!puntos) return alert("No se pudo calcular la ruta por carretera.");

        if (linea) map.removeLayer(linea);

        linea = L.polyline(puntos, { color: "#0d6efd", weight: 5, opacity: 0.8 }).addTo(map);

        activo = true;
        rutaSel.disabled = true;
        paradaSel.disabled = true;
        if (selectorConductor) selectorConductor.disabled = true;

        btn.className = "btn btn-danger btn-lg w-100 mb-2 shadow-sm py-3 fw-bold";
        btn.innerHTML = '<i class="fas fa-stop me-1"></i> <span>FINALIZAR RUTA</span>';

        document.getElementById("estadoRuta").innerHTML = '<i class="fas fa-circle text-success me-1"></i><span>EN RUTA</span>';
        document.getElementById("llegando").innerHTML = `<i class="fas fa-location-arrow me-1 text-primary"></i> LLEGANDO A: ${nombre}`;

        let i = 0;
        const total = puntos.length;

        timer = setInterval(() => {
            if (i >= total) {
                clearInterval(timer);
                document.getElementById("progressBar").style.width = "100%";
                document.getElementById("progresoPorcentaje").textContent = "100%";
                document.getElementById("eta").textContent = "ETA: 0:00";
                document.getElementById("velocidad").textContent = "0 km/h";
                document.getElementById("estadoRuta").innerHTML = '<i class="fas fa-circle text-secondary me-1"></i><span>FINALIZADA</span>';
                return;
            }

            bus.setLatLng(puntos[i]);
            map.panTo(puntos[i]);

            const progreso = Math.round((i / (total - 1)) * 100);
            document.getElementById("progressBar").style.width = progreso + "%";
            document.getElementById("progresoPorcentaje").textContent = progreso + "%";

            const segundos = Math.round(60 * (1 - progreso / 100));
            document.getElementById("eta").textContent = `ETA: ${Math.floor(segundos / 60)}:${String(segundos % 60).padStart(2, "0")}`;
            document.getElementById("velocidad").textContent = "25 km/h";
            document.getElementById("paradaActual").textContent = "En recorrido...";

            i++;
        }, 1000);
    }

    function finalizar() {
        if (timer) clearInterval(timer);
        timer = null;
        activo = false;
        rutaSel.disabled = false;
        paradaSel.disabled = false;
        if (selectorConductor) selectorConductor.disabled = false;
        btn.className = "btn btn-success btn-lg w-100 mb-2 shadow-sm py-3 fw-bold";
        btn.innerHTML = '<i class="fas fa-play me-1"></i> <span id="textoRuta">INICIAR RUTA</span>';
        document.getElementById("velocidad").textContent = "0 km/h";
        document.getElementById("estadoRuta").innerHTML = '<i class="fas fa-circle text-secondary me-1"></i><span>FINALIZADA</span>';
        cargar();
    }

    btn.addEventListener("click", () => activo ? finalizar() : iniciar());
    rutaSel.addEventListener("change", cargar);
    if(rutas.length > 0) cargar();
});
</script>
<?php } ?>